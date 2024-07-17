<template>
  <q-layout view="hhh Lpr fFf" style="background-color: aliceblue;">
    <q-footer elevated class="chat-footer">
      <q-toolbar class="chat-toolbar">
        <q-input v-model="message" placeholder="Type a message" outlined dense class="chat-input"
          @keyup.enter="sendMessage" />
        <q-btn flat dense round :icon="isChatRequesting ? 'pause' : 'send'" @click="sendMessage" class="send-button"
          :disabled="false" />
      </q-toolbar>
    </q-footer>
    <q-page-container>
      <q-page class="">
        <div class="messages-container">
          <div v-for="(msg, index) in messages" :key="index"
            :class="['message-container', { 'message-sent': msg.sent }]">
            <q-chat-message :name="msg.name" :avatar="msg.avatar" :text="msg.text" :sent="msg.sent"
              :stamp="msg.stamp" />
            <img v-if="!msg.sent" :src="getIcon(msg)" alt="audio control" class="audio-icon" @click="toggleAudio(msg)"
              :disabled="isRequesting" />
          </div>
        </div>
      </q-page>
    </q-page-container>
    <div class="q-pa-md row justify-center">
      <q-page-sticky position="top" :offset="[0, 35]">
        <div class="chat-big-icon-box sticky-div">
          <div class="chat-big-icon-set">
            <video class="chat-big-icon" ref="videoPlayer" autoplay loop muted src="/test_video.mp4" playsinline
              webkit-playsinline></video>
          </div>
        </div>
      </q-page-sticky>
    </div>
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
  { name: 'me', avatar: 'https://cdn.quasar.dev/img/avatar4.jpg', text: ['hey, how are you?'], sent: true, stamp: '7 minutes ago' },
  { name: 'Jane', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: ['doing fine, how r you1?'], sent: false, stamp: '4 minutes ago' },
  { name: 'me', avatar: 'https://cdn.quasar.dev/img/avatar4.jpg', text: ['hey, how are you?'], sent: true, stamp: '7 minutes ago' },
  { name: 'Jane', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: ['doing fine, how r you2?'], sent: false, stamp: '4 minutes ago' },
  { name: 'me', avatar: 'https://cdn.quasar.dev/img/avatar4.jpg', text: ['hey, how are you?'], sent: true, stamp: '7 minutes ago' },
  { name: 'Jane', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: ['doing fine, how r you3?'], sent: false, stamp: '4 minutes ago' },
  { name: 'me', avatar: 'https://cdn.quasar.dev/img/avatar4.jpg', text: ['hey, how are you?'], sent: true, stamp: '7 minutes ago' },
  { name: 'Jane', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: ['doing fine, how r you?'], sent: false, stamp: '4 minutes ago' },
  { name: 'me', avatar: 'https://cdn.quasar.dev/img/avatar4.jpg', text: ['hey, how are you?'], sent: true, stamp: '7 minutes ago' },
  { name: 'Jane', avatar: 'https://cdn.quasar.dev/img/avatar3.jpg', text: ['doing fine, how r you?'], sent: false, stamp: '4 minutes ago' },
  // 添加更多消息
]);
const audioMap = new Map(); // 保存播放过的音频
const currentAudio = ref(null); // 当前正在播放的音频实例
const isRequesting = ref(false);
const isChatRequesting = ref(false);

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
    name: 'me',
    avatar: 'https://cdn.quasar.dev/img/avatar4.jpg',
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



const getIcon = (msg) => {
  if (currentAudio.value && currentAudio.value.msg === msg) {
    return 'http://localhost:9000/icons/stop_circle.png';
  } else if (audioMap.has(msg.text[0])) {
    return 'http://localhost:9000/icons/replay.png';
  } else {
    return 'http://localhost:9000/icons/play_circle.png';
  }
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
      const response = await axios.post('/api/texttospeech', {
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
  const url = `/api/openai-stream?question=${encodeURIComponent(question)}&chatModel=4.0&chat_id=l-11ae4b61-d191`;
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
.chat-footer {
  position: fixed;
  bottom: 0;
  width: 100%;
  background-color: #fff;
  box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
}

.chat-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px;
}

.chat-input {
  flex: 1;
  margin-right: 10px;
}

.send-button {
  background-color: #007bff;
  color: white;
}

.messages-container {
  // display: flex;
  // flex-direction: column;
  padding-top: 166px;
}

.message-container {
  display: flex;
  align-items: center;
  // margin-bottom: 10px;
}

.message-sent {
  justify-content: flex-end;
}

.audio-icon {
  width: 24px;
  height: 24px;
  cursor: pointer;
  margin-left: 8px;
}

.audio-icon[disabled] {
  opacity: 0.5;
  cursor: not-allowed;
}

.chat-big-icon-box {
  width: 100%;
  height: fit-content;
  position: relative;
  top: -30px;
}

.chat-big-icon {
  height: 165px;
  width: 165px;
  max-height: 400px;
  border-radius: 50%;
  object-fit: cover;
  box-shadow: 0px 0px 5px 2px #bbb;
}
</style>
