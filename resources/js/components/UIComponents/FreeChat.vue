<template>
    <div class="popup-center" id="popup" v-bind:class="{ 'active': isActive }">
        <div class="popup-title"> お試し制限回数を超えました。</div>
        <div class="popup-content">この続きをご希望する場合は有料となります。恐れ
            入りますが、下記ボタンからプランをお選びいただ きまして、引き続きご相談ください。</div>
        <div class="spacebox" style="height: 15px;"></div>
        <input class="submit-button-3" type="submit" value="プランを選ぶ" style="margin-bottom: 14px;"
            @click="navigateToPricePlan">
    </div>
    <div class="chatpage" >
        <van-sticky :offset-top="90">
            <div class="chat-big-icon-box sticky-div" v-if="path != 'ailawyer'">
                <van-swipe :show-indicators="false" @change="onChange" initial-swipe="0" ref="iconswipe" :lazy-render="true">
                    <van-swipe-item v-for="(lawyer, index) in lawyerlist" :key="lawyer.lawyer_id">
                        <div class="chat-big-icon-set">
                            <img v-if="!lawyer?.lawyer_ai_avatar_animations" class="chat-big-icon"
                                :src="lawyer.lawyer_ai_avatar" alt="">
                            <video v-else class="chat-big-icon" ref="videoPlayer" autoplay loop muted
                                :src="lawyer?.lawyer_ai_avatar_animations" playsinline webkit-playsinline></video>
                            <img v-show="lawyer.is_verified" class="img-license" src="img/chat_img/icon_license.png"
                                alt="" />
                        </div>
                    </van-swipe-item>
                    <template #indicator="{ active, total }">
                        <div class="custom-indicator" style="left: 0;">
                            <img class="nexticon" src="/img/chat_img/arrow-left_white.png" alt="" decoding="async"
                                @click="prevlawyer" />
                        </div>
                        <div class="custom-indicator" style="right: 0;">
                            <img class="nexticon" src="/img/chat_img/arrow-right_white.png" alt="" decoding="async"
                                @click="nextlawyer" />
                        </div>
                    </template>
                </van-swipe>
            </div>
            <div class="chat-big-icon-box sticky-div" v-else>
                <div class="chat-big-icon-set">
                    <img v-if="!chatlawyer?.lawyer_ai_avatar_animations" class="chat-big-icon" :src="chatlawyer.lawyer_ai_avatar"
                        alt="">
                    <video v-else class="chat-big-icon" ref="videoPlayer" autoplay loop muted
                        :src="chatlawyer?.lawyer_ai_avatar_animations" playsinline webkit-playsinline></video>
                    <img v-show="chatlawyer.is_verified" class="img-license" src="img/chat_img/icon_license.png" alt="" />
                </div>
                <br>
            </div>
        </van-sticky>
        <div class="sticky-icon-box"></div>
        <div class="chat-title-box">
            <div class="chat-title" v-if="chatlawyer.lawyer_name">
                <div class="chat-lawyer-name" ref="lawyername" @click.prevent="lawyerinfo('lawyerinfo')">{{
                    chatlawyer.lawyer_name }}&nbsp;{{ chatlawyer.lawyer_job == 'その他' ? 'AI法律家' : "AI" +
        chatlawyer.lawyer_job }} <img src="/img/chat_img/txt_tool3.png"
                        style="height:17px; margin-right: -6px; margin-left: -6px;"> <span class="chat-chatting">に相談中</span>
                </div>
                <div v-if="chatlawyer.lawyer_specialty" class="lawyer_specialty">得意分野:<span>{{ lawyer_specialty_span }}</span></div>
            </div>
            <div class="popup-center" id="lawyerinfo" v-bind:class="{ 'active': activeMenu === 'lawyerinfo' }">
                <div class="popup-content" style="text-align: left;">
                    <p>組み込みコード<img class="copy-icon" src="/img/register_img/icon_copy.png" @click="copyToClipboard"></p>
                    <textarea class="chaturl-rounded-input" readonly :value="chaturl"></textarea>
                    <div ><span class="lawyer-view-box-content-icon-right-name">{{ chatlawyer.lawyer_name }}</span><span>{{ chatlawyer.lawyer_job }}</span> </div>
                    <span v-if="chatlawyer?.job_title">{{ chatlawyer?.job_title }}</span>
                    <div v-if="chatlawyer.company?.company_name">{{ chatlawyer.company?.company_name }}</div>
                    <br>
                    <!-- {{ chatlawyer.company?.company_address }}{{ chatlawyer.company.company_tel_num }} -->
                    <div v-if="chatlawyer.company?.company_address">{{ chatlawyer.company?.company_address }}</div>
                    <div v-if="chatlawyer.company?.company_tel_num">{{ chatlawyer.company?.company_tel_num }}</div>
                    <br>
                    <p>得意分野<br><span style="color: #8c599b;" v-html="lawyer_specialty"></span></p>
                    <p>自己PR<br><span>{{ chatlawyer.lawyer_intro }}</span></p><br>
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
                    <div  v-if="chatlawyer.lawyer_url">
                        マイページ<br>
                        <a :href="chatlawyer.lawyer_url" style="color: #8c599b;">{{ chatlawyer.lawyer_url }}</a><br>
                        <vue-qrcode :value="chatlawyer.lawyer_url"></vue-qrcode>
                    </div>
                </div>
                <div class="spacebox" style="height: 15px;"></div>
            </div>

            <div class="popup-center top-8" style="width:260px;" id="disclaimer" v-bind:class="{ 'active': activeMenu === 'disclaimer' }">
                <div class="popup-content">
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
                    <div class="balloon-012-iconbox" v-show="chatlawyer.lawyer_ai_avatar">
                        <img class="balloon-012__img" :src="chatlawyer.lawyer_ai_avatar" alt="" loading="lazy"
                            decoding="async" />
                        <img @click="handleMessageClick(message, index)" class="chat_sound_icon" :src="getPlayIcon(index)"
                            alt="">
                    </div>
                </div>
                <div class="ballinkset">
                    <p class="balloon-012__p-02 left" v-html="message.content"></p>
                    <div class="chat-link" style="margin-left: 20px;" v-show="!isOnChat(index)">
                        <span v-if="index != 0" ref="disclaimer" @click.prevent="lawyerinfo('disclaimer')">免責事項</span>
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
                <p class="balloon-012__p right-02">{{ message.content }}</p>
                <div class="chat-spacer"></div>
            </div>
            <!--右側の吹き出しここまで-->
        </div>

        <footer class="footer">
            <div class="footer-content-box">
                <a><img class="footer-back-icon" src="/img/register_img/icon_send.png" alt="" @click="onSubmit($event)"></a>
                <a @click.prevent="clearmessage"><img id="icon-libra" class="footer-libra-icon"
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

