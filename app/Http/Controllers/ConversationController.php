<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ConversationController extends Controller
{
    // Display the dashboard and the user's conversations.
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $conversations = $user->conversations()
                        ->orderByDesc('updated_at')
                        ->get();

        $activeConversation = null;
        $messages = [];

        $generatedHtml = null;

        if ($request->filled('chat')) {
            $activeConversation = $user
                ->conversations()
                ->findOrFail($request->query('chat'));

            $path = $activeConversation->file_path;

            if (Storage::disk('local')->exists($path)) {
                $data = json_decode(
                    Storage::disk('local')->get($path),
                    true
                );

                $messages = $data['messages'] ?? [];
                $generatedHtml = $data['html'] ?? null;
            }
        }

        return view('dashboard', compact(
            'conversations',
            'activeConversation',
            'messages',
            'generatedHtml'
        ));
    }


    public function generateWebsite(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:20000'],
            'conversation_id' => ['nullable', 'integer'],
            'selected_html' => ['nullable', 'string', 'max:200000'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Call the Node.js mock AI server.
        try {
            $response = Http::timeout(60)->post(
                'http://127.0.0.1:3001/generate',
                [
                    'message' => $validated['message'],
                    'selected_html' => $validated['selected_html'] ?? null,
                ]
            );

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'error' => 'Could not connect to the Node.js server. Make sure it is running.',
            ], 503);
        }

        if (!$response->successful()) {
            return response()->json([
                'error' => 'The Node.js server returned an error.',
            ], 502);
        }

        // Extract the two properties from the returned JSON.
        $chat = $response->json('chat');
        $html = $response->json('html');

        if (!is_string($chat) || !is_string($html)) {
            return response()->json([
                'error' => 'The Node.js server returned an invalid response.',
            ], 502);
        }

        // Retrieve the existing conversation or create a new one.
        if (!empty($validated['conversation_id'])) {

            $conversation = $user->conversations()
                ->findOrFail($validated['conversation_id']);

        } else {

            $conversation = $user->conversations()->create([
                'title' => \Illuminate\Support\Str::limit(
                    $validated['message'],
                    40
                ),

                'file_path' => 'chats/' . $user->id . '/' .
                    \Illuminate\Support\Str::uuid() . '.json',
            ]);
        }

        // Read the existing conversation JSON.
        $path = $conversation->file_path;

        if (Storage::disk('local')->exists($path)) {
            $data = json_decode(
                Storage::disk('local')->get($path),
                true
            );

            if (!is_array($data)) {
                $data = [];
            }
        } else {
            $data = [];
        }

        if (!isset($data['messages']) || !is_array($data['messages'])) {
            $data['messages'] = [];
        }

        // Add the user's message.
        $data['messages'][] = [
            'role' => 'user',
            'content' => $validated['message'],
        ];

        // Add the AI's conversational response.
        $data['messages'][] = [
            'role' => 'assistant',
            'content' => $chat,
        ];

        // Store the latest generated HTML.
        $data['html'] = $html;

        // Save the updated conversation.
        $saved = Storage::disk('local')->put(
            $path,
            json_encode(
                $data,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
        );

        if (!$saved) {
            return response()->json([
                'error' => 'Could not save the generated website.',
            ], 500);
        }

        $conversation->touch();

        // Return JSON to the frontend.
        return response()->json([
            'chat' => $chat,
            'html' => $html,
            'conversation_id' => $conversation->id,
            'redirect_url' => route('dashboard', [
                'chat' => $conversation->id,
            ]),
        ]);
    }

    // Send a message, creating a conversation if necessary.
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:20000'],
            'conversation_id' => ['nullable', 'integer'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!empty($validated['conversation_id'])) {
            // Only allow access to this user's own conversations.
            $conversation = $user->conversations()
                ->findOrFail($validated['conversation_id']);
        } else {
            // This is the first message of a new conversation.
            $conversation = $user->conversations()->create([
                'title' => Str::limit($validated['message'], 40),
                'file_path' => 'chats/' . $user->id . '/' . Str::uuid() . '.json',
            ]);
        }

        $path = $conversation->file_path;

        // Read existing messages, or start with an empty array.
        if (Storage::disk('local')->exists($path)) {
            $data = json_decode(
                Storage::disk('local')->get($path),
                true
            ) ?? ['messages' => []];
        } else {
            $data = ['messages' => []];
        }

        // Add the user's message.
        $data['messages'][] = [
            'role' => 'user',
            'content' => $validated['message'],
        ];

        // Save the updated conversation.
        Storage::disk('local')->put(
            $path,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        $conversation->touch();

        return redirect()->route('dashboard', [
            'chat' => $conversation->id,
        ]);
    }


    // Rename a conversation.
    public function rename(Request $request, Conversation $conversation)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        // Ensure the conversation belongs to the logged-in user.
        abort_unless(
            $conversation->user_id === Auth::id(),
            404
        );

        $conversation->update([
            'title' => $validated['title'],
        ]);

        return back();
    }


    // Delete a conversation and its JSON file.
    public function destroy(Conversation $conversation)
    {
        abort_unless(
            $conversation->user_id === Auth::id(),
            404
        );

        Storage::disk('local')->delete($conversation->file_path);

        $conversation->delete();

        return redirect()->route('dashboard');
    }
}