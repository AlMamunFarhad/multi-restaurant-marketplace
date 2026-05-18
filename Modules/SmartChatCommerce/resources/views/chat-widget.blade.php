<div id="smart-chat-wrapper">
    <!-- Floating Button -->
    <button id="smart-chat-toggle" class="smart-chat-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z" />
        </svg>
    </button>

    <!-- Chat Popup -->
    <div id="smart-chat-popup" class="smart-chat-popup hidden">
        <div class="smart-chat-header">
            <div class="smart-chat-title">
                <div class="smart-chat-avatar">SC</div>
                <div>
                    <h3>Smart Chat</h3>
                    <span>Online</span>
                </div>
            </div>
            <button id="smart-chat-close" class="smart-chat-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <div id="smart-chat-body" class="smart-chat-body">
            @auth
                <div class="message system">
                    <div class="message-content">
                        Hello {{ auth()->user()->name }}! How can I help you today? Try searching for "burger" or "pizza".
                    </div>
                </div>
            @else
                <div class="message system">
                    <div class="message-content">
                        Please <a href="{{ route('login') }}"
                            style="color: var(--sc-primary); text-decoration: underline;">login</a> to start chatting and
                        ordering food!
                    </div>
                </div>
            @endauth
        </div>

        <div class="smart-chat-footer">
            @auth
                <div class="smart-chat-input-container">
                    <input type="text" id="smart-chat-input" placeholder="Type a message..." autocomplete="off">
                    <button id="smart-chat-send" class="smart-chat-send-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                </div>
            @else
                <div class="smart-chat-input-container" style="opacity: 0.7; cursor: not-allowed;">
                    <input type="text" class="smart-chat-input-field" placeholder="Please login to chat..." disabled
                        style="flex: 1; border: none; background: transparent; padding: 10px 0; outline: none; font-size: 15px;">
                    <button class="smart-chat-send-btn" disabled style="opacity: 0.5;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                </div>
            @endauth
        </div>
    </div>
</div>

<style>
    :root {
        --sc-primary: #FF5252;
        --sc-secondary: #2D3436;
        --sc-accent: #00B894;
        --sc-bg: #FFFFFF;
        --sc-glass: rgba(255, 255, 255, 0.9);
        --sc-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        --sc-radius: 24px;
        --sc-gradient: linear-gradient(135deg, #FF5252 0%, #FF1744 100%);
    }

    #smart-chat-wrapper {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
        font-family: 'Outfit', 'Inter', sans-serif;
    }

    .smart-chat-btn {
        width: 65px;
        height: 65px;
        border-radius: 32px;
        background: var(--sc-gradient);
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 25px rgba(255, 82, 82, 0.4);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .smart-chat-btn:hover {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 12px 30px rgba(255, 82, 82, 0.6);
    }

    .smart-chat-popup {
        position: absolute;
        bottom: 85px;
        right: 0;
        width: 400px;
        height: 650px;
        background: var(--sc-bg);
        border-radius: var(--sc-radius);
        box-shadow: var(--sc-shadow);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        transform-origin: bottom right;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .smart-chat-popup.hidden {
        opacity: 0;
        transform: scale(0.7) translateY(40px);
        pointer-events: none;
    }

    .smart-chat-header {
        padding: 25px 20px;
        background: var(--sc-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
    }

    .smart-chat-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 20px;
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0.1), transparent);
    }

    .smart-chat-title {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .smart-chat-avatar {
        width: 45px;
        height: 45px;
        border-radius: 22px;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(5px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 18px;
        border: 2px solid rgba(255, 255, 255, 0.4);
    }

    .smart-chat-title h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .smart-chat-title span {
        font-size: 13px;
        opacity: 0.9;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .smart-chat-title span::before {
        content: '';
        width: 8px;
        height: 8px;
        background: #00E676;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 10px #00E676;
    }

    .smart-chat-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 16px;
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .smart-chat-close:hover {
        background: rgba(255, 255, 255, 0.4);
        transform: rotate(90deg);
    }

    .smart-chat-body {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 20px;
        background: #FDFDFD;
        scrollbar-width: thin;
        scrollbar-color: #EEE transparent;
    }

    .message {
        max-width: 88%;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .message.user {
        align-self: flex-end;
    }

    .message.system {
        align-self: flex-start;
    }

    .message-content {
        padding: 14px 18px;
        border-radius: 20px;
        font-size: 15px;
        line-height: 1.5;
        position: relative;
    }

    .user .message-content {
        background: var(--sc-gradient);
        color: white;
        border-bottom-right-radius: 4px;
        box-shadow: 0 4px 15px rgba(255, 82, 82, 0.2);
    }

    .system .message-content {
        background: white;
        color: var(--sc-secondary);
        border-bottom-left-radius: 4px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        border: 1px solid #F0F0F0;
    }

    /* Interactive Cards */
    .sc-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        margin-top: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        border: 1px solid #F0F0F0;
        width: 100%;
        transition: all 0.3s;
    }

    .sc-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
    }

    .sc-card-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
    }

    .sc-card-body {
        padding: 15px;
    }

    .sc-card-title {
        font-weight: 700;
        font-size: 16px;
        margin: 0 0 5px 0;
        color: var(--sc-secondary);
    }

    .sc-card-subtitle {
        font-size: 13px;
        color: #888;
        display: block;
        margin-bottom: 10px;
    }

    .sc-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .sc-price {
        font-weight: 800;
        font-size: 18px;
        color: var(--sc-primary);
    }

    .sc-btn-primary {
        background: var(--sc-gradient);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 4px 12px rgba(255, 82, 82, 0.2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .sc-btn-primary:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 6px 15px rgba(255, 82, 82, 0.4);
        opacity: 1;
    }

    .sc-btn-primary:active {
        transform: translateY(0) scale(0.98);
    }

    .smart-chat-footer {
        padding: 20px;
        background: #fff;
        border-top: 1px solid #f0f0f0;
    }

    .smart-chat-input-container {
        display: flex;
        align-items: center;
        background: #f8f9fa;
        border-radius: 18px;
        padding: 8px 15px;
        border: 1px solid #e9ecef;
        transition: all 0.3s;
    }

    .smart-chat-input-container:focus-within {
        background: #fff;
        border-color: var(--sc-primary);
        box-shadow: 0 4px 15px rgba(255, 82, 82, 0.05);
    }

    .smart-chat-input-container input {
        flex: 1;
        border: none;
        background: transparent;
        padding: 10px 0;
        outline: none;
        font-size: 15px;
        color: var(--sc-secondary);
    }

    .smart-chat-send-btn {
        background: var(--sc-gradient);
        border: none;
        width: 38px;
        height: 38px;
        border-radius: 19px;
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(255, 82, 82, 0.3);
    }

    .smart-chat-send-btn:hover {
        transform: scale(1.1) rotate(-10deg);
    }

    /* Modern Order Summary Design */
    .summary-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 20px;
        margin-top: 15px;
        border: 1px solid #f0f0f0;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border-left: 5px solid var(--sc-primary);
    }

    .summary-header {
        font-weight: 800;
        font-size: 15px;
        margin-bottom: 15px;
        color: var(--sc-secondary);
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid #f8f9fa;
        padding-bottom: 10px;
    }

    .summary-item-row {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px dashed #eeeeee;
    }

    .summary-item-img {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        object-fit: cover;
    }

    .summary-item-info {
        flex: 1;
        min-width: 0;
    }

    .summary-item-name {
        font-weight: 700;
        font-size: 14px;
        margin: 0;
        color: var(--sc-secondary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .summary-item-meta {
        font-size: 11px;
        color: #95a5a6;
        margin-bottom: 5px;
    }

    .summary-qty-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .qty-controls {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f1f2f6;
        padding: 3px 8px;
        border-radius: 6px;
    }

    .qty-btn {
        background: none;
        border: none;
        color: var(--sc-secondary);
        font-weight: 800;
        cursor: pointer;
        font-size: 14px;
        padding: 0 5px;
    }

    .qty-val {
        font-weight: 700;
        font-size: 13px;
        min-width: 15px;
        text-align: center;
    }

    .summary-footer {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 2px solid #f8f9fa;
    }

    .summary-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .summary-total-label {
        font-weight: 600;
        color: #7f8c8d;
        font-size: 14px;
    }

    .summary-total-value {
        font-weight: 800;
        font-size: 18px;
        color: var(--sc-primary);
    }

    /* Quantity selector in product card */
    .card-qty-selector {
        display: flex;
        align-items: center;
        background: #F0F2F5;
        border-radius: 10px;
        padding: 2px;
        gap: 5px;
    }

    .card-qty-btn {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        border: none;
        background: white;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        cursor: pointer;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--sc-secondary);
    }

    /* Typing Indicator */
    .typing {
        display: flex;
        gap: 5px;
        padding: 10px;
    }

    .dot {
        width: 6px;
        height: 6px;
        background: #CCC;
        border-radius: 50%;
        animation: bounce 1.4s infinite ease-in-out;
    }

    .dot:nth-child(1) {
        animation-delay: -0.32s;
    }

    .dot:nth-child(2) {
        animation-delay: -0.16s;
    }

    @keyframes bounce {

        0%,
        80%,
        100% {
            transform: scale(0);
        }

        40% {
            transform: scale(1.0);
        }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .message.system {
        animation: slideIn 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    /* Variants Styling */
    .sc-variants {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px solid #F0F0F0;
    }

    .sc-label {
        font-size: 11px;
        font-weight: 800;
        color: #94A3B8;
        text-transform: uppercase;
        margin-bottom: 10px;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .sc-size-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 8px;
    }

    .sc-size-btn {
        padding: 10px 18px;
        border: 2px solid #E2E8F0;
        background: #F8FAFC;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 80px;
        position: relative;
        overflow: hidden;
    }

    .sc-size-btn:hover {
        background: white;
        border-color: var(--sc-primary);
        color: var(--sc-primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 82, 82, 0.1);
    }

    .sc-size-btn.active {
        background: white;
        color: var(--sc-primary);
        border-color: var(--sc-primary);
        box-shadow: 0 4px 15px rgba(255, 82, 82, 0.2);
    }

    .sc-size-btn.active::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--sc-primary);
        opacity: 0.05;
    }

    .sc-size-btn.active::after {
        content: '✓';
        margin-left: 8px;
        font-size: 11px;
        font-weight: 900;
        background: var(--sc-primary);
        color: white;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sc-addon-list {
        display: flex;
        flex-direction: column;
        gap: 5px;
        width: 100%;
        overflow: visible;
        max-height: none;
    }

    .sc-addon-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 10px;
        background: #F9FAFB;
        border: 1px solid #F0F0F0;
        transition: all 0.2s;
        margin-bottom: 4px;
    }

    .sc-addon-item:hover {
        background: #F0F2F5;
        border-color: #E0E0E0;
    }

    .sc-addon-item input:checked+span {
        font-weight: 700;
        color: var(--sc-primary);
    }

    .sc-addon-item input {
        accent-color: var(--sc-primary);
        flex-shrink: 0;
    }

    #smart-chat-body {
        overflow-x: hidden;
        overflow-y: auto;
        scrollbar-width: none;
    }

    #smart-chat-body::-webkit-scrollbar {
        display: none;
    }

    .message-content {
        max-width: 100%;
        word-wrap: break-word;
    }
