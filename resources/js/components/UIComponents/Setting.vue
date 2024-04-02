<template>
    <div class="title_box">
        <h2 size="4" style="color:  #8c599b;">設定</h2>
    </div>
    <div class="member-box">
        <div class="member">
            <!--アイコンを入れる場合-->
            <span>メール&nbsp:&nbsp</span>
            <input type="text" class="no-border flexible-input" style="width:210px" v-model="user.email" name="email"
                required />

            <div class="member-right-box">
                <!-- <input class="member-link" type="submit" value="変更" style="margin-bottom: 12px;" @click="userupdate"> -->
                <a @click="goSetEmail" class="member-link">変更</a>
            </div>

        </div>
        
        <div class="member">

            <span>パスワード : </span>
            <span>*********</span>
<!-- 
            <div class="member-right-box">
                <a  class="member-link">変更></a>
            </div> -->

            <div class="member-right-box">
                <!-- <input class="submit-button-3"  type="submit" value="変更" style="margin-bottom: 12px;" @click="goSetPW"> -->
                <a @click="goSetPW" class="member-link">変更</a>
            </div>
        </div>

        <div class="member">
            <!--アイコンを入れる場合-->
            <span>サブスク&nbsp:&nbsp</span>
            <span>{{ model.plan_name }}</span>

            <div class="member-right-box">
                <!-- <input class="submit-button-3" type="submit" value="変更" style="margin-bottom: 12px;" @click="manage"> -->
                <a @click="manage" class="member-link">変更</a>
                <!-- <a class="member-link">変更</a> -->
            </div>
        </div>
        <div class="member">
            <!--アイコンを入れる場合-->
            <span>データ履歴</span>

            <div class="member-right-box">
                <!-- <input class="submit-button-3" type="submit" value="参照" style="margin-bottom: 12px;" @click="viewHistory"> -->
                <a @click="viewHistory" class="member-link">変更</a>
            </div>
        </div>
    </div>
    <!-- 订阅状态管理 -->
    <!-- <div class="member-box">
        <div class="member">
            <span>文字サイズ </span>
            <div class="radio-label-box">
                <label class="radio-label">
                    <input type="radio" name="font-size" value="" required />
                    <span class="radio-text">大</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="font-size" value="" />
                    <span class="radio-text">標準</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="font-size" value="" />
                    <span class="radio-text">小</span>
                </label>
            </div>
        </div>

        <div class="member">
            <span>アプリ背景色 </span>
            <div class="radio-label-box">
                <label class="radio-label">
                    <input type="radio" name="color" value="" required />
                    <span class="radio-text">白</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="color" value="" />
                    <span class="radio-text">紫</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="color" value="" />
                    <span class="radio-text">緑</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="color" value="" />
                    <span class="radio-text">青</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="color" value="" />
                    <span class="radio-text">黄</span>
                </label>
            </div>
        </div>

        <div class="member">
            <span>スピーチスピード（速度）</span><br>
            <div class="radio-label-box">
                <label class="radio-label">
                    <input type="radio" name="speed" value="" required />
                    <span class="radio-text">0.75</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="speed" value="1" />
                    <span class="radio-text">1</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="speed" value="" />
                    <span class="radio-text">1.25</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="speed" value="" />
                    <span class="radio-text">1.75</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="speed" value="" />
                    <span class="radio-text">2</span>
                </label>
            </div>
        </div>
    </div> -->

    <div class="member-box">
        <div class="member">
            <span><a href="https://www.netscape.co.jp/legalai-faq" target="_blank" class="message_box">ヘルプセンター</a> </span>
        </div>

        <div class="member">
            <span><a href="https://netscape.co.jp/legalai-terms" target="_blank" class="message_box">利用規約</a></span>
        </div>

        <div class="member">
            <span><a href="https://netscape.co.jp/legalai-policy" target="_blank" class="message_box">プライバシーポリシー</a></span>
        </div>

        <div class="member">
            <span>ライセンス</span>
            <div class="member-right-box" style="padding: 15px;color: gray;">
                <span class="version">Licensed by ©2023 Legal AI</span>
            </div>
        </div>
        <div class="member">
            <span>バージョン</span>
            <div class="member-right-box" style="padding: 15px;color: gray;">
                <span class="version">version1.1</span>
            </div>
        </div>

        <div class="member">
            <span>アカウント削除</span>
            <div class="member-right-box">
                <!-- <input class="submit-button-3" @click="deleteuser" type="submit" value="削除" style="margin-bottom: 12px;"> -->
                <a @click="deleteuser" class="member-link">削除</a>
            </div>
        </div>
    </div>
