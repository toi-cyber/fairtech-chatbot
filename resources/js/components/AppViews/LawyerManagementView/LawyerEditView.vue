<template>
    <lawyeredit />
</template>

<script lang="js">
import { defineComponent } from 'vue';
import menu_pc from '../../UIComponents/LogoHeader.vue';
import lawyeredit from '../../UIComponents/lawyer_management_components/EditLawyer.vue';
import footer_pc from '../../UIComponents/LegalAIFooter.vue';


export default defineComponent({
    name: 'LawyerEditView',
    components: {
        menu_pc,
        lawyeredit,
        footer_pc,
    },
});
</script>

<style scoped></style>
