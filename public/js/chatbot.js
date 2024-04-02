let botkey;
var scripts = document.getElementsByTagName('script');

for (var i = 0, l = scripts.length; i < l; i++) {
    if (scripts[i].src.includes("chatbot") == true) {

            botkey = scripts[i].getAttribute('data-botkey');

            break;
    }
}

var vfShadowRoot;

const extensionHostID = "hw_main_root_container";

let vfMainRootContainer = document.getElementById(extensionHostID);

if (!vfMainRootContainer) {
    vfMainRootContainer = document.createElement("div");
    vfMainRootContainer.setAttribute("id", extensionHostID);
    document.body.appendChild(vfMainRootContainer);
    vfMainRootContainer.attachShadow({
        mode: "open",
    });

    vfShadowRoot = vfMainRootContainer.shadowRoot;

    let vfShadowElement =
        vfMainRootContainer.shadowRoot.getElementById("hw_shadow_main");

    if (!vfShadowElement) {
        // Create a div element
        div = document.createElement("div");
        div.setAttribute("id", "hw_shadow_main");

        vfMainRootContainer.shadowRoot.appendChild(div);

        setTimeout(() => {
            appendData();
        }, 1000);
    }
} else {
    // vfAppendRecordSelectScreen();
    setTimeout(() => {
        appendData();
    }, 1000);
}

var all = ` 
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

.chatbot-toggler {
    position: fixed;
    right: 40px;
    bottom: 35px;
    width: 50px;
    height: 50px;
    color: #fff;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    outline: none;
    border-radius: 50%;
    cursor: pointer;
    background: #724ae8;
}

.chatbot-toggler span {
    position: absolute;
}
.show-chatbot .chatbot-toggler span:first-child,
.chatbot-toggler span:last-child {
    opacity: 0;
}

.show-chatbot .chatbot-toggler span:last-child{
    opacity: 1;
}

.chatbot {
    position: fixed;
    right: 40px;
    bottom: 100px;
    width: 420px;
    transform: scale(0.5);
    opacity: 0;
    pointer-events: none;
    overflow: hidden;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 0 128px 0 rgba(0, 0, 0, 0.1),
        0 32px 64px -48px rgba(0, 0, 0, 0.5);
    z-index: 99999;
}

.show-chatbot .chatbot {
    transform: scale(1);
    opacity: 1;
    pointer-events: auto;
}

.chatbot header {
    background: #724ae8;
    padding: 16px 0;
    text-align: center;
    position: relative;
}

.chatbot header h2 {
    color: #fff;
    font-size: 1.4rem;
}

.chatbot header span{
    position: absolute;
    right: 20px;
    top: 50%;
    color: #fff;
    cursor: pointer;
    display: none;
    transform: translateY(-50%);
}

.chatbot .chatbox {
    height: 510px;
    overflow-y: auto;
    padding: 30px 20px 100px;
}

.chatbox .incoming span {
    height: 32px;
    width: 32px;
    color: #fff;
    align-self: flex-end;
    background: #724ae8;
    text-align: center;
    line-height: 32px;
    border-radius: 4px;
    margin: 0 10px 7px 0;
}

.chatbox .chat {
    display: flex;
}

.chatbox .outgoing {
    margin: 20px 0;
    justify-content: flex-end;
}

.chatbox .chat p {
    color: #fff;
    max-width: 75%;
    white-space:pre-wrap;
    font-size: 0.95rem;
    padding: 12px 16px;
    border-radius: 10px 10px 0 10px;
    background: #724ae8;
}

.chatbox .incoming p {
    color: #000;
    background: #f2f2f2;
    border-radius: 10px 10px 10px 0;
}

.chatbot .chat-input {
    position: relative;
    bottom: 0;
    width: 100%;
    display: flex;
    gap: 5px;
    background: #fff;
    padding: 5px;
    border-top: 1px solid #ccc;
}

.chat-input textarea {
    height: 55px;
    width: 100%;
    max-height:180px;
    border: none;
    outline: none;
    font-size: 0.95rem;
    resize: none;
    padding: 16px 15px 16px 0;
}

.chat-input span {
    align-self: flex-end;
    height: 55px;
    line-height: 55px;
    color: #724ae8;
    font-size: 1.35rem;
    cursor: pointer;
    visibility: hidden;
}

.chat-input textarea:valid~span {
    visibility: visible;
}
@media(max-width:490px){
    .chatbot{
        right: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        border-radius: 0;
    }
    .chatbot .chatbox{
        height: 90%;
    }
    .chatbot header span{
        display: block;
    }
}
</style>

<div id="chat-body">
    <button class="chatbot-toggler" id="chat-button">
        <span class="material-symbols-outlined">?</span>
        <span class="material-symbols-outlined">X</span>
    </button>
    <div class="chatbot">
        <header>
            <h2>Chatbot</h2>
        <span class="close-btn material-symbols-outlined">X</span>

        </header>
        <ul class="chatbox">
            <li class="chat incoming">
                <span class="material-symbols-outlined">AI</span>
                <p>初めまして。何かお困りでしょうか？</p>
            </li>
        </ul>
        <div class="chat-input">
            <textarea placeholder="メッセージを入力" required></textarea>
            <span id="send-btn" class="material-symbols-outlined">send</span>
        </div>
    </div>
</div>
`;