</style>

<script>
    (function() {
        const toggleBtn = document.getElementById('smart-chat-toggle');
        const popup = document.getElementById('smart-chat-popup');
        const closeBtn = document.getElementById('smart-chat-close');
        const input = document.getElementById('smart-chat-input');
        const sendBtn = document.getElementById('smart-chat-send');
        const chatBody = document.getElementById('smart-chat-body');

        toggleBtn.addEventListener('click', () => {
            popup.classList.toggle('hidden');
            if (!popup.classList.contains('hidden')) {
                input.focus();
                loadHistory();
            }
        });

        closeBtn.addEventListener('click', () => {
            popup.classList.add('hidden');
        });

        sendBtn.addEventListener('click', sendMessage);
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });

        function showTyping() {
            const div = document.createElement('div');
            div.id = 'typing-indicator';
            div.className = 'message system';
            div.innerHTML =
                `<div class="message-content typing"><div class="dot"></div><div class="dot"></div><div class="dot"></div></div>`;
            chatBody.appendChild(div);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        function hideTyping() {
            const indicator = document.getElementById('typing-indicator');
            if (indicator) indicator.remove();
        }

        async function sendMessage(metadata = null, displayMessage = null) {
            const rawMessage = input.value.trim();
            const message = rawMessage;
            if (!message && !metadata) return;

            const msgToDisplay = displayMessage || message;
            if (msgToDisplay) {
                appendMessage('user', msgToDisplay);
            }
            input.value = '';
            showTyping();

            try {
                const response = await fetch("{{ route('smart-chat.send') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        message,
                        metadata
                    })
                });

                const data = await response.json();
                hideTyping();
                handleSystemResponse(data.system_message);

                // Trigger Navbar Cart Refresh on success
                if (data.system_message.type === 'order_placed' ||
                    data.system_message.type === 'redirect' ||
                    (data.system_message.message && (data.system_message.message.includes(
                        'added to your cart') || data.system_message.message.includes('কার্টে যুক্ত করা হয়েছে')))) {
                    refreshNavbarCart();
                }
            } catch (error) {
                hideTyping();
                console.error('Error sending message:', error);
                appendMessage('system', 'Sorry, I encountered an error. Please try again.');
            }
        }

        function handleSystemResponse(msg) {
            if (msg.type === 'product_list') {
                appendProductList(msg.message, msg.metadata);
            } else if (msg.type === 'restaurant_list') {
                appendRestaurantList(msg.message, msg.metadata);
            } else if (msg.type === 'order_summary') {
                appendOrderSummary(msg.message, msg.metadata);
            } else if (msg.type === 'redirect') {
                const html = `${msg.message}<br><br><a href="${msg.metadata.url}" class="sc-btn-primary" style="display:inline-block; text-decoration:none; padding:10px 20px; border-radius:12px;">Complete Payment Now</a>`;
                appendMessage('system', html);
            } else {
                appendMessage('system', msg.message);
            }
        }

        async function refreshNavbarCart() {
            try {
                const response = await fetch("{{ route('cart.get-mini-cart') }}");
                const data = await response.json();

                // Update Desktop Navbar
                const sidebarCart = document.getElementById('sidebar_mini_cart_body');
                const cartQtyHeader = document.getElementById('cart_header_qty');
                if (sidebarCart) sidebarCart.innerHTML = data.mini_cart;
                if (cartQtyHeader) cartQtyHeader.innerHTML = data.cart_qty;

                // Update Mobile Navbar
                const cartQtyMobile = document.getElementById('cart_qty_mobile_menu');
                if (cartQtyMobile) cartQtyMobile.innerHTML = data.cart_qty;

            } catch (e) {
                console.error('Navbar Sync Error:', e);
            }
        }

        function appendMessage(sender, text) {
            const div = document.createElement('div');
            div.className = `message ${sender}`;
            div.innerHTML = `<div class="message-content">${text}</div>`;
            chatBody.appendChild(div);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        function appendProductList(text, products) {
            const container = document.createElement('div');
            container.className = 'message system';
            let html = `<div class="message-content">${text}</div>`;

            products.forEach(p => {
                let sizeOptions = '';
                if (p.sizes && p.sizes.length > 0) {
                    sizeOptions = `<div class="sc-variants">
                    <p class="sc-label">Size:</p>
                    <div class="sc-size-grid">
                        ${p.sizes.map(s => {
                            const sName = (typeof s === 'object' && s !== null) ? s.name : s;
                            const sPrice = (typeof s === 'object' && s !== null) ? s.price : 0;
                            return `<button class="sc-size-btn" data-size="${sName}" onclick="window.SC_SelectSize(this, '${sName}', ${sPrice})">${sName}</button>`;
                        }).join('')}
                    </div>
                </div>`;
                }

                let addonOptions = '';
                if (p.addons && p.addons.length > 0) {
                    addonOptions = `<div class="sc-variants">
                    <p class="sc-label">Addons:</p>
                    <div class="sc-addon-list">
                        ${p.addons.map(a => `
                            <label class="sc-addon-item">
                                <input type="checkbox" value="${a.id}" data-name="${a.name}" data-price="${a.price}">
                                <span>${a.name} (+৳${a.price})</span>
                            </label>
                        `).join('')}
                    </div>
                </div>`;
                }

                html += `
                <div class="sc-card" data-id="${p.id}" data-base-price="${p.price}" data-has-sizes="${(p.sizes && p.sizes.length > 0) ? 1 : 0}">
                    <img src="${p.image}" class="sc-card-img" alt="${p.name}">
                    <div class="sc-card-body">
                        <h4 class="sc-card-title">${p.name}</h4>
                        <span class="sc-card-subtitle">${p.restaurant_name}</span>
                        ${sizeOptions}
                        ${addonOptions}
                        <div class="sc-card-footer">
                            <div class="card-qty-selector">
                                <button class="card-qty-btn" onclick="window.SC_UpdateCardQty(this, -1)">-</button>
                                <span class="qty-val">1</span>
                                <button class="card-qty-btn" onclick="window.SC_UpdateCardQty(this, 1)">+</button>
                            </div>
                            <span class="sc-price">৳${p.price}</span>
                        </div>
                        <button class="sc-btn-primary" style="width:100%; margin-top:10px; border-radius:12px;" onclick="window.SC_AddToCart(this, '${p.name}')">Add to Cart</button>
                        <div class="size-error-msg" style="display:none; color:#FF5252; font-size:11px; margin-top:6px; text-align:center;">
                            ⚠️ Please select a size.
                        </div>
                    </div>
                </div>
            `;
            });
            container.innerHTML = html;
            chatBody.appendChild(container);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        window.SC_UpdateCardQty = (btn, delta) => {
            const card = btn.closest('.sc-card');
            const el = card.querySelector('.qty-val');
            let val = parseInt(el.innerText);
            val = Math.max(1, val + delta);
            el.innerText = val;
            window.SC_UpdateCardPrice(card);
        };

        window.SC_UpdateCardPrice = (card) => {
            const base = parseFloat(card.dataset.basePrice);
            const qty = parseInt(card.querySelector('.qty-val').innerText);
            let extras = 0;
            const activeSize = card.querySelector('.sc-size-btn.active');
            if (activeSize) extras += parseFloat(activeSize.dataset.price || 0);
            card.querySelectorAll('.sc-addon-item input:checked').forEach(i => extras += parseFloat(i.dataset
                .price || 0));
            card.querySelector('.sc-price').innerText = `৳${Math.round((base + extras) * qty)}`;
        };

        window.SC_SelectSize = (btn, name, price) => {
            const grid = btn.parentElement;
            grid.querySelectorAll('.sc-size-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            btn.dataset.price = price; // Store price on button
            const card = btn.closest('.sc-card');
            window.SC_UpdateCardPrice(card);
        };

        document.addEventListener('change', (e) => {
            if (e.target.closest('.sc-addon-item') && e.target.type === 'checkbox') {
                const card = e.target.closest('.sc-card');
                if (card) window.SC_UpdateCardPrice(card);
            }
        });

        function appendRestaurantList(text, restaurants) {
            const container = document.createElement('div');
            container.className = 'message system';
            let html = `<div class="message-content">${text}</div>`;

            restaurants.forEach(r => {
                html += `
                <div class="sc-card">
                    <img src="${r.image}" class="sc-card-img" alt="${r.name}">
                    <div class="sc-card-body">
                        <h4 class="sc-card-title">${r.name}</h4>
                        <span class="sc-card-subtitle">⭐ ${r.rating} • ${r.address}</span>
                        <button class="sc-btn-primary w-full" style="width:100%" onclick="window.SC_ViewRestaurant(${r.id})">View Menu</button>
                    </div>
                </div>
            `;
            });
            container.innerHTML = html;
            chatBody.appendChild(container);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        function appendOrderSummary(text, data) {
            const container = document.createElement('div');
            container.className = 'message system';
            const uid = Date.now();

            let itemsHtml = '';
            data.items.forEach(item => {
                const product = item.product;
                const img = product.thumb_image ? (product.thumb_image.startsWith('http') ? product
                    .thumb_image : '/' + product.thumb_image) : 'https://via.placeholder.com/50';
                itemsHtml += `
                <div class="summary-item-row">
                    <img src="${img}" class="summary-item-img" onerror="this.src='https://via.placeholder.com/50'">
                    <div class="summary-item-info">
                        <p class="summary-item-name">${product.name}</p>
                        <p class="summary-item-meta">${item.size ? 'Size: ' + item.size : ''} ${item.addons && item.addons.length > 0 ? ' • Addons: ' + item.addons.join(', ') : ''}</p>
                        <div class="summary-qty-row">
                            <div class="qty-controls" data-pid="${item.product_id}">
                                <button class="qty-btn" onclick="window.SC_UpdateSummaryQty(this, -1)">-</button>
                                <span class="qty-val">${item.qty}</span>
                                <button class="qty-btn" onclick="window.SC_UpdateSummaryQty(this, 1)">+</button>
                            </div>
                            <span style="font-weight: 700; color: var(--sc-secondary);">৳${Math.round(item.total_price)}</span>
                        </div>
                    </div>
                </div>`;
            });

            const billing = data.billing || {};
            const billingHtml = `
            <div style="background: #fbfbfc; border-radius: 10px; padding: 12px; margin: 12px 0; border: 1px solid #f0f0f0;">
                <p style="font-size: 10px; font-weight: 700; color: #95a5a6; text-transform: uppercase; margin: 0 0 5px 0;">Delivery Details</p>
                <div style="font-size: 12px; line-height: 1.4; color: #2c3e50;">
                    <div style="font-weight: 700;">${billing.name || 'Customer'}</div>
                    <div>📞 ${billing.phone || 'N/A'}</div>
                    <div>📍 ${billing.address || 'N/A'}</div>
                </div>
            </div>`;

            let html = `
            <div class="message-content" style="margin-bottom: 10px;">${text.split('---')[0]}</div>
            <div class="summary-card">
                <div class="summary-header">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    Order Summary
                </div>
                <div class="summary-items">${itemsHtml}</div>
                ${billingHtml}
                <div class="summary-footer">
                    <div class="summary-total-row">
                        <span class="summary-total-label">Grand Total</span>
                        <span class="summary-total-value">৳${Math.round(data.total)}</span>
                    </div>
                    ${data.payment_methods ? `
                    <div style="margin-top: 15px;">
                        <p style="font-size: 10px; font-weight: 700; color: #95a5a6; text-transform: uppercase; margin-bottom: 8px;">Payment Method</p>
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            ${data.payment_methods.map(pm => `
                                <label style="background: #fff; padding: 10px; border-radius: 10px; border: 1px solid #eee; display: flex; align-items: center; cursor: pointer;">
                                    <input type="radio" name="pm_${uid}" value="${pm.name}" ${pm.name === 'cod' ? 'checked' : ''} onchange="window.SC_UpdatePayment('${pm.name}', ${uid})">
                                    <span style="font-weight: 600; margin-left: 8px; font-size:13px;">${pm.label}</span>
                                </label>`).join('')}
                        </div>
                    </div>` : ''}
                    <div id="sc-card-form-${uid}" style="display:none; margin-top:15px; padding:15px; background:#f0f7ff; border-radius:12px; border:1px solid #d0e5ff;">
                        <input type="text" id="sc-card-number-${uid}" placeholder="Card Number" style="width:100%; padding:10px; border-radius:8px; border:1px solid #bdd9ff; margin-bottom:10px; font-size:13px; box-sizing: border-box;" maxlength="16">
                        <div style="display:flex; gap:10px; width: 100%; box-sizing: border-box;">
                            <input type="text" id="sc-card-expiry-${uid}" placeholder="MM/YY" style="flex:1; min-width:0; padding:10px; border-radius:8px; border:1px solid #bdd9ff; font-size:13px; box-sizing: border-box;" maxlength="5">
                            <input type="text" id="sc-card-cvc-${uid}" placeholder="CVC" style="flex:1; min-width:0; padding:10px; border-radius:8px; border:1px solid #bdd9ff; font-size:13px; box-sizing: border-box;" maxlength="3">
                        </div>
                    </div>
                    <button class="sc-btn-primary" style="width:100%; margin-top:20px;" onclick="window.SC_ConfirmOrder(${uid})">Confirm Order</button>
                </div>
            </div>`;
            container.innerHTML = html;
            chatBody.appendChild(container);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        window.SC_UpdateSummaryQty = (btn, delta) => {
            const controls = btn.closest('.qty-controls');
            const pid = controls.dataset.pid;
            const el = controls.querySelector('.qty-val');
            let val = Math.max(1, parseInt(el.innerText) + delta);
            el.innerText = val;
            sendMessageText(`Update quantity of product ${pid} to ${val}`);
        };

        window.SC_UpdatePayment = (method, uniqueId) => {
            const cardForm = document.getElementById('sc-card-form-' + uniqueId);
            if (cardForm) {
                if (method !== 'cod' && method !== 'bank') {
                    cardForm.style.display = 'block';
                } else {
                    cardForm.style.display = 'none';
                }
            }
        };

        window.SC_ConfirmOrder = (uniqueId) => {
            const selectedRadio = document.querySelector(`input[name="pm_${uniqueId}"]:checked`);
            const method = selectedRadio ? selectedRadio.value : 'cod';

            if (method !== 'cod' && method !== 'bank') {
                const cardNumber = document.getElementById('sc-card-number-' + uniqueId).value;
                const cardExpiry = document.getElementById('sc-card-expiry-' + uniqueId).value;
                const cardCvc = document.getElementById('sc-card-cvc-' + uniqueId).value;

                if (!cardNumber || !cardExpiry || !cardCvc) {
                    alert('Please fill in your card details to proceed with ' + method);
                    return;
                }

                // Validate card number length (simple check)
                if (cardNumber.length < 16) {
                    alert('Invalid card number. Please check again.');
                    return;
                }
            }

            let displayMsg = `Confirm order with ${method}`;
            let metadata = {
                payment_method: method
            };

            if (method !== 'cod' && method !== 'bank') {
                const cardNumber = document.getElementById('sc-card-number-' + uniqueId).value;
                metadata.card_number = cardNumber;
            }

            input.value = displayMsg; // This will be the message analyzed but the display will be clean
            sendMessage(metadata, displayMsg);
        };

        function sendMessageText(text) {
            input.value = text;
            sendMessage();
        }

        window.SC_AddToCart = (btn, name) => {
            const card = btn.closest('.sc-card');
            const hasSize = parseInt(card.dataset.hasSizes || '0');
            const activeSizeBtn = card.querySelector('.sc-size-btn.active');
            const size = activeSizeBtn ? activeSizeBtn.dataset.size : null;
            const qty = parseInt(card.querySelector('.qty-val').innerText);

            if (hasSize && !size) {
                const err = card.querySelector('.size-error-msg');
                if (err) err.style.display = 'block';
                return;
            }

            const addons = [];
            card.querySelectorAll('.sc-addon-item input:checked').forEach(i => {
                addons.push(i.dataset.name);
            });

            let msg = `Add ${qty} ${name} to my cart`;
            if (size) msg += ` with size ${size}`;
            if (addons.length > 0) msg += ` and addons: ${addons.join(', ')}`;

            sendMessageText(msg);
        };


        async function loadHistory() {
            try {
                const response = await fetch("{{ route('smart-chat.history') }}");
                const data = await response.json();
                if (data.messages) {
                    chatBody.innerHTML = '';
                    data.messages.forEach(msg => handleSystemResponse(msg));
                }
            } catch (e) {}
        }
    })();
</script>
