<div id="smart-chat-wrapper">
    <!-- Floating Button -->
    <button id="smart-chat-toggle" class="smart-chat-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z"/></svg>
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
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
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
                        Please <a href="{{ route('login') }}" style="color: var(--sc-primary); text-decoration: underline;">login</a> to start chatting and ordering food!
                    </div>
                </div>
            @endauth
        </div>

        <div class="smart-chat-footer">
            @auth
                <div class="smart-chat-input-container">
                    <input type="text" id="smart-chat-input" placeholder="Type a message..." autocomplete="off">
                    <button id="smart-chat-send" class="smart-chat-send-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                    </button>
                </div>
            @else
                <div class="smart-chat-input-container" style="opacity: 0.7; cursor: not-allowed;">
                    <input type="text" class="smart-chat-input-field" placeholder="Please login to chat..." disabled style="flex: 1; border: none; background: transparent; padding: 10px 0; outline: none; font-size: 15px;">
                    <button class="smart-chat-send-btn" disabled style="opacity: 0.5;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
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
        --sc-shadow: 0 20px 40px rgba(0,0,0,0.15);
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
        border: 1px solid rgba(0,0,0,0.05);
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
        background: linear-gradient(to bottom, rgba(255,255,255,0.1), transparent);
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
        background: rgba(255,255,255,0.25);
        backdrop-filter: blur(5px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 18px;
        border: 2px solid rgba(255,255,255,0.4);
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
        background: rgba(255,255,255,0.2);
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
        background: rgba(255,255,255,0.4);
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

    .message.user { align-self: flex-end; }
    .message.system { align-self: flex-start; }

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
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        border: 1px solid #F0F0F0;
    }

    /* Interactive Cards */
    .sc-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        margin-top: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        border: 1px solid #F0F0F0;
        width: 100%;
        transition: all 0.3s;
    }

    .sc-card:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(0,0,0,0.1); }

    .sc-card-img { width: 100%; height: 160px; object-fit: cover; }

    .sc-card-body { padding: 15px; }

    .sc-card-title { font-weight: 700; font-size: 16px; margin: 0 0 5px 0; color: var(--sc-secondary); }

    .sc-card-subtitle { font-size: 13px; color: #888; display: block; margin-bottom: 10px; }

    .sc-card-footer { display: flex; justify-content: space-between; align-items: center; }

    .sc-price { font-weight: 800; font-size: 18px; color: var(--sc-primary); }

    .sc-btn-primary {
        background: var(--sc-gradient);
        color: white;
        border: none;
        padding: 8px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .sc-btn-primary:hover { opacity: 0.9; transform: scale(1.05); }

    .smart-chat-footer {
        padding: 20px;
        background: white;
        border-top: 1px solid #F5F5F5;
    }

    .smart-chat-input-container {
        display: flex;
        align-items: center;
        background: #F7F8FA;
        padding: 8px 18px;
        border-radius: 30px;
        gap: 12px;
        border: 1px solid #F0F0F0;
        transition: all 0.3s;
    }

    .smart-chat-input-container:focus-within {
        background: white;
        border-color: var(--sc-primary);
        box-shadow: 0 0 0 4px rgba(255, 82, 82, 0.1);
    }

    #smart-chat-input {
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

    .smart-chat-send-btn:hover { transform: scale(1.1) rotate(-10deg); }

    /* Summary Card */
    .summary-card {
        background: #F9FAFB;
        border-radius: 15px;
        padding: 15px;
        margin-top: 10px;
        border-left: 4px solid var(--sc-primary);
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .summary-total {
        border-top: 1px dashed #DDD;
        padding-top: 10px;
        margin-top: 10px;
        font-weight: 800;
        font-size: 16px;
        color: var(--sc-primary);
    }

    /* Typing Indicator */
    .typing { display: flex; gap: 5px; padding: 10px; }
    .dot { width: 6px; height: 6px; background: #CCC; border-radius: 50%; animation: bounce 1.4s infinite ease-in-out; }
    .dot:nth-child(1) { animation-delay: -0.32s; }
    .dot:nth-child(2) { animation-delay: -0.16s; }

    @keyframes bounce { 0%, 80%, 100% { transform: scale(0); } 40% { transform: scale(1.0); } }
    @keyframes slideIn { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
    .message.system { animation: slideIn 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94); }

    /* Variants Styling */
    .sc-variants { margin-top: 12px; padding-top: 10px; border-top: 1px solid #F0F0F0; }
    .sc-label { font-size: 12px; font-weight: 700; color: #888; text-transform: uppercase; margin-bottom: 8px; }
    .sc-size-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 8px; }
    .sc-size-btn { 
        padding: 6px 4px; border: 1px solid #EEE; background: white; border-radius: 8px; font-size: 12px; 
        cursor: pointer; transition: all 0.2s; text-align: center;
    }
    .sc-size-btn:hover { border-color: var(--sc-primary); color: var(--sc-primary); }
    .sc-size-btn.active { background: var(--sc-primary); color: white; border-color: var(--sc-primary); }
    
    .sc-addon-list { 
        display: flex; flex-direction: column; gap: 5px; width: 100%; 
        overflow: visible; max-height: none;
    }
    .sc-addon-item { 
        display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; 
        max-width: 100%; word-wrap: break-word;
    }
    .sc-addon-item span { flex: 1; }
    .sc-addon-item input { accent-color: var(--sc-primary); flex-shrink: 0; }
    
    #smart-chat-body { 
        overflow-x: hidden; 
        overflow-y: auto;
        scrollbar-width: none; 
    }
    #smart-chat-body::-webkit-scrollbar { display: none; }
    .message-content { max-width: 100%; word-wrap: break-word; }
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
        div.innerHTML = `<div class="message-content typing"><div class="dot"></div><div class="dot"></div><div class="dot"></div></div>`;
        chatBody.appendChild(div);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    function hideTyping() {
        const indicator = document.getElementById('typing-indicator');
        if (indicator) indicator.remove();
    }

    async function sendMessage() {
        const message = input.value.trim();
        if (!message) return;

        appendMessage('user', message);
        input.value = '';
        showTyping();

        try {
            const response = await fetch("{{ route('smart-chat.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ message })
            });

            const data = await response.json();
            hideTyping();
            handleSystemResponse(data.system_message);

            // Trigger Navbar Cart Refresh on success
            if (data.system_message.message && (data.system_message.message.includes('কার্টে যুক্ত করা হয়েছে') || data.system_message.message.includes('অর্ডারটি সফলভাবে সম্পন্ন হয়েছে'))) {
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
            appendRedirectMessage(msg.message, msg.metadata);
        } else {
            appendMessage('system', msg.message);
        }
    }

    function appendRedirectMessage(text, data) {
        const container = document.createElement('div');
        container.className = 'message system';
        let html = `
            <div class="message-content">${text}</div>
            <div class="summary-card" style="border-left-color: #00B894;">
                <p style="font-size: 13px; color: #666; margin-bottom: 10px;">অর্ডার আইডি: #${data.order_id}</p>
                <a href="${data.url}" class="sc-btn-primary" style="display: block; text-align: center; text-decoration: none;">Pay Now & Complete Order</a>
            </div>
        `;
        container.innerHTML = html;
        chatBody.appendChild(container);
        chatBody.scrollTop = chatBody.scrollHeight;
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
                            return `<button class="sc-size-btn" onclick="window.SC_SelectSize(this, '${sName}', ${sPrice})">${sName}</button>`;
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
                <div class="sc-card" id="product-card-${p.id}" data-has-sizes="${(p.sizes && p.sizes.length > 0) ? 1 : 0}">
                    <img src="${p.image}" class="sc-card-img" alt="${p.name}">
                    <div class="sc-card-body">
                        <h4 class="sc-card-title">${p.name}</h4>
                        <span class="sc-card-subtitle">${p.restaurant_name}</span>
                        ${sizeOptions}
                        ${addonOptions}
                        <div class="sc-card-footer">
                            <span class="sc-price">৳${p.price}</span>
                            <button class="sc-btn-primary" onclick="window.SC_AddToCart(${p.id}, '${p.name}')">Add to Cart</button>
                        </div>
                        <div id="size-error-${p.id}" style="display:none; color:#FF5252; font-size:12px; margin-top:6px; text-align:center;">
                            ⚠️ অনুগ্রহ করে একটি সাইজ সিলেক্ট করুন।
                        </div>
                    </div>
                </div>
            `;
        });
        container.innerHTML = html;
        chatBody.appendChild(container);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    window.SC_SelectSize = (btn, name, price) => {
        const grid = btn.parentElement;
        grid.querySelectorAll('.sc-size-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        btn.dataset.selected = name;
        btn.dataset.price = price;
    };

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
        const uniqueId = Date.now() + Math.floor(Math.random() * 1000);
        
        let paymentOptions = '';
        if (data.payment_methods && data.payment_methods.length > 0) {
            paymentOptions = `
                <div class="sc-payment-options" style="margin-top: 15px;">
                    <div class="sc-label" style="font-size: 11px;">Select Payment Method:</div>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        ${data.payment_methods.map((pm, index) => `
                            <label class="sc-addon-item" style="background: white; padding: 10px; border-radius: 10px; border: 1px solid #EEE;">
                                <input type="radio" name="payment_method_${uniqueId}" value="${pm.name}" ${pm.name === 'cod' ? 'checked' : ''} onchange="window.SC_UpdatePayment('${pm.name}', ${uniqueId})">
                                <span>${pm.label}</span>
                            </label>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        let html = `
            <div class="message-content">${text.replace(/\n/g, '<br>')}</div>
            <div class="summary-card">
                <div class="summary-total">Total: ৳${data.total}</div>
                ${paymentOptions}
                <div id="sc-card-form-${uniqueId}" style="display:none; margin-top:15px; padding:15px; background:#F0F7FF; border-radius:12px; border:1px solid #D0E5FF;">
                    <div class="sc-label" style="font-size:11px; color:#0056B3;">Credit/Debit Card Details</div>
                    <input type="text" id="sc-card-number-${uniqueId}" placeholder="Card Number (16 digits)" style="width:100%; padding:10px; box-sizing:border-box; border-radius:8px; border:1px solid #BDD9FF; margin-bottom:10px; font-size:13px;" maxlength="16">
                    <div style="display:flex; gap:10px; width:100%;">
                        <input type="text" id="sc-card-expiry-${uniqueId}" placeholder="MM/YY" style="flex:1; min-width:0; padding:10px; box-sizing:border-box; border-radius:8px; border:1px solid #BDD9FF; font-size:13px;" maxlength="5">
                        <input type="text" id="sc-card-cvc-${uniqueId}" placeholder="CVC" style="flex:1; min-width:0; padding:10px; box-sizing:border-box; border-radius:8px; border:1px solid #BDD9FF; font-size:13px;" maxlength="3">
                    </div>
                </div>
                <button class="sc-btn-primary" style="width:100%; margin-top:15px;" onclick="window.SC_ConfirmOrder(${uniqueId})">Confirm & Place Order</button>
            </div>
        `;
        container.innerHTML = html;
        chatBody.appendChild(container);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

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
        const selectedRadio = document.querySelector(`input[name="payment_method_${uniqueId}"]:checked`);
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
        
        let msg = `Confirm order with ${method}`;
        if (method !== 'cod' && method !== 'bank') {
            const cardNumber = document.getElementById('sc-card-number-' + uniqueId).value;
            msg += ` card_number: ${cardNumber}`;
        }
        
        sendMessageText(msg);
    };

    function sendMessageText(text) {
        input.value = text;
        sendMessage();
    }

    window.SC_AddToCart = (id, name) => {
        const card = document.getElementById(`product-card-${id}`);
        const hasSize = parseInt(card.dataset.hasSizes || '0');
        const selectedSizeBtn = card.querySelector('.sc-size-btn.active');
        const selectedSize = selectedSizeBtn ? selectedSizeBtn.dataset.selected : null;
        const selectedSizePrice = selectedSizeBtn ? selectedSizeBtn.dataset.price : 0;

        // Validate: if product has sizes, one must be selected
        const sizeError = document.getElementById(`size-error-${id}`);
        if (hasSize && !selectedSize) {
            if (sizeError) sizeError.style.display = 'block';
            return;
        }
        if (sizeError) sizeError.style.display = 'none';

        const selectedAddons = [];
        card.querySelectorAll('.sc-addon-item input:checked').forEach(input => {
            selectedAddons.push({
                id: input.value,
                name: input.dataset.name,
                price: input.dataset.price
            });
        });

        let msg = `Add ${name} to my cart`;
        if (selectedSize) msg += ` with size ${selectedSize}`;
        if (selectedAddons.length > 0) {
            msg += ` and addons: ${selectedAddons.map(a => a.name).join(', ')}`;
        }

        input.value = msg;
        sendMessage();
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

