<template>
    <div class="title_box">
        <h2 size="4" style="color: #8c599b;margin-bottom: 6px;">事務所登録・編集</h2>
    </div>
    <div class="message_box">
        <span>登録事務所の情報編集が行えます。変更後は必ず保存をお願いします。</span>
    </div>
    <form class="" @submit.prevent="companyupdate">
        <label>
            <span class="textbox-001-label">法律事務所名</span>
            <input type="text" class="textbox-001" v-model="company.company_name" name="company_name"
                placeholder="リーガルアイ法律事務所" required />
        </label>

        <!-- <label>
            <span class="textbox-001-label">法律事務所コード</span>
            <input type="text" class="textbox-001" v-model="company.uniq_code" name="uniq_code" placeholder="JSTC"
                required />
        </label> -->

        <label>
            <span class="textbox-001-label">法律事務所ページURL</span>
            <input type="text" class="textbox-001" v-model="company.company_url" name="company_url" placeholder="https://aaa.co.jp/bbbbb" required />
        </label>

        <label>
            <span class="textbox-001-label">事務所所在地</span>
            <input type="text" class="textbox-001" v-model="company.company_address" name="company_address" placeholder="東京都中央区銀座一丁目0-00" required />
        </label>

        <label>
            <span class="textbox-001-label">電話番号</span>
            <input type="text" class="textbox-001" v-model="company.company_tel_num" name="company_tel_num" placeholder="03-0000-0000" required />
        </label>
        <label>
            <span class="textbox-001-label">法律事務所紹介</span>
            <textarea class="textbox-001-textarea" v-model="company.company_description" name="company_description"
                id="company_description" placeholder="こちらに紹介文をご記入ください。（100文字以内）"></textarea>
        </label>
        <div class="underbar"></div>
        <input class="submit-button" type="submit" value="保存">
    </form>
</template>

<style scoped>
/* Add your CSS styles here */
</style>


<script>
import { mapActions, mapState } from 'vuex'
import { showSuccessToast } from 'vant';


export default {
    computed: {
        ...mapState({
            user: state => state.auth.user
        }),
    },
    setup() {
    },
    data() {
        return {
            logo_file: {
                url: '',
                status: 'done',
            },
            company: {
                company_name: '',
                company_description: '',
                company_logo: '',
                uniq_code: '',
                company_url:'',
                company_address:'',
                company_tel_num:'',
                id: '',
            },
            formData: new FormData(),
        }
    },
    methods: {
        getCompanyinfo() {
            axios.get('/api/companyinfobyid', { params: { id: this.user.company_id } })
                .then(({ data }) => {
                    this.company = data.company;
                    this.logo_file.url = this.company.company_logo;
                    // if (this.company.company_logo != "") {
                    //     this.fileList.push(this.logo_file);
                    //     this.formData.append('company_logo', this.company.company_logo);
                    // }
                    console.log(this.company);
                })
                .catch((response) => {
                    console.log(response);
                });
        },
        ...mapActions({
            signIn: 'auth/login'
        }),
        companyupdate() {
            this.formData.set('company_name', this.company.company_name);
            this.formData.set('uniq_code', this.company.uniq_code);
            this.formData.set('company_description', this.company.company_description);
            this.formData.set('company_url', this.company.company_url);
            this.formData.set('company_address', this.company.company_address);
            this.formData.set('company_tel_num', this.company.company_tel_num);
            axios.post('/api/companies/' + this.user.company_id, this.formData)
                .then((response) => {
                    showSuccessToast('更新しました');//更新成功
                    window.location.reload();
                    console.log('更新しました', response);
                })
                .catch((error) => {
                    showSuccessToast('更新に失敗しました');
                    console.log('更新に失敗しました', error);
                });
        }
    },
    mounted() {
        this.getCompanyinfo();
    }
}
</script>