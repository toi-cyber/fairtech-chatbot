<template>
    <div class="title_box">
        <h2 size="4">一般ユーザ登録</h2>
    </div>

    <form class="" @submit.prevent="register()">
        <div style="display: flex; justify-content: space-between;">
            <label style="flex: 1; margin-right: 10px;">
                <span class="textbox-001-label">姓*</span>
                <input type="text" class="textbox-001" name="name" placeholder="理上" required v-model="user.lastname" style="width: 80%; box-sizing: border-box;"/>
            </label>
            <label style="flex: 1;">
                <span class="textbox-001-label">名*</span>
                <input type="text" class="textbox-001" name="name" placeholder="正義" required v-model="user.firstname" style="width: 80%; box-sizing: border-box;" />
            </label>
        </div>
        <label>
            <span class="textbox-001-label">メールアドレス（ログインID）*</span>
            <input type="email" class="textbox-001" name="email" placeholder="abc@legalai.co.jp" required
                v-model="user.email" />
        </label>

        <label>
            <span class="textbox-001-label">パスワード(英数8文字以上)*</span>
            <input type="password" class="textbox-001" name="password" placeholder="・・・・・・・・" required
                v-model="user.password" />
        </label>



        <div class="radio-label-box">
            <label class="radio-label">
                <input type="radio" name="gender" value="M" required v-model="lawyer.lawyer_gender" />
                <span class="radio-text">男性</span>
            </label>
            <label class="radio-label">
                <input type="radio" name="gender" value="F" v-model="lawyer.lawyer_gender" />
                <span class="radio-text">女性</span>
            </label>
        </div>

        <div class="spacebox" style="height: 20px;"></div>
        <!-- <div class="back-icon-box" style="margin-bottom: 0;">
                    <a href="#"><img class="back-icon" src="/img/register_img/icon_return.png" alt=""></a>
                    <div class="back-icon-label">入力内容を修正する</div>
                </div> -->
        <div class="underbar"></div>
        <div class="center-box">
            <div class="textbox-001-label">
                下記規約に同意の上、会員登録をお願いします。
            </div>
            <input id="checkbox" class="checkbox" type="checkbox" required>
            <label for="checkbox" class="message_box"><a href="https://netscape.co.jp/legalai-terms" target="_blank" class="message_box">利用規約</a>に同意する</label>
        </div>

        <input class="submit-button" type="submit" value="        登録        ">

    </form>
</template>
  
<script>
import { mapActions, mapGetters } from 'vuex'
export default {
    name: 'RegisterForm',
    computed: {
        ...mapGetters('registerDate', ['getRegisterUser', 'getRegisterLawyer']),
        user() {
            return this.getRegisterUser;
        },
        lawyer() {
            return this.getRegisterLawyer;
        },
    },
    setup() {
    },
    data() {
        return {
            company_id: '',
            logo_file: {
                url: '',
                status: 'done',
            },
        }
    },
    methods: {
        ...mapActions("registerDate", {
            updateRegisterDate: "updateRegisterDate",
        },
        ),
        ...mapActions("chatinfo",{
      updateGPTmodel: "updateGPTmodel",
      updateactiveMenu:"updateactiveMenu",
    }),
        toggleMenu(menuName) {
      if (this.activeMenu === menuName) {
        this.updateactiveMenu({activeMenu:null});
      } else {
        this.updateactiveMenu({activeMenu:menuName});
      }
    },
        register() {
            var formData = new FormData();
            formData.append("email", this.user.email);
            formData.append("password", this.user.password);
            formData.append("lastname", this.user.lastname);
            console.log("email" + this.user.email + "password" + this.user.password + "lastname" + this.user.lastname + this.lawyer.lawyer_gender);

            formData.append("lawyer_gender", this.lawyer.lawyer_gender);

            window.axios.post('/api/generalregister', {
                "email": this.user.email,
                "password": this.user.password,
                "firstname": this.user.firstname,
                "lastname": this.user.lastname,
                "gender": this.lawyer.lawyer_gender
            }).then(({ data }) => {

                console.log(data);
                this.toggleMenu('registerCompleted');
               // this.$router.push({ name: 'login' })
            }).catch((response) => {
                // 错误已在拦截器中处理，这里不需要进一步处理
                console.log(response)
            })
        },
    },
    mounted() {
    }
};

</script>
  
<style scoped>
.radio-label {
    margin-left: -10px;
    /* 向右移动10px */
    margin-right: 0px;
    /* 在每个按钮之间添加10px的间距 */
}

.message_box a {
    text-decoration: underline;
}
</style>
  