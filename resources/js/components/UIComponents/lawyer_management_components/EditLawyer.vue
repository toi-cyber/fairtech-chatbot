<template>
  <div class="title_box">
    <h2 size="4" style="color:  #8c599b;">法律資格者の登録・編集</h2>
  </div>
  <div class="message_box">
    <span>法律資格者の情報編集が行えます。変更後は必ず保存をお願いします。</span><br>
    <span style="color: red;">弁護士又は資格者でない者は登録できません。なりすましや無資格者の登録は法令で禁止されています。</span>
  </div>

  <form @submit.prevent="lawyerupdate">
    <label>
      <span class="textbox-001-label">資格者種別</span>
      <select name="position" class="textbox-001-pulldown" v-model="lawyer.lawyer_job" style="color: rgb(144, 143, 143);" required>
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

    <!-- <label>
      <span class="textbox-001-label">姓</span>
      <input type="text" v-model="lawyer.lawyer_lastname" class="textbox-001" name="lastname" placeholder="理上" required />
    </label>
    <label>
      <span class="textbox-001-label">名</span>
      <input type="text" v-model="lawyer.lawyer_firstname" class="textbox-001" name="firstname" placeholder="正義"
        required />
    </label> -->
    <div style="display: flex; justify-content: space-between;">
        <label style="flex: 1; margin-right: 10px;">
          <span class="textbox-001-label">姓</span>
          <input type="text" v-model="lawyer.lawyer_lastname" class="textbox-001" name="lastname" placeholder="理上" required style="width: 80%; box-sizing: border-box;" />
        </label>
        <label style="flex: 1;">
          <span class="textbox-001-label">名</span>
          <input type="text" v-model="lawyer.lawyer_firstname" class="textbox-001" name="firstname" placeholder="正義"
            required style="width: 80%; box-sizing: border-box;" />
        </label>
    </div>

    <label>
      <!-- jobTitle -->
        <span class="textbox-001-label">役職</span>
        <select name="position" class="textbox-001-pulldown" v-model="lawyer.job_title" style="color: rgb(144, 143, 143);" >
            <option hidden>お選びください</option>
            <option value="パートナー">パートナー</option>
            <option value="シニア・カウンセル">シニア・カウンセル</option>
            <option value="カウンセル">カウンセル</option>
            <option value="シニア・アソシエイト">シニア・アソシエイト</option>
            <option value="アソシエイト">アソシエイト</option>
            <option value="プロフェッショナル・サポート・ロイヤー">プロフェッショナル・サポート・ロイヤー</option>
            <option value="マネジメント・サポート・ロイヤー">マネジメント・サポート・ロイヤー</option>
            <option value="エグゼクティブ・アドバイザー">エグゼクティブ・アドバイザー</option>
            <option value="客員弁護士">客員弁護士</option>
            <option value="外国法カウンセル">外国法カウンセル</option>
            <option value="外国弁護士">外国弁護士</option>
            <option value="顧問税理士">顧問税理士</option>
            <option value="パートナー税理士">パートナー税理士</option>
            <option value="カウンセル税理士">カウンセル税理士</option>
            <option value="シニア・アソシエイト税理士">シニア・アソシエイト税理士</option>
            <option value="カウンセル弁理士">カウンセル弁理士</option>
            <option value="弁理士">弁理士</option>
            <option value="顧問">顧問</option>
            <option value="代表・所長">代表・所長</option>
            <option value="実務経験5年以上">実務経験5年以上</option>
            <option value="実務経験2年以上">実務経験2年以上</option>
            <option value="実務経験見習い中">実務経験見習い中</option>
            <option value="役職なし">役職なし</option>
        </select>
    </label>

    <!-- <label>
      <span class="textbox-001-label">法律事務所</span>
      <input type="text" class="textbox-001" name="company_name" placeholder="リーガルアイ法律事務所" />
    </label> -->
    <!-- <label>
      <span class="textbox-001-label">資格者登録番号</span>
      <input type="number" class="textbox-001" v-model="lawyer.lawyer_number" name="lawyer_id" placeholder="00000000"
        required />
    </label> -->

    <label>
      <span class="textbox-001-label">個人ページURL</span>
      <input type="text" class="textbox-001" v-model="lawyer.lawyer_url" name="personalpage_url"
        placeholder="https://aaa.co.jp" />
    </label>
    <label>
      <span class="textbox-001-label">電話番号</span>
      <input type="text" class="textbox-001" v-model="lawyer.phone" name="phone"
        placeholder="000-0000-0000" />
    </label>
    <label>
      <span class="textbox-001-label">連絡先メールアドレス</span>
      <input type="text" class="textbox-001" v-model="lawyer.line_id" name="line_id"
        placeholder="bbb@gmail.com" />
    </label>
    <span class="textbox-001-label">得意分野（最大5つまで）</span>
    <div class="checkbox-box">
      <div class="checkbox-box-left">
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['1']" v-model="checkedMajors['1']" type="checkbox" class="checkbox-001" name="major" value="1">遺産相続</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['2']" v-model="checkedMajors['2']" type="checkbox" class="checkbox-001" name="major" value="2">企業法務・顧問弁護士</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['3']" v-model="checkedMajors['3']" type="checkbox" class="checkbox-001" name="major" value="3">不動産・建築</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['4']" v-model="checkedMajors['4']" type="checkbox" class="checkbox-001" name="major" value="4">交通事故</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['5']" v-model="checkedMajors['5']" type="checkbox" class="checkbox-001" name="major" value="5">離婚・男女問題</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['6']" v-model="checkedMajors['6']" type="checkbox" class="checkbox-001" name="major" value="6">労働問題</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['7']" v-model="checkedMajors['7']" type="checkbox" class="checkbox-001" name="major" value="7">債権回収</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['8']" v-model="checkedMajors['8']" type="checkbox" class="checkbox-001" name="major" value="8">犯罪・刑事事件</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['9']" v-model="checkedMajors['9']" type="checkbox" class="checkbox-001" name="major" value="9">税務訴訟・行政事件</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['10']" v-model="checkedMajors['10']" type="checkbox" class="checkbox-001" name="major" value="10">医療問題</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['11']" v-model="checkedMajors['11']" type="checkbox" class="checkbox-001" name="major" value="11">インターネット問題</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['12']" v-model="checkedMajors['12']" type="checkbox" class="checkbox-001" name="major" value="12">AI・Web3関連</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['13']" v-model="checkedMajors['13']" type="checkbox" class="checkbox-001" name="major" value="13">国際・外国人問題</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['14']" v-model="checkedMajors['14']" type="checkbox" class="checkbox-001" name="major" value="14">借金・債務整理</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['15']" v-model="checkedMajors['15']" type="checkbox" class="checkbox-001" name="major" value="15">詐欺被害・消費者被害</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['16']" v-model="checkedMajors['16']" type="checkbox" class="checkbox-001" name="major" value="16">登記・供託</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['17']" v-model="checkedMajors['17']" type="checkbox" class="checkbox-001" name="major" value="17">簡裁訴訟代理</label>
      </div>
      <div class="checkbox-box-right">
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['20']" v-model="checkedMajors['20']" type="checkbox" class="checkbox-001" name="major" value="20">契約書作成</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['21']" v-model="checkedMajors['21']" type="checkbox" class="checkbox-001" name="major" value="21">届出・許認可申請</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['22']" v-model="checkedMajors['22']" type="checkbox" class="checkbox-001" name="major" value="22">企業税務</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['23']" v-model="checkedMajors['23']" type="checkbox" class="checkbox-001" name="major" value="23">確定申告</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['24']" v-model="checkedMajors['24']" type="checkbox" class="checkbox-001" name="major" value="24">相続税対策</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['25']" v-model="checkedMajors['25']" type="checkbox" class="checkbox-001" name="major" value="25">決算処理等</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['26']" v-model="checkedMajors['26']" type="checkbox" class="checkbox-001" name="major" value="26">相続・贈与</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['27']" v-model="checkedMajors['27']" type="checkbox" class="checkbox-001" name="major" value="27">内部統制構築</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['28']" v-model="checkedMajors['28']" type="checkbox" class="checkbox-001" name="major" value="28">会計監査</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['29']" v-model="checkedMajors['29']" type="checkbox" class="checkbox-001" name="major" value="29">上場関連</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['30']" v-model="checkedMajors['30']" type="checkbox" class="checkbox-001" name="major" value="30">補助金申請</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['31']" v-model="checkedMajors['31']" type="checkbox" class="checkbox-001" name="major" value="31">労働・社会保険</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['32']" v-model="checkedMajors['32']" type="checkbox" class="checkbox-001" name="major" value="32">給与計算・年金</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['33']" v-model="checkedMajors['33']" type="checkbox" class="checkbox-001" name="major" value="33">特許・商標</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['34']" v-model="checkedMajors['34']" type="checkbox" class="checkbox-001" name="major" value="34">知財調査・訴訟</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['35']" v-model="checkedMajors['35']" type="checkbox" class="checkbox-001" name="major" value="35">国際・外国業務</label>
        <label class="check-label"><input :disabled="isMaxSelected && !checkedMajors['36']" v-model="checkedMajors['36']" type="checkbox" class="checkbox-001" name="major" value="36">その他</label>
      </div>
    </div>
    <!-- <span class="textbox-001-label">得意分野（最大3つまで）</span>
    <div class="checkbox-box">
      <div class="checkbox-box-left">
        <label class="check-label"><input v-model="checkedGoodat['1'] " type="checkbox" class="checkbox-001" name="goodat" value="1">遺産相続</label>
        <label class="check-label"><input v-model="checkedGoodat['2']" type="checkbox" class="checkbox-001" name="goodat" value="2">企業法務・顧問弁護士</label>
        <label class="check-label"><input v-model="checkedGoodat['3']" type="checkbox" class="checkbox-001" name="goodat" value="3">不動産・建築</label>
        <label class="check-label"><input v-model="checkedGoodat['4']" type="checkbox" class="checkbox-001" name="goodat" value="4">交通事故</label>
        <label class="check-label"><input v-model="checkedGoodat['5']" type="checkbox" class="checkbox-001" name="goodat" value="5">離婚・男女問題</label>
        <label class="check-label"><input v-model="checkedGoodat['6']" type="checkbox" class="checkbox-001" name="goodat" value="6">労働問題</label>
        <label class="check-label"><input v-model="checkedGoodat['7']" type="checkbox" class="checkbox-001" name="goodat" value="7">債権回収</label>
        <label class="check-label"><input v-model="checkedGoodat['8']" type="checkbox" class="checkbox-001" name="goodat" value="8">犯罪・刑事事件</label>
      </div>
      <div class="checkbox-box-right">
        <label class="check-label"><input v-model="checkedGoodat['9']" type="checkbox" class="checkbox-001" name="goodat" value="9">税務訴訟・行政事件</label>
        <label class="check-label"><input v-model="checkedGoodat['10']" type="checkbox" class="checkbox-001" name="goodat" value="10">医療問題</label>
        <label class="check-label"><input v-model="checkedGoodat['11']" type="checkbox" class="checkbox-001" name="goodat" value="11">インターネット問題</label>
        <label class="check-label"><input v-model="checkedGoodat['12']" type="checkbox" class="checkbox-001" name="goodat" value="12">国際・外国人問題</label>
        <label class="check-label"><input v-model="checkedGoodat['13']" type="checkbox" class="checkbox-001" name="goodat" value="13">借金・債務整理</label>
        <label class="check-label"><input v-model="checkedGoodat['14']" type="checkbox" class="checkbox-001" name="goodat" value="14">詐欺被害・消費者被害</label>
        <label class="check-label"><input v-model="checkedGoodat['15']" type="checkbox" class="checkbox-001" name="goodat" value="15">その他</label>
      </div>
    </div> -->

    <label>
    </label>

    <label>
      <span class="textbox-001-label">自己PR</span>
      <textarea class="textbox-001-textarea" name="" id="" rows="5" placeholder="こちらに紹介文をご記入ください。（100文字以内）"
        v-model="lawyer.lawyer_intro"></textarea>
    </label>

    <!-- <label>
      <span class="textbox-001-label">メールアドレス</span>
      <input type="email" class="textbox-001" name="email" placeholder="abc@legalai.co.jp" disabled />
    </label>

    <label>
      <span class="textbox-001-label">パスワード</span>
      <input type="password" class="textbox-001" name="password" placeholder="・・・・・・・・" disabled />
    </label> -->

    <div class="radio-label-box">
      <label class="radio-label">
        <input type="radio" value="M" name="gender" required v-model="lawyer.lawyer_gender" />
        <span class="radio-text">男性</span>
      </label>
      <label class="radio-label">
        <input type="radio" value="F" name="gender" v-model="lawyer.lawyer_gender" />
        <span class="radio-text">女性</span>
      </label>
    </div>

    <div class="icon-box-parent">
      <van-uploader v-model="aifileList" :upload-text="'Logoアップロード'" :after-read="afterRead" :before-delete="deleteFile"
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
            <p  class="pcolor" >画像を選択 ＋</p>
            <p>※参考イメージのように首から上の写真をご用意ください。</p><br>
            <p>※本人以外の写真アップロードは固くお断りします。</p>
            <p>※自分の写真を登録しなかった場合、イラストが表示され、資格者リストには表示されません。</p>
            <!-- 添加更多的文字行 -->
          </div>
        </div>
      </van-uploader>
    </div>

    <div class="radio-label-box">
      <label class="radio-label">
        <input type="radio" value="public" required v-model="lawyer.verified_status" />
        <span class="radio-text">公開</span>
      </label>
      <label class="radio-label">
        <input type="radio" value="private" v-model="lawyer.verified_status" />
        <span class="radio-text">非公開</span>
      </label>
    </div>

    <div>
      <span>あなたのウェブサイトに{{lawyer.lawyer_name }}を埋め込むことができます</span>
      <span class="textbox-001-label"><span  @click="goUrlTool">HP埋め込みコード:</span> <br><a :href="lawyer_chaturl">{{ lawyer_chaturl }} </a><img class="copy-icon" src="/img/register_img/icon_copy.png" @click="copyToClipboard"></span>
    </div>

    <div class="underbar"></div>
    <input class="submit-button" type="submit" value="保存">
  </form>
</template> 


<script>
import { mapState } from 'vuex'
import axios from 'axios';
import { Uploader, Image, showSuccessToast,showToast } from 'vant';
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
    const aifileList = ref([]);
    const fileList = ref([]);
    const formData = new FormData();
    const plan = [{
      value: 'free',
      label: 'Free'
    }, {
      value: 'plan1',
      label: 'プラン1'
    }]
    return {
      onOversize,
      formData,
      //afterRead,
      fileList,
      aifileList,
      plan,
    };
  },
  watch: {
    checkedMajors: {
      handler() {
        const selectedCount = Object.values(this.checkedMajors).filter(Boolean).length;
        if (selectedCount >= 5) {
          if (!this.isFirstLoad) {
          showToast('5つまで選択しました。');
        }
          this.isMaxSelected = true;
        } else {
          this.isMaxSelected = false;
        }
        this.isFirstLoad = false;
      },
      deep: true
    }
  },
  data() {
    return {
      verified_status:'public',
      lawyer_chaturl:'',
      is_ai_avatar_update: false,
      logo_file: {
        url: '',
        status: 'done',
      },
      ai_avatar: {
        url: '',
        status: 'done',
      },
      isMaxSelected: false,
      isFirstLoad: true,
      checkedMajors: {
        // '1': false,
        // '2': false,
        // '3': false,
        // '4': false,
        // '5': false,
        // '6': false,
        // '7': false,
        // '8': false,
        // '9': false,
        // '10': false,
        // '11': false,
        // '12': false,
        // '13': false,
        // '14': false,
        // '15': false,
        // '16': false,
        // '17': false,
        // '20': false,
        // '21': false,
        // '22': false,
        // '23': false,
        // '24': false,
        // '25': false,
        // '26': false,
        // '27': false,
        // '28': false,
        // '29': false,
        // '30': false,
        // '31': false,
        // '32': false,
        // '33': false,
        // '34': false,
        // '35': false,
        // '36': false,
      },
      checkedGoodat: {

      },
      checkedCount:0,
      lawyer: {
        lawyer_name: '',
        lawyer_job: '',
        lawyer_avatar: '',
        lawyer_id: '',
        lawyer_intro: '',
        like: 0,
        lawyer_number: '',
        lawyer_url: '',
        lawyer_gender: '',
        lawyer_is_ai_avatar: false,
        lawyer_ai_avatar: '',
        lawyer_ai_avatar_animations: '',
        lawyer_ai_plan: '',
      },
    }
  },
  computed: {
    ...mapState({
      user: state => state.auth.user
    }),
    // isMaxSelected() {
    //   return this.checkedCount >= 5
    // }
  },
  methods: {
    copyToClipboard() {
      const el = document.createElement('textarea')
      el.value = this.lawyer_chaturl
      document.body.appendChild(el)
      el.select()
      document.execCommand('copy')
      document.body.removeChild(el)
      showSuccessToast('Copy successful!！');
    },
    afterRead(file) {
      file.url = URL.createObjectURL(file.file);
      file.status = 'uploading';
      // if (this.lawyer.lawyer_is_ai_avatar) {
      //   this.formData.set('lawyer_ai_avatar', file.file);
      //   this.is_ai_avatar_update = true;
      // } else {
        this.formData.set('lawyer_avatar', file.file);
      // }
      file.status = 'done';
      //调用上传接口并将文件上传到服务器
    },
    deleteFile(file) {
      console.log(file);
      if (this.lawyer.lawyer_is_ai_avatar) {
        this.formData.delete('lawyer_ai_avatar');
        this.lawyer.lawyer_ai_avatar = '';
        return true;
      } else {
        this.formData.delete('lawyer_avatar');
        this.lawyer.lawyer_avatar = '';
        return true;
      }
    },
    goUrlTool(){
      window.location.href = 'https://www.netscape.co.jp/legalai-toolmanual';
    },
    getlawyerinfo(company_id, lawyer_id) {
      axios.get('/api/lawyerinfo', { params: { "company_id": company_id, "lawyer_id": lawyer_id } })
        .then(response => {
          console.log(response.data);
          this.lawyer = response.data.lawyer;
          if (this.lawyer.lawyer_avatar) {
            this.logo_file.url = this.lawyer.lawyer_avatar;
            this.fileList.push(this.logo_file);
          }
          if (this.lawyer.lawyer_ai_avatar) {
            this.ai_avatar.url = this.lawyer.lawyer_ai_avatar;
            this.aifileList.push(this.ai_avatar);
          }

          //by zhang
          if(this.lawyer.lawyer_specialty !== null && this.lawyer.lawyer_specialty !== ""){
           this.checkedMajors = this.lawyer.lawyer_specialty;
          }

          if(this.lawyer.lawyer_good_specialty!==null && this.lawyer.lawyer_good_specialty!==""){
            this.checkedGoodat = this.lawyer.lawyer_good_specialty;
          }
        })
        .catch(error => {
          console.log(error);
        });
    },
    lawyerupdate() {
      var lawyer_JSON = JSON.stringify(this.lawyer);
      console.log(lawyer_JSON);
      this.formData.set('lawyerinfo', lawyer_JSON);
      var majors_JSON = JSON.stringify(this.checkedMajors);
      var goodat_JSON = JSON.stringify(this.checkedGoodat);
      this.formData.set('checkedMajors', majors_JSON);
      this.formData.set('checkedGoodat', goodat_JSON);
      console.log(majors_JSON);
      axios.post('/api/updatelawyer/' + this.user.company_id, this.formData)
        .then((response) => {
          showSuccessToast('更新しました');//更新成功
          console.log('更新しました', response);

            // this.getAIAnimations();//自动生成ai动画头像
          this.$router.push({ name: 'lawyers' });
        })
        .catch((error) => {
          showSuccessToast('更新に失敗しました');
          console.log('更新に失敗しました', error);
        });
    }
  },
  mounted() {
    const lawyer_id = this.$route.params.id ||this.user.lawyer_id ;
    const company_id = this.user.company_id || this.user.company_id;
    this.getlawyerinfo(company_id, lawyer_id);
    this.lawyer_chaturl=window.location.protocol + '//' + window.location.hostname+'/#/AIlawyer/'+company_id+'/'+lawyer_id;
    console.log( this.lawyer_chaturl);
  }
}
</script>
  
  
<style scoped>
.radio-label-box {
  margin-left: 20px;
  /* Adjust the spacing as needed */

}

.radio-label {

  margin-right: 20px;
}

.message_box {
  margin-bottom: 25px;
}

</style>