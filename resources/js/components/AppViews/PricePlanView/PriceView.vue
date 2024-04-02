<template>
<div  class="container">
    <menu_pc></menu_pc>
    <price v-if="$route.meta.showParent"/>
    <router-view></router-view>
    <!-- <footer_pc></footer_pc> -->
</div>
</template>

<script lang="js">
import { defineComponent } from 'vue';
import menu_pc from '../../UIComponents/LogoHeader.vue';
import price from '../../UIComponents/price_plan_components/Price.vue';
import footer_pc from '../../UIComponents/LegalAIFooter.vue';

export default defineComponent({
    name: 'PriceView',
    components: {
        menu_pc,
        price,
        footer_pc,
    },
});
</script>

<style scoped></style>