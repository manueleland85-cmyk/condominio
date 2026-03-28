<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Condominium;
use App\Models\Intervention;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProposalController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (!$user->isFieldOperator()) {
            abort(403);
        }

        $data = $request->validate([
            'condo_id' => ['required', 'integer', 'exists:condominiums,id'],
            'intervention_id' => ['nullable', 'integer', 'exists:interventions,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'numeric', 'min:0'],
            'estimated_time' => ['required', 'string', 'max:255'],
        ]);

        $condo = Condominium::findOrFail($data['condo_id']);

        Message::create([
            'condo_id' => $condo->id,
            'sender_id' => $user->id,
            'text' => 'Nuova proposta di lavoro: ' . $data['title'],
            'type' => 'work_proposal',
            'payload' => [
                'intervention_id' => $data['intervention_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'amount' => (float) $data['amount'],
                'estimated_time' => $data['estimated_time'],
                'status' => 'in_attesa',
            ],
        ]);

        if (!empty($data['intervention_id'])) {
            Intervention::whereKey($data['intervention_id'])->update(['status' => 'in_attesa']);
        }

        return redirect()->route('condos.show', $condo)->with('status', 'Proposta inviata.');
    }

    public function accept(Message $message): RedirectResponse
    {
        $user = Auth::user();
        if (!$user->isCondominiumUser()) {
            abort(403);
        }

        if ($message->type !== 'work_proposal' || !is_array($message->payload)) {
            return back()->withErrors(['proposal' => 'Proposta non valida.']);
        }

        $condo = Condominium::findOrFail($message->condo_id);
        if ($condo->admin_id !== $user->id) {
            abort(403);
        }

        $payload = $message->payload;
        if (($payload['status'] ?? '') !== 'in_attesa') {
            return back();
        }

        $payload['status'] = 'accettata';
        $payload['accepted_at'] = now()->toDateTimeString();
        $payload['accepted_by'] = $user->name;

        $message->update(['payload' => $payload]);

        if (!empty($payload['intervention_id'])) {
            Intervention::whereKey($payload['intervention_id'])->update(['status' => 'accettata']);
        }

        Message::create([
            'condo_id' => $condo->id,
            'sender_id' => $user->id,
            'text' => 'Proposta "' . ($payload['title'] ?? 'N/D') . '" accettata da ' . $user->name,
            'type' => 'system',
        ]);

        return back()->with('status', 'Proposta accettata.');
    }

    public function reject(Message $message): RedirectResponse
    {
        $user = Auth::user();
        if (!$user->isCondominiumUser()) {
            abort(403);
        }

        if ($message->type !== 'work_proposal' || !is_array($message->payload)) {
            return back()->withErrors(['proposal' => 'Proposta non valida.']);
        }

        $condo = Condominium::findOrFail($message->condo_id);
        if ($condo->admin_id !== $user->id) {
            abort(403);
        }

        $payload = $message->payload;
        if (($payload['status'] ?? '') !== 'in_attesa') {
            return back();
        }

        $payload['status'] = 'annullata';
        $payload['rejected_at'] = now()->toDateTimeString();
        $payload['rejected_by'] = $user->name;

        $message->update(['payload' => $payload]);

        if (!empty($payload['intervention_id'])) {
            Intervention::whereKey($payload['intervention_id'])->update(['status' => 'annullata']);
        }

        Message::create([
            'condo_id' => $condo->id,
            'sender_id' => $user->id,
            'text' => 'Proposta "' . ($payload['title'] ?? 'N/D') . '" annullata da ' . $user->name,
            'type' => 'system',
        ]);

        return back()->with('status', 'Proposta annullata.');
    }
}
