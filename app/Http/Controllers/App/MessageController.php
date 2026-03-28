<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Condominium;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'condo_id' => ['required', 'integer', 'exists:condominiums,id'],
            'text' => ['nullable', 'string'],
            'type' => ['nullable', 'string'],
            'payload' => ['nullable', 'array'],
            'files.*' => ['nullable', 'file', 'max:10240'],
        ]);

        $condo = Condominium::findOrFail($data['condo_id']);
        if (!$user->isFieldOperator() && $condo->admin_id !== $user->id) {
            abort(403);
        }

        $message = Message::create([
            'condo_id' => $condo->id,
            'sender_id' => $user->id,
            'text' => $data['text'] ?? null,
            'type' => $data['type'] ?? 'text',
            'payload' => $data['payload'] ?? null,
        ]);

        foreach ((array) $request->file('files', []) as $file) {
            $path = $file->store('uploads', 'public');
            $message->attachments()->create([
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mimetype' => $file->getMimeType() ?: 'application/octet-stream',
                'size' => $file->getSize(),
            ]);
        }

        return redirect()->route('condos.show', $condo)->with('status', 'Messaggio inviato.');
    }
}
