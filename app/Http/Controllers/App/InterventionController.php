<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Condominium;
use App\Models\Intervention;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InterventionController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $filter = (string) $request->query('filter', 'all');

        $query = Intervention::query()->with('condominium:id,name,admin_id');

        if (!$user->isFieldOperator()) {
            $query->whereHas('condominium', fn ($q) => $q->where('admin_id', $user->id));
        }

        if ($filter === 'active') {
            $query->whereIn('status', ['in_attesa', 'pending']);
        } elseif ($filter === 'accepted') {
            $query->whereIn('status', ['accettata', 'accepted']);
        } elseif ($filter === 'cancelled') {
            $query->whereIn('status', ['annullata', 'rejected', 'cancelled']);
        }

        $interventions = $query->latest()->get();

        return view('interventions.index', compact('interventions', 'filter'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (!$user->isCondominiumUser()) {
            abort(403);
        }

        $data = $request->validate([
            'condo_id' => ['required', 'integer', 'exists:condominiums,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'urgency' => ['nullable', 'in:low,normal,high,emergency'],
        ]);

        $condo = Condominium::findOrFail($data['condo_id']);
        if ($condo->admin_id !== $user->id) {
            abort(403);
        }

        $intervention = Intervention::create([
            'condo_id' => $condo->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'urgency' => $data['urgency'] ?? 'normal',
            'status' => 'in_attesa',
        ]);

        Message::create([
            'condo_id' => $condo->id,
            'sender_id' => $user->id,
            'text' => 'Nuova richiesta lavoro: ' . $intervention->title,
            'type' => 'quote_request',
            'payload' => [
                'intervention_id' => $intervention->id,
                'title' => $intervention->title,
                'description' => $intervention->description,
                'urgency' => $intervention->urgency,
                'status' => 'in_attesa',
            ],
        ]);

        return redirect()->route('condos.show', $condo)->with('status', 'Richiesta intervento inviata.');
    }

    public function updateStatus(Request $request, Intervention $intervention): RedirectResponse
    {
        $user = Auth::user();
        if (!$user->isFieldOperator()) {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:in_attesa,accettata,annullata'],
        ]);

        $intervention->update(['status' => $data['status']]);

        Message::create([
            'condo_id' => $intervention->condo_id,
            'sender_id' => $user->id,
            'text' => 'Stato intervento "' . $intervention->title . '" aggiornato a: ' . $data['status'],
            'type' => 'system',
        ]);

        return back()->with('status', 'Stato intervento aggiornato.');
    }
}

