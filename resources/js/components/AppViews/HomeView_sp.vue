<template>
    <div class="home_sp">
        <logo_header />
        <Company_sp />
        <!-- <Footer_sp /> -->
    </div>
</template>


<script lang="js">
import { defineComponent } from 'vue';
import Footer_sp from '../UIComponents/LegalAIFooter.vue';
import Company_sp from '../UIComponents/Company_sp.vue';
import logo_header from '../UIComponents/LogoHeader.vue';

export default defineComponent({
    name: 'HomeSp',
    components: {
        logo_header,
        Footer_sp,
        Company_sp
    },
});
</script>
<style scoped>
</style>