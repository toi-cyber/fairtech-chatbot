<template>
  <div>
    <div class="title_box">
      <h2 size="4" style="color: #8c599b;">ログイン・登録</h2>
    </div>
    <form class="" @submit.prevent="login">
      <label>
        <span class="textbox-001-label" style="font-weight: bold;">メールアドレス（ログインID）</span>
        <input type="email" class="textbox-001-2" name="email" v-model="model.email" placeholder="abc@legalai.co.jp"
          required />
      </label>

      <label>
        <span class="textbox-001-label" style="font-weight: bold;">パスワード(英数8文字以上)</span>
        <input type="password" class="textbox-001-2" name="password" v-model="model.password" placeholder="・・・・・・・・"
          required />
      </label>
      <br/>
        <van-checkbox v-model="model.rememberMe" checked-color="#8c599b">パスワードを記憶する</van-checkbox>

      <div class="spacebox" style="height: 22px;"></div>
      <input class="submit-button login-button" type="submit" value="ログイン" style="">
      <div class="login-link-box">
<!--
        <a class="login-link-box-link1" > IDをお忘れの方 >　　　</a>
-->
        <a class="login-link-box-link1" >パスワードをお忘れの方 ></a>
      </div>
      <div class="spacebox" style="height: 22px;"></div>
      <router-link :to="registerPath" class="submit-button-2-light">新規会員登録</router-link>
      <div class="login-link-box">
        ※初めての方は<a class="login-link-box-link2"  style="">こちら</a>から
      </div>
    </form>
  </div>
</template>

<style >

</style>
  
<script>
import {Checkbox  } from 'vant';
import { status } from '@/constants/index.js';
import { mapActions, mapState} from 'vuex'
export default {
  components: {
        [Checkbox.name]: Checkbox,
    },
  computed: {
    registerPath() {
      return '/users/registertype';
    },
    ...mapState({
      user: state => state.auth.user
    }),
  },
  created() {
    if (localStorage.getItem('rememberMe')) {
      this.model.email = localStorage.getItem('username');
      this.model.password = atob(localStorage.getItem('password'));  // 使用atob进行Base64解码
      this.model.rememberMe = true;
    }
  },
  data() {
    return {
      model: {
        email: '',
        password: '',
        rememberMe:false
      }
    }
  },
  mounted(){
    if(this.$route.query.stage){
      console.log(this.$route.query.stage);
      this.toggleMenu(this.$route.query.stage);
    }

  },
  methods: {
    toggleMenu(menuName) {
      if (this.activeMenu === menuName) {
        this.updateactiveMenu({activeMenu:null});
      } else {
        this.updateactiveMenu({activeMenu:menuName});
      }
    },
    ...mapActions({
      signIn: 'auth/login'
    }),
    ...mapActions("chatinfo",{
      updateGPTmodel: "updateGPTmodel",
      updateactiveMenu:"updateactiveMenu",
    }),
    login() {
      // Your login logic here
      window.axios.post('/login', { 'email': this.model.email, 'password': this.model.password }).then(({ data }) => {
        if (data.status === status.RES_JSON_STATUS_NORMAL) {
          if (this.model.rememberMe) {
        localStorage.setItem('username', this.model.email);
        localStorage.setItem('password', btoa(this.model.password));  // 使用btoa进行Base64编码
        localStorage.setItem('rememberMe', this.model.rememberMe);
      } else {
        localStorage.removeItem('username');
        localStorage.removeItem('password');
        localStorage.removeItem('rememberMe');
          console.log("login successful");}
          this.signIn().then(() => {
            localStorage.setItem('chat-agree', false);

            this.$router.push('/AIchatbot/'+this.user.company_code+'/'+this.user.lawyer_id)
          })
        }
      }).catch((response) => {
        // 错误已在拦截器中处理，这里不需要进一步处理
        console.log(response.data.msg)
      })
    }
  }
}
</script>
  