<template>
    <div class="company-box">
        <h2>
            {{ company.company_name }}
        </h2>

        <p>{{ company.company_address }}</p>
        <p>{{ company.company_tel_num }}</p>
        <div class="goeditbut" v-if="this.user.role==='admin'">
            <router-link to="/company">事務所編集 ></router-link>
        </div>
        <br/>

    </div>
    <div class="title_box">
        <span size="4" style="font-size: 20px;" class="title_box_text">メンバー一覧</span>
        <img src="/img/register_img/icon_memplus.png" v-if="this.user.role==='admin'" @click="goCreatLawyer()" alt="" class="search-icon-member" style="height: 18px;">
    </div>
    <br />
    <div class="member-box">
        <!--弁護士一人分のセクションここから-->
        <div class="member" v-for="(lawyer, index) in lawyers" :key="lawyer.lawyer_id">
            <!--アイコンを入れる場合-->
            <img class="member-icon" :src=lawyer.lawyer_ai_avatar alt="">
            <!--ここまでアイコン要素-->
            <div class="member-name-box">{{ lawyer.lawyer_name }}</div>
            <div class="member-right-box" v-if="this.user.role==='admin'">
                <a @click="editLawyer(lawyer.lawyer_id)" class="member-link-left">編集</a>
                <a @click="deleteLawyer(lawyer.lawyer_id)" class="member-link">削除</a>
            </div>
        </div>
        <!--ここまで-->
    </div>
</template>

<script>
import { mapState } from 'vuex'
import { showConfirmDialog, showSuccessToast } from 'vant';
import { ref, watch, reactive } from 'vue';
import { logOut } from "@/mixins/Auth.js";

export default {
    computed: {
        ...mapState({
            user: state => state.auth.user
        }),
    },
    components: {
    },

    data() {
        return {
            search: '',
            totalItems: 0,
            lawyers: reactive([]),
            company: {},
        };
    },
    mounted() {
        axios.get('/api/lawyersbycompanyid', { params: { "company_id": this.user.company_id,"is_verified":false } })
            .then(response => {
                console.log(response.data.lawyers);
                this.lawyers = response.data.lawyers;
                this.getCompanyinfo();
            })
            .catch(error => {
                console.log(error);
            });

    },
    methods: {
        goCreatLawyer() {
            return this.$router.push('/lawyers/lawyer_create')
        },
        editLawyer(id) {
            console.log(id);
            this.$router.push({ name: 'editlawyer', params: { id: id } });
        },
        getCompanyinfo() {
            axios.get('/api/companyinfobyid', { params: { id: this.user.company_id } })
                .then(({ data }) => {
                    this.company = data.company;
                    console.log(this.company);
                })
                .catch((response) => {
                    console.log(response);
                });
        },
        deleteLawyer(id) {
            axios.get('/api/lawyers/checkLawyerDeletionStatus', { params: { lawyer_id: id } }).then(response => {
                // message = "弁護士を削除したら、自動的にサブスクリプションがキャンセルされます。"
                let data = response.data;
                let message = data.message;
                let isLogout = data.isLogout;
                
                showConfirmDialog({
                    confirmButtonText: '削除',
                    cancelButtonText: 'キャンセル',
                    title: '削除確認',
                    confirmButtonColor: 'red',
                    message:message,
                }).then(() => {
                        axios.delete('/api/deletelawyer/'+id)
                        .then(response => {
                            console.log(response.data);
                            showSuccessToast('削除しました');
                            if(isLogout){
                                logOut()
                                window.location.href = '/';
                            }else{
                                location.reload();
                            }
                        })
                        .catch(error => {
                            console.log(error);
                        });
                    })
                    .catch(() => {
                        // on cancel
                    });
            }, error => {
                console.log(error.response.data);
            });
        }
    }
}
</script>

<style scoped>
.member-icon {
    width: 32px;
    /* 设置图片容器的宽度 */
    object-fit: cover;
    /* 等比例缩放图片并填充容器 */
}

.goeditbut {

    position: relative;
    float: right;
    width: fit-content;
    height: 100%;
    padding-top: 10px;
    box-sizing: border-box;
    font-size: 16px;

}</style>