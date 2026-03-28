@extends('layouts.app', ['pageTitle' => $condo->name, 'backUrl' => route('condos.index'), 'hideBottomNav' => true])

@push('styles')
<style>
    .chat-page {
        margin: 0 -10px;
    }
    .chat-header {
        position: fixed;
        top: 64px;
        left: 50%;
        transform: translateX(-50%);
        width: min(640px, 100%);
        z-index: 65;
        background: var(--md-sys-color-surface-container);
        border-bottom: 1px solid var(--md-sys-color-outline-variant);
        box-shadow: var(--md-shadow);
        border-radius: 0;
        padding: 6px 12px;
        margin: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .chat-title {
        margin: 0;
        font-size: .94rem;
        font-weight: 700;
        line-height: 1.2;
        text-align: center;
        width: 100%;
    }
    .chat-subtitle {
        margin-top: 0;
        color: var(--md-sys-color-on-surface-variant);
        font-size: .8rem;
        line-height: 1.2;
        text-align: center;
        width: 100%;
    }

    .thread-shell {
        max-width: 640px;
        margin: 0 auto;
        padding: 0 8px;
    }
    .thread {
        padding-top: 54px;
        padding-bottom: 110px;
    }
    .load-older-wrap {
        display: flex;
        justify-content: center;
        padding: 6px 0 8px;
    }
    .load-older {
        font-size: .82rem;
        padding: 8px 14px;
    }

    .message-row {
        display: flex;
        margin-bottom: 8px;
    }
    .message-row.outgoing {
        justify-content: flex-end;
    }

    .bubble {
        width: fit-content;
        max-width: min(88%, 520px);
        border-radius: 16px;
        border: 1px solid var(--md-sys-color-outline-variant);
        box-shadow: var(--md-shadow);
        padding: 8px 10px;
        background: #ffffff;
    }
    .message-row.outgoing .bubble {
        background: #dff1ff;
        border-color: #b8d9f4;
    }

    .bubble-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 5px;
        font-size: .72rem;
        color: var(--md-sys-color-on-surface-variant);
    }
    .bubble-author {
        font-weight: 700;
        color: #1d4368;
    }
    .bubble-text {
        white-space: pre-wrap;
        word-break: break-word;
        font-size: .94rem;
        line-height: 1.35;
        color: var(--md-sys-color-on-surface);
    }
    .bubble-files {
        margin-top: 8px;
        display: grid;
        gap: 6px;
    }
    .bubble-img {
        width: 100%;
        max-height: 280px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid rgba(0,0,0,.08);
        display: block;
    }

    .proposal-box,
    .request-box {
        margin-top: 8px;
        background: rgba(255,255,255,.66);
        border: 1px solid var(--md-sys-color-outline-variant);
        border-radius: 12px;
        padding: 8px;
        font-size: .84rem;
    }
    .proposal-title,
    .request-title {
        font-weight: 700;
        margin-bottom: 3px;
    }
    .proposal-meta,
    .request-meta {
        color: var(--md-sys-color-on-surface-variant);
        line-height: 1.25;
    }
    .proposal-actions {
        display: flex;
        gap: 8px;
        margin-top: 8px;
    }
    .btn-accept {
        background: #26a65b;
        color: #fff;
        padding: 8px 14px;
    }
    .btn-cancel {
        background: #ea4f5b;
        color: #fff;
        padding: 8px 14px;
    }
    .status-pill {
        display: inline-flex;
        border-radius: 999px;
        padding: 2px 8px;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .04em;
    }
    .status-in_attesa { background: #fff3cd; color: #8a5b00; }
    .status-accettata { background: #dff6e7; color: #1b7c46; }
    .status-annullata { background: #fde2e4; color: #a61c2a; }

    .chat-composer-wrap {
        position: fixed;
        left: 50%;
        transform: translateX(-50%);
        width: min(640px, 100%);
        bottom: 0;
        z-index: 65;
        pointer-events: none;
    }
    .chat-composer {
        pointer-events: auto;
        width: 100%;
        margin: 0;
        padding: 0;
    }
    .composer-shell {
        background: var(--md-sys-color-surface-container);
        border-top: 1px solid var(--md-sys-color-outline-variant);
        border-left: 0;
        border-right: 0;
        border-bottom: 0;
        box-shadow: none;
        border-radius: 0;
        padding: 6px 8px calc(6px + env(safe-area-inset-bottom));
        display: grid;
        gap: 6px;
        margin: 0;
    }
    .preview-strip {
        display: none;
        grid-template-columns: repeat(auto-fill, minmax(62px, 1fr));
        gap: 6px;
    }
    .preview-thumb {
        width: 100%;
        height: 62px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid var(--md-sys-color-outline-variant);
    }
    .composer-row {
        display: grid;
        grid-template-columns: 36px 1fr 42px;
        align-items: center;
        gap: 6px;
    }
    .composer-input {
        width: 100%;
        border: 1px solid var(--md-sys-color-outline-variant);
        background: #fff;
        border-radius: 12px;
        padding: 9px 12px;
        font: inherit;
        color: var(--md-sys-color-on-surface);
    }
    .composer-icon {
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--md-sys-color-primary-container);
        color: var(--md-sys-color-on-primary-container);
        cursor: pointer;
    }
    .composer-send {
        width: 42px;
        height: 36px;
        border: 0;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--md-sys-color-primary);
        color: var(--md-sys-color-on-primary);
        cursor: pointer;
    }
    .composer-send[disabled] {
        opacity: .5;
        cursor: not-allowed;
    }

    .fab {
        position: fixed;
        right: 16px;
        bottom: 76px;
        z-index: 70;
        width: 56px;
        height: 56px;
        border-radius: 28px;
        border: 0;
        box-shadow: var(--md-shadow);
        background: var(--md-sys-color-primary);
        color: var(--md-sys-color-on-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    @media (max-width: 420px) {
        .chat-page { margin: 0 -10px; }
        .thread { padding-bottom: 132px; }
        .bubble { max-width: 92%; }
    }
</style>
@endpush

@section('content')
<div class="stack chat-page">
    <section class="chat-header">
        <h2 class="chat-title">{{ $condo->name }}</h2>
        <div class="chat-subtitle">{{ $condo->city }}, {{ $condo->address }}</div>
    </section>

    <div class="thread-shell">
        <section id="chat-thread" class="thread" aria-live="polite">
            @if($hasOlderMessages)
                <div class="load-older-wrap">
                    <a class="btn btn-muted load-older" href="{{ route('condos.show', ['condo' => $condo->id, 'limit' => $nextLimit]) }}">Carica 50 messaggi piu vecchi</a>
                </div>
            @endif

            @forelse($messages as $msg)
                @php
                    $mine = (int) $msg->sender_id === (int) auth()->id();
                    $status = is_array($msg->payload) ? (string) ($msg->payload['status'] ?? '') : '';
                    $statusNorm = match ($status) {
                        'pending' => 'in_attesa',
                        'accepted' => 'accettata',
                        'rejected', 'cancelled' => 'annullata',
                        default => $status,
                    };
                    $statusLabel = match ($statusNorm) {
                        'in_attesa' => 'IN ATTESA',
                        'accettata' => 'ACCETTATA',
                        'annullata' => 'ANNULLATA',
                        default => strtoupper($statusNorm),
                    };
                @endphp
                <div class="message-row {{ $mine ? 'outgoing' : 'incoming' }}">
                    <article class="bubble">
                        <div class="bubble-meta">
                            <span class="bubble-author">{{ $msg->sender?->name ?? 'Utente' }}</span>
                            <span>{{ $msg->created_at?->format('d/m/Y H:i') }}</span>
                        </div>

                        @if($msg->text && !in_array($msg->type, ['quote_request', 'work_proposal'], true))
                            <div class="bubble-text">{{ $msg->text }}</div>
                        @endif

                        @if($msg->type === 'quote_request' && is_array($msg->payload))
                            @php
                                $requestStatus = (string) ($msg->payload['status'] ?? 'in_attesa');
                                $requestStatusLabel = match ($requestStatus) {
                                    'in_attesa' => 'IN ATTESA',
                                    'accettata' => 'ACCETTATA',
                                    'annullata' => 'ANNULLATA',
                                    default => strtoupper($requestStatus),
                                };
                                $urgencyRaw = (string) ($msg->payload['urgency'] ?? 'normal');
                                $urgencyLabel = match ($urgencyRaw) {
                                    'low' => 'BASSA',
                                    'high' => 'ALTA',
                                    'emergency' => 'EMERGENZA',
                                    default => 'NORMALE',
                                };
                            @endphp
                            <div class="request-box">
                                <div class="request-title">{{ $msg->payload['title'] ?? 'Richiesta lavoro' }}</div>
                                @if(!empty($msg->payload['description']))
                                    <div class="bubble-text" style="font-size:.86rem; margin:4px 0 6px;">{{ $msg->payload['description'] }}</div>
                                @endif
                                <div class="request-meta">
                                    Urgenza {{ $urgencyLabel }} | <span class="status-pill status-{{ $requestStatus }}">{{ $requestStatusLabel }}</span>
                                </div>
                            </div>
                        @endif

                        @if($msg->type === 'work_proposal' && is_array($msg->payload))
                            <div class="proposal-box">
                                <div class="proposal-title">{{ $msg->payload['title'] ?? 'Proposta' }}</div>
                                @if(!empty($msg->payload['description']))
                                    <div class="bubble-text" style="font-size:.86rem; margin:4px 0 6px;">{{ $msg->payload['description'] }}</div>
                                @endif
                                <div class="proposal-meta">
                                    EUR {{ number_format((float) ($msg->payload['amount'] ?? 0), 2, ',', '.') }} | {{ $msg->payload['estimated_time'] ?? '-' }}
                                    @if($statusLabel)
                                        | <span class="status-pill status-{{ $statusNorm }}">{{ $statusLabel }}</span>
                                    @endif
                                </div>

                                @if(auth()->user()->isCondominiumUser() && $statusNorm === 'in_attesa')
                                    <div class="proposal-actions">
                                        <form method="post" action="{{ route('proposals.accept', $msg) }}">
                                            @csrf
                                            <button class="btn btn-accept" type="submit">Accetta</button>
                                        </form>
                                        <form method="post" action="{{ route('proposals.reject', $msg) }}">
                                            @csrf
                                            <button class="btn btn-cancel" type="submit">Annulla</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($msg->attachments->count() > 0)
                            <div class="bubble-files">
                                @foreach($msg->attachments as $att)
                                    @php $url = asset('storage/' . $att->path); @endphp
                                    @if(str_starts_with($att->mimetype, 'image/'))
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                                            <img src="{{ $url }}" alt="{{ $att->original_name }}" class="bubble-img">
                                        </a>
                                    @else
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="muted">{{ $att->original_name }}</a>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </article>
                </div>
            @empty
                <div class="card">
                    <div class="muted">Nessun messaggio. Inizia la chat dal box in basso.</div>
                </div>
            @endforelse
        </section>
    </div>
</div>

<button id="open-work-modal" class="fab" type="button" aria-label="Aggiungi lavoro" title="Aggiungi lavoro">
    <span class="material-symbols-rounded">add</span>
</button>

<div id="work-modal" class="modal-backdrop">
    <div class="card modal-card stack">
        <div class="row" style="justify-content:space-between; align-items:center;">
            <h3 style="margin:0; font-size:1rem; font-weight:700;">
                @if(auth()->user()->isFieldOperator())
                    Nuova proposta lavoro
                @else
                    Nuova richiesta lavoro
                @endif
            </h3>
            <button id="close-work-modal" class="icon-btn" type="button" aria-label="Chiudi">
                <span class="material-symbols-rounded">close</span>
            </button>
        </div>

        @if(auth()->user()->isFieldOperator())
            <form method="post" action="{{ route('proposals.store') }}" class="stack">
                @csrf
                <input type="hidden" name="condo_id" value="{{ $condo->id }}">
                <select class="select" name="intervention_id">
                    <option value="">Nessun intervento collegato</option>
                    @foreach($openInterventions as $it)
                        <option value="{{ $it->id }}">#{{ $it->id }} - {{ $it->title }}</option>
                    @endforeach
                </select>
                <input class="input" name="title" placeholder="Titolo proposta" required>
                <textarea class="textarea" name="description" placeholder="Descrizione"></textarea>
                <input class="input" name="amount" type="number" min="0" step="0.01" placeholder="Importo" required>
                <input class="input" name="estimated_time" placeholder="Tempi stimati" required>
                <button class="btn btn-primary" type="submit">Invia proposta</button>
            </form>
        @else
            <form method="post" action="{{ route('interventions.store') }}" class="stack">
                @csrf
                <input type="hidden" name="condo_id" value="{{ $condo->id }}">
                <input class="input" name="title" placeholder="Titolo richiesta" required>
                <textarea class="textarea" name="description" placeholder="Descrizione"></textarea>
                <select class="select" name="urgency">
                    <option value="low">Bassa</option>
                    <option value="normal" selected>Normale</option>
                    <option value="high">Alta</option>
                    <option value="emergency">Emergenza</option>
                </select>
                <button class="btn btn-primary" type="submit">Invia richiesta</button>
            </form>
        @endif
    </div>
</div>

<div class="chat-composer-wrap">
    <div class="chat-composer">
        <form id="composer-form" class="composer-shell" method="post" action="{{ route('messages.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="condo_id" value="{{ $condo->id }}">
            <input id="files-input" type="file" name="files[]" accept="image/*" multiple hidden>

            <div id="preview-strip" class="preview-strip"></div>

            <div class="composer-row">
                <button id="attach-btn" class="composer-icon" type="button" title="Allega immagini" aria-label="Allega immagini">
                    <span class="material-symbols-rounded">attach_file</span>
                </button>
                <input id="text-input" class="composer-input" name="text" type="text" placeholder="Scrivi un messaggio..." autocomplete="off">
                <button id="send-btn" class="composer-send" type="submit" disabled title="Invia" aria-label="Invia messaggio">
                    <span class="material-symbols-rounded">send</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const thread = document.getElementById('chat-thread');
    const form = document.getElementById('composer-form');
    const textInput = document.getElementById('text-input');
    const filesInput = document.getElementById('files-input');
    const attachBtn = document.getElementById('attach-btn');
    const sendBtn = document.getElementById('send-btn');
    const previewStrip = document.getElementById('preview-strip');

    const workModal = document.getElementById('work-modal');
    const openWorkBtn = document.getElementById('open-work-modal');
    const closeWorkBtn = document.getElementById('close-work-modal');

    const updateSendState = () => {
        const hasText = Boolean(textInput.value.trim());
        const hasFiles = filesInput.files && filesInput.files.length > 0;
        sendBtn.disabled = !(hasText || hasFiles);
    };

    const renderPreviews = () => {
        previewStrip.innerHTML = '';
        const files = Array.from(filesInput.files || []);
        if (!files.length) {
            previewStrip.style.display = 'none';
            return;
        }

        files.forEach((file) => {
            if (!file.type.startsWith('image/')) return;
            const img = document.createElement('img');
            img.className = 'preview-thumb';
            img.alt = file.name;
            img.src = URL.createObjectURL(file);
            img.addEventListener('load', () => URL.revokeObjectURL(img.src));
            previewStrip.appendChild(img);
        });

        previewStrip.style.display = previewStrip.children.length ? 'grid' : 'none';
    };

    attachBtn?.addEventListener('click', () => filesInput.click());
    textInput?.addEventListener('input', updateSendState);
    filesInput?.addEventListener('change', () => {
        renderPreviews();
        updateSendState();
    });

    form?.addEventListener('submit', (e) => {
        const hasText = Boolean(textInput.value.trim());
        const hasFiles = filesInput.files && filesInput.files.length > 0;
        if (!hasText && !hasFiles) {
            e.preventDefault();
        }
    });

    openWorkBtn?.addEventListener('click', () => { workModal.style.display = 'flex'; });
    closeWorkBtn?.addEventListener('click', () => { workModal.style.display = 'none'; });
    workModal?.addEventListener('click', (e) => {
        if (e.target === workModal) workModal.style.display = 'none';
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && workModal.style.display === 'flex') {
            workModal.style.display = 'none';
        }
    });

    const scrollToBottom = () => {
        if (!thread) return;
        window.scrollTo({ top: document.body.scrollHeight, behavior: 'auto' });
    };

    updateSendState();
    scrollToBottom();
})();
</script>
@endpush