</template>
  
<script>
import { status } from '@/constants/index.js';
import { mapActions, mapState } from 'vuex'
import { Uploader, Image, showConfirmDialog , showDialog } from 'vant';
import axios from 'axios';
import { logOut } from "@/mixins/Auth.js";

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
        viewHistory(){
            this.$router.push('/users/chathistory')

        },
        goSetEmail(){
            this.$router.push('/users/resetEmail')
        },
        goSetPW(){
            this.$router.push('/users/resetPW')
        },
        deleteuser(){
            showConfirmDialog({
                confirmButtonText: '削除',
                cancelButtonText: 'キャンセル',
                title: '削除確認',
                confirmButtonColor: 'red',
                message: "ユーザを削除してもよろしいでしょうか？",
            }).then(()=>{
                axios.delete('/api/user/delete')
                    .then(response => {
                        console.log(response)
                        console.log('ユーザを削除しました')
                        showDialog({
                            confirmButtonText: '確認',
                            message: '削除しました。自動的にログアウトになります。',
                        }).then(() => {
                            logOut()
                            window.location.href = '/';
                        });
                    })
                    .catch(error => {
                        console.error(error);
                        console.log('失敗')
                    })
            })
        },

        manage() {
            console.log("決済管理画面遷移")
            if(this.user.plan_type!="free"){
                axios.post('api/stripe/manage',)
                    .then(res => {
                        console.log(res.data);
                        const portalUrl = res.data;
                        window.location.href = portalUrl;
                    })
                    .catch(err => { })
            }
        },
        ...mapActions({
            signIn: 'auth/login'
        }),
        userupdate() {
            window.axios.put('/api/users/' + this.user.id, {
                "email": this.user.email,
            }).then(({ data }) => {
                if (data.status === status.RES_JSON_STATUS_NORMAL) {
                    console.log("userupdate successful")
                    this.signIn().then(() => {
                        this.$router.push({ name: 'HomeSp' })
                    })
                }
            }).catch((response) => {
                // 错误已在拦截器中处理，这里不需要进一步处理
                console.log(response.data.msg)
            })
        },
        manage() {
            console.log("決済管理画面遷移")
            if(this.user.plan_type && this.user.plan_type!="free"){
                axios.post('api/stripe/manage',)
                    .then(res => {
                        console.log(res.data); 
                        const portalUrl = res.data;
                        window.location.href = portalUrl;
                    })
                    .catch(err => { })
            }else{
                this.$router.push("/price")
            }
        }
    },
    mounted() {
        console.log(this.user.email)
        this.model.lastname = this.user.lastname
        this.model.plan_name = this.model.plan_name = this.user.plan_name;
        this.model.is_sub = this.user.is_sub
    }
}
</script>


<style scoped>
.member {
    display: flex;
    align-items: center;

}

.radio-label-box {
    margin-left: 20px;
    /* Adjust the spacing as needed */

}

.radio-label {

    margin-right: 20px;
}
.no-border {
  border: none;
  outline: none;
}
.submit-button-3{
    width: 60px;
}
.flexible-input {
  flex-grow: 1;
}

.member-link{
    cursor: pointer;
}
</style>

  