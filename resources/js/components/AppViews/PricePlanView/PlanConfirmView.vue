<template>
    <planconfirm />
</template>

<script lang="js">
import { defineComponent } from 'vue';

import planconfirm from '../../UIComponents/price_plan_components/PlanConfirm.vue';


export default defineComponent({
    name: 'PriceDecideView',
    components: {

        planconfirm,

    },
});
</script>

<style scoped></style>