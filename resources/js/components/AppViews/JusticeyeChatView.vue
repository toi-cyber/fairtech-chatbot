<template>
    <div class="container" ref="chatmessage">
    <logo_header />
    <justiceyeChat :scrollToBottom="scrollToBottom"/>
    <!-- <AI_avatarChat v-if="isAIavatar"/> -->
    <a-modal  v-model:visible="visible" @ok="handleOk" @cancel="handleCancel" ok-text="合意する" cancel-text="合意しない" width="auto" class="amodal">
        <template #title>
            Legal AI利用に関する合意事項
        </template>
        <div>
            私はAI(人工知能)であり、人間ではありません。AI弁護士・AI法律家とは、人工知能を用いて法律に関する情報や助言を提供するシステムやツールを指します。
            Legal AIでは、回答精度向上や機能改善を目的として、お客さまの利用履歴（入力された質問および表示された内容、入力されたフィードバックなど）を記録しております。
            私が提供する情報はあくまで基本的な情報であり、特定の個別の事案に対する具体的な法的助言をするものではありません。
            具体的な案件については、必ず適切な法律専門家に相談するようにしてください。当社及びAIが提供する情報に対する責任は負いません。
            更に詳しい<a href="https://www.netscape.co.jp/legalai-disclaimer" style="text-decoration: underline;" target="_blank">免責事項</a>はこちらを参照ください。
            <br>以上を理解し合意した上で本サービスを利用します。
        </div>
        <template #footer>
            <div class="footer-buttons">
           <a-button long @click="handleCancel" >合意しない</a-button><div style="width: 40px;"></div>
           <a-button long @click="handleOk" type="primary">合意する</a-button>
        </div>
        </template>
    </a-modal>
</div>
</template>

<script lang="js">

    import {defineComponent} from 'vue';
    import logo_header from '../UIComponents/LogoHeader.vue';
    import justiceyeChat from '../UIComponents/AIchat.vue';
    // import footer_pc from '../UIComponents/Footer_pc.vue';
    // import AI_avatarChat from '../UIComponents/AI_avatarChat.vue';  
    import axios from "axios";

    export default defineComponent({
        name: 'justiceye',
        components: {
            logo_header,
            justiceyeChat,
            // footer_pc,
            // AI_avatarChat,
        },
        data() {  
            return {
                visible: !(localStorage.getItem('chat-agree') === 'true'),
                isAIavatar:true,
            }      
        },
        mounted() {
            //this.visible = !chatAgree;
            // this.getlawyerinfo();
        },
        methods:{
            handleOk() {
                localStorage.setItem('chat-agree', true);
                this.visible = false;
            },
            handleCancel() {
                this.backHome();
            },
            backHome() {//返回首页
                this.$router.push('/digital/home/' + this.$route.params?.path[0] || '')
            },
            scrollToBottom() {
            this.$nextTick(() => {
                let chatMessage = this.$refs.chatmessage
                chatMessage.scrollTop = chatMessage.scrollHeight;
            });//document.body.scrollTop=window.pageYOffset=
        },
            getlawyerinfo() {
                const lawyerinpath=this.$route.params?.path[1] || '';
                const companyinpath=this.$route.params?.path[0] || '';
                axios.get('/api/lawyerinfo' ,{params: {"uniq_code": companyinpath, "lawyer_id": lawyerinpath}})
                .then(response => {
                    console.log('lawyerinfo', response);
                this.isAIavatar = response.data.lawyer?.lawyer_is_ai_avatar;
                console.log('isAIavatar',this.isAIavatar);

                })
                .catch(error => {
                    this.$router.push({ name: 'home' });
                });
            },

        }
        
    });
</script>

<style  scoped>
.footer-buttons {
    display: flex;           /* 使用弹性盒子布局 */
    justify-content: space-around; /* 两个按钮之间平均分配空间 */
    align-items: center;
}





</style>
