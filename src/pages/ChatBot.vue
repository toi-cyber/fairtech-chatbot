<template>
  <q-layout view="hhh Lpr fFf" class="chat-layout">
    <video class="background-video" ref="videoPlayer" autoplay loop muted playsinline webkit-playsinline>
      <source src="/test_video.mp4" type="video/mp4">
    </video>
    <q-footer class="chat-footer">
      <div class="chat-toolbar">
        <div class="input-wrapper">
          <form @submit.prevent="sendMessage" class="input-form">
            <q-input v-model="message" placeholder="メッセージを入力..." borderless dense class="chat-input" />
          </form>
          <q-btn flat dense round :icon="isChatRequesting ? 'pause' : 'send'" @click="sendMessage" class="send-button"
            :disabled="false" />
        </div>
      </div>
    </q-footer>
    <q-page-container class="transparent-container">
      <q-page class="">
        <div class="messages-container">
          <div v-for="(msg, index) in messages" :key="index"
            :class="['message-container', { 'message-sent': msg.sent }]">
            <div :class="['custom-message', msg.sent ? 'custom-message-sent' : 'custom-message-received']">
              <div class="custom-message-text" v-html="convertMarkdownToHtml(msg.text[0])"></div>
            </div>
            <button v-if="!msg.sent"
              :class="['audio-icon', { 'audio-icon-playing': currentAudio && currentAudio.msg === msg }]"
              @click="toggleAudio(msg)"
              :disabled="isRequesting">
              <svg v-if="currentAudio && currentAudio.msg === msg" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="14" y="3" width="5" height="18" rx="1"></rect>
                <rect x="5" y="3" width="5" height="18" rx="1"></rect>
              </svg>
              <svg v-else xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4d5aa9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"></path>
              </svg>
            </button>
          </div>
        </div>
      </q-page>
    </q-page-container>
  </q-layout>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

defineOptions({
  name: 'ChatBot'
});

const message = ref('');
const messages = ref([
  { name: 'Jane', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: ['こんにちは！'], sent: false, stamp: '' },
  // { name: 'me', avatar: 'https://cdn.quasar.dev/img/avatar4.jpg', text: ['hey, how are you?'], sent: true, stamp: '7 minutes ago' },
  // { name: 'Jane', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: ['doing fine, how r you2?'], sent: false, stamp: '4 minutes ago' },
  // { name: 'me', avatar: 'https://cdn.quasar.dev/img/avatar4.jpg', text: ['hey, how are you?'], sent: true, stamp: '7 minutes ago' },
  // { name: 'Jane', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: ['doing fine, how r you3?'], sent: false, stamp: '4 minutes ago' },
  // { name: 'me', avatar: 'https://cdn.quasar.dev/img/avatar4.jpg', text: ['hey, how are you?'], sent: true, stamp: '7 minutes ago' },
  // { name: 'Jane', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: ['doing fine, how r you?'], sent: false, stamp: '4 minutes ago' },
  // { name: 'me', avatar: 'https://cdn.quasar.dev/img/avatar4.jpg', text: ['hey, how are you?'], sent: true, stamp: '7 minutes ago' },
  // { name: 'Jane', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: ['doing fine, how r you?'], sent: false, stamp: '4 minutes ago' },
  // 添加更多消息
]);
const audioMap = new Map(); // 保存播放过的音频
const currentAudio = ref(null); // 当前正在播放的音频实例
const isRequesting = ref(false);
const isChatRequesting = ref(false);

// Markdownを簡易的にHTMLに変換する関数
const convertMarkdownToHtml = (text) => {
  if (!text) return '';

  let html = text;

  // **太字** (見出しの前に処理)
  html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');

  // *斜体*
  html = html.replace(/\*([^\*]+?)\*/g, '<em>$1</em>');

  // ### 見出し (h3)
  html = html.replace(/^### (.+)$/gm, '<div style="font-size: 1.1em; font-weight: bold; margin: 8px 0 4px 0;">$1</div>');

  // ## 見出し (h2)
  html = html.replace(/^## (.+)$/gm, '<div style="font-size: 1.2em; font-weight: bold; margin: 10px 0 6px 0;">$1</div>');

  // # 見出し (h1)
  html = html.replace(/^# (.+)$/gm, '<div style="font-size: 1.3em; font-weight: bold; margin: 12px 0 8px 0;">$1</div>');

  // - リスト
  html = html.replace(/^- (.+)$/gm, '<div style="margin-left: 10px; margin-top: 4px;">• $1</div>');

  // 改行を<br>に変換
  html = html.replace(/\n/g, '<br>');

  return html;
};

const sendMessage = async () => {
  if (isChatRequesting.value) {
    // 中断当前请求
    if (currentSource) {
      currentSource.close();
      isChatRequesting.value = false;
    }
    return;
  }

  if (message.value.trim() === '') return;

  const newMessage = {
    name: '',
    avatar: '',
    text: [message.value],
    sent: true,
    stamp: new Date().toLocaleTimeString()
  };
  messages.value.push(newMessage);
  const question = message.value;
  message.value = '';
  scrollToBottom();
  // 调用API获取回答
  await fetchAnswer(question);
};

const toggleAudio = async (msg) => {
  if (isRequesting.value) return;

  if (currentAudio.value && currentAudio.value.msg === msg) {
    currentAudio.value.audio.pause();
    currentAudio.value = null;
    return;
  }

  if (currentAudio.value) {
    currentAudio.value.audio.pause();
    currentAudio.value = null;
  }

  if (audioMap.has(msg.text[0])) {
    playAudio(msg, audioMap.get(msg.text[0]));
  } else {
    isRequesting.value = true;
    try {
      const response = await axios.post(process.env.API_URL +'/api/texttospeech', {
        text: msg.text[0],
        gender: 'M',
      }, { responseType: 'blob' });

      const blob = new Blob([response.data], { type: response.headers['content-type'] });
      const url = URL.createObjectURL(blob);
      audioMap.set(msg.text[0], url);
      playAudio(msg, url);
    } catch (error) {
      console.error('Error during text-to-speech conversion:', error);
    } finally {
      isRequesting.value = false;
    }
  }
};


let currentSource = null; // 用于保存当前的 EventSource 实例

const fetchAnswer = async (question) => {
  const url = process.env.API_URL + `/api/openai-stream?question=${encodeURIComponent(question)}&chatModel=4.0&chat_id=l-11ae4b61-d191`;
  console.log(url);
  isChatRequesting.value = true;

  try {
    currentSource = new EventSource(url);
    let streamMessage = '';

    currentSource.addEventListener('open', (event) => {
      console.log('Connection was opened.');
      messages.value.push({ name: 'assistant', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: [''], sent: false, stamp: new Date().toLocaleTimeString() });
    }, false);

    currentSource.addEventListener('message', (event) => {
      streamMessage += event.data;
      const lastMessage = messages.value[messages.value.length - 1];
      lastMessage.text[0] = streamMessage;
      scrollToBottom();
      if (event.data === 'アクセス回数が制限を超えました。') {
        currentSource.close();
        isChatRequesting.value = false;
        // 添加相应的处理，例如显示提示信息
        console.log('Access limit exceeded.');
      }
    });

    currentSource.addEventListener('error', (event) => {
      if (event.eventPhase === EventSource.CLOSED) {
        currentSource.close();
        isChatRequesting.value = false;
      }
    });

    currentSource.addEventListener('close', () => {
      isChatRequesting.value = false; // 添加这个事件处理，确保关闭时重置标志位
    });

  } catch (error) {
    console.error('Error during fetching answer:', error);
    isChatRequesting.value = false;
    // 显示错误提示
  }
};



const scrollToBottom = () => {
  // 实现滚动到底部的逻辑，例如：
  setTimeout(() => {
    window.scrollTo(0, document.body.scrollHeight);
  }, 100);
};

const playAudio = (msg, url) => {
  const audio = new Audio();
  audio.src = url;
  audio.playbackRate = 1.3;
  audio.play();
  currentAudio.value = { msg, audio };
  audio.addEventListener('ended', () => {
    currentAudio.value = null;
  });
};
</script>

<style lang="scss" scoped>
.chat-layout {
  position: relative;
  overflow: hidden;
}

.background-video {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: 0;
  opacity: 0.8;
}

.transparent-container {
  background-color: transparent;
  position: relative;
  z-index: 10;
}

.chat-footer {
  position: fixed;
  bottom: 0;
  width: 100%;
  background-color: transparent;
  box-shadow: none;
  border: none;
  z-index: 100;
}

.chat-toolbar {
  display: flex;
  align-items: center;
  padding: 12px 16px;
}

.input-wrapper {
  flex: 1;
  display: flex;
  align-items: center;
  background-color: #f5f5f5;
  border-radius: 24px;
  padding: 8px 12px;
  gap: 8px;
}

.input-form {
  flex: 1;
}

.chat-input {
  flex: 1;
}

.send-button {
  background-color: #4d5aa9;
  color: white;
  min-width: 40px;
  min-height: 40px;
  flex-shrink: 0;
}

.messages-container {
  // display: flex;
  // flex-direction: column;
  padding-top: 60px;
  padding-left: 16px;
  padding-right: 16px;
  padding-bottom: 80px;
}

.message-container {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 12px;
}

.message-sent {
  justify-content: flex-end;
}

.custom-message {
  max-width: 85%;
  word-wrap: break-word;
}

.custom-message-text {
  padding: 10px 16px;
  border-radius: 20px;
  line-height: 1.4;
  white-space: pre-wrap;
}

.custom-message-received .custom-message-text {
  background-color: #e8ebf7;
  color: #333;
}

.custom-message-sent .custom-message-text {
  background-color: #4d5aa9;
  color: white;
}

.audio-icon {
  width: 32px;
  height: 32px;
  cursor: pointer;
  background-color: #e8ebf7;
  border-radius: 50%;
  padding: 6px;
  flex-shrink: 0;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background-color 0.2s;
}

.audio-icon:hover:not([disabled]) {
  background-color: #d5daf0;
}

.audio-icon-playing {
  background-color: #4d5aa9 !important;
}

.audio-icon-playing:hover:not([disabled]) {
  background-color: #3d4a89 !important;
}

.audio-icon[disabled] {
  opacity: 0.5;
  cursor: not-allowed;
}

.audio-icon svg {
  display: block;
}

</style>
