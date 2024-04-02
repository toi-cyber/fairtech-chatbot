<template>
    <div class="chatpage">
        <van-sticky :offset-top="90">
            <div class="chat-big-icon-box sticky-div">
                <van-swipe :show-indicators="false" @change="onChange" :initial-swipe="lawyerindex" ref="iconswipe" :lazy-render="true">
                    <van-swipe-item v-for="(showlawyer, index) in lawyerList" :key="showlawyer.lawyer_id">
                        <div class="chat-big-icon-set">
                            <img v-if="!showlawyer?.lawyer_ai_avatar_animations" class="chat-big-icon"
                                :src="showlawyer.lawyer_ai_avatar" alt="">
                            <video v-else class="chat-big-icon" ref="videoPlayer" autoplay loop
                                :src="showlawyer?.lawyer_ai_avatar_animations" playsinline webkit-playsinline></video>
                            <img v-show="lawyer?.is_verified" class="img-license" src="img/chat_img/icon_license.png"
                                alt="" />
                        </div>
                    </van-swipe-item>
                    <template #indicator="{ active, total }">
                        <div class="custom-indicator" style="left: 0;">
                            <img class="nexticon" src="/img/chat_img/arrow-left_purple.png" alt="" decoding="async"
                                @click="prevlawyer" />
                        </div>
                        <div class="custom-indicator" style="right: 0;">
                            <img class="nexticon" src="/img/chat_img/arrow-right_purple.png" alt="" decoding="async"
                                @click="nextlawyer" />
                        </div>
                    </template>
                </van-swipe>
            </div>
        </van-sticky>
        <div class="sticky-icon-box"></div>

        <div class="chat-title-box">
            <div class="chat-title" v-if="lawyer?.lawyer_name">
                <div class="chat-lawyer-name" @click.prevent="lawyerinfo('lawyerinfo')">{{ lawyer?.lawyer_name }}&nbsp;{{
                    lawyer.lawyer_job == 'その他' ? 'AI法律家' : "AI"
                    + lawyer.lawyer_job }}<img src="/img/chat_img/txt_assist.png" style="height:17px;"><span
                        class="chat-chatting">に相談中</span></div>
                <div class="lawyer_specialty" v-if="lawyer.lawyer_specialty">得意分野:<span>{{ lawyer_specialty_span }}</span></div>
            </div>
            <div class="popup-center" id="lawyerinfo" v-bind:class="{ 'active': activeMenu === 'lawyerinfo' }">
                <div class="popup-content" style="text-align: left;">
                    <div ><span class="lawyer-view-box-content-icon-right-name">{{ lawyer.lawyer_name }}</span> <span>{{ lawyer.lawyer_job }}</span></div>
                    <span v-if="lawyer?.job_title">{{ lawyer?.job_title }}</span>
                    <div v-if="lawyer.company?.company_name">{{ lawyer.company?.company_name }}</div>
                    <br>
                    <!-- {{ chatlawyer.company?.company_address }}{{ chatlawyer.company.company_tel_num }} -->
                    <div v-if="lawyer.company?.company_address">{{ lawyer.company?.company_address }}</div>
                    <div v-if="lawyer.company?.company_tel_num">{{ lawyer.company?.company_tel_num }}</div>
                    <br>
                    <p>得意分野<br><span style="color: #8c599b;" v-html="lawyer_specialty"></span></p>
                    <p>自己PR<br><span>{{ lawyer.lawyer_intro }}</span></p><br>
                    <input class="submit-button login-button" type="submit" value="この先生に連絡をとる" @click="toggleContent()" style="">
                </div>
                <div class="popup-content" >
                    <div >
                        <img src="/img/chat_img/icon_tel.png" @click="goCallTel()" style="width: 28px;height: auto;margin-right: 40px;">
                        <img src="/img/chat_img/icon_mail.png" @click="goMail()" style="width: 32px;height: auto;margin-right: 40px;">