<script>
import axios from 'axios';
import '@vant/touch-emulator';//在web上适配移动端的滑动手势
import { mapActions, mapState, mapGetters } from "vuex";
import { ref, watch } from 'vue';
import { Swipe, SwipeItem, Sticky,showSuccessToast } from 'vant';
import VueQrcode from '@chenfengyuan/vue-qrcode';
export default {
    props: {
        scrollToBottom: {
            type: Function,
            required: true
        }
    },
    components: {
        VueQrcode,
        [Swipe.name]: Swipe,
        [SwipeItem.name]: SwipeItem,
        [Sticky.name]: Sticky,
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
            const lawyer_id = this.chatlawyer.lawyer_id ;
            const company_id = this.chatlawyer.company_id;
            return window.location.protocol + '//' + window.location.hostname+'/#/AIlawyer/'+company_id+'/'+lawyer_id;
        }

    },
    setup() {

        const chatnum = ref(0);
        const show = ref(false);
        const isActive = ref(false);

        const toggleActive = () => {
            isActive.value = true;
        };

        const audio = ref(new Audio());
        watch(chatnum, (newValue) => {
            if (newValue === 4) {
                console.log('number is 4');
            }
        })
        return { show, audio, isActive, toggleActive, chatnum };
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
        document.addEventListener('click', this.globalClickHandler);
        this.path=this.$route.name;
        if(this.path=='ailawyer'){
            console.log(this.$route.name);
            this.getlawyerinfo();
        }else{
            this.getLawyerlist();
        }
        this.isSafari = navigator.userAgent.includes("Safari/") && navigator.userAgent.includes("Version/");
        document.documentElement.scrollTop = 1;
        document.body.style.backgroundColor = '#e5e0ff';
         // 输出 "AIlawyer"
    },

    beforeUnmount() {  // 在Vue 3中，这个钩子函数的名字已经从 beforeDestroy 变为 beforeUnmount
        document.body.style.backgroundColor = '';
        document.removeEventListener('click', this.globalClickHandler);
    },
    data() {//初始化数据
        return {
            showContentz:false,
            // url: 'https://legalai.co.jp',
            lawyerlist: [
                // {name:'理上 正義',
                // lawyer_id:'1',
                // lawyer_ai_avatar:'/img/register_img/ailawer_demo_men.png',
                // lawyer_gender:'M'
                // },{
                // name:'理上 愛子',
                // lawyer_id:'2',
                // lawyer_ai_avatar:'/img/register_img/ailawer_demo.png',
                // lawyer_gender:'F'
                // }
            ],
            Path:'',
            lawyer_specialty_span:'',
            lawyer_specialty: '',
            isSafari: false,
            chatlawyer: {},
            authenticated: this.$store.state.auth.authenticated,
            showAvatar: '',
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
            messages: [
                // { role: 'system', content: systemcontent },
                { role: 'assistant', content: '初めまして。何かお困りでしょうか？' },
            ],
            question: [
                { role: 'system', content: '' },
            ]
        };
    },
    methods: {
        toggleContent() {
      this.showContent = !this.showContent;
    },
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
        getlawyerinfo() {
            const lawyerinpath = this.$route.params?.path[1] || '';
            const companyinpath = this.$route.params?.path[0] || '';
            console.log(lawyerinpath)
            axios.get('/api/lawyerinfo', { params: { "company_id": companyinpath, "lawyer_id": lawyerinpath } })
                .then(response => {
                    
                        this.chatlawyer = response.data.lawyer;
                        this.getSpecialtyAndgood(this.chatlawyer);
                    
                })
                .catch(error => {
                    this.$router.push('/')
                    console.log(error);
                });
        },
        nextlawyer() {
            this.$refs.iconswipe.next();
        },
        prevlawyer() {
            this.$refs.iconswipe.prev();
        },
        getLawyerlist() {
            axios.get('/api/lawyersbycompanyid', { params: { "company_id": 'c-91711b9b-20c4', "is_verified": false } })
                //axios.get('/api/alllawyers', { params: { "is_verified": true } })
                .then(response => {
                    //console.log(response?.data);
                    //  this.lawyerlist = response?.data?.lawyers;
                    if (Array.isArray(response?.data?.lawyers)) {
                        this.lawyerlist = [...this.lawyerlist, ...response?.data?.lawyers];
                    }
                    if (this.lawyerlist.length > 0) {
                        this.chatlawyer = this.lawyerlist[0];
                        this.getSpecialtyAndgood(this.chatlawyer);
                    }
                    else {
                        //console.log('No lawyer found with the provided ID');
                        this.chatlawyer = null;
                    }
                    axios.get('/api/alllawyers', { params: { "is_verified": true } })
                        .then(response => {
                            if (Array.isArray(response?.data?.lawyers)) {
                                this.lawyerlist = [...this.lawyerlist, ...response?.data?.lawyers];
                            }
                        })
                        .catch(error => {
                            console.log(error);
                        });
                })
                .catch(error => {
                    console.log(error);
                });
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

        onChange(index) {
            this.stopEventSource();
            this.chatlawyer = this.lawyerlist[index];
            this.getSpecialtyAndgood(this.chatlawyer);
            this.messages = [
                { role: 'assistant', content: '初めまして。何かお困りでしょうか？' },
            ];
        },
        clearmessage() {
            this.stopEventSource();
            this.messages = [
                { role: 'assistant', content: '初めまして。何かお困りでしょうか？' },
            ];
        },
        ...mapActions("chatinfo", {
            updateactiveMenu: "updateactiveMenu",
        }),
        navigateToPricePlan() {
            this.$router.push('/price');
        },
        handleOk() {
            this.visible = false;
        },
        handleCancel() {
            this.backHome();
        },
        toggleMenu(menuName) {
            if (this.activeMenu === menuName) {
                this.updateactiveMenu({ activeMenu: null });
            } else {
                this.updateactiveMenu({ activeMenu: menuName });
            }
        },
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
                    gender: this.chatlawyer.lawyer_gender || 'M',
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
                    //console.error(error);
                    this.SpeechIndex = -1;
                });
            // console.log(message.content);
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
                // console.log("EventSource connection closed.");
            }
        },
        goCallTel(){
            if(this.chatlawyer.phone){
                window.location.href = `tel:`+this.chatlawyer.phone;
            }
            

        },
        goMail(){
            //window.location.href = `mailto:`+this.chatlawyer.lawyer_email;
            window.location.href = `mailto:`+this.chatlawyer.line_id;//とりあえず、連絡先メールとしてline_idを使用

        },
        goLine(){
            if(this.chatlawyer.line_id){
                // window.open('line://ti/p/'+this.chatlawyer.line_id, "_blank");
                const encodedLineId = encodeURIComponent(this.chatlawyer.line_id);
                window.open('https://line.me/R/ti/p/' + encodedLineId, "_blank");
                // window.open(' https://line.me/R/ti/p/'+this.chatlawyer.line_id, "_blank");
               
            }
        },
        async onSubmit(e) {//提交问题
            console.log(e);
            //this.chatnum++;//次数限制暂时取消
            if (((this.composing && !this.isSafari) || (this.isSafari && !this.composing)) && e.type != 'click') {//打字中不提交
                this.composing = true;
                return;
            } else if (!this.questionInput || e.isComposing) {//空问题不提交
                //alert('質問を入力してください。');
                return;
            } else if (this.chatnum >= 10) {
                //console.log(this.chatnum);
                this.toggleActive();
                this.isCompany = true;
                return;
            }

            this.scrollToBottom()
            this.isCompany = true;
            const vm = this;
            this.isloading = true;
            this.messages.push({ role: 'user', content: this.questionInput });
            const url = '/api/openai-stream?question=' + this.questionInput + '&chatModel=' + this.gptmodel+'&chat_id='+this.chatlawyer.lawyer_id;
            //console.log(url);
            this.questionInput = '';
            try {
                this.source = new EventSource(url);//创建一个EventSource对象
                this.source.addEventListener('open', function (event) {
                    //console.log('Connection was opened.');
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
                        vm.source.close();
                        vm.streamMessage = '';
                        vm.isCompany = false;
                    }
                });
                this.isloading = false;
            } catch (error) {
                //console.error(error);
                alert(error.message);
                this.isloading = false;
                this.isCompany = false;
            }



        },
    },
};
</script>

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
/* .sticky-icon-box{
    height: 30px;
} */
.footer-libra-icon{
    width:22px ;
    height: 22px;
}
.chat_sound_icon{
    width: 30px;
    height: 30px;
}
.top-8{
        padding-top: 8px;
    }
    
</style>