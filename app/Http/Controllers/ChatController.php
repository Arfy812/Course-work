<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function getMessages($applicationId)
    {
        $application = Application::findOrFail($applicationId);

        if (Auth::user()->role === 'user' && $application->user_id !== Auth::id()) {
            abort(403);
        }

        $messages = Message::where('application_id', $applicationId)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'message' => 'required'
        ]);

        $application = Application::find($request->application_id);

        if (Auth::user()->role === 'user' && $application->user_id !== Auth::id()) {
            abort(403);
        }

        $message = Message::create([
            'application_id' => $request->application_id,
            'user_id' => Auth::id(),
            'message' => $request->message,
            'is_read' => false
        ]);

        $message->load('user');

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function markAsRead($applicationId)
    {
        Message::where('application_id', $applicationId)
            ->where('user_id', '!=', Auth::id())
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function getActiveChats()
    {
        if (Auth::user()->role === 'dispatcher' || Auth::user()->role === 'admin') {
            $applications = Application::whereHas('messages')
                ->with(['user', 'messages' => function($query) {
                    $query->latest()->limit(1);
                }])
                ->get();

            return response()->json($applications);
        }

        return response()->json([]);
    }
}
