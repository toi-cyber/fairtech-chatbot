<template>

    <menu_pc></menu_pc>
    <lawyerList v-if="$route.meta.showParent"/>
    <router-view></router-view>
    <!-- <footer_pc></footer_pc> -->

</template>

<script lang="js">
import { defineComponent } from 'vue';
import menu_pc from '../../UIComponents/LogoHeader.vue';
import lawyerList from '../../UIComponents/lawyer_management_components/LawyerList.vue';
import footer_pc from '../../UIComponents/LegalAIFooter.vue';


export default defineComponent({
    name: 'LawyerListView',
    components: {
        menu_pc,
        lawyerList,
        footer_pc,
    },
});
</script>

<style scoped></style>
