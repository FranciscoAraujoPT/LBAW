import './bootstrap';
import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: "pusher",
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
});

const user_id = window.user_id;
console.log(user_id);

const currentUserId = window.currentUserId;;
console.log("Deve ser:", currentUserId);

//const user_id = window.user_id;
// Listen for the PostLike event on the notifications channel
window.Echo.private(`notifications.${user_id}`).listen(".update.campaign", (e) => {
    // Notice the dot before post.like, since we defined a custom event name
    console.log("Notification received:", e);
 
    // Get the notification elements
    const notification = document.getElementById("notification");
    const closeButton = document.getElementById("closeButton");
    const notificationText = document.getElementById("notificationText");

    // Display the notification message
    if(notification){

        notificationText.textContent = e.message;
        notification.classList.add("show");
    
        // Add event listener to close button
        closeButton.addEventListener("click", function () {
            notification.classList.remove("show");
        });
    
        // Automatically hide the notification after 5 seconds
        setTimeout(function () {
            notification.classList.remove("show");
        }, 10000);
    }
});


window.loadChats = async function() {
    const response = await fetch('/chats-data');
    const chats = await response.json();
    const list = document.getElementById('chat-list');
    if(!list) return;
    list.innerHTML = '';

    chats.forEach(chat => {

        const div = document.createElement('div');
        div.className = 'chat-item';
        div.setAttribute('data-id',chat.id);
    
        const otherUser = chat.users.find(u => u.id !== currentUserId);
        if (!otherUser) return;
        const name = otherUser ? otherUser.username : 'Utilizador';
        const photo = otherUser.profile_picture 
            ? (otherUser.profile_picture.startsWith('http') 
                ? otherUser.profile_picture 
                : `/storage/${otherUser.profile_picture}`)
            : '/images/default_profile.png';
            
    
        div.innerHTML = `
            <img src="${photo}" class="chat-avatar" alt="${name}">
            <div class="chat-info">
                <strong class="chat-name">${name}</strong>
            </div>
        `;
        div.onclick = (e) => {
            document.querySelectorAll('.chat-item').forEach(i => i.classList.remove('active'));
            div.classList.add('active');
            openChat(chat.id, name);
        };
        list.appendChild(div);
    });
};

window.openChat= async function(chatId, name) {

    if (window.currentChatChannel) {
        window.Echo.leave(window.currentChatChannel);
    }
    window.currentChatChannel = `chat.${chatId}`;
    console.log("Chat atual", currentChatChannel);

    window.Echo.private(window.currentChatChannel)
        .listen(".message.sent", (e) => { 
            console.log("Mensagem recebida em tempo real:", e.message);
            window.renderMessage(e.message);
        });

    document.getElementById('current-chat-id').value=chatId;
    const welcome = document.getElementById('chat-welcome-screen');
    if (welcome) welcome.style.display = 'none';

    const activeChat = document.getElementById('active-chat-container');
    if (activeChat) {
        activeChat.classList.remove('active-chat-hidden');
    }
    const response = await fetch(`/chats/${chatId}/messages`);
    const messages = await response.json();
    
    if (name === 'A carregar...') {
        const item = document.querySelector(`.chat-item[data-id="${chatId}"] .chat-name`);
        if (item) {
            document.getElementById('chat-header-info').innerText = item.innerText;
        }
    } else {
        document.getElementById('chat-header-info').innerText = name;
    }
   
    const container = document.getElementById('messages-container');
    container.innerHTML = '';
    messages.forEach(window.renderMessage);
    document.querySelectorAll('.chat-item').forEach(el => el.classList.remove('active'));
    
    // Tentar encontrar o item na lista e marcar como active
    // Se no loadChats() adicionares algo como: div.setAttribute('data-id', chat.id);
    const selectedItem = document.querySelector(`.chat-item[data-id="${chatId}"]`);
    if (selectedItem) {
        selectedItem.classList.add('active');
    }
};


window.renderMessage = function(msg){
    const container = document.getElementById('messages-container');
    const isMe = msg.id_user === currentUserId;
    const dateObj = new Date(msg.date);
    const today = new Date();
    const timeStr = dateObj.toLocaleTimeString('pt-PT', { hour: '2-digit', minute: '2-digit' });
    const dayStr = dateObj.toLocaleDateString('pt-PT', { day: '2-digit', month: 'short' });
    const isToday = dateObj.toDateString() === today.toDateString();
    const displayDate = isToday ? timeStr : `${dayStr}, ${timeStr}`;
    const row = document.createElement('div');
    row.className = `message-row ${isMe ? 'outgoing' : 'incoming'}`;
    row.innerHTML = `
        <div class="message-bubble">
            ${msg.text}
            <span class="message-time">${displayDate}</span>
        </div>
    `;
    container.appendChild(row);
    container.scrollTop = container.scrollHeight;
}



window.sendMessage = function(){

    const chatId = document.getElementById('current-chat-id').value;
    const text = document.getElementById('msg-input').value;
    
    if (!chatId || !text.trim()) return;
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const socketId = window.Echo.socketId();
    fetch('/messages', {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": token,
            "X-Socket-ID": socketId
        },
        body: JSON.stringify({
            id_chat: chatId,
            text: text
        })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('msg-input').value = ''; 
        renderMessage(data);
    });
    console.log('sendMessage called final');
}

let reportModalInstance = null;

window.openReportModal = function(type, id) {
    const typeInput = document.getElementById('report-type');
    const idInput = document.getElementById('report-target-id');
    const modalTitle = document.querySelector('#reportModal .modal-title');
    const modalElement = document.getElementById('reportModal');

    if (typeInput && idInput && modalElement) {
        typeInput.value = type;
        idInput.value = id;
        modalTitle.innerText = `Report ${type.charAt(0).toUpperCase() + type.slice(1)}`;

        // Reutiliza a instância se já existir, senão cria uma nova
        if (!reportModalInstance) {
            reportModalInstance = new bootstrap.Modal(modalElement);
        }
        reportModalInstance.show();
    }
};
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('chat-list')) {
        window.loadChats();
    }
    const urlParams = new URLSearchParams(window.location.search);
    const chatIdToSelect = urlParams.get('select');
    if (chatIdToSelect) {
        console.log("A tentar selecionar o chat automaticamente:", chatIdToSelect);

        // 2. Precisamos de dar um pequeno tempo para o fetch do loadChats() terminar
        // e os elementos HTML serem criados na lista lateral.
        setTimeout(() => {
            // Tentamos encontrar o elemento na lista que tem o ID do chat
            // Se no teu loadChats() deste um ID ou algo identificável ao elemento:
            const chatElements = document.querySelectorAll('.chat-item');
            
            // Se tiveres uma forma de identificar o chat certo (ex: um data-id)
            // Ou podes simplesmente chamar a função openChat diretamente
            if (typeof window.openChat === 'function') {
                // Chamamos a função para carregar as mensagens e ativar o Pusher
                // O nome passamos como '...' porque ele vai ser carregado no header
                window.openChat(chatIdToSelect, 'A carregar...');
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        }, 800); // 800ms costuma ser suficiente para o fetch inicial
    }
});
