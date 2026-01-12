<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        // Récupérer les conversations de l'utilisateur
        $conversations = $user->conversations()
            ->with(['users', 'lastMessage'])
            ->orderByDesc(
                Message::select('created_at')
                    ->whereColumn('conversation_id', 'conversations.id')
                    ->latest()
                    ->limit(1)
            )
            ->paginate(10);

        return view('messages.index', compact('conversations'));
    }

    public function create()
    {
        // Lister tous les utilisateurs sauf soi-même pour démarrer une conversation
        $users = User::where('id', '!=', auth()->id())->get();
        return view('messages.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'destinataire_id' => 'required|exists:users,id',
            'contenu' => 'required|string|max:1000',
            'titre' => 'nullable|string|max:255',
        ]);

        $user = auth()->user();
        $destinataire = User::findOrFail($request->destinataire_id);

        DB::transaction(function () use ($request, $user, $destinataire) {
            // Vérifier si une conversation privée existe déjà entre ces deux utilisateurs
            $conversation = Conversation::where('type', 'private')
                ->whereHas('users', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->whereHas('users', function ($q) use ($destinataire) {
                    $q->where('user_id', $destinataire->id);
                })
                ->first();

            if (!$conversation) {
                $conversation = Conversation::create([
                    'titre' => $request->titre ?? ($user->name . ' - ' . $destinataire->name),
                    'type' => 'private',
                ]);
                $conversation->users()->attach([$user->id, $destinataire->id]);
            }

            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $user->id,
                'contenu' => $request->contenu,
                'lu' => false,
            ]);
        });

        return redirect()->route('messages.index')->with('success', 'Message envoyé avec succès');
    }

    public function show($id)
    {
        $conversation = Conversation::with(['users', 'messages.sender'])->findOrFail($id);
        
        // Vérifier si l'utilisateur fait partie de la conversation
        if (!$conversation->users->contains(auth()->id())) {
            abort(403);
        }

        // Marquer les messages comme lus
        $conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('lu', false)
            ->update(['lu' => true]);

        return view('messages.show', compact('conversation'));
    }

    public function update(Request $request, $id)
    {
        // Utiliser cette méthode pour répondre à une conversation
        $request->validate([
            'contenu' => 'required|string|max:1000',
        ]);

        $conversation = Conversation::findOrFail($id);

        if (!$conversation->users->contains(auth()->id())) {
            abort(403);
        }

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => auth()->id(),
            'contenu' => $request->contenu,
            'lu' => false,
        ]);

        return redirect()->route('messages.show', $id)->with('success', 'Réponse envoyée');
    }

    public function destroy($id)
    {
        // Supprimer la conversation pour l'utilisateur (ou quitter le groupe)
        // Pour simplifier ici, on ne fait que détacher l'utilisateur
        $conversation = Conversation::findOrFail($id);
        $conversation->users()->detach(auth()->id());

        return redirect()->route('messages.index')->with('success', 'Conversation supprimée');
    }
}
