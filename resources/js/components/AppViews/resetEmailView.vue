<template>
  <menu_pc></menu_pc>
  <div class="title_box">
    <h2 size="4">メール変更</h2>
  </div>
  <div class="message_box"><span>新しいメールへの変更を行います。</span></div>
  <br>
  <form class="" @submit.prevent="reset()">
    <span class="textbox-001-label">新しいメール*</span>
    <input type="email" class="textbox-001" name="email" placeholder="abc@legalai.co.jp" required v-model="email1" />
    <span class="textbox-001-label">新しいメール再確認*</span>
    <input type="email" class="textbox-001" name="email" placeholder="abc@legalai.co.jp" required v-model="email2" />
    <div class="underbar"></div>
    <input class="submit-button" type="submit" value="変更する">
  </form>

  <!-- <footer_pc></footer_pc> -->
</template>

<script lang="js">
import { defineComponent } from 'vue';
import menu_pc from '../UIComponents/LogoHeader.vue';
import footer_pc from '../UIComponents/LegalAIFooter.vue';
import setting from '../UIComponents/Setting.vue';
import lawyeredit from '../UIComponents/lawyer_management_components/EditLawyer.vue';
import { mapState } from "vuex";

export default defineComponent({
  name: 'LoginView_pc',
  components: {
    menu_pc,
    footer_pc,
    setting,
    lawyeredit
  },
  data() {
    return {
      email1: '',
      email2: '',
    }
  },
  methods: {

    reset() {
      if (this.email1 !== this.email2) {
        alert('入力したメールが一致しません！'); 
        return;
      }
      this.userupdate();

    },
    userupdate() {
            window.axios.put('/api/users/' + this.user.id, {
                "email": this.email1,
            }).then(({ data }) => {
                
                    console.log("userupdate successful")
                    this.$store.dispatch('auth/login');
                    this.$router.push('/users/setting')

  
            }).catch((response) => {
                // 错误已在拦截器中处理，这里不需要进一步处理
                console.log(response.data.msg)
            })
        },

  },
  computed: {
    ...mapState({
      user: state => state.auth.user
    }),
  },
});
</script>

<style ></style>
