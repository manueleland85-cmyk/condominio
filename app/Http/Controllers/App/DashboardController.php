<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Condominium;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if ($user->isFieldOperator()) {
            $adminUsersCount = User::where('role', 'condominio')->count();
            $totalCondos = Condominium::count();
            $activeInterventions = Intervention::where('status', 'in_attesa')->count();

            $recentActiveInterventions = Intervention::query()
                ->with('condominium:id,name,city')
                ->where('status', 'in_attesa')
                ->latest()
                ->take(5)
                ->get();

            $recentCondos = Condominium::query()
                ->with('admin:id,name')
                ->orderByDesc('updated_at')
                ->take(5)
                ->get();
        } else {
            $adminUsersCount = 1;
            $totalCondos = $user->condominiums()->count();
            $activeInterventions = Intervention::query()
                ->whereHas('condominium', fn ($q) => $q->where('admin_id', $user->id))
                ->where('status', 'in_attesa')
                ->count();

            $recentActiveInterventions = Intervention::query()
                ->with('condominium:id,name,city,admin_id')
                ->whereHas('condominium', fn ($q) => $q->where('admin_id', $user->id))
                ->where('status', 'in_attesa')
                ->latest()
                ->take(5)
                ->get();

            $recentCondos = Condominium::query()
                ->with('admin:id,name')
                ->where('admin_id', $user->id)
                ->orderByDesc('updated_at')
                ->take(5)
                ->get();
        }

        return view('dashboard', compact(
            'adminUsersCount',
            'totalCondos',
            'activeInterventions',
            'recentActiveInterventions',
            'recentCondos'
        ));
    }
}