function appendData() {
    let vfShadowElement =
        vfMainRootContainer.shadowRoot.getElementById("hw_shadow_main");

    if (vfShadowElement) {
        vfShadowElement.innerHTML = all;
    }
}

setTimeout(() => {
    const chatInput = vfShadowRoot.querySelector(".chat-input textarea");
    const sendChatBtn = vfShadowRoot.querySelector(".chat-input span");
    const chatBox = vfShadowRoot.querySelector(".chatbox");
    const chatBotToggler = vfShadowRoot.querySelector(".chatbot-toggler");
    const chatBotCloseBtn = vfShadowRoot.querySelector(".close-btn");

    let userMessage;
    const inputInitHeight = chatInput.scrollHeight;

    const createChatLi = (message, className) => {
        let chatLi = document.createElement("li");
        chatLi.classList.add("chat", className);
        let chatContent = className === "outgoing" ? `<p></p>` : `<span class="material-symbols-outlined">AI</span><p></p>`;
        chatLi.innerHTML = chatContent;
        chatLi.querySelector("p").textContent = message;
        return chatLi;
    }

    const generateResponse = (incomingChatLi) => {
        const API_URL = "http://localhost.openai-legal.com/api/chatbot?question=" + userMessage + "&chatModel=4.0&botkey="+botkey;
        const messageElement = incomingChatLi.querySelector("p");
        const eventSource = new EventSource(API_URL);

        let text = ""
        messageElement.textContent = "";
        eventSource.onmessage = function (e) {
            if (e.data == "[DONE]") {
                eventSource.close();
            } else {
                text += e.data;
                messageElement.textContent = text;
            }
        };
        eventSource.onerror = function (e) {
            eventSource.close();
        };
    }

    if (chatInput && sendChatBtn) {
        const handleChat = () => {
            userMessage = chatInput.value.trim();
            chatInput.value = "";
            chatInput.style.height = `${inputInitHeight}px`;
            if (!userMessage) return;
            chatBox.appendChild(createChatLi(userMessage, "outgoing"))
            chatBox.scrollTo(0, chatBox.scrollHeight);
            setTimeout(() => {
                const incomingChatLi = createChatLi("Thinking...", "incoming");
                chatBox.appendChild(incomingChatLi);
                generateResponse(incomingChatLi);
            }, 600)
        }

        sendChatBtn.addEventListener("click", handleChat);

        chatInput.addEventListener("input", () => {
            chatInput.style.height = `${inputInitHeight}px`;
            chatInput.style.height = `${chatInput.scrollHeight}px`;
        })

        chatInput.addEventListener("keydown", (e) => {
            // If Enter key is pressed without Shift key and the window 
            // width is greater than 800px, handle the chat
            if (e.key === "Enter" && !e.shiftKey && window.innerWidth > 800) {
                e.preventDefault();
                handleChat();
            }
        })
    }

    if (chatBotToggler) {
        chatBotToggler.addEventListener("click", () => {
            const chatbot = vfShadowRoot.querySelector("#chat-body");
            chatbot.classList.toggle("show-chatbot");
        })
    }

    if (chatBotCloseBtn) {
        chatBotCloseBtn.addEventListener("click", () => {
            const chatbot = vfShadowRoot.querySelector("#chat-body");
            chatbot.classList.remove("show-chatbot");
        })
    }
}, 1000);

