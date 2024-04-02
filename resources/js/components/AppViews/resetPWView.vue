<template>
  <menu_pc></menu_pc>
  <div class="title_box">
    <h2 size="4">パスワード変更</h2>
  </div>
  <div class="message_box"><span>新しいパスワードへの変更を行います。</span></div>
  <br>
  <form class="" @submit.prevent="resetPW()">
    <span class="textbox-001-label">新しいパスワード(英数8文字以上)*</span>
    <input type="password" class="textbox-001" name="password" placeholder="・・・・・・・・" required v-model="password1" />
    <span class="textbox-001-label">新しいパスワード再確認(英数8文字以上)*</span>
    <input type="password" class="textbox-001" name="password" placeholder="・・・・・・・・" required v-model="password2" />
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
      password1: '',
      password2: '',
    }
  },
  methods: {

    resetPW() {
      if (this.password1 !== this.password2) {
        alert('入力したパスワードが一致しません！'); // "两次输入的密码必须一致"
        return;
      }

      axios.post('/api/user/password/update', { "password": this.password1 })
        .then(response => {
          console.log(response.data);
          this.$router.push('/users/setting')
        })
        .catch(error => {
          console.log(error);
        });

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
