<template>
<div class="container" ref="chatmessage">
    <menu_pc></menu_pc>
    <freechat :scrollToBottom="scrollToBottom" />
</div>
</template>

<script lang="js">
import { defineComponent } from 'vue';
import menu_pc from '../UIComponents/LogoHeader.vue';
import footer_pc from '../UIComponents/LegalAIFooter.vue';
import freechat from '../UIComponents/FreeChat.vue';


export default defineComponent({
    name: 'FreeView',
    components: {
        menu_pc,
        footer_pc,
        freechat
    },
    created: function () {
    },
    mounted() {
        document.body.style.backgroundColor = '#e5e0ff';
    },
    beforeUnmount() {  // 在Vue 3中，这个钩子函数的名字已经从 beforeDestroy 变为 beforeUnmount
        document.body.style.backgroundColor = '';
    },
    methods:{
        scrollToBottom() {
            this.$nextTick(() => {
                let chatMessage = this.$refs.chatmessage
                chatMessage.scrollTop = chatMessage.scrollHeight;
            });//document.body.scrollTop=window.pageYOffset=
        },
    }
});
</script>

<style scoped>

</style>