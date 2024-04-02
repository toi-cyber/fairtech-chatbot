<template>
    <div class="title_box">
        <h2 class="title-heading" size="4">法律業務資格者登録</h2>
    </div>
    <form class="label" @submit.prevent="lawyercreate">
        <label>
            <span class="textbox-001-label">姓名</span>
            <input type="text" class="textbox-001" name="name" v-model="lawyer.lawyer_name" />
        </label>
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
        <!-- 
                <label>
                    <span class="textbox-001-label">弁護士番号</span>
                    <input type="number" class="textbox-001" name="lawyer_id"  v-model="lawyer.lawyer_number" disabled/>
                </label> -->

        <!-- <label>
                    <span class="textbox-001-label">個人サイトURL</span>
                    <input type="text" class="textbox-001" name="personalpage_url"  v-model="lawyer.lawyer_url" disabled/>
                </label> -->
        <div class="radio-label-box">
            <label class="radio-label">
                <input type="radio" name="gender" value="M" v-model="lawyer.lawyer_gender" checked />
                <span class="radio-text">男性</span>
            </label>
            <label class="radio-label">
                <input type="radio" name="gender" value="F" v-model="lawyer.lawyer_gender" />
                <span class="radio-text">女性</span>
            </label>
        </div>
        <!-- <label>
                    <span class="textbox-001-label">メールアドレス</span>
                    <input type="email" v-model="user.email" class="textbox-001" name="email"  disabled/>
                </label>

                <label>
                    <span class="textbox-001-label">パスワード</span>
                    <input type="password" v-model="user.password" class="textbox-001" name="password" placeholder="・・・・・・・・" disabled/>
                </label> -->
        <div class="underbar"></div>

        <input class="submit-button" type="submit" value="        登録        ">
    </form>
</template>
    
  <script>
  import { mapState } from 'vuex'
  import { Uploader, Image,showSuccessToast } from 'vant';
  import { ref } from 'vue';
  
  export default {
    components: {
      [Uploader.name]: Uploader,
      [Image.name]: Image,
    },
    setup() {
      const onOversize = (file) => {
        console.log(file);
        showToast('ロゴファイルの上限サイズ10MBを超えています');
    };
    const fileList = ref([
        ]);
        const formData = new FormData();
        // const deleteFile = (file) => {
        //     console.log(file);
        //     formData.delete('lawyer_avatar');
        //     return true;
        // };

        const afterRead = (file) => {
            file.url = URL.createObjectURL(file.file);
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
        logo_file: {
                url: '',
                status: 'done',
            },
        lawyer: {
            lawyer_name: '',
            lawyer_job: '',
            lawyer_intro: '',
            lawyer_gender: 'M',
            },
      }
    },
    computed: {
        ...mapState({
            user: state => state.auth.user
        }),
    },
    methods: {
      deleteFile(file) {
            console.log(file);
            this.formData.delete('lawyer_avatar');
            return true;
        },
      lawyercreate() {
        
            var lawyerJSON=JSON.stringify(this.lawyer);
            console.log(lawyerJSON);
            this.formData.set('lawyerinfo', lawyerJSON);
            axios.post('/api/createlawyer/' + this.user.company_id, this.formData)
                .then((response) => {
                    showSuccessToast('保存しました');//创建成功
                    console.log('保存しました', response);
                    this.$router.push({ name: 'lawyers' });
                })
                .catch((error) => {
                  showSuccessToast('法律業務資格者の作成が失敗しました');
                    console.log('法律業務資格者の作成が失敗しました', error);
                });
        }
    },
    mounted() {
    }
  }
  </script>
  
  <style scoped>
    input[type="checkbox"]::before, input[type="checkbox"]::after {
        box-sizing: unset;
    }
    .label label{
        display:contents !important;
    }
  
  </style>
  
    