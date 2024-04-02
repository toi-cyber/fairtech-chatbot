<template>

        <menu_pc></menu_pc>
        <login_pc />
        <!-- <footer_pc></footer_pc> -->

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

<style ></style>
