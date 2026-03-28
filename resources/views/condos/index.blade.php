@extends('layouts.app', ['pageTitle' => auth()->user()->isFieldOperator() ? 'Clienti' : 'I miei Condomini', 'backUrl' => route('dashboard')])

@push('styles')
<style>
    .toolbar { display: flex; align-items: center; gap: 10px; }
    .select-wrap { flex: 1; }

    .list-head { padding: 0 2px; margin-bottom: 8px; }
    .list-title { font-size: 1.05rem; font-weight: 700; margin: 0; text-align: center; text-transform: uppercase; letter-spacing: .04em; }

    .list-shell { background: var(--md-sys-color-surface-container); border-radius: 18px; border: 1px solid var(--md-sys-color-outline-variant); box-shadow: var(--md-shadow); overflow: hidden; }
    .list-item { display: grid; grid-template-columns: 40px 1fr auto; align-items: center; gap: 12px; padding: 12px 14px; border-bottom: 1px solid var(--md-sys-color-outline-variant); }
    .list-item:last-child { border-bottom: 0; }

    .entry-avatar { width: 40px; height: 40px; border-radius: 20px; background: var(--md-sys-color-primary-container); color: var(--md-sys-color-on-primary-container); border: 0; display: inline-flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; font-weight: 700; line-height: 1; }
    .entry-avatar-day { font-size: .82rem; }
    .entry-avatar-month { margin-top: 1px; font-size: .5rem; letter-spacing: .06em; text-transform: uppercase; }
    .entry-main { font-size: .96rem; font-weight: 500; line-height: 1.25; color: var(--md-sys-color-on-surface); }
    .entry-sub { margin-top: 2px; font-size: .8rem; line-height: 1.24; color: var(--md-sys-color-on-surface-variant); }

    .entry-actions { display: flex; gap: 6px; align-items: center; }
    .entry-chat, .entry-delete { border: 0; border-radius: 999px; padding: 8px 10px; min-width: 42px; display: inline-flex; align-items: center; justify-content: center; }
    .entry-chat { background: var(--md-sys-color-primary-container); color: var(--md-sys-color-on-primary-container); }
    .entry-delete { background: #fde2e4; color: #a61c2a; }

    .modal-backdrop { position: fixed; inset: 0; display: none; align-items: center; justify-content: center; background: rgba(0,0,0,.42); z-index: 90; padding: 12px; }
    .modal-card { width: 100%; max-width: 520px; max-height: 92vh; overflow: auto; }

    @media (max-width: 390px) {
        .list-item { grid-template-columns: 40px 1fr auto; }
        .toolbar .btn { white-space: nowrap; }
    }
</style>
@endpush

@section('content')
<div class="stack">
    <div class="toolbar">
        @if(auth()->user()->isFieldOperator())
            <form method="get" action="{{ route('condos.index') }}" class="select-wrap">
                <select name="admin_id" class="select" onchange="this.form.submit()">
                    @forelse($condoAdminUsers as $adminUser)
                        <option value="{{ $adminUser->id }}" @selected((int)$selectedAdminId === (int)$adminUser->id)>{{ $adminUser->name }}</option>
                    @empty
                        <option value="">Nessun utente condominio</option>
                    @endforelse
                </select>
            </form>
        @endif

        @if(auth()->user()->isCondominiumUser())
            <button id="open-create-modal" class="btn btn-primary" type="button">Nuovo condominio</button>
        @endif
    </div>

    <section>
        <div class="list-head"><h2 class="list-title">Condomini</h2></div>

        <div class="list-shell">
            @forelse($condos as $condo)
                @php
                    $adminName = $condo->admin?->name ?? 'Utente non assegnato';
                    $city = $condo->city ?: 'Citta non indicata';
                    $address = $condo->address ?: 'Via non indicata';
                    $monthMap = ['01' => 'GEN', '02' => 'FEB', '03' => 'MAR', '04' => 'APR', '05' => 'MAG', '06' => 'GIU', '07' => 'LUG', '08' => 'AGO', '09' => 'SET', '10' => 'OTT', '11' => 'NOV', '12' => 'DIC'];
                    $avatarDay = $condo->updated_at?->format('d') ?? '--';
                    $avatarMonth = $monthMap[$condo->updated_at?->format('m') ?? ''] ?? '---';
                @endphp

                <div class="list-item">
                    <div class="entry-avatar"><span class="entry-avatar-day">{{ $avatarDay }}</span><span class="entry-avatar-month">{{ $avatarMonth }}</span></div>
                    <div>
                        <div class="entry-main">{{ $city }}, {{ $address }}</div>
                        <div class="entry-sub">{{ $adminName }}</div>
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
                <div class="list-item"><div></div><div class="muted">Nessun condominio trovato.</div><div></div></div>
            @endforelse
        </div>
    </section>
</div>

@if(auth()->user()->isCondominiumUser())
<div id="create-modal" class="modal-backdrop">
    <div class="card modal-card stack">
        <div class="row" style="justify-content:space-between; align-items:center;">
            <h3 style="margin:0; font-size:1rem; font-weight:700;">Nuovo condominio</h3>
            <button id="close-create-modal" class="icon-btn" type="button" aria-label="Chiudi">
                <span class="material-symbols-rounded">close</span>
            </button>
        </div>

        <form method="post" action="{{ route('condos.store') }}" class="stack">
            @csrf
            <input class="input" name="name" placeholder="Nome" required>
            <input class="input" name="city" placeholder="Citta" required>
            <input class="input" name="address" placeholder="Indirizzo" required>
            <input class="input" name="contact_person" placeholder="Referente (opzionale)">
            <input class="input" name="contact_phone" placeholder="Telefono (opzionale)">
            <button class="btn btn-primary" type="submit">Salva</button>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
(() => {
    const createModal = document.getElementById('create-modal');
    const openCreateBtn = document.getElementById('open-create-modal');
    const closeCreateBtn = document.getElementById('close-create-modal');

    const openCreateModal = () => {
        if (createModal) createModal.style.display = 'flex';
    };
    const closeCreateModal = () => {
        if (createModal) createModal.style.display = 'none';
    };

    openCreateBtn?.addEventListener('click', openCreateModal);
    closeCreateBtn?.addEventListener('click', closeCreateModal);

    createModal?.addEventListener('click', (e) => {
        if (e.target === createModal) closeCreateModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeCreateModal();
    });
})();
</script>
@endpush
