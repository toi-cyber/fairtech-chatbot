<template>
    <div class="chatpage">
        <van-sticky :offset-top="90">
            <div class="chat-big-icon-box">
                <div class="chat-big-icon-set">
                    <!-- <a-spin :loading="isloading" tip="This may take a while..."  dot > -->
                    <div class="loading-container">
                        <van-loading size="44px"  v-show="isloading" color="#8c599b" vertical>loading...</van-loading>
                    </div>
                    <img v-if="!lawyer?.lawyer_ai_avatar_animations" v-show="!isAnswerVideo" class="chat-big-icon"
                        :src="lawyer.lawyer_ai_avatar" alt="">
                    <video v-else v-show="!isAnswerVideo" class="chat-big-icon" ref="videoPlayer" autoplay loop
                        :src="lawyer?.lawyer_ai_avatar_animations" playsinline webkit-playsinline></video>
                    <video class="chat-big-icon" v-show="isAnswerVideo" @canplay="onCanPlay" autoplay :src="videoSrc"
                        ref="answerPlayer" playsinline webkit-playsinline></video>
                    <!-- </a-spin> -->
                </div>
            </div>
        </van-sticky>
        <div class="sticky-icon-box"></div>
        <div class="chat-title-box">
            <div class="chat-title">
                <div class="chat-lawyer-name">{{ lawyer.lawyer_name }}&nbsp;{{ lawyer.lawyer_job == 'その他' ? 'AI法律家' : "AI" + lawyer.lawyer_job }}<span class="chat-chatting">に相談中</span></div>
            </div>
        </div>
        <div class="balloon-012" v-if="messages" v-for="(message, index) in messages" :key="index">
            <!--左側の吹き出し-->
            <div class="balloon-012__section" v-if="message.role === 'assistant'">

                <div class="icon-box-par-chat">
                    <div class="balloon-012-iconbox" v-show="lawyer?.lawyer_ai_avatar">
                        <img class="balloon-012__img" :src="lawyer?.lawyer_ai_avatar" alt="" loading="lazy"
                            decoding="async" />
                        <img @click="handleMessageClick(message, index)" class="chat_sound_icon" :src="getPlayIcon(index)"
                            alt="" v-if="index !== onPalyIndex">
                    </div>
                </div>
                <div class="ballinkset">
                    <p class="balloon-012__p-02 left" v-html="message.content"></p>
                    <div class="chat-link-box" v-show="!isOnChat(index)">
                        <a class="chat-link">
                            <img class="chat-llink-icon" src="/img/chat_img/icon_save_purple.png" alt="保存"></a>
<!--
                        <a class="chat-link">
                            <img class="chat-llink-icon" src="/img/chat_img/icon_share_purple.png" alt="共有"></a>
-->
                    </div>
                    <div class="chat-link-box" v-show="isOnChat(index)">
                        <a class="chat-link" @click="stopEventSource" style="font-size:14px">
                            <img class="chat-llink-icon" src="/img/chat_img/icon_stop.png" style="height:14px;" alt="止める">ストップ</a>
                    </div>
                </div>
            </div>
            <!--左側の吹き出しここまで-->
            <!--右側の吹き出し-->
            <div class="balloon-012__section" v-if="message.role === 'user'">
                <p class="balloon-012__p right">{{ message.content }}</p>
                <div class="chat-spacer"></div>
            </div>
            <!--右側の吹き出しここまで-->

        </div>

        <footer class="footer">
            <div class="footer-content-box">
                <a><img class="footer-back-icon" src="/img/register_img/icon_send.png" alt="" @click="onSubmit($event)"></a>
                <a v-if="authenticated" @click.prevent="toggleMenu('')"><img id="icon-libra" class="footer-libra-icon"
                        src="/img/chat_img/icon_plus_big.png" alt=""></a>
                <form class="search-form-003" @submit.prevent="onSubmit($event)">
                    <label>
                        <input :disabled="isCompany" type="text" placeholder="メッセージを入力" v-model="questionInput"
                            @keydown.enter="onSubmit($event)" @compositionstart="composing = true"
                            @compositionend="composing = false">
                    </label>
                    <img class="footer-chat-mic-icon" src="/img/register_img/icon_mic.png" alt="">
                    <button type="submit"></button>
                </form>
            </div>
        </footer>
        <div class="footer-box"></div>
    </div>
</template>

<style scoped>

.balloon-012__img {
      height: 45px;
      width: 45px; 
      object-fit: cover;
  }
.chat-big-icon{
    object-fit: cover;
}
.chatpage{
    height:80vh;
    margin-top: -25px;
}
.chat_sound_icon{
    width: 30px;
    height: 30px;
}

.footer-libra-icon{
    width:22px ;
    height: 22px;
}

.loading-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
</style>
<script setup>
import { Loading as VanLoading, Col as VanCol, Row as VanRow, Icon as VanIcon,Sticky as VanSticky,Tag as VanTag } from 'vant';//引入vant组件
</script>


<script>

import { IconRecord } from '@arco-design/web-vue/es/icon';
import { showDialog, Swipe, SwipeItem } from 'vant';
import '@vant/touch-emulator';//在web上适配移动端的滑动手势
import axios from 'axios';
import { mapActions, mapState, mapGetters } from "vuex";
import { ref, watch } from 'vue';

export default {
    props: {
     scrollToBottom: {
      type: Function,
      required: true
    }
  },
    components: {
        //IconRecord,
        [Swipe.name]: Swipe,
        [SwipeItem.name]: SwipeItem,
    },
    computed: {
        ...mapGetters('chatinfo', ['getGPTmodel', 'getactiveMenu']),
        activeMenu() {
            return this.getactiveMenu;
        },
        gptmodel() {
            return this.getGPTmodel;
        },
        ...mapState({
            user: state => state.auth.user
        }),
    },
    setup() {
        const chatnum = ref(0);
        const show = ref(false);
        const audio = ref(new Audio());
        watch(chatnum, (newValue) => {
            if (newValue === 4) {
                console.log('number is 4');
            }
        })
        return { show, audio };
    },
    created() {
        window.addEventListener('beforeunload', function (event) {
            if (this.audio) {
                this.audio.pause();
                this.audio.src = '';
            }
            // 在这里使用 event.preventDefault() 可以阻止网页刷新
        });
    },
    mounted() {//页面加载完成后，自动滚动到底部
        document.body.style.backgroundImage = 'linear-gradient(#FFFFFF, #E1E1E1)';
        this.isSafari=navigator.userAgent.includes("Safari/") && navigator.userAgent.includes("Version/");
        this.scrollToBottom();
        this.getlawyerinfo();
    },
    beforeUnmount() {  
        document.body.style.backgroundImage = '';
    },
    data() {//初始化数据
        return {
            isSafari:false,
            videoMap:new Map(),
            isAnswerVideo: false,
            lawyerindex: 0,
            lawyerList: [],
            authenticated: this.$store.state.auth.authenticated,
            //showAvatar: '',
            composing: false,
            // chatModel: '3.5',
            source: null,
            isVideo: false,
            face: '',//头像
            voice: '',//语音
            text: '',// 文字
            videoSrc: '',
            streamMessage: '',
            onPalyIndex: -1,
            isCompany: false,
            logopath: '',
            path: '',
            title: '',
            content: '',
            isloading: false,
            questionInput: '',
            result: '',
            vm: null,
            lawyer: '',
            messages: [
                // { role: 'system', content: systemcontent },
                { role: 'assistant', content: '初めまして。何についてのご相談でしょうか？' },
            ],
            question: [
                { role: 'system', content: '' },
            ]
        };
    },
    methods: {
        async playDefault() {//播放默认视频
            this.onPalyIndex = -1;
            //this.videoSrc=this.lawyer?.lawyer_ai_avatar_animations;
            this.isAnswerVideo = false;
            await this.$nextTick();
            if(this.$refs.videoPlayer){
                this.$refs.videoPlayer.play();
            }
         },
        onCanPlay() {
            console.log("ビデオを再生する");
            this.isloading=false;
            this.isAnswerVideo = true;
            if (this.$refs.answerPlayer) {
            this.$refs.answerPlayer.play();
            this.$refs.answerPlayer.addEventListener("ended", () => {
                // 视频播放结束
                this.playDefault();
                this.videoSrc = '';
            });
            }
            },

            onVideoEnd() {
                console.log('视频播放完毕');
                this.playDefault();
                this.videoSrc = '';
            },
        onChange(index) {
            this.lawyer = this.lawyerList[index];
            this.messages = [
                { role: 'assistant', content: '初めまして。何かお困りでしょうか？' },
            ];
        },
        ...mapActions("chatinfo", {
            updateactiveMenu: "updateactiveMenu",
        }),
        toggleMenu(menuName) {
            if (this.activeMenu === menuName) {
                this.updateactiveMenu({ activeMenu: null });
            } else {
                this.updateactiveMenu({ activeMenu: menuName });
            }
        },
        getlawyerinfo() {
            const lawyerinpath=this.$route.params?.path[1] || '';
            const companyinpath=this.$route.params?.path[0] || '';
        axios.get('/api/lawyerinfo' ,{params: {"uniq_code": companyinpath, "lawyer_id": lawyerinpath}})
        .then(response => {
          this.lawyer = response.data.lawyer;
          console.log(this.lawyer);
          //this.videoSrc=this.lawyer?.lawyer_ai_avatar_animations;
          //this.setupVideoPlayer();
        })
        .catch(error => {
            this.$router.push({ name: 'home' });
            console.log(error);
        });
      },

        handleCancel() {
            this.backHome();
        },

        // scrollToBottom() {
        //     this.$nextTick(() => {
        //         let chatMessage = this.$refs.chatmessage
        //         document.documentElement.scrollTop = chatMessage.scrollHeight;
        //     });//document.body.scrollTop=window.pageYOffset=
        // },
        isOnChat(index) {
            if (index == this.messages.length - 1 && this.isCompany) {
                return true
            } else {
                return false
            }
        },
        handleMessageClick(message, index) {//点击播放视频
            this.isAnswerVideo = false;
            this.videoSrc = '';
            this.isloading=true;
            this.isVideo = true;
            this.onPalyIndex = index;//当前播放的语音索引
            this.videoRequest(message.content,index);
            console.log(message.content);
        },
        async videoRequest(message,index) {
            if (this.lawyer?.lawyer_ai_avatar === "") {
                return false;
            }
            if(this.videoMap.has(index)){
                console.log(" video find successful");
                this.videoSrc = this.videoMap.get(index);
                return this.videoSrc;
            }
            try {//get-avatar-video-animations
                const response = await window.axios.post('/api/get-avatar-video/'+this.lawyer.company_id, {
                "lawyer_id": this.lawyer?.lawyer_id,
                "lawyer_answer": message,
                });
                console.log(response);
                if (response.data.status === 1) {
                console.log("create video successful");
                this.videoMap.set(index,response.data.video_url)
                this.videoSrc = response.data.video_url;
                //this.playLoaded(this.videoSrc);
                //this.isloading=false;
                return response.data.video_url;
                } else {
                this.isloading=false;
                return false;
                }
            } catch (error) {
                this.onPalyIndex = -1;
                this.isloading=false;
                console.log("2222Create video error in laravel level.");
                return false;
            }
            },
        getPlayIcon(index) {//播放图标
            if (this.onPalyIndex == index) {
                return '/img/register_img/button_stop.png';
            } else {
                return '/img/register_img/button_play.png';
            }
        },
        getHeadClass(message) {
            const isUser = message.role === 'user';
            return isUser ? '' : 'badge text-bg-info';
        },
        pageBack() {//返回上一页
            this.stopEventSource();
            this.$router.go(-1);
        },
        backHome() {//返回首页
            this.stopEventSource();
            this.$router.push('/digital/home/' + this.$route.params?.path[0] || '')
        },
        stopEventSource() {
            if (this.source) {
                this.source.close();
                this.streamMessage = '';
                this.isCompany = false;
                console.log("EventSource connection closed.");
            }
        },
        async onSubmit(e) {//提交问题
            //this.chatnum++;
            if (((this.composing && !this.isSafari )||(this.isSafari && !this.composing))&& e.type!='click') {//打字中不提交
                this.composing=true;
                return;
            } else if (!this.questionInput || e.isComposing) {//空问题不提交
                //alert('質問を入力してください。');
                return;
            } else if (this.lawyer.lawyer_ai_plan == 'free' && this.chatnum >= 4) {
                showDialog({
                    title: '制限回数を超えました。',
                    message: 'この続きをご希望する場合は有料となります。恐れ入りますが、下記ボタンからプランをお選びいただきまして、引き続きご相談ください。',
                    theme: 'round-button',
                    confirmButtonColor: '#8c599b',
                    confirmButtonText: 'プランを選ぶ'
                }).then(() => {
                    //onclose
                });
                return;
            }
            this.scrollToBottom()
            this.isCompany = true;
            const vm = this;
            this.isloading = true;
            this.messages.push({ role: 'user', content: this.questionInput });
            const url = '/api/openai-stream?question=' + this.questionInput + '&chatModel=' + this.gptmodel+'&chat_id='+this.lawyer.lawyer_id;
            console.log(url);
            this.questionInput = '';
            try {
                this.source = new EventSource(url);//创建一个EventSource对象
                this.source.addEventListener('open', function (event) {
                    console.log('Connection was opened.');
                    vm.isCompany = true;
                    vm.messages.push({ role: 'assistant', content: vm.streamMessage });
                }, false);
                this.source.addEventListener('message', function (event) {
                    vm.streamMessage = vm.streamMessage + event.data;
                    const lastMessage = vm.messages[vm.messages.length - 1];
                    // 修改 content 属性
                    lastMessage.content = vm.streamMessage;
                    vm.scrollToBottom()
                });
                this.source.addEventListener('error', function (event) {
                    if (event.eventPhase == EventSource.CLOSED) {
                        console.log('Connection was closed.');
                        vm.source.close();
                        vm.streamMessage = '';
                        vm.isCompany = false;
                    }
                });
                this.isloading = false;
            } catch (error) {
                console.error(error);
                alert(error.message);
                this.isloading = false;
                this.isCompany = false;
            }
        },
    },
};
</script>