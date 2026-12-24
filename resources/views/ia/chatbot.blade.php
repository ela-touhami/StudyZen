@extends('layouts.app')
@section('title', 'AI Assistant')

@section('styles')
<style>
    .chat-container {
        height: 500px;
        overflow-y: auto;
        padding: 20px;
        background: #f8fafc;
        border-radius: 15px;
    }

    .message-user {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 15px;
    }

    .message-ai {
        display: flex;
        justify-content: flex-start;
        margin-bottom: 15px;
    }

    .bubble-user {
        background: linear-gradient(135deg, #2563EB, #27AE60);
        color: white;
        padding: 12px 18px;
        border-radius: 18px 18px 4px 18px;
        max-width: 70%;
        font-size: 14px;
        line-height: 1.5;
    }

    .bubble-ai {
        background: white;
        color: #1a1a1a;
        padding: 12px 18px;
        border-radius: 18px 18px 18px 4px;
        max-width: 70%;
        font-size: 14px;
        line-height: 1.5;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }

    .ai-avatar {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #2563EB, #27AE60);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
        margin-right: 10px;
        flex-shrink: 0;
    }

    .typing-indicator {
        display: none;
        align-items: center;
        gap: 5px;
        padding: 12px 18px;
        background: white;
        border-radius: 18px;
        width: fit-content;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }

    .typing-dot {
        width: 8px;
        height: 8px;
        background: #94A3B8;
        border-radius: 50%;
        animation: typing 1s infinite;
    }

    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typing {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    .quick-btn {
        padding: 8px 15px;
        border-radius: 20px;
        border: 1px solid #E2E8F0;
        background: white;
        color: #64748B;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .quick-btn:hover {
        border-color: #2563EB;
        color: #2563EB;
        background: #EFF6FF;
    }

    .message-time {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 4px;
        text-align: right;
    }
</style>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-weight:700; margin:0;">AI Assistant 🤖</h2>
        <p style="color:#6b7280; margin:0; font-size:14px;">
            Your personal study companion
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('ia.fiche') }}" class="btn btn-outline-primary btn-sm px-3">
            <i class="fas fa-file-alt me-1"></i> Study Sheet
        </a>
        <a href="{{ route('ia.stress') }}" class="btn btn-outline-danger btn-sm px-3">
            <i class="fas fa-heart me-1"></i> Stress Analysis
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">

        {{-- Quick Actions --}}
        <div class="mb-3">
            <p style="font-size:13px; color:#6b7280; margin-bottom:10px;">
                Quick questions :
            </p>
            <div class="d-flex gap-2 flex-wrap">
                <button class="quick-btn" onclick="sendQuick('How to study efficiently?')">
                    📚 Study tips
                </button>
                <button class="quick-btn" onclick="sendQuick('Give me anti-stress techniques')">
                    😌 Anti-stress
                </button>
                <button class="quick-btn" onclick="sendQuick('How to memorize faster?')">
                    🧠 Memorization
                </button>
                <button class="quick-btn" onclick="sendQuick('How to organize my study time?')">
                    ⏰ Time management
                </button>
            </div>
        </div>

        {{-- Chat Area --}}
        <div class="chat-container" id="chatContainer">

            {{-- Message de bienvenue --}}
            <div class="message-ai">
                <div class="ai-avatar">🤖</div>
                <div>
                    <div class="bubble-ai">
                        Hello! I'm your AI study assistant. 👋<br>
                        How can I help you today?<br><br>
                        I can help you with:
                        <ul style="margin:5px 0 0 0; padding-left:20px;">
                            <li>Study strategies</li>
                            <li>Stress management</li>
                            <li>Generate study sheets</li>
                            <li>Answer your questions</li>
                        </ul>
                    </div>
                    <div class="message-time">10:00 AM</div>
                </div>
            </div>

            {{-- Typing indicator --}}
            <div class="message-ai" id="typingIndicator" style="display:none;">
                <div class="ai-avatar">🤖</div>
                <div class="typing-indicator" style="display:flex;">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            </div>

        </div>

        {{-- Input --}}
        <div class="d-flex gap-2 mt-3">
            <input type="text"
                   id="messageInput"
                   class="form-control"
                   placeholder="Type your message..."
                   onkeypress="handleKeyPress(event)">
            <button onclick="sendMessage()"
                    class="btn btn-primary px-4"
                    id="sendBtn">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>

    </div>
</div>

@endsection

@section('scripts')
<script>
    //  Token CSRF pour les requêtes POST
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    //  Envoyer avec la touche Enter
    function handleKeyPress(event) {
        if (event.key === 'Enter') sendMessage();
    }

    //  Envoyer un message rapide
    function sendQuick(message) {
        document.getElementById('messageInput').value = message;
        sendMessage();
    }

    //  Envoyer un message
    async function sendMessage() {
        const input = document.getElementById('messageInput');
        const message = input.value.trim();

        if (!message) return;

        // Afficher le message de l'utilisateur
        addMessage(message, 'user');
        input.value = '';

        // Afficher l'indicateur de frappe
        showTyping();

        try {
            const response = await fetch('{{ route("ia.envoyer") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();
            hideTyping();

            if (data.success) {
                addMessage(data.response, 'ai');
            } else {
                addMessage('Sorry, an error occurred. Please try again.', 'ai');
            }

        } catch (error) {
            hideTyping();
            addMessage('Connection error. Please try again.', 'ai');
        }
    }

    // ✅ Ajouter un message dans le chat
    function addMessage(text, type) {
        const container = document.getElementById('chatContainer');
        const time = new Date().toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit'
        });

        // Formater le texte (remplacer ** par <strong>)
        const formattedText = text
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');

        if (type === 'user') {
            container.innerHTML += `
                <div class="message-user">
                    <div>
                        <div class="bubble-user">${formattedText}</div>
                        <div class="message-time">${time}</div>
                    </div>
                </div>`;
        } else {
            container.innerHTML += `
                <div class="message-ai">
                    <div class="ai-avatar">🤖</div>
                    <div>
                        <div class="bubble-ai">${formattedText}</div>
                        <div class="message-time">${time}</div>
                    </div>
                </div>`;
        }

        // Scroll vers le bas
        container.scrollTop = container.scrollHeight;
    }

    // ✅ Afficher/Cacher l'indicateur de frappe
    function showTyping() {
        document.getElementById('typingIndicator').style.display = 'flex';
        document.getElementById('chatContainer').scrollTop =
            document.getElementById('chatContainer').scrollHeight;
        document.getElementById('sendBtn').disabled = true;
    }

    function hideTyping() {
        document.getElementById('typingIndicator').style.display = 'none';
        document.getElementById('sendBtn').disabled = false;
    }
</script>
@endsection