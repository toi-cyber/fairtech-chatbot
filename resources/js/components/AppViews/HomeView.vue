<template>

        <menu_pc></menu_pc>
        <companyedit />
        <!-- <footer_pc></footer_pc> -->

</template>

<script lang="js">
import { defineComponent } from 'vue';
import menu_pc from '../UIComponents/LogoHeader.vue';
// import Home_pc from '../UIComponents/Home_pc.vue';
import footer_pc from '../UIComponents/LegalAIFooter.vue';
import companyedit from '../UIComponents/CompanyEdit.vue';


export default defineComponent({
    name: 'HomePc',
    components: {
        menu_pc,
        footer_pc,
        companyedit
    },
});
</script>

<style scoped></style>
