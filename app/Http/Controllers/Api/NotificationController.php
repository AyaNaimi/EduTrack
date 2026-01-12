<?php

namespace App\Http\Controllers\Api;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class NotificationController extends BaseApiController
{
    public function index()
    {
        $user = request()->user();
        
        $notifications = Notification::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(50);
        
        return $this->sendResponse($notifications, 'Notifications récupérées avec succès.');
    }

    public function unread()
    {
        $user = request()->user();
        
        $notifications = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->orderByDesc('created_at')
            ->get();
        
        return $this->sendResponse($notifications, 'Notifications non lues récupérées.');
    }

    public function getUnreadCount()
    {
        $user = request()->user();
        
        $count = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        return $this->sendResponse(['count' => $count], 'Nombre de notifications non lues.');
    }

    public function markAsRead($id)
    {
        $user = request()->user();
        
        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$notification) {
            return $this->sendError('Notification non trouvée.', [], 404);
        }

        $notification->update(['is_read' => true]);

        return $this->sendResponse($notification, 'Notification marquée comme lue.');
    }

    public function markAllAsRead()
    {
        $user = request()->user();
        
        Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return $this->sendResponse([], 'Toutes les notifications marquées comme lues.');
    }

    public function delete($id)
    {
        $user = request()->user();
        
        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$notification) {
            return $this->sendError('Notification non trouvée.', [], 404);
        }
        
        $notification->delete();

        return $this->sendResponse([], 'Notification supprimée.');
    }

    public function deleteAll()
    {
        $user = request()->user();
        
        Notification::where('user_id', $user->id)->delete();

        return $this->sendResponse([], 'Toutes les notifications supprimées.');
    }

    public function getPreferences()
    {
        $user = request()->user();
        
        return $this->sendResponse([
            'email_notifications' => $user->preferences['email_notifications'] ?? true,
            'push_notifications' => $user->preferences['push_notifications'] ?? true,
            'absence_alerts' => $user->preferences['absence_alerts'] ?? true,
            'grade_alerts' => $user->preferences['grade_alerts'] ?? true,
            'message_alerts' => $user->preferences['message_alerts'] ?? true,
            'newsletter' => $user->preferences['newsletter'] ?? false,
        ], 'Préférences récupérées.');
    }

    public function updatePreferences(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email_notifications' => 'nullable|boolean',
            'push_notifications' => 'nullable|boolean',
            'absence_alerts' => 'nullable|boolean',
            'grade_alerts' => 'nullable|boolean',
            'message_alerts' => 'nullable|boolean',
            'newsletter' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $user = request()->user();
        $preferences = $user->preferences ?? [];
        
        foreach ($request->all() as $key => $value) {
            if (in_array($key, ['email_notifications', 'push_notifications', 'absence_alerts', 'grade_alerts', 'message_alerts', 'newsletter'])) {
                $preferences[$key] = $value;
            }
        }
        
        $user->update(['preferences' => $preferences]);

        return $this->sendResponse($preferences, 'Préférences mises à jour.');
    }
}
