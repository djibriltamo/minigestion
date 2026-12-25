<div id="assistant" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 flex flex-col items-end gap-3 print:hidden">

    {{-- Panneau de discussion --}}
    <div id="assistant-panel"
         class="hidden w-[calc(100vw-2rem)] max-w-sm overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-center justify-between bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-3 text-white">
            <div>
                <p class="text-sm font-semibold">Assistant MiniGestion</p>
                <p class="text-xs text-white/80">Posez-moi vos questions</p>
            </div>
            <button type="button" id="assistant-close" aria-label="Fermer" class="rounded-lg p-1 text-lg leading-none hover:bg-white/20">✕</button>
        </div>

        <div id="assistant-messages" class="h-[MIN(20REM,45VH)] space-y-3 overflow-y-auto px-4 py-4 text-sm"></div>

        <form id="assistant-form" class="flex gap-2 border-t border-slate-200 p-3">
            <input id="assistant-input" type="text" maxlength="1000" autocomplete="off"
                   placeholder="Écrivez votre question…" class="input">
            <button type="submit" id="assistant-send" class="btn-primary disabled:opacity-50">Envoyer</button>
        </form>
    </div>

    {{-- Bouton flottant --}}
    <button type="button" id="assistant-toggle" aria-label="Ouvrir l'assistant" title="Besoin d'aide ?"
            class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-lg ring-4 ring-indigo-500/20 transition hover:scale-105">
        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2l1.8 5.2L19 9l-5.2 1.8L12 16l-1.8-5.2L5 9l5.2-1.8L12 2zM19 14l.9 2.6L22.5 17.5l-2.6.9L19 21l-.9-2.6-2.6-.9 2.6-.9L19 14z"/>
        </svg>
    </button>
</div>

<script>
(() => {
    const toggle = document.getElementById('assistant-toggle');
    const panel = document.getElementById('assistant-panel');
    const closeBtn = document.getElementById('assistant-close');
    const form = document.getElementById('assistant-form');
    const input = document.getElementById('assistant-input');
    const send = document.getElementById('assistant-send');
    const box = document.getElementById('assistant-messages');
    const history = [];   // conversation envoyée au serveur
    let started = false;

    const add = (role, text) => {
        const row = document.createElement('div');
        row.className = role === 'user' ? 'flex justify-end' : 'flex justify-start';

        const bubble = document.createElement('div');
        bubble.className = 'max-w-[85%] whitespace-pre-wrap rounded-2xl px-3 py-2 '
            + (role === 'user' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-800');
        bubble.textContent = text;   // textContent : aucun HTML n'est interprété

        row.appendChild(bubble);
        box.appendChild(row);
        box.scrollTop = box.scrollHeight;

        return bubble;
    };

    // Les 11 derniers messages, en commençant obligatoirement par un message de l'utilisateur
    const recent = () => {
        const msgs = history.slice(-11);
        while (msgs.length && msgs[0].role !== 'user') msgs.shift();
        return msgs;
    };

    const open = () => {
        panel.classList.remove('hidden');
        if (!started) {
            add('assistant', "Bonjour ! Je suis l'assistant de MiniGestion. Comment puis-je vous aider ?");
            started = true;
        }
        input.focus();
    };

    const close = () => panel.classList.add('hidden');

    toggle.addEventListener('click', () => panel.classList.contains('hidden') ? open() : close());
    closeBtn.addEventListener('click', close);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const text = input.value.trim();
        if (!text) return;

        add('user', text);
        history.push({ role: 'user', content: text });
        input.value = '';
        send.disabled = true;

        const waiting = add('assistant', '…');

        try {
            const res = await fetch(@json(route('assistant.ask')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ messages: recent() }),
            });

            if (!res.ok) throw new Error(String(res.status));

            const data = await res.json();
            waiting.textContent = data.reply;
            history.push({ role: 'assistant', content: data.reply });
        } catch (err) {
            history.pop();   // on retire la question restée sans réponse
            waiting.textContent = err.message === '429'
                ? 'Trop de messages d\'affilée, patientez une minute.'
                : 'Connexion impossible. Réessayez.';
        } finally {
            send.disabled = false;
            box.scrollTop = box.scrollHeight;
            input.focus();
        }
    });
})();
</script>
