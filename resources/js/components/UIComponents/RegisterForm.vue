<template>
    <div class="title_box">
        <h2 class="title-heading" size="4">法律資格者登録</h2>
    </div>
    <div class="message_box">
        <span>ご利用には会員登録が必要になります。恐れ入りますが下記項目についてご入力をお願いします。<br>
                    （＊は入力必須項目）</span>
    </div>
    <form class="label" @submit.prevent="registToConfirm">
        <label>
            <span class="textbox-001-label">資格者種別*</span>
            <select name="position" class="textbox-001-pulldown" v-model="lawyer.lawyer_job" required>
                <option hidden>お選びください</option>
                <option value="弁護士">弁護士</option>
                <option value="司法書士">司法書士</option>
                <option value="公認会計士">公認会計士</option>
                <option value="税理士">税理士</option>
                <option value="行政書士">行政書士</option>
                <option value="社会保険労務士">社会保険労務士</option>
                <option value="弁理士">弁理士</option>
                <option value="土地家屋調査士">土地家屋調査士</option>
                <option value="不動産鑑定士">不動産鑑定士</option>
                <option value="中小企業診断士">中小企業診断士</option>
                <option value="海事代理士">海事代理士</option>
                <option value="宅建士">宅建士</option>
                <option value="FP">FP</option>
                <option value="警察官">警察官</option>
                <option value="検察官">検察官</option>
                <option value="裁判官">裁判官</option>
                <option value="法律家">法律家</option>
                <option value="その他">その他</option>
            </select>
        </label>
        <div style="display: flex; justify-content: space-between;">
            <label style="flex: 1; margin-right: 10px;">
                <span class="textbox-001-label">姓*</span>
                <input type="text" class="textbox-001" name="name" placeholder="理上" required v-model="user.lastname" style="width: 80%; box-sizing: border-box;" />
            </label>
            <label style="flex: 1;">
                <span class="textbox-001-label">名*</span>
                <input type="text" class="textbox-001" name="name" placeholder="正義" required v-model="user.firstname" style="width: 80%; box-sizing: border-box;"/>
            </label>
        </div>
        <label>
            <span class="textbox-001-label">法律事務所*</span>
            <input type="text" class="textbox-001" name="company_name" placeholder="リーガルAI事務所" required
                v-model="user.company_name"  :disabled="disabled"/>
        </label>
        <!-- <label>
            <span class="textbox-001-label">弁護士番号*</span>
            <input type="number" class="textbox-001" name="lawyer_id" v-model="lawyer.lawyer_number" placeholder="00000000"
                required />
        </label> -->
        <!-- <label>
            <span class="textbox-001-label">個人サイトURL</span>
            <input type="text" class="textbox-001" name="personalpage_url" v-model="lawyer.lawyer_url"
                placeholder="https://aaa.co.jp"  />
        </label> -->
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
        <label>
            <span class="textbox-001-label">メールアドレス*</span>
            <input type="email" v-model="user.email" class="textbox-001" name="email" placeholder="abc@legalai.co.jp"
                required />
        </label>

        <label>
            <span class="textbox-001-label">パスワード(英数8文字以上)*</span>
            <input type="password" v-model="user.password" class="textbox-001" name="password" placeholder="・・・・・・・・"
                required />
        </label>
        <div class="icon-box-parent">
            <slot></slot>
        </div>
        <div class="underbar"></div>
        <input class="submit-button" type="submit" value="内容を確認">
    </form>
</template>
  
  <script>
    import { mapActions,mapGetters,mapState } from 'vuex'
  import { ref } from 'vue';
  import { Uploader } from 'vant';
  export default {
    name: 'RegisterForm',
    computed: {
        ...mapGetters('registerDate', ['getRegisterUser','getRegisterLawyer']),
        user() {
        return this.getRegisterUser;
        },
       lawyer(){
        return this.getRegisterLawyer;
       },    
        ...mapState({
        companyname: state => state.auth.user.company_name
        }),
       
    },
    components: {
      [Uploader.name]: Uploader,
    },
    setup() {
      const onOversize = (file) => {
        console.log(file);
        showToast('ロゴファイルの上限サイズ10MBを超えています');
    };
    const fileList = ref([
        ]);
        const formData = new FormData();
        const afterRead = (file) => {
            file.url = URL.createObjectURL(file.file);
            console.log("fileurl:"+file.url)
            console.log(fileList);
            file.status = 'uploading';
            formData.set('lawyer_avatar', file.file);
            console.log(formData);
            file.status = 'done';
            //调用上传接口并将文件上传到服务器
        };

        return {
          onOversize,
            formData,
            afterRead,
            // deleteFile,
            fileList
        };
    },
    data() {
      return {
        disabled:false,
        company_id:'',
        authenticated: this.$store.state.auth.authenticated,
        logo_file: {
                url: '',
                status: 'done',
            },
      }
    },
    methods: {
        ...mapActions("registerDate",{
      updateRegisterDate: "updateRegisterDate",
    }),
    async registToConfirm(){
        this.lawyer.lawyer_name=this.user.lastname;
        const value = 'Go to Confirm';
        this.$emit('custom-event', value);
        this.updateRegisterDate({lawyer: this.lawyer, user: this.user})
        //await this.createCompany(this.model.company_name);
        },
    },
    mounted() {
        if(this.authenticated){
            this.user.company_name=this.companyname;
            this.disabled=true;

        }else{

        }
    }
  };
  
  </script>
  
  <style scoped>

  /* Add your CSS styles here */
    .title-heading {
        font-size: 1.5rem; /* Adjust the font size as needed */
        /* Other styles for the heading element */
    }
    /* .radio-label-box {
        margin-left: 20px;
    } */

    .radio-label {
    margin-left: -10px;
    /* 向右移动10px */
    margin-right: 0px;
    /* 在每个按钮之间添加10px的间距 */
}
    
  </style>
  