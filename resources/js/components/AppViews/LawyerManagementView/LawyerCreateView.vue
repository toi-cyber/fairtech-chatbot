<template>
    <div>
        <registerform v-if="isToConfirm" @custom-event="handleCustomEvent">
            <van-uploader v-model="fileList" :upload-text="'Logoアップロード'" :after-read="afterRead" :before-delete="deleteFile"
                :max-count="1" :preview-size="[157,157]" :max-size="10 * 1024 * 1024" @oversize="onOversize" multiple
                accept="image/jpeg,image/png">
                <div class="container">
                    <div class="icon-box">
                        <span class="textbox-001-label">マイアイコン</span>
                        <div class="attachment-1">
                            <div class="circle">
                                <img src="/img/register_img/img_face.png">
                            </div>
                        </div>
                    </div>
                    <div class="text-container">
                        <p class="pcolor">画像を選択 ＋</p>
                        <p>※参考イメージのように首から上の写真をご用意ください。</p><br>
                        <p>※本人以外の写真アップロードは固くお断りします。</p>
                        <!-- 添加更多的文字行 -->
                    </div>
                </div>
            </van-uploader>
        </registerform>
        <registercon v-else @custom-event="handleCustomEvent" v-show="usertype === 'L'">
            <van-uploader disabled v-model="fileList" :upload-text="'Logoアップロード'" :after-read="afterRead"
                :before-delete="deleteFile" :max-count="1" :preview-size="[157,157]" :max-size="10 * 1024 * 1024"
                @oversize="onOversize" multiple>

                <div class="icon-box">
                    <span class="textbox-001-label">マイアイコン</span>
                    <div class="attachment-1">
                        <div class="circle">
                            <img src="/img/register_img/img_face.png">
                        </div>
                    </div>
                </div>
            </van-uploader>
        </registercon>
    </div>
    <!-- <footer_pc></footer_pc> -->
</template>

<script lang="js">


import { mapGetters,mapActions } from 'vuex'
import axios from 'axios';
import { Uploader ,showSuccessToast } from 'vant';
import { defineComponent } from 'vue';
import menu_pc from '../../UIComponents/LogoHeader.vue';
import footer_pc from '../../UIComponents/LegalAIFooter.vue';
import registercon from '../../UIComponents/RegisterConfirm.vue';
import registerform from '../../UIComponents/RegisterForm.vue';
import userregisterform from '../../UIComponents/UserRegister.vue';
import { ref } from 'vue';


export default defineComponent({
  name: 'RegisterView_pc',
  computed: {
    ...mapGetters('registerDate', ['getRegisterUser','getRegisterLawyer']),
        user() {
        return this.getRegisterUser;
        },
       lawyer(){
        return this.getRegisterLawyer;
       }, 
  },
  components: {
    menu_pc,
    footer_pc,
    // regist_pc,
    registercon,
    registerform,
    userregisterform,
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
        authenticated: this.$store.state.auth.authenticated,
      company_id:'',
        logo_file: {
                url: '',
                status: 'done',
            },
      isToConfirm:true,
    }      
  },
  methods: {
    handleCustomEvent(value) {
      if(value=='submit'){
        this.register();
      }else{
        this.isToConfirm = !this.isToConfirm;
      }
    },
    deleteFile(file) {
        console.log(this.fileList);
            console.log(file);
            this.formData.delete('lawyer_avatar');
            return true;
        },
        deleteLawyer(id){
              axios.delete('/api/deletelawyer/' + id)
                  .then(response => {
                      console.log('法律業務資格者を削除しました');
                  })
                  .catch(error => {
                      console.log(error);
                  });
    },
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
        formData.append("firstname", this.user.firstname);
        formData.append("email", this.user.email);
        formData.append("password", this.user.password);
        formData.append("lastname", this.user.lastname);
        formData.append("lawyer_job", this.lawyer.lawyer_job);
        formData.append("lawyer_gender", this.lawyer.lawyer_gender);
        formData.append("lawyer_avatar", this.formData.get("lawyer_avatar"));
        formData.append("lawyer_number", this.lawyer.lawyer_number);
        formData.append("lawyer_url", this.lawyer.lawyer_url);
        formData.append("company_name", this.user.company_name);


        window.axios.post('/api/createlawyer/'+this.$store.state.auth.user.company_id, formData).then(({ data }) => {
            showSuccessToast('登録しました');//创建成功
            console.log(data);
            this.toggleMenu('registerCompleted');
            //this.$router.push({ name: 'HomeSp' })
        }).catch((response) => {
            // 错误已在拦截器中处理，这里不需要进一步处理
            console.log(response)
        })
    },

    },
      

  
});
</script>

<style scoped></style>
