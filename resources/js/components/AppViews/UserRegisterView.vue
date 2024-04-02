<template>
  <div class="container">
  <menu_pc></menu_pc>
  <registerform>
  </registerform>
  <!-- <footer_pc></footer_pc> -->
</div>
</template>

<script lang="js">
import { mapGetters } from 'vuex'
import { Uploader ,showSuccessToast } from 'vant';
import { defineComponent } from 'vue';
import menu_pc from '../UIComponents/LogoHeader.vue';
import footer_pc from '../UIComponents/LegalAIFooter.vue';
import registercon from '../UIComponents/RegisterConfirm.vue';
import registerform from '../UIComponents/UserRegister.vue';



export default defineComponent({
  name: 'RegisterView_pc',
  computed: {
    ...mapGetters('registerDate', ['getRegisterUser','getRegisterLawyer']),
        user() {
        return this.getRegisterUser;
        },
       lawyer(){
        return this.getRegisterLawyer;
       }, 
  },
  components: {
    menu_pc,
    footer_pc,
    registercon,
    registerform,

  },


  
});
</script>

<style >


</style>


