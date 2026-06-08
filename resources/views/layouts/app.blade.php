<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TGMS - Tour Guide Management System</title>
    <!-- Custom Premium CSS -->
    <link rel="stylesheet" href="/css/style.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="bg-gradient-spheres"></div>

    <!-- Navigation Header -->
    <nav class="navbar">
        <a href="{{ route('directory') }}" class="nav-brand">
            <i class="fa-solid fa-compass fa-spin-slow"></i> TGMS Malaysia
        </a>
        <div class="nav-links">
            <a href="{{ route('directory') }}" class="nav-link {{ Route::currentRouteName() === 'directory' ? 'active' : '' }}">
                <i class="fa-solid fa-list-ul"></i> Guide Directory
            </a>
            @auth
                @if(Auth::user()->isGuide())
                    <a href="{{ route('guide.dashboard') }}" class="nav-link {{ str_contains(Route::currentRouteName(), 'guide.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-circle-user"></i> Guide Dashboard
                    </a>
                @elseif(Auth::user()->isAgent())
                    <a href="{{ route('agent.dashboard') }}" class="nav-link {{ str_contains(Route::currentRouteName(), 'agent.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-briefcase"></i> Agent Dashboard
                    </a>
                @else
                    <a href="{{ route('traveler.dashboard') }}" class="nav-link {{ str_contains(Route::currentRouteName(), 'traveler.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-umbrella-beach"></i> My Bookings
                    </a>
                @endif
                <span style="color: var(--text-muted)">|</span>
                <span style="font-weight:600; color:var(--text-primary)">
                    {{ Auth::user()->name }} 
                    <span class="badge badge-info" style="font-size:0.6rem; vertical-align:middle; padding:0.1rem 0.4rem;">
                        {{ strtoupper(Auth::user()->role) }}
                    </span>
                </span>
                <a href="{{ route('logout') }}" class="btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            @else
                <a href="{{ route('login') }}" class="nav-link">Login</a>
                <a href="{{ route('register') }}" class="btn-primary">Get Started</a>
            @endauth
        </div>
    </nav>

    <!-- Main Container -->
    <main class="container">
        <!-- System Alerts -->
        @if(session('success'))
            <div class="glass-card" style="border-color: var(--accent-emerald); background: rgba(16, 185, 129, 0.08); padding: 1rem; margin-bottom: 1.5rem; border-radius: 8px; display: flex; align-items: center; gap: 0.75rem;">
                <i class="fa-solid fa-circle-check" style="color: var(--accent-emerald); font-size: 1.25rem;"></i>
                <div>
                    <strong style="color: var(--accent-emerald);">Success:</strong> {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="glass-card" style="border-color: var(--accent-rose); background: rgba(244, 63, 94, 0.08); padding: 1rem; margin-bottom: 1.5rem; border-radius: 8px; display: flex; flex-direction: column; gap: 0.5rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fa-solid fa-triangle-exclamation" style="color: var(--accent-rose); font-size: 1.25rem;"></i>
                    <strong style="color: var(--accent-rose);">Required inputs failed:</strong>
                </div>
                <ul style="padding-left: 2rem; color: #fda4af; font-size: 0.9rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; {{ date('Y') }} TGMS Malaysia. Digitalizing tour guide scheduling, pricing transparency, and MOTAC verification legitimacy.</p>
    </footer>

    <!-- Global AI Chatbot Widget (EI-06 / EQ-03) -->
    <div class="chatbot-widget-btn" id="chatbotBtn" title="Ask Assistant">
        <i class="fa-solid fa-comments" style="color: white; font-size: 1.5rem;"></i>
    </div>

    <div class="chatbot-container" id="chatbotContainer">
        <div class="chatbot-header">
            <div class="chatbot-title">
                <i class="fa-solid fa-robot" style="color: var(--primary);"></i> TGMS Concierge
            </div>
            <button class="chatbot-close" id="chatbotClose"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="chatbot-body" id="chatbotBody">
            <div class="chat-msg chat-msg-agent">
                Selamat Datang! I am your 24/7 AI travel support assistant. How can I help you regarding guide bookings, licensing verification, or cancellation policies today?
            </div>
        </div>
        <div class="chatbot-footer">
            <input type="text" id="chatbotInput" class="chatbot-input-field" placeholder="Ask a question..." autocomplete="off">
            <button id="chatbotSend" class="chatbot-send-btn">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <!-- AI Chatbot Client JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatbotBtn = document.getElementById('chatbotBtn');
            const chatbotClose = document.getElementById('chatbotClose');
            const chatbotContainer = document.getElementById('chatbotContainer');
            const chatbotInput = document.getElementById('chatbotInput');
            const chatbotSend = document.getElementById('chatbotSend');
            const chatbotBody = document.getElementById('chatbotBody');

            // Open/Close toggle
            chatbotBtn.addEventListener('click', () => {
                chatbotContainer.classList.toggle('active');
                chatbotInput.focus();
            });

            chatbotClose.addEventListener('click', () => {
                chatbotContainer.classList.remove('active');
            });

            // Send prompt action
            function sendPrompt() {
                const text = chatbotInput.value.trim();
                if (!text) return;

                // Append user message
                appendMessage(text, 'user');
                chatbotInput.value = '';

                // Append thinking state
                const thinkingId = 'think-' + Date.now();
                const thinkingDiv = document.createElement('div');
                thinkingDiv.className = 'chat-msg chat-msg-agent';
                thinkingDiv.id = thinkingId;
                thinkingDiv.innerHTML = '<i class="fa-solid fa-ellipsis fa-bounce"></i> Resolving policy records...';
                chatbotBody.appendChild(thinkingDiv);
                chatbotBody.scrollTop = chatbotBody.scrollHeight;

                // Send request via fetch to ChatController
                fetch('{{ route("api.chat") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ prompt: text })
                })
                .then(res => res.json())
                .then(data => {
                    document.getElementById(thinkingId).remove();
                    if (data.success) {
                        appendMessage(data.response, 'agent');
                    } else {
                        appendMessage("Apologies, I encountered a communication delay. Please retry.", 'agent');
                    }
                })
                .catch(err => {
                    document.getElementById(thinkingId).remove();
                    appendMessage("Network response error. Ensure server is active.", 'agent');
                });
            }

            function appendMessage(text, sender) {
                const msg = document.createElement('div');
                msg.className = `chat-msg chat-msg-${sender}`;
                // Support formatting newlines
                msg.innerText = text;
                chatbotBody.appendChild(msg);
                chatbotBody.scrollTop = chatbotBody.scrollHeight;
            }

            chatbotSend.addEventListener('click', sendPrompt);
            chatbotInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') sendPrompt();
            });
        });
    </script>
</body>
</html>
