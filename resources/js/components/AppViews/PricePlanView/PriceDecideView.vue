<template>
    <pricedecide />
</template>

<script lang="js">
import { defineComponent } from 'vue';

import pricedecide from '../../UIComponents/price_plan_components/PriceDecide.vue';


export default defineComponent({
    name: 'PriceDecideView',
    components: {

        pricedecide,

    },
});
</script>

<style scoped></style>