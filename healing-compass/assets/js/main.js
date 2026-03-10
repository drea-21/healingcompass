document.addEventListener('DOMContentLoaded', function() {
    // Chatbot Toggle & Initialization
    const chatBtn = document.getElementById('chat-btn');
    
    // Create Chat Window if it doesn't exist
    let chatWindow = document.getElementById('chat-window');
    if (!chatWindow) {
        chatWindow = document.createElement('div');
        chatWindow.id = 'chat-window';
        chatWindow.className = 'chat-window';
        chatWindow.innerHTML = `
            <div class="chat-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="bi bi-robot me-2"></i>
                    <h6 class="mb-0">Aura Assistant</h6>
                </div>
                <button class="btn-close btn-close-white" id="close-chat"></button>
            </div>
            <div class="chat-body d-flex flex-column" id="chat-messages">
                <div class="message-aura">
                    Hello! I'm Aura. How can I assist you with herbal medicine today?
                </div>
            </div>
            <div class="p-3 border-top bg-light">
                <div class="input-group">
                    <input type="text" class="form-control border-0 bg-white" placeholder="Type a message..." id="user-input">
                    <button class="btn btn-link text-primary" id="send-btn"><i class="bi bi-send-fill fs-5"></i></button>
                </div>
            </div>
        `;
        document.body.appendChild(chatWindow);
    }

    const closeChat = document.getElementById('close-chat');
    const chatMessages = document.getElementById('chat-messages');
    const userInput = document.getElementById('user-input');
    const sendBtn = document.getElementById('send-btn');

    if (chatBtn) {
        chatBtn.addEventListener('click', () => {
            chatWindow.style.display = 'flex';
            chatBtn.style.display = 'none';
        });
    }

    if (closeChat) {
        closeChat.addEventListener('click', () => {
            chatWindow.style.display = 'none';
            chatBtn.style.display = 'block';
        });
    }

    const appendMessage = (text, role) => {
        const div = document.createElement('div');
        div.className = role === 'user' ? 'message-user' : 'message-aura';
        div.innerHTML = text;
        chatMessages.appendChild(div);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    };

    if (sendBtn) {
        sendBtn.addEventListener('click', async () => {
            const query = userInput.value.trim();
            if (!query) return;

            appendMessage(query, 'user');
            userInput.value = '';

            // Typing indicator
            const typingDiv = document.createElement('div');
            typingDiv.className = 'message-aura text-muted small italic';
            typingDiv.textContent = 'Aura is thinking...';
            chatMessages.appendChild(typingDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;

            try {
                const response = await fetch('api/chatbot.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ query })
                });
                const data = await response.json();
                
                typingDiv.remove();
                appendMessage(data.reply, 'aura');
            } catch (error) {
                typingDiv.remove();
                appendMessage("I'm sorry, I'm having trouble connecting to my wisdom base.", 'aura');
            }
        });
    }

    if (userInput) {
        userInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendBtn.click();
        });
    }
});

