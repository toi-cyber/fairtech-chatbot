<template>
    <div class="container">
        <div class="popup-center-back" v-show="showPopup" id="close"></div>
        <div class="popup" id="popup" v-show="showPopup">
            <div class="popup-title"> {{ message }}</div>

            <div class="spacebox" style="height: 50px;"></div>
            <div class="popup-close-box">
                <a class="defo-link" href="#">
                    <div class="popup-close">閉じる X<img src="images/icon_back_purple.png" alt=""></div>
                </a>
            </div>
        </div>
        <menu_pc></menu_pc>
        <div class="title_box">
            <h2 size="4">ログイン・登録</h2>
        </div>
        <div class="message_box">
            <span> 法律業務資格者登録は7月下旬を予定しています。<br />
                仮登録の受付</span>
            <span>※限定10名まで、法律業務資格者の方のみ登録が可能です。</span>
        </div>
        <form class="emailsubmit" @submit.prevent="register()">

            <label>
                <span class="textbox-001-label">メールアドレスを入力</span>
                <input type="email" class="textbox-001" name="email" placeholder="abc@legalai.co.jp" required
                    v-model="email" />
            </label>

            <div class="spacebox" style="height: 20px;"></div>

            <input class="submit-button" type="submit" value="        登録        ">

        </form>

    </div>
    <footer class="footer">
        <div class="footer-content-box">
            <div class="footer-flex-box">
                <span class="footerfont">© 2023  Legal AI All Rights Reserved.</span>
            </div>
        </div>


    </footer>
</template>
  
  <script lang="js">
 
  import { defineComponent } from 'vue';
  import menu_pc from '../UIComponents/LogoHeader.vue';
  
  export default defineComponent({
    name: 'RegisterEmail',
    data() {
        return {
            email:'',
            message:'',
            showPopup: false,
        }
    },
    components: {
      menu_pc,
    },
    mounted(){
        this.activeMenu=null;

    },
    methods:{
        toggleMenu(menuName) {
      if (this.activeMenu === menuName) {
        this.activeMenu=null;
      } else {
        this.activeMenu=menuName;
      }
    },
        register() {

            window.axios.post('/api/kregister', {
                "email": this.email,
            }).then(({ data }) => {
                console.log(data);
                this.message=data.msg;
                this.showPopup=true;
            }).catch((response) => {
                // 错误已在拦截器中处理，这里不需要进一步处理
                console.log(response)
            })
        },
    }
  
  
    
  });
  </script>
  
  <style scoped>
  .message_box span:last-child {
      color: gray;
      font-size: 0.8em;
      display: block;
  }

.popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);

}
.footerfont{
    color: white;
}

.emailsubmit{
    margin-top: 25px;
}


  </style>