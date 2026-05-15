<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Student;
use App\Models\SchoolParent;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $messages = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get();

        $contacts = [];
        if ($user->role == 'ortu') {
            // Get Wali Kelas of their children
            $parent = $user->userable;
            if ($parent) {
                foreach ($parent->students as $student) {
                    if ($student->class && $student->class->teacher && $student->class->teacher->user) {
                        $contacts[] = $student->class->teacher->user;
                    }
                }
            }
        } elseif ($user->role == 'guru') {
            // Get Parents of their students
            $teacher = $user->userable;
            if ($teacher) {
                // Simplified: get all parents linked to students in classes they teach or follow
                // For now, let's just allow messaging back to anyone who messaged them
                $senderIds = Message::where('receiver_id', $user->id)->pluck('sender_id')->unique();
                $contacts = User::whereIn('id', $senderIds)->get();
            }
        }

        return view('messages.index', compact('messages', 'contacts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'content' => $request->content,
        ]);

        return redirect()->back()->with('success', 'Pesan berhasil dikirim.');
    }
}
