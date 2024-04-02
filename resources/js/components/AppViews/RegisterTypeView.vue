<template>
    <menu_pc></menu_pc>
    <div class="title_box">
        <h2 size="4" style="color:  #8c599b;">ユーザ登録</h2>
    </div>
    <router-link :to="{ name: 'register', params: { type: 'lawyer' } }" class="defo-link">
        <div class="plan-label">
            <div class="plan-labe-inner">
                <div class="plan-name">法律資格者<span style="font-size: 14px;">（弁護士、司法書士、他の法律家）</span></div>
            </div>
            <img class="next-icon" src="/img/register_img/icon_next.png" alt="">
        </div>
    </router-link>
    <br/>
    <router-link :to="{ name: 'register', params: { type: 'user' } }" class="defo-link">
        <div class="plan-label" style="background-color: #868bc3;">
            <div class="plan-labe-inner">
                <div class="plan-name">一般ユーザ</div>
            </div>
            <img class="next-icon" src="/img/register_img/icon_next.png" alt="">
        </div>
    </router-link>
</template>

<script lang="js">
import { defineComponent } from 'vue';
import menu_pc from '../UIComponents/LogoHeader.vue';
import footer_pc from '../UIComponents/LegalAIFooter.vue';
import login_pc from '../UIComponents/Login_pc.vue';


export default defineComponent({
    name: 'LoginView_pc',
    components: {
        menu_pc,
        footer_pc,
        login_pc
    },
    created: function () {
    },
});
</script>

<style >
.plan-name{
    border-right:none !important;
    white-space: nowrap;
}

</style>
