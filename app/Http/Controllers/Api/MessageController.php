<?php

namespace App\Http\Controllers\Api;

use App\Models\Message;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MessageController extends BaseApiController
{
    public function index()
    {
        $user = request()->user();
        
        $messages = Message::with(['sender.user', 'conversation'])
            ->whereHas('conversation', function ($q) use ($user) {
                $q->whereHas('participants', function ($q2) use ($user) {
                    $q2->where('user_id', $user->id);
                });
            })
            ->orderByDesc('created_at')
            ->paginate(50);
        
        return $this->sendResponse($messages, 'Messages récupérés avec succès.');
    }

    public function conversations()
    {
        $user = request()->user();
        
        $conversations = Conversation::whereHas('participants', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with(['participants.user', 'lastMessage'])
            ->withCount(['messages' => function ($q) {
                $q->where('is_read', false)->where('receiver_id', request()->user()->id);
            }])
            ->orderByDesc('updated_at')
            ->paginate(20);
        
        return $this->sendResponse($conversations, 'Conversations récupérées avec succès.');
    }

    public function getConversation($id)
    {
        $user = request()->user();
        
        $conversation = Conversation::where('id', $id)
            ->whereHas('participants', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with(['participants.user', 'messages.sender.user'])
            ->first();
        
        if (!$conversation) {
            return $this->sendError('Conversation non trouvée.', [], 404);
        }

        // Marquer les messages comme lus
        Message::where('conversation_id', $conversation->id)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return $this->sendResponse($conversation, 'Conversation récupérée avec succès.');
    }

    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'receiver_id' => 'required_without:conversation_id|exists:users,id',
            'conversation_id' => 'required_without:receiver_id|exists:conversations,id',
            'content' => 'required|string|max:5000',
            'type' => 'nullable|in:text,file,announcement',
            'file' => 'nullable|file|max:20000',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $user = request()->user();
        
        // Gérer la création ou récupération de la conversation
        if ($request->conversation_id) {
            $conversation = Conversation::find($request->conversation_id);
            if (!$conversation) {
                return $this->sendError('Conversation non trouvée.', [], 404);
            }
            
            // Vérifier que l'utilisateur participe à la conversation
            if (!$conversation->participants()->where('user_id', $user->id)->exists()) {
                return $this->sendError('Vous ne participez pas à cette conversation.', [], 403);
            }
            
            $receiverId = $conversation->participants()
                ->where('user_id', '!=', $user->id)
                ->value('user_id');
        } else {
            // Créer ou récupérer une conversation privée
            $receiver = User::find($request->receiver_id);
            
            $conversation = Conversation::where('type', 'private')
                ->whereHas('participants', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->whereHas('participants', function ($q) use ($receiver) {
                    $q->where('user_id', $receiver->id);
                })
                ->first();
            
            if (!$conversation) {
                $conversation = Conversation::create([
                    'type' => 'private',
                    'titre' => $user->name . ' - ' . $receiver->name,
                ]);
                
                $conversation->participants()->createMany([
                    ['user_id' => $user->id],
                    ['user_id' => $receiver->id],
                ]);
            }
            
            $receiverId = $request->receiver_id;
        }

        // Upload du fichier si présent
        $filePath = null;
        $fileNom = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('messages/' . date('Y/m'), 'private');
            $fileNom = $request->file('file')->getClientOriginalName();
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'receiver_id' => $receiverId,
            'content' => $request->content,
            'type' => $request->type ?? 'text',
            'file_path' => $filePath,
            'file_nom' => $fileNom,
        ]);

        // Mettre à jour la conversation
        $conversation->update(['last_message_at' => now()]);

        return $this->sendResponse(
            $message->load(['sender.user', 'conversation']),
            'Message envoyé avec succès.',
            201
        );
    }

    public function createGroup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'participant_ids' => 'required|array|min:2',
            'participant_ids.*' => 'exists:users,id',
            'type' => 'nullable|in:class,parents,teachers,custom',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $user = request()->user();
        $participantIds = $request->participant_ids;
        
        // Ajouter l'utilisateur actuel s'il n'est pas déjà dans la liste
        if (!in_array($user->id, $participantIds)) {
            $participantIds[] = $user->id;
        }

        $conversation = Conversation::create([
            'type' => $request->type ?? 'custom',
            'titre' => $request->titre,
            'description' => $request->description,
            'is_group' => true,
            'created_by' => $user->id,
        ]);

        // Ajouter les participants
        $participantsData = array_map(function ($id) {
            return ['user_id' => $id];
        }, $participantIds);
        
        $conversation->participants()->createMany($participantsData);

        return $this->sendResponse(
            $conversation->load(['participants.user']),
            'Groupe créé avec succès.',
            201
        );
    }

    public function addParticipants(Request $request, $conversationId)
    {
        $validator = Validator::make($request->all(), [
            'participant_ids' => 'required|array',
            'participant_ids.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $conversation = Conversation::find($conversationId);
        
        if (!$conversation) {
            return $this->sendError('Conversation non trouvée.', [], 404);
        }

        // Vérifier les permissions (admin ou créateur)
        $user = request()->user();
        if ($conversation->created_by !== $user->id && !$conversation->participants()->where('user_id', $user->id)->where('is_admin', true)->exists()) {
            return $this->sendError('Vous n\'avez pas la permission d\'ajouter des participants.', [], 403);
        }

        // Ajouter les nouveaux participants
        $existingIds = $conversation->participants()->pluck('user_id')->toArray();
        $newIds = array_diff($request->participant_ids, $existingIds);
        
        $participantsData = array_map(function ($id) {
            return ['user_id' => $id];
        }, $newIds);
        
        $conversation->participants()->createMany($participantsData);

        return $this->sendResponse(
            $conversation->load(['participants.user']),
            'Participants ajoutés avec succès.'
        );
    }

    public function leaveConversation($conversationId)
    {
        $user = request()->user();
        
        $conversation = Conversation::find($conversationId);
        
        if (!$conversation) {
            return $this->sendError('Conversation non trouvée.', [], 404);
        }

        $conversation->participants()->where('user_id', $user->id)->delete();

        // Si plus de participants, supprimer la conversation
        if ($conversation->participants()->count() === 0) {
            $conversation->delete();
        }

        return $this->sendResponse([], 'Vous avez quitté la conversation.');
    }

    public function markAsRead($conversationId)
    {
        $user = request()->user();
        
        Message::where('conversation_id', $conversationId)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return $this->sendResponse([], 'Messages marqués comme lus.');
    }

    public function getUnreadCount()
    {
        $user = request()->user();
        
        $count = Message::where('receiver_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        return $this->sendResponse(['count' => $count], 'Nombre de messages non lus.');
    }

    public function searchMessages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $user = request()->user();
        
        $messages = Message::with(['sender.user', 'conversation'])
            ->whereHas('conversation', function ($q) use ($user) {
                $q->whereHas('participants', function ($q2) use ($user) {
                    $q2->where('user_id', $user->id);
                });
            })
            ->where('content', 'like', '%' . $request->q . '%')
            ->orderByDesc('created_at')
            ->paginate(50);
        
        return $this->sendResponse($messages, 'Résultats de recherche récupérés.');
    }
}
