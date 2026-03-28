@extends('layouts.app', ['pageTitle' => 'Interventi', 'backUrl' => route('dashboard')])

@push('styles')
<style>
    .filters {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
    }
    .filter-btn {
        text-align: center;
        padding: 9px 8px;
        border-radius: 999px;
        font-size: .95rem;
        font-weight: 600;
    }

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
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        line-height: 1;
    }
    .leading-day { font-size: .86rem; }
    .leading-month {
        margin-top: 1px;
        font-size: .52rem;
        letter-spacing: .06em;
    }

    .headline { font-size: .96rem; font-weight: 600; line-height: 1.2; }
    .supporting {
        margin-top: 4px;
        font-size: .8rem;
        color: var(--md-sys-color-on-surface-variant);
        line-height: 1.25;
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .state {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 2px 8px;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .03em;
    }
    .state-in_attesa { background: #fff3cd; color: #8a5b00; }
    .state-accettata { background: #dff6e7; color: #1b7c46; }
    .state-annullata { background: #fde2e4; color: #a61c2a; }

    .detail-btn {
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 19px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--md-sys-color-primary-container);
        color: var(--md-sys-color-on-primary-container);
        cursor: pointer;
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
    .modal-row {
        font-size: .9rem;
        color: var(--md-sys-color-on-surface-variant);
    }

    @media (max-width: 430px) {
        .filter-btn { font-size: .9rem; padding: 8px 6px; }
    }
</style>
@endpush

@section('content')
<div class="stack">
    <div class="filters">
        <a class="filter-btn btn {{ $filter === 'all' ? 'btn-primary' : 'btn-muted' }}" href="{{ route('interventions.index', ['filter' => 'all']) }}">Tutti</a>
        <a class="filter-btn btn {{ $filter === 'active' ? 'btn-primary' : 'btn-muted' }}" href="{{ route('interventions.index', ['filter' => 'active']) }}">In attesa</a>
        <a class="filter-btn btn {{ $filter === 'accepted' ? 'btn-primary' : 'btn-muted' }}" href="{{ route('interventions.index', ['filter' => 'accepted']) }}">Accettati</a>
        <a class="filter-btn btn {{ $filter === 'cancelled' ? 'btn-primary' : 'btn-muted' }}" href="{{ route('interventions.index', ['filter' => 'cancelled']) }}">Annullati</a>
    </div>

    <div class="list-shell">
        @forelse($interventions as $item)
            @php
                $statusRaw = (string) $item->status;
                $statusNorm = match ($statusRaw) {
                    'pending' => 'in_attesa',
                    'accepted' => 'accettata',
                    'rejected', 'cancelled' => 'annullata',
                    default => $statusRaw,
                };
                $statusLabel = match ($statusNorm) {
                    'in_attesa' => 'IN ATTESA',
                    'accettata' => 'ACCETTATA',
                    'annullata' => 'ANNULLATA',
                    default => strtoupper($statusNorm),
                };

                $urgencyRaw = (string) ($item->urgency ?? 'normal');
                $urgencyLabel = match ($urgencyRaw) {
                    'low' => 'Bassa',
                    'high' => 'Alta',
                    'emergency' => 'Emergenza',
                    default => 'Normale',
                };

                $monthMap = ['01' => 'GEN', '02' => 'FEB', '03' => 'MAR', '04' => 'APR', '05' => 'MAG', '06' => 'GIU', '07' => 'LUG', '08' => 'AGO', '09' => 'SET', '10' => 'OTT', '11' => 'NOV', '12' => 'DIC'];
                $day = $item->created_at?->format('d') ?? '--';
                $month = $monthMap[$item->created_at?->format('m') ?? ''] ?? '---';

                $condoName = $item->condominium?->name ?? 'Condominio';
                $createdAtLabel = $item->created_at?->format('d/m/Y H:i') ?? '--';
                $description = trim((string) ($item->description ?? ''));
            @endphp

            <article class="list-item">
                <div class="leading">
                    <span class="leading-day">{{ $day }}</span>
                    <span class="leading-month">{{ $month }}</span>
                </div>

                <div>
                    <div class="headline">{{ $condoName }} - {{ $item->title }}</div>
                    <div class="supporting">
                        <span class="state state-{{ $statusNorm }}">{{ $statusLabel }}</span>
                        <span>Urgenza {{ $urgencyLabel }}</span>
                    </div>
                </div>

                <button
                    type="button"
                    class="detail-btn open-detail-modal"
                    title="Dettagli"
                    aria-label="Apri dettagli"
                    data-id="{{ $item->id }}"
                    data-title="{{ e($item->title) }}"
                    data-condo="{{ e($condoName) }}"
                    data-status="{{ e($statusLabel) }}"
                    data-status_value="{{ e($statusNorm) }}"
                    data-urgency="{{ e($urgencyLabel) }}"
                    data-created="{{ e($createdAtLabel) }}"
                    data-description="{{ e($description) }}"
                >
                    <span class="material-symbols-rounded">open_in_new</span>
                </button>
            </article>
        @empty
            <div class="list-item"><div></div><div class="muted">Nessun intervento trovato.</div><div></div></div>
        @endforelse
    </div>
</div>

<div id="detail-modal" class="modal-backdrop">
    <div class="card modal-card stack">
        <div class="row" style="justify-content:space-between; align-items:center;">
            <h3 id="modal-title" style="margin:0; font-size:1rem; font-weight:700;">Dettagli lavoro</h3>
            <button id="close-detail-modal" class="icon-btn" type="button" aria-label="Chiudi">
                <span class="material-symbols-rounded">close</span>
            </button>
        </div>

        <div class="modal-row" id="modal-condo"></div>
        <div class="modal-row"><strong>Stato:</strong> <span id="modal-status"></span></div>
        <div class="modal-row"><strong>Urgenza:</strong> <span id="modal-urgency"></span></div>
        <div class="modal-row"><strong>Data:</strong> <span id="modal-created"></span></div>
        <div class="modal-row"><strong>Descrizione:</strong> <span id="modal-description"></span></div>

        @if(auth()->user()->isFieldOperator())
            <form id="modal-status-form" method="post" class="stack">
                @csrf
                @method('PATCH')
                <select class="select" name="status" id="modal-status-select">
                    <option value="in_attesa">IN ATTESA</option>
                    <option value="accettata">ACCETTATA</option>
                    <option value="annullata">ANNULLATA</option>
                </select>
                <button class="btn btn-soft" type="submit">Aggiorna stato</button>
            </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const modal = document.getElementById('detail-modal');
    const closeBtn = document.getElementById('close-detail-modal');

    const modalTitle = document.getElementById('modal-title');
    const modalCondo = document.getElementById('modal-condo');
    const modalStatus = document.getElementById('modal-status');
    const modalUrgency = document.getElementById('modal-urgency');
    const modalCreated = document.getElementById('modal-created');
    const modalDescription = document.getElementById('modal-description');

    const modalStatusForm = document.getElementById('modal-status-form');
    const modalStatusSelect = document.getElementById('modal-status-select');

    const openModal = () => { modal.style.display = 'flex'; };
    const closeModal = () => { modal.style.display = 'none'; };

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.open-detail-modal');
        if (!btn) return;

        modalTitle.textContent = btn.dataset.title || 'Dettagli lavoro';
        modalCondo.textContent = btn.dataset.condo || '';
        modalStatus.textContent = btn.dataset.status || '-';
        modalUrgency.textContent = btn.dataset.urgency || '-';
        modalCreated.textContent = btn.dataset.created || '-';
        modalDescription.textContent = (btn.dataset.description || '').trim() || 'Nessuna descrizione';

        if (modalStatusForm && modalStatusSelect) {
            modalStatusForm.action = `/interventions/${btn.dataset.id}/status`;
            modalStatusSelect.value = btn.dataset.status_value || 'in_attesa';
        }

        openModal();
    });

    closeBtn?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeModal();
    });
})();
</script>
@endpush

