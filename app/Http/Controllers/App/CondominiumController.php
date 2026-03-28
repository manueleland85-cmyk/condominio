<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Condominium;
use App\Models\Intervention;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CondominiumController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Condominium::query()->with('admin:id,name');
        $condoAdminUsers = collect();
        $selectedAdminId = null;

        if ($user->isFieldOperator()) {
            $condoAdminUsers = User::query()
                ->where('role', 'condominio')
                ->orderBy('name')
                ->get(['id', 'name']);

            if ($condoAdminUsers->isNotEmpty()) {
                $allowedIds = $condoAdminUsers->pluck('id')->all();
                $requestedAdminId = (int) $request->query('admin_id', 0);

                $selectedAdminId = in_array($requestedAdminId, $allowedIds, true)
                    ? $requestedAdminId
                    : (int) $condoAdminUsers->first()->id;

                $query->where('admin_id', $selectedAdminId);
            } else {
                $query->whereRaw('1 = 0');
            }
        } else {
            $query->where('admin_id', $user->id);
        }

        $condos = $query->orderBy('name')->get();

        return view('condos.index', compact('condos', 'condoAdminUsers', 'selectedAdminId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->isCondominiumUser()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'system_notes' => ['nullable', 'string'],
            'general_notes' => ['nullable', 'string'],
        ]);

        $data['admin_id'] = $user->id;
        Condominium::create($data);

        return redirect()->route('condos.index')->with('status', 'Condominio creato con successo.');
    }

    public function show(Request $request, Condominium $condo): View
    {
        $user = Auth::user();

        if (!$user->isFieldOperator() && $condo->admin_id !== $user->id) {
            abort(403);
        }

        $condo->load('admin:id,name,phone');

        $limit = (int) $request->query('limit', 50);
        $limit = max(50, min($limit, 500));

        $messagesQuery = Message::query()
            ->where('condo_id', $condo->id)
            ->with(['sender:id,name,role', 'attachments']);

        $totalMessages = (clone $messagesQuery)->count();

        $messages = (clone $messagesQuery)
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->reverse()
            ->values();

        $hasOlderMessages = $totalMessages > $messages->count();
        $nextLimit = min($limit + 50, 500);

        $openInterventions = Intervention::query()
            ->where('condo_id', $condo->id)
            ->where('status', 'in_attesa')
            ->latest()
            ->get();

        return view('condos.show', compact(
            'condo',
            'messages',
            'openInterventions',
            'limit',
            'nextLimit',
            'hasOlderMessages'
        ));
    }

    public function destroy(Condominium $condo): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->isFieldOperator()) {
            abort(403);
        }

        $condo->delete();

        return redirect()->route('condos.index')->with('status', 'Condominio eliminato.');
    }
}
