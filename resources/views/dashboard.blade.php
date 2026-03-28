@extends('layouts.app', ['pageTitle' => 'Dashboard'])

@push('styles')
<style>
    .dash-title { font-size: 1.65rem; line-height: 1.15; margin: 0; font-weight: 700; letter-spacing: -0.01em; }
    .dash-sub { margin-top: 4px; color: var(--md-sys-color-on-surface-variant); }

    .kpi-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
    .kpi-card { background: var(--md-sys-color-surface-container-high); border: 1px solid var(--md-sys-color-outline-variant); border-radius: 14px; padding: 12px 14px; text-align: center; }
    .kpi-label { color: var(--md-sys-color-on-surface-variant); font-size: .8rem; line-height: 1.2; min-height: 20px; }
    .kpi-value { font-size: 1.5rem; font-weight: 700; margin-top: 3px; line-height: 1; color: var(--md-sys-color-primary); }

    .list-head { padding: 0 2px; margin-bottom: 8px; }
    .list-title { font-size: 1.05rem; font-weight: 700; margin: 0; text-align: center; text-transform: uppercase; letter-spacing: .04em; }

    .list-shell { background: var(--md-sys-color-surface-container); border-radius: 18px; border: 1px solid var(--md-sys-color-outline-variant); box-shadow: var(--md-shadow); overflow: hidden; }
    .list-item { display: grid; grid-template-columns: 40px 1fr auto; align-items: center; gap: 12px; padding: 12px 14px; border-bottom: 1px solid var(--md-sys-color-outline-variant); }
    .list-item:last-child { border-bottom: 0; }

    .entry-avatar { width: 40px; height: 40px; border-radius: 20px; background: var(--md-sys-color-primary-container); color: var(--md-sys-color-on-primary-container); border: 0; display: inline-flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; font-weight: 700; line-height: 1; }
    .entry-avatar-day { font-size: .82rem; }
    .entry-avatar-month { margin-top: 1px; font-size: .5rem; letter-spacing: .06em; text-transform: uppercase; }
    .entry-main { font-size: .96rem; font-weight: 600; line-height: 1.25; color: var(--md-sys-color-on-surface); }
    .entry-sub { margin-top: 2px; font-size: .8rem; line-height: 1.24; color: var(--md-sys-color-on-surface-variant); }

    .entry-actions { display: flex; gap: 6px; align-items: center; }
    .entry-chat, .entry-delete {
        border: 0;
        border-radius: 999px;
        padding: 8px 10px;
        min-width: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .entry-chat { background: var(--md-sys-color-primary-container); color: var(--md-sys-color-on-primary-container); }
    .entry-delete { background: #fde2e4; color: #a61c2a; }

    @media (max-width: 390px) {
        .dash-title { font-size: 1.42rem; }
        .kpi-label { font-size: .74rem; }
        .kpi-value { font-size: 1.34rem; }
        .list-item { grid-template-columns: 40px 1fr auto; }
    }
</style>
@endpush

@section('content')
<div class="stack">
    <section class="card">
        <h1 class="dash-title">Ciao, {{ auth()->user()->name }}!</h1>
        <div class="dash-sub">
            @if(auth()->user()->isSuperAdmin())
                Pannello Admin Modifica
            @elseif(auth()->user()->isElectrician())
                Pannello Elettricista
            @else
                Pannello Condominio
            @endif
        </div>
    </section>

    <section class="card">
        <div class="kpi-grid">
            <div class="kpi-card"><div class="kpi-label">Amministratori</div><div class="kpi-value">{{ $adminUsersCount }}</div></div>
            <div class="kpi-card"><div class="kpi-label">Condomini</div><div class="kpi-value">{{ $totalCondos }}</div></div>
            <div class="kpi-card"><div class="kpi-label">Interventi</div><div class="kpi-value">{{ $activeInterventions }}</div></div>
        </div>
    </section>

    <section>
        <div class="list-head"><h2 class="list-title">Condomini</h2></div>
        <div class="list-shell">
            @forelse($recentCondos as $condo)
                @php
                    $city = $condo->city ?: 'Citta non indicata';
                    $address = $condo->address ?: 'Via non indicata';
                    $userName = isset($condo->admin) ? $condo->admin->name : 'Utente non assegnato';
                    $monthMap = ['01' => 'GEN', '02' => 'FEB', '03' => 'MAR', '04' => 'APR', '05' => 'MAG', '06' => 'GIU', '07' => 'LUG', '08' => 'AGO', '09' => 'SET', '10' => 'OTT', '11' => 'NOV', '12' => 'DIC'];
                    $avatarDay = $condo->updated_at?->format('d') ?? '--';
                    $avatarMonth = $monthMap[$condo->updated_at?->format('m') ?? ''] ?? '---';
                @endphp

                <div class="list-item">
                    <div class="entry-avatar"><span class="entry-avatar-day">{{ $avatarDay }}</span><span class="entry-avatar-month">{{ $avatarMonth }}</span></div>
                    <div>
                        <div class="entry-main">{{ $city }}, {{ $address }}</div>
                        <div class="entry-sub">{{ $userName }}</div>
                    </div>
                    <div class="entry-actions">
                        <a href="{{ route('condos.show', $condo) }}" class="entry-chat" title="Apri chat"><span class="material-symbols-rounded">chat</span></a>
                        @if(auth()->user()->isFieldOperator())
                            <form method="post" action="{{ route('condos.destroy', $condo) }}" onsubmit="return confirm('Eliminare davvero questo condominio?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="entry-delete" title="Elimina">
                                    <span class="material-symbols-rounded">delete</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="list-item"><div></div><div class="muted">Nessun condominio aggiornato recentemente.</div><div></div></div>
            @endforelse
        </div>
    </section>
</div>
@endsection
