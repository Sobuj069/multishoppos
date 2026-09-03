<!-- SMCloudIT AI Chatbot Widget -->
<style>
    #ai-chatbot-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    @media (max-width: 768px) {
        #ai-chatbot-container {
            bottom: 75px !important;
            right: 15px !important;
        }
        #chatbot-bubble {
            width: 48px !important;
            height: 48px !important;
            font-size: 20px !important;
        }
        #chatbot-window {
            width: calc(100vw - 30px) !important;
            max-width: 360px !important;
            height: 480px !important;
        }
    }
    #chatbot-bubble {
        width: 58px;
        height: 58px;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 50%, #4f46e5 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.45);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
    }
    #chatbot-bubble:hover {
        transform: scale(1.08) rotate(5deg);
        box-shadow: 0 10px 30px rgba(6, 182, 212, 0.55);
    }
    #chatbot-bubble .online-badge {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 13px;
        height: 13px;
        background: #10b981;
        border: 2px solid #ffffff;
        border-radius: 50%;
    }
    #chatbot-window {
        width: 380px;
        height: 540px;
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.22);
        display: none;
        flex-direction: column;
        overflow: hidden;
        animation: slideUp 0.35s ease-out;
        border: 1px solid rgba(226, 232, 240, 0.8);
    }
    @keyframes slideUp {
        from { transform: translateY(40px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .chatbot-header {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 60%, #4338ca 100%);
        color: white;
        padding: 14px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .chatbot-header .brand-title {
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .chatbot-header .brand-subtitle {
        font-size: 11px;
        color: #c7d2fe;
        display: block;
        font-weight: 400;
    }
    .chatbot-header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .chatbot-header-actions button {
        background: rgba(255, 255, 255, 0.12);
        border: none;
        color: white;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 12px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .chatbot-header-actions button:hover {
        background: rgba(255, 255, 255, 0.25);
    }
    .chatbot-messages {
        flex: 1;
        padding: 14px;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .message {
        max-width: 86%;
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 13.5px;
        line-height: 1.5;
        word-break: break-word;
    }
    .message.user {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        color: white;
        align-self: flex-end;
        border-bottom-right-radius: 2px;
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.25);
    }
    .message.ai {
        background: #ffffff;
        color: #1e293b;
        align-self: flex-start;
        border-bottom-left-radius: 2px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        border: 1px solid #edf2f7;
    }
    .message.ai strong, .message.ai b {
        color: #0f172a;
    }
    .ai-quick-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 4px;
    }
    .ai-chip {
        background: #eef2ff;
        color: #4338ca;
        border: 1px solid #c7d2fe;
        border-radius: 20px;
        padding: 4px 10px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    .ai-chip:hover {
        background: #4338ca;
        color: #ffffff;
        border-color: #4338ca;
    }
    .chatbot-input-container {
        padding: 10px 14px;
        background: #ffffff;
        border-top: 1px solid #edf2f7;
    }
    .chatbot-input {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .chatbot-input input {
        flex: 1;
        border: 1.5px solid #e2e8f0;
        padding: 9px 14px;
        border-radius: 24px;
        outline: none;
        font-size: 13.5px;
        transition: border-color 0.2s;
    }
    .chatbot-input input:focus {
        border-color: #6366f1;
    }
    .chatbot-input button {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 100%);
        color: white;
        border: none;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
        transition: transform 0.15s;
    }
    .chatbot-input button:hover {
        transform: scale(1.06);
    }
    .typing-indicator {
        display: none;
        align-self: flex-start;
        background: #ffffff;
        padding: 8px 14px;
        border-radius: 14px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        border: 1px solid #edf2f7;
    }
    .dot {
        height: 7px;
        width: 7px;
        background: #6366f1;
        border-radius: 50%;
        display: inline-block;
        animation: bounce 1.3s linear infinite;
        margin: 0 2px;
    }
    .dot:nth-child(2) { animation-delay: -1.1s; }
    .dot:nth-child(3) { animation-delay: -0.9s; }
    @keyframes bounce {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-4px); }
    }
    @media print {
        #ai-chatbot-container {
            display: none !important;
        }
    }
</style>

<div id="ai-chatbot-container">
    <div id="chatbot-window">
        <div class="chatbot-header">
            <div>
                <div class="brand-title">
                    <span style="font-size: 17px;">⚡</span>
                    <strong>SMCloudIT AI</strong>
                </div>
                <span class="brand-subtitle">{{ __('Business & POS Intelligence') }}</span>
            </div>
            <div class="chatbot-header-actions">
                <button type="button" id="clear-chatbot-history" title="{{ __('Clear Conversation') }}">
                    <i class="feather icon-trash-2"></i>
                </button>
                <span id="close-chatbot" style="cursor: pointer; font-size: 22px; line-height: 1;">&times;</span>
            </div>
        </div>
        <div class="chatbot-messages" id="chatbot-msg-list">
            <div class="message ai">
                <div><strong>হ্যালো! আমি SMCloudIT AI অ্যাসিস্ট্যান্ট।</strong></div>
                <div class="mt-1" style="font-size: 13px;">আমি আপনার মাল্টিশপ POS এর স্টক, সেলস, লাভ-ক্ষতি, ব্যাংক ব্যালেন্স এবং যেকোনো সমস্যার তাৎক্ষণিক সমাধান দিতে প্রস্তুত।</div>
                <div class="ai-quick-chips mt-2">
                    <span class="ai-chip" data-query="আজকের সেলস কত?">📊 আজকের সেলস</span>
                    <span class="ai-chip" data-query="স্টক সামারি দেখাও">📦 স্টক সামারি</span>
                    <span class="ai-chip" data-query="ব্যাংক ব্যালেন্স কত?">🏦 ব্যাংক ব্যালেন্স</span>
                    <span class="ai-chip" data-query="কোন কোন আইটেমের স্টক শেষ?">⚠️ স্টক শেষ আইটেম</span>
                    <span class="ai-chip" data-query="সফটওয়্যার ব্যবহারের সমাধান ও নিয়ম">💡 সিস্টেম গাইড</span>
                </div>
            </div>
        </div>
        <div class="typing-indicator" id="ai-typing">
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
        <div class="chatbot-input-container">
            <form id="chatbot-form" class="chatbot-input">
                @csrf
                <input type="text" id="chatbot-input-field" placeholder="আপনার প্রশ্ন বা সমস্যার কথা লিখুন..." autocomplete="off">
                <button type="submit" title="{{ __('Send') }}"><i class="feather icon-send"></i></button>
            </form>
        </div>
    </div>
    <div id="chatbot-bubble" title="AI Business Assistant">
        <span class="online-badge"></span>
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="chatbot-bot-svg">
            <path d="M12 8V4H8"></path>
            <rect width="16" height="12" x="4" y="8" rx="3"></rect>
            <path d="M2 14h2"></path>
            <path d="M20 14h2"></path>
            <circle cx="9" cy="13" r="1.2" fill="currentColor"></circle>
            <circle cx="15" cy="13" r="1.2" fill="currentColor"></circle>
            <path d="M10 17h4"></path>
        </svg>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bubble = document.getElementById('chatbot-bubble');
        const window = document.getElementById('chatbot-window');
        const closeBtn = document.getElementById('close-chatbot');
        const clearBtn = document.getElementById('clear-chatbot-history');
        const form = document.getElementById('chatbot-form');
        const input = document.getElementById('chatbot-input-field');
        const msgList = document.getElementById('chatbot-msg-list');
        const typing = document.getElementById('ai-typing');

        if (bubble) {
            bubble.onclick = () => {
                window.style.display = 'flex';
                bubble.style.display = 'none';
                input.focus();
            };
        }

        if (closeBtn) {
            closeBtn.onclick = () => {
                window.style.display = 'none';
                bubble.style.display = 'flex';
            };
        }

        // Handle quick chips
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('ai-chip')) {
                const query = e.target.getAttribute('data-query');
                if (query) {
                    sendMessage(query);
                }
            }
        });

        // Clear history
        if (clearBtn) {
            clearBtn.onclick = () => {
                fetch("{{ route('ai-chatbot.clear') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    }
                }).then(() => {
                    msgList.innerHTML = `
                        <div class="message ai">
                            <div><strong>চ্যাট হিস্ট্রি রিসেট হয়েছে!</strong></div>
                            <div class="mt-1">আমি SMCloudIT AI। নতুন কোনো প্রশ্ন থাকলে লিখুন।</div>
                            <div class="ai-quick-chips mt-2">
                                <span class="ai-chip" data-query="আজকের সেলস কত?">📊 আজকের সেলস</span>
                                <span class="ai-chip" data-query="স্টক সামারি দেখাও">📦 স্টক সামারি</span>
                                <span class="ai-chip" data-query="ব্যাংক ব্যালেন্স কত?">🏦 ব্যাংক ব্যালেন্স</span>
                                <span class="ai-chip" data-query="সফটওয়্যার ব্যবহারের সমাধান ও নিয়ম">💡 সিস্টেম গাইড</span>
                            </div>
                        </div>
                    `;
                });
            };
        }

        if (form) {
            form.onsubmit = (e) => {
                e.preventDefault();
                const text = input.value.trim();
                if (!text) return;
                sendMessage(text);
                input.value = '';
            };
        }

        function sendMessage(text) {
            addMessage(text, 'user');
            typing.style.display = 'block';
            msgList.scrollTop = msgList.scrollHeight;

            fetch("{{ route('ai-chatbot.chat') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({ message: text })
            })
            .then(res => res.json())
            .then(data => {
                typing.style.display = 'none';
                if (data.success) {
                    addMessage(data.reply, 'ai');
                } else {
                    addMessage(data.reply || data.message || 'দুঃখিত, এই মুহূর্তে উত্তর দেওয়া সম্ভব হচ্ছে না।', 'ai');
                }
            })
            .catch(() => {
                typing.style.display = 'none';
                addMessage('সার্ভারের সাথে সংযোগ স্থাপন করতে সমস্যা হচ্ছে।', 'ai');
            });
        }

        function formatMarkdown(text) {
            if (!text) return '';
            let formatted = text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/^• (.*$)/gim, '<div style="margin-left: 8px; margin-bottom: 2px;">• $1</div>')
                .replace(/\n/g, '<br>');
            return formatted;
        }

        function addMessage(text, type) {
            const div = document.createElement('div');
            div.className = `message ${type}`;
            if (type === 'ai') {
                div.innerHTML = formatMarkdown(text);
            } else {
                div.innerText = text;
            }
            msgList.appendChild(div);
            msgList.scrollTop = msgList.scrollHeight;
        }
    });
</script>
