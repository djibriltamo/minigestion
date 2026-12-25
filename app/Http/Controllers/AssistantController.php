<?php

namespace App\Http\Controllers;

use App\Services\AssistantService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssistantController extends Controller
{
    public function __invoke(Request $request, AssistantService $assistant)
    {
        $data = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:12'],
            'messages.*.role' => ['required', Rule::in(['user', 'assistant'])],
            'messages.*.content' => ['required', 'string', 'max:1000'],
        ]);

        $messages = array_values($data['messages']);

        // La conversation doit commencer et finir par un message de l'utilisateur
        if ($messages[0]['role'] !== 'user' || end($messages)['role'] !== 'user') {
            return response()->json(['reply' => 'Conversation invalide.'], 422);
        }

        return response()->json([
            'reply' => $assistant->reply($messages, $request->user()),
        ]);
    }
}
