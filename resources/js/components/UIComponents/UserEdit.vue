<template>
    <div class="title_box">
        <h2 size="4" style="color:  #8c599b;">プロフィール編集</h2>
    </div>
    <!-- <div class="message_box">
            <span>登録事務所の情報編集が行えます。変更後は必ず保存をお願いします。</span>
        </div> -->
    <form class="" @submit.prevent="userupdate">
        <!-- <label>
      <span class="textbox-001-label">メールアドレス</span>
      <input type="text" class="textbox-001" v-model="model.email" name="company_name" required />
    </label>
    <label>
      <span class="textbox-001-label">パスワード</span>
      <input type="password" class="textbox-001" v-model="model.password" name="uniq_code" />
    </label> -->
    <div style="display: flex; justify-content: space-between;">
        <label style="flex: 1; margin-right: 10px;">
          <span class="textbox-001-label">姓</span>
          <input type="text" v-model="model.lastname" class="textbox-001" name="lastname" placeholder="理上" required style="width: 80%; box-sizing: border-box;" />
        </label>
        <label style="flex: 1;">
          <span class="textbox-001-label">名</span>
          <input type="text" v-model="model.firstname" class="textbox-001" name="firstname" placeholder="正義"
            required style="width: 80%; box-sizing: border-box;" />
        </label>
    </div>
        <!-- <label>
            <span class="textbox-001-label">姓</span>
            <input type="text" class="textbox-001" v-model="model.lastname" name="lastname" required />
        </label>

        <label>
                <span class="textbox-001-label">名</span>
                <input type="text" class="textbox-001" v-model="model.firstname" name="firstname" required />
        </label> -->
        <div class="underbar"></div>
        <input class="submit-button" type="submit" value="保存">
    </form>



    <!-- 订阅状态管理 -->
</template>
  
<script>
import { status } from '@/constants/index.js';
import { mapActions, mapState } from 'vuex'
import { Uploader, Image } from 'vant';
import axios from 'axios';

export default {
    computed: {
        ...mapState({
            user: state => state.auth.user
        }),
    },
    components: {
        [Uploader.name]: Uploader,
        [Image.name]: Image,
    },
    setup() {
    },
    data() {
        return {
            fileList: [],
            model: {
                password: '',
                firstname: '',
                lastname: '',
                email: '',
                company_name: '',
            }
        }
    },
    methods: {
        ...mapActions({
            signIn: 'auth/login'
        }),
        userupdate() {
            window.axios.put('/api/users/' + this.user.id, {
                "lastname": this.model.lastname,
                "firstname": this.model.firstname,
            }).then(({ data }) => {
                if (data.status === status.RES_JSON_STATUS_NORMAL) {
                    console.log("userupdate successful")
                    this.signIn().then(() => {
                        this.$router.push({ name: 'HomeSp' })
                    })
                }
            }).catch((response) => {
                // 错误已在拦截器中处理，这里不需要进一步处理
                console.log(response.data)
            })
        },
    
    },
    mounted() {
        this.model.lastname = this.user.lastname
        this.model.firstname = this.user.firstname

    }
}
</script>

<style scoped></style>

  