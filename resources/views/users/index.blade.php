@extends('layouts.app', ['pageTitle' => 'Gestione Utenti', 'backUrl' => route('dashboard')])

@php
    $targetRole = auth()->user()->isSuperAdmin() ? 'elettricista' : 'condominio';
@endphp

@push('styles')
<style>
    .section-title { font-size: 1rem; font-weight: 500; margin: 0; }
    .list-shell {
        background: var(--md-sys-color-surface-container);
        border-radius: 18px;
        border: 1px solid var(--md-sys-color-outline-variant);
        box-shadow: var(--md-shadow);
        overflow: hidden;
    }
    .list-item {
        display: grid;
        grid-template-columns: 40px 1fr auto;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-bottom: 1px solid var(--md-sys-color-outline-variant);
    }
    .list-item:last-child { border-bottom: 0; }
    .leading {
        width: 40px;
        height: 40px;
        border-radius: 20px;
        background: var(--md-sys-color-primary-container);
        color: var(--md-sys-color-on-primary-container);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }
    .headline { font-size: .96rem; font-weight: 500; }
    .supporting { font-size: .8rem; color: var(--md-sys-color-on-surface-variant); }
    .trailing { display: flex; gap: 6px; }
    .toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .toolbar-top { align-items: stretch; }
    .search-wrap {
        flex: 1;
        width: auto;
    }

    .modal-backdrop {
        position: fixed;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(0,0,0,.42);
        z-index: 90;
        padding: 12px;
    }
    .modal-card {
        width: 100%;
        max-width: 520px;
        max-height: 92vh;
        overflow: auto;
    }

    @media (max-width: 520px) {
        .toolbar-top .btn { white-space: nowrap; }
    }
</style>
@endpush

@section('content')
<div class="stack">
    <section class="stack">
        <div class="toolbar toolbar-top">
            <div class="search-wrap">
                <input id="users-search" class="input" type="search" placeholder="Cerca utenti...">
            </div>
            <button id="open-create-modal" class="btn btn-primary" type="button">Nuovo utente</button>
        </div>

        <div id="users-list" class="list-shell">
            @forelse($users as $managedUser)
                <div class="list-item user-row" data-name="{{ strtolower($managedUser->name) }}">
                    <div class="leading">{{ strtoupper(substr($managedUser->name, 0, 1)) }}</div>
                    <div>
                        <div class="headline">{{ $managedUser->name }}</div>
                        <div class="supporting">{{ $managedUser->email }}</div>
                    </div>
                    <div class="trailing">
                        <button
                            type="button"
                            class="icon-btn open-edit-modal"
                            title="Modifica"
                            data-id="{{ $managedUser->id }}"
                            data-name="{{ e($managedUser->name) }}"
                            data-email="{{ e($managedUser->email) }}"
                            data-studio_name="{{ e($managedUser->studio_name) }}"
                            data-phone="{{ e($managedUser->phone) }}"
                        >
                            <span class="material-symbols-rounded">edit</span>
                        </button>

                        <form method="post" action="{{ route('users.destroy', $managedUser) }}" onsubmit="return confirm('Eliminare davvero questo utente?');">
                            @csrf
                            @method('DELETE')
                            <button class="icon-btn" type="submit" title="Elimina">
                                <span class="material-symbols-rounded">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="list-item"><div></div><div class="supporting">Nessun utente disponibile</div><div></div></div>
            @endforelse
        </div>
    </section>
</div>

<div id="create-modal" class="modal-backdrop">
    <div class="card modal-card stack">
        <div class="row" style="justify-content:space-between; align-items:center;">
            <h3 class="section-title">Crea nuovo utente ({{ $targetRole }})</h3>
            <button id="close-create-modal" class="icon-btn" type="button" aria-label="Chiudi">
                <span class="material-symbols-rounded">close</span>
            </button>
        </div>

        <form id="create-user-form" method="post" action="{{ route('users.store') }}" class="stack">
            @csrf
            <input class="input" name="name" placeholder="Nome e cognome" required>
            <input class="input" type="email" name="email" placeholder="Email" required>
            <input class="input" type="password" name="password" placeholder="Password" required>
            <input class="input" name="studio_name" placeholder="Studio (opzionale)">
            <input class="input" name="phone" placeholder="Telefono (opzionale)">
            <button class="btn btn-primary" type="submit">Crea utente</button>
        </form>
    </div>
</div>

<div id="edit-modal" class="modal-backdrop">
    <div class="card modal-card stack">
        <div class="row" style="justify-content:space-between; align-items:center;">
            <h3 class="section-title">Modifica utente ({{ $targetRole }})</h3>
            <button id="close-edit-modal" class="icon-btn" type="button" aria-label="Chiudi">
                <span class="material-symbols-rounded">close</span>
            </button>
        </div>

        <form id="edit-user-form" method="post" class="stack">
            @csrf
            @method('PATCH')
            <input id="edit-name" class="input" name="name" required>
            <input id="edit-email" class="input" type="email" name="email" required>
            <input id="edit-password" class="input" type="password" name="password" placeholder="Nuova password (opzionale)">
            <input id="edit-studio_name" class="input" name="studio_name" placeholder="Studio">
            <input id="edit-phone" class="input" name="phone" placeholder="Telefono">
            <button class="btn btn-primary" type="submit">Salva modifiche</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const searchEl = document.getElementById('users-search');
    const rows = Array.from(document.querySelectorAll('.user-row'));

    searchEl?.addEventListener('input', () => {
        const term = searchEl.value.trim().toLowerCase();
        rows.forEach((row) => {
            const name = row.dataset.name || '';
            row.style.display = name.includes(term) ? 'grid' : 'none';
        });
    });

    const createModal = document.getElementById('create-modal');
    const openCreateBtn = document.getElementById('open-create-modal');
    const closeCreateBtn = document.getElementById('close-create-modal');

    const openCreateModal = () => { createModal.style.display = 'flex'; };
    const closeCreateModal = () => { createModal.style.display = 'none'; };

    openCreateBtn?.addEventListener('click', openCreateModal);
    closeCreateBtn?.addEventListener('click', closeCreateModal);
    createModal?.addEventListener('click', (e) => {
        if (e.target === createModal) closeCreateModal();
    });

    const editModal = document.getElementById('edit-modal');
    const closeEditBtn = document.getElementById('close-edit-modal');
    const editForm = document.getElementById('edit-user-form');

    const editName = document.getElementById('edit-name');
    const editEmail = document.getElementById('edit-email');
    const editStudioName = document.getElementById('edit-studio_name');
    const editPhone = document.getElementById('edit-phone');
    const editPassword = document.getElementById('edit-password');

    const closeEditModal = () => {
        editModal.style.display = 'none';
        editPassword.value = '';
    };

    document.addEventListener('click', (event) => {
        const btn = event.target.closest('.open-edit-modal');
        if (!btn) return;

        const userId = btn.dataset.id;
        if (!userId) return;

        editForm.action = `/users/${userId}`;
        editName.value = btn.dataset.name || '';
        editEmail.value = btn.dataset.email || '';
        editStudioName.value = btn.dataset.studio_name || '';
        editPhone.value = btn.dataset.phone || '';
        editPassword.value = '';

        editModal.style.display = 'flex';
    });

    closeEditBtn?.addEventListener('click', closeEditModal);
    editModal?.addEventListener('click', (e) => {
        if (e.target === editModal) closeEditModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (createModal.style.display === 'flex') closeCreateModal();
            if (editModal.style.display === 'flex') closeEditModal();
        }
    });
})();
</script>
@endpush