<!--
                        <img src="/img/chat_img/icon_line.png" @click="goLine()" style="width: 30px;height: auto;">
-->
                    </div>
                    <div  v-if="lawyer.lawyer_url">
                        マイページ<br>
                        <a :href="lawyer.lawyer_url" style="color: #8c599b;">{{ lawyer.lawyer_url }}</a><br>
                        <vue-qrcode :value="lawyer.lawyer_url"></vue-qrcode>
                    </div>
                </div>
                <div class="spacebox" style="height: 15px;"></div>
            </div>
            <div class="popup-center top-8" id="disclaimer" style="width:260px;" v-bind:class="{ 'active': activeMenu === 'disclaimer' }">
                <div class="popup-content" >
                    <h4 style="padding-bottom: 5px;">免責事項</h4>
                    AIの回答に法的責任は負いません。<br>
                    必ず本物の資格者に相談ください。
                </div>
                <div class="spacebox" style="height: 15px;"></div>
            </div>

        </div>
        <div class="balloon-012" v-if="messages" v-for="(message, index) in messages" :key="index">
            <!--左側の吹き出し-->
            <div class="balloon-012__section" v-if="message.role === 'assistant'">
                <div class="icon-box-par-chat">
                    <div class="balloon-012-iconbox">
                        <img class="balloon-012__img" v-show="lawyer?.lawyer_ai_avatar" :src="lawyer?.lawyer_ai_avatar"
                            alt="" decoding="async" />
                        <img @click="handleMessageClick(message, index)" class="chat_sound_icon" :src="getPlayIcon(index)"
                            alt="">
                    </div>
                </div>
                <div class="ballinkset">
                    <p class="balloon-012__p-02 left" v-html="message.content"></p>
                    <div class="chat-link-box" v-show="!isOnChat(index)">
                        <a class="chat-link disclaimer" v-if="index != 0"><span style="margin: 0;"
                                @click.prevent="lawyerinfo('disclaimer')">免責事項</span></a>
                        <a class="chat-link" v-if="index != 0">
                            <img class="chat-llink-icon" @click="savemessages(index)"
                                src="/img/chat_img/icon_save_purple.png" alt="保存">
                        </a>
                        <!--<a class="chat-link">
                            <img class="chat-llink-icon" src="/img/chat_img/icon_share_purple.png" alt="共有"></a>-->
                    </div>

                    <div class="chat-link-box" v-show="isOnChat(index)">
                        <a class="chat-link" @click="stopEventSource" style="font-size:14px">
                            <img class="chat-llink-icon" src="/img/chat_img/icon_stop.png" style="height:14px;"
                                alt="止める">ストップ</a>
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
.chat-link-box {
    position: relative;  
}

.chat-link.disclaimer {
    position: absolute;
    left: 20px;
}
.top-8{
        padding-top: 8px;
    }
    
</style>


<script>
//import { IconRecord } from '@arco-design/web-vue/es/icon';
import { showDialog, Swipe, SwipeItem, Sticky, showSuccessToast } from 'vant';
import '@vant/touch-emulator';//在web上适配移动端的滑动手势
import axios from 'axios';
import { mapActions, mapState, mapGetters } from "vuex";
import { ref, watch } from 'vue';
import VueQrcode from '@chenfengyuan/vue-qrcode';
// import { is } from '@vee-validate/rules';
export default {
    props: {
        scrollToBottom: {
            type: Function,
            required: true
        }
    },
    components: {
        VueQrcode,
        [Sticky.name]: Sticky,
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
        chaturl(){
            const lawyer_id = this.lawyer.lawyer_id ;
            const company_id = this.lawyer.company_id;
            return window.location.protocol + '//' + window.location.hostname+'/#/AIlawyer/'+company_id+'/'+lawyer_id;
        }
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
    mounted() {
        document.addEventListener('click', this.globalClickHandler);
        this.isSafari = navigator.userAgent.includes("Safari/") && navigator.userAgent.includes("Version/");
        if (!this.user.is_sub) {
            // this.isCompany = true;
            
        }
        this.getTodayChatCon();
        document.body.style.backgroundImage = 'linear-gradient(#FFFFFF, #E1E1E1)';
        this.getLawyerlist();
    },
    beforeUnmount() {
        document.body.style.backgroundImage = '';
    },
    data() {//初始化数据
        return {
            showContentz:false,
            lawyer_specialty_span:'',
            lawyer_specialty: '',
            saveMap:new Map(),
            isSafari: false,
            lawyerindex: 0,
            lawyerList: [],
            authenticated: this.$store.state.auth.authenticated,
            //showAvatar: '',
            composing: false,
            // chatModel: '3.5',
            source: null,
            visible: true,
            streamMessage: '',
            SpeechIndex: -1,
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
            chat_count:0,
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
        copyToClipboard() {
            const el = document.createElement('textarea')
            el.value = this.chaturl
            document.body.appendChild(el)
            el.select()
            document.execCommand('copy')
            document.body.removeChild(el)
            showSuccessToast('Copy successful!！');
            },
        globalClickHandler(e) {
            // 检查点击是否发生在菜单上
            if ( this.activeMenu == 'lawyerinfo'|| this.activeMenu=='disclaimer') {
                this.updateactiveMenu({ activeMenu: null }); // 关闭菜单
            // }else if (!this.$refs?.disclaimer?.contains(e.target) &&  this.activeMenu=='disclaimer') {
            //     this.updateactiveMenu({ activeMenu: null }); // 关闭菜单
            }
        },
        lawyerinfo(menu_name) {
            
            if (this.activeMenu == menu_name) {
                this.updateactiveMenu({ activeMenu: null });
            } else {
                setTimeout(() => {
                this.updateactiveMenu({ activeMenu: menu_name });
            }, 5); // 延迟5毫秒执行
            }
        
    },
        savemessages(messageindex) {
            console.log(this.messages)
            console.log(this.saveMap)
            if (messageindex > 0 && (!this.saveMap.has(messageindex))) {
                
                const question = this.messages[messageindex - 1]?.content
                const answer = this.messages[messageindex]?.content
                axios.post('/api/chat', {
                    lawyer_id: this.lawyer.lawyer_id,
                    question: question,
                    answer: answer
                })
                    .then(({ data }) => {
                        console.log(data);
                        this.saveMap.set(messageindex,data.chat_id)
                        showSuccessToast('保存しました。');
                    })
                    .catch((response) => {
                        console.log(response);
                    });

            } else {
                console.log('already saved')
            }
        },
        toggleContent() {
        this.showContent = !this.showContent;
        },
        nextlawyer() {
            this.$refs.iconswipe.next();
        },
        prevlawyer() {
            this.$refs.iconswipe.prev();
        },
        onChange(index) {
            this.stopEventSource();
            this.lawyer = this.lawyerList[index];
            this.getSpecialtyAndgood(this.lawyer);
            this.messages = [
                { role: 'assistant', content: '初めまして。何かお困りでしょうか？' },
            ];
        },
        goCallTel(){
            if(this.lawyer.phone){
                window.location.href = `tel:`+this.lawyer.phone;
            }
        },
        goMail(){
            //window.location.href = `mailto:`+this.lawyer.lawyer_email;
            window.location.href = `mailto:`+this.lawyer.line_id;//とりあえず、連絡先メールとしてline_idを使用


        },
        goLine(){
            if(this.lawyer.line_id){
                window.open('line://ti/p/'+this.lawyer.line_id, "_blank");
            }
        },
        getTodayChatCon() {
            axios.get('/api/daily-questions-count')
                .then(response => {
                    // 处理响应数据
                    this.chat_count = response.data.count;
                    console.log("chat_count"+this.chat_count)
                })
                .catch(error => {
                    // 处理错误情况
                    console.error('请求出错:', error);
                });
        },
        getLawyerlist() {
            const lawyerinpath = this.$route.params?.path[1] || this.user.lawyer_id;

            if (this.user.role == 'lawyer'||this.user.role == 'admin') {
                axios.get('/api/lawyersbycompanyid', { params: { "company_id": this.user.company_id ,"is_verified":false} })
                    .then(response => {
                        this.lawyerList = response?.data?.lawyers;
                        if (this.lawyerList) {
                            this.lawyerindex = this.lawyerList.findIndex(lawyer => lawyer.lawyer_id == lawyerinpath)
                            if (this.lawyerindex >= 0) {
                                this.lawyer = this.lawyerList[this.lawyerindex];
                                console.log(this.lawyer)
                                this.getSpecialtyAndgood(this.lawyer);
                            } else {
                                console.log('No lawyer found with the provided ID');
                                this.lawyer = null;
                            }
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });
            } else {
                axios.get('/api/alllawyers',{ params: { "is_verified": false } })
                    .then(response => {
                        this.lawyerList = response?.data?.lawyers;
                        if (this.lawyerList) {
                            this.lawyerindex = this.lawyerList.findIndex(lawyer => lawyer.lawyer_id == lawyerinpath)
                            if (this.lawyerindex >= 0) {
                                const end = Math.min(this.lawyerindex + 10, this.lawyerList.length);
                                this.lawyerList = this.lawyerList.slice(this.lawyerindex, end);
                                this.lawyerindex = this.lawyerList.findIndex(lawyer => lawyer.lawyer_id == lawyerinpath);
                                this.lawyer = this.lawyerList[this.lawyerindex];
                                this.getSpecialtyAndgood(this.lawyer);
                            } else {
                                this.lawyerindex=0
                                this.lawyer=this.lawyerList[0]
                                console.log('No lawyer found with the provided ID');
                                //this.lawyer = null;
                            }
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });
            }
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
        // getLawyerByEmail() {
        //     if (this.authenticated) {
        //         axios.get('/api/lawyerinfoByUserId', { params: { id: this.user.id } })
        //             .then(({ data }) => {
        //                 var id = data.lawyer.lawyer_id;
        //                 this.$router.push({ name: 'editlawyer', params: { id: id } });
        //             })
        //             .catch((response) => {
        //                 console.log(response);
        //             });
        //     }
        //     else {
        //         this.$router.push('/login');
        //     }
        // },
        handleOk() {
            this.visible = false;
        },
        handleCancel() {
            this.backHome();
        },
        // getlawyerinfo() {
        //     const lawyerinpath = this.$route.params?.path[1] || this.user.lawyer_id;
        //     const companyinpath = this.$route.params?.path[0] || this.user.company_code; 
        //     axios.get('/api/lawyerinfo', { params: { "uniq_code": companyinpath, "lawyer_id": lawyerinpath } })
        //         .then(response => {
        //             console.log(response.data);
        //             this.lawyer = response.data.lawyer;
        //             console.log(this.lawyer);
        //             this.showAvatar = this.lawyer?.lawyer_ai_avatar;
        //             //getLawyerlist();
        //         })
        //         .catch(error => {
        //             this.$router.push({ name: 'home' });
        //             console.log(error);
        //         });
        // },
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
        getSpecialtyAndgood(lawyer) {
            // 定义映射表
            let valueToText = {
                '1': '#遺産相続',
                '2': '#企業法務・顧問弁護士',
                '3': '#不動産・建築',
                '4': '#交通事故',
                '5': '#離婚・男女問題',
                '6': '#労働問題',
                '7': '#債権回収',
                '8': '#犯罪・刑事事件',
                '9': '#税務訴訟・行政事件',
                '10': '#医療問題',
                '11': '#インターネット問題',
                '12': '#AI・Web3関連',
                '13': '#国際・外国人問題',
                '14': '#借金・債務整理',
                '15': '#詐欺被害・消費者被害',
                '16': '#登記・供託',
                '17': '#簡裁訴訟代理',
                '20': '#契約書作成',
                '21': '#届出・許認可申請',
                '22': '#企業税務',
                '23': '#確定申告',
                '24': '#相続税対策',
                '25': '#決算処理等',
                '26': '#相続・贈与',
                '27': '#内部統制構築',
                '28': '#会計監査',
                '29': '#上場関連',
                '30': '#補助金申請',
                '31': '#労働・社会保険',
                '32': '#給与計算・年金',
                '33': '#特許・商標',
                '34': '#知財調査・訴訟',
                '35': '#国際・外国業務',
                '36': '#その他',
            };

            // 检查哪些选项被选中，并获取相应的文本
            let checkedTexts = [];
            if (lawyer.lawyer_specialty) {

                Object.entries(lawyer.lawyer_specialty).forEach(([key, value]) => {
                    if (value) {
                        checkedTexts.push(valueToText[key]);
                    }
                });
                // 转换为逗号分隔的字符串
                this.lawyer_specialty = checkedTexts.join('     &nbsp;    ');
                this.lawyer_specialty_span=checkedTexts.join(',')
                // 移除所有井号
                this.lawyer_specialty_span = this.lawyer_specialty_span.replace(/#/g, '');
            } else {
                this.lawyer_specialty = ''
                this.lawyer_specialty_span=''
            }
        },
        handleMessageClick(message, index) {//点击播放语音
            console.log(this.lawyer)
            if (this.audio) {
                this.audio.pause();
                this.audio.src = '';
            }
            if (this.SpeechIndex == index) {
                this.SpeechIndex = -1;
                return;
            }
            this.SpeechIndex = index;//当前播放的语音
            axios.post('/api/texttospeech',
                {
                    text: message.content,
                    gender: this.lawyer.lawyer_gender,
                },
                { responseType: 'blob' }
            ).then(response => {
                const blob = new Blob([response.data], { type: response.headers['content-type'] });
                const audio = new Audio();
                audio.src = URL.createObjectURL(blob);
                if (this.audio) {
                    this.audio.pause();
                    this.audio.src = '';
                }
                this.audio = audio;
                this.audio.playbackRate = 1.3;
                this.audio.play();
                this.audio.addEventListener('ended', () => {
                    this.audio.src = '';
                    this.SpeechIndex = -1;
                    // 音频播放完毕后的回调函数
                    // 可以在这里设置新的音频源，重新加载并播放
                });

            })
                .catch(error => {
                    console.error(error);
                    this.SpeechIndex = -1;
                });
            console.log(message.content);
        },
        getPlayIcon(index) {//播放图标
            if (this.SpeechIndex == index) {
                return '/img/register_img/button_stop_big.png';
            } else {
                return '/img/register_img/button_play_big.png';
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
            console.log(this.user.plan_type+'--'+this.chat_count);
            //this.chatnum++;
            if (((this.composing && !this.isSafari) || (this.isSafari && !this.composing)) && e.type != 'click') {//打字中不提交
                this.composing = true;
                return;
            } else if (!this.questionInput || e.isComposing) {//空问题不提交
                //alert('質問を入力してください。');
                return;
            } else if (this.user.plan_type == 'free' && this.chat_count >= 100) {
                // this.activeMenu='needpay';
                // this.updateactiveMenu({ activeMenu: needpay });
                // console.log(this.user.plan_type);
                showDialog({
                    title: '制限回数を超えました。',
                    message: 'この続きをご希望する場合は有料となります。恐れ入りますが、下記ボタンからプランをお選びいただきまして、引き続きご相談ください。',
                    theme: 'round-button',
                    confirmButtonColor: '#8c599b',
                    confirmButtonText: 'プランを選ぶ'
                }).then(() => {
                    this.$router.push('/price');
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
                        vm.getTodayChatCon();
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