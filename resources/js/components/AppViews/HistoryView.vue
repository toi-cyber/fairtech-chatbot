<template>
    <menu_pc></menu_pc>
    <history></history>
    
    <!-- <footer_pc></footer_pc> -->
</template>

<script lang="js">
import { defineComponent } from 'vue';
import menu_pc from '../UIComponents/LogoHeader.vue';
import footer_pc from '../UIComponents/LegalAIFooter.vue';
import history from '../UIComponents/chathistory.vue';
import lawyeredit from '../UIComponents/lawyer_management_components/EditLawyer.vue';
import {  mapState } from "vuex";

export default defineComponent({
    name: 'LoginView_pc',
    components: {
        menu_pc,
        footer_pc,
        history,
        lawyeredit
    },
    computed: {
    ...mapState({
      user: state => state.auth.user
    }),
  },
});
</script>

<style ></style>
