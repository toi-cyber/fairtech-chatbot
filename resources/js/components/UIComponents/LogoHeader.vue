<template>

    <div class="header-box"></div>
    <header class="header">
      <div class="header-content-box">
        
        <a @click.prevent="toggleMenu('nomal')" ref="menu" @click.stop v-show="isShowMenu()"><img id="icon-menu" class="header-menu-icon"
            src="/img/register_img/icon_menu.png" alt="" @click="toggleNormalMenu"></a>
        <!-- <div class="header-menu-icon" v-if="authenticated" style="padding-top: 5px;width: auto; color: aliceblue;">{{ user.lastname +''+ user.firstname }}</div> -->
        <!-- <a  @click.prevent="toggleMenu('lawyer')"><img id="icon-libra" class="header-menu-icon" src="/img/register_img/icon_libra.png" alt="" @click="toggleLawyerMenu"></a> -->
        <!-- <van-icon v-if="authenticated" class="header-menu-icon" type="primary" name="chat-o" size="30px" color="white" @click="goCompanyHome" /> -->
        <router-link to="/freechat"><img class="logo" src="/img/register_img/logo-without-letters.png" alt=""></router-link>
        <div class="header-title">{{ company_name }}</div>
      </div>
    </header>

    <div class="hamburger-box" ref="menu" @click.stop>
      <div class="hamburger" v-bind:class="{ 'active': activeMenu === 'nomal' }" id="menu-nomal">
        <div class="hamburger-outside" id="close-nomal"></div>
        <div class="hamburger-nav-box">
          <nav class="hamburger-nav">
            <ul>
              <!-- <li v-if="!authenticated"><router-link class="hamburger-nav-link" style="color:#551A8B;" to="/users/registerEmail">ログイン・登録</router-link>
              </li> -->
              <li v-if="!authenticated"><router-link class="hamburger-nav-link" style="color:#551A8B;" to="/users/login">ログイン・登録</router-link>
              </li> 
              <li v-if="authenticated"><router-link class="hamburger-nav-link" to="/users/update" style="color:#551A8B;">プロフィール</router-link>
              </li>
              <li  @click="goCompanyHome"><a class="hamburger-nav-link"
                  style="color:#551A8B;">法律資格者リスト</a></li>
              <li v-if="authenticated&&user.role!='general_user'"><router-link class="hamburger-nav-link" to="/lawyers" style="color:#551A8B;">法律事務所</router-link></li>
              <!-- <li><a class="hamburger-nav-link" style="color:#551A8B;"  href="https://kingsmoon3.wixsite.com/legalai/comingsoon">法律事務所</a></li> -->
              <!-- @click.prevent="toggleMenu('comingpopup')" -->
              <li><a  class="hamburger-nav-link" href="https://netscape.co.jp/legalai-toolmanual" style="color:#551A8B;">AI 埋込コード設置</a></li>
              <!-- <li v-if="authenticated" ><a class="hamburger-nav-link" style="color:#551A8B;">法律業務資格者招待</a></li> -->
              <li><router-link class="hamburger-nav-link" to="/price" style="color:#551A8B;">料金プラン</router-link></li>
              <!-- <li ><a href="https://www.netscape.co.jp/legalai-pricing" class="hamburger-nav-link" style="color:#551A8B;" >料金プラン</a></li> -->
              <li @click="goAuthPage('/users/chathistory')"><a class="hamburger-nav-link" style="color:#551A8B;" >保存・履歴</a></li>
              <li><a class="hamburger-nav-link" style="color:#551A8B;" href="http://www.netscape.co.jp/legalai-contact">お問い合わせ</a></li>
              <li><a class="hamburger-nav-link" style="color:#551A8B;"  href="http://www.netscape.co.jp/legalai-legalai">Legal AI</a></li>
              <li  @click="goAuthPage('/users/setting')"><a  class="hamburger-nav-link" style="color:#551A8B;">設定</a></li>
              <li v-if="authenticated" style="border-bottom: none;" @click="logout()"><a class="hamburger-nav-link"
                  style="color:#551A8B;">ログアウト</a></li>
            </ul>
          </nav>
        </div>
      </div>
    </div>

    <div class="hamburger-box">
        <div class="hamburger2" v-bind:class="{ 'active': activeMenu === 'lawyer' }" id="menu-lawyer">
            <div class="hamburger-outside" id="close-lawyer"></div>
            <div class="hamburger2-nav-box">
                <nav class="hamburger-nav">
                    <ul>
                        <!-- <li v-if="authenticated" @click=getLawyerByEmail()><a class="hamburger-nav-link" style="color:#551A8B;">法律資格者の登録・編集</a>
                        </li> -->
                        <li><router-link class="hamburger-nav-link" to="/company">法律事務所登録情報編集</router-link></li>
                        <li v-if="!authenticated"><router-link class="hamburger-nav-link" to="/users/login">ログイン・登録</router-link></li>
                        <li><router-link class="hamburger-nav-link" to="/lawyers">法律業務資格者管理</router-link></li>
                        <li style="border-bottom: none;"><a class="hamburger-nav-link" style="color:#551A8B;">法律業務資格者招待</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="hamburger-box">
        <div class="hamburger2" v-bind:class="{ 'active': activeMenu === 'lawyerchat' }" id="menu-lawyer">
            <div class="hamburger-outside" id="close-lawyer"></div>
            <div class="hamburger2-nav-box">
                <nav class="hamburger-nav">
                    <ul>
                        <!-- <li v-if="authenticated" @click=getLawyerByEmail()><a class="hamburger-nav-link" style="color:#551A8B;">法律資格者の登録・編集</a>
                        </li> -->
                        <li><a class="hamburger-nav-link" @click="goCompanyHome" style="color:#551A8B;">新規相談＋</a></li>
                        <li style="border-bottom: none;"><a class="hamburger-nav-link" style="color:#551A8B;">質問・回答リスト</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="popup-center" id="needpay" v-bind:class="{ 'active': activeMenu === 'needpay'}">
        <div class="popup-title"> 試用期限が切れました。</div>
        <div class="popup-content">この続きをご希望する場合は有料となります。恐れ
            入りますが、下記ボタンからプランをお選びいただ きまして、引き続きご相談ください。</div>
        <div class="spacebox" style="height: 15px;"></div>
        <input class="submit-button-3" type="submit" value="プランを選ぶ" style="margin-bottom: 14px;"
            @click="navigateToPricePlan">
    </div>

    <div class="popup-center" id="registerCompleted" v-bind:class="{ 'active': activeMenu === 'registerCompleted'}">
        <div class="popup-title"> まだ登録は完了していません！</div>
        <div class="popup-content">メールを確認し、リンクをクリックして登録を完了してください。</div>
        <div class="spacebox" style="height: 15px;"></div>
        <input class="submit-button-3" type="submit" value="確認" style="margin-bottom: 14px;"
            @click="gologin()">
    </div>
    <div class="popup-center" id="verificationSuccess" v-bind:class="{ 'active': activeMenu === 'verificationSuccess'}">
        <div class="popup-title"> 登録が成功しました！</div>
        <div class="popup-content">あなたのメールアドレスが確認できました</div>
        <div class="spacebox" style="height: 15px;"></div>
        <input class="submit-button-3" type="submit" value="確認" style="margin-bottom: 14px;"
            @click="toggleMenu('')">
    </div>

    <div class="popup-center" id="verificationTimeout" v-bind:class="{ 'active': activeMenu === 'verificationTimeout'}">
        <div class="popup-title"> メールの認証に失敗しました！</div>
        <div class="popup-content">メールリンクの有効期限（72時間）を過ぎました。再登録をしてください。</div>
        <div class="spacebox" style="height: 15px;"></div>
        <input class="submit-button-3" type="submit" value="確認" style="margin-bottom: 14px;"
            @click="toggleMenu('')">
    </div>

    <div class="popup-center" id="verificationFailed" v-bind:class="{ 'active': activeMenu === 'verificationFailed'}">
        <div class="popup-title"> メールの認証に失敗しました！</div>
        <div class="popup-content">メールの認証URLを確認してください。</div>
        <div class="spacebox" style="height: 15px;"></div>
        <input class="submit-button-3" type="submit" value="確認" style="margin-bottom: 14px;"
            @click="toggleMenu('')">
    </div>

    <div class="popup-center" id="comingpopup" v-bind:class="{ 'active': activeMenu === 'comingpopup'}">
        <div class="popup-title"> Coming Soon...</div><br>
        <div class="popup-content">次回アップデートにて利用可能予定です。<br>もう少々お待ちください。</div>
        <div class="spacebox" style="height: 15px;"></div>
        <input class="submit-button-3" type="submit" value="確認" style="margin-bottom: 14px;"
            @click="toggleMenu('')">
    </div>
    <div class="popup-center" id="chathistory" v-bind:class="{ 'active': activeMenu === 'chathistory'}">
        <div class="popup-content">ログイン/会員登録すると質問や回答の保存、履歴確認ができます。</div>
        <div class="spacebox" style="height: 15px;"></div>
        <input class="submit-button-3" type="submit" value="確認" style="margin-bottom: 14px;"
            @click="toggleMenu('')">
    </div>

    <!--ポップアップここから-->
    <div class="popup-center-back" v-bind:class="{ 'active': activeMenu === 'popup' }" id="close"></div>
    <div class="popup-center" v-bind:class="{ 'active': activeMenu === 'popup' }" id="popup">
      <div class="popup-title"> 会員登録はお済みですか？</div>
      <div class="popup-content">こちらのプランをご利用になるには会員登録が必要です。</div>
      <div class="spacebox" style="height: 15px;"></div>
      <input class="submit-button-3" type="submit" @click="goregister()" value="新規会員登録" style="margin-bottom: 14px;width: 200px;">
      <div class="attention" style="text-align: center;">※会員登録がお済みの方はログインしてください。</div>
      <div class="spacebox" style="height: 5px;"></div>
      <input class="submit-button" type="submit" @click="gologin()" value="ログイン" style="margin-bottom: 20px;width: 200px;">
    </div>
    <!--ポップアップここまで-->

    <div  class="back-icon-box" >
      <img v-if="isBackReveal()" class="back-icon" @click="pageBack" src="/img/register_img/icon_return.png" alt="">
    </div>
    <div class="chat-top-right-text" v-if="isGPTReveal()" style="margin-top: 30px;"><span class="gptModel"
        @click="changModel">GPT{{ chatModel }}</span>
    </div>

</template>
<script>
import { Popover, Icon } from 'vant';
import axios from "axios";
import { mapActions, mapState,mapGetters } from "vuex";
export default {
  name: 'DefaultHeader',
  components: {
    [Popover.name]: Popover,
    [Icon.name]: Icon,
  },
  data() {
    return {
      chatModel: '4.0',
      company_name: 'LegalAI',
      company_code: '',
      authenticated: this.$store.state.auth.authenticated,
      logopath: '',
      path: '',
      // activeMenu: null,
    }
  },
  setup() {

  },
  computed: {
    ...mapGetters('chatinfo', ['getGPTmodel','getactiveMenu']),
    gptmodel(){
      return this.getGPTmodel;
    },
    activeMenu(){
      return this.getactiveMenu;
    },
    ...mapState({
      user: state => state.auth.user
    }),
  },
  mounted(){
    this.updateactiveMenu({activeMenu:null});
    document.addEventListener('click', this.globalClickHandler);
  },
  beforeUnmount() {
    document.removeEventListener('click', this.globalClickHandler);
  },
  created() {
    this.logopath = '/img/register_img/logo.png';
    if (this.authenticated &&  this.user?.company_name) {

          this.company_code = this.user.company_code;
          this.company_name = this.user.company_name;
    } else {
      this.company_name = 'Legal AI';
      this.title = 'Legal AI';
      // this.content = 'This is the default page.';
    }
  },
  methods: {
    globalClickHandler(e) {
      
      // 检查点击是否发生在菜单上
      if (!this.$refs.menu.contains(e.target) && this.activeMenu =='nomal' ) {
       
        this.updateactiveMenu({activeMenu:null}); // 关闭菜单
      }
    },
    navigateToPricePlan() {
            this.$router.push('/price');
        },
    gologin(){
      this.$router.push({name:'login'})
    },
    goregister(){
      this.$router.push({name:'registertype'})
    },
    getLawyerByEmail() {
      if (this.authenticated && this.user.role=='lawyer') {
            var id = this.user.lawyer_id;
            this.$router.push( {name:'editlawyer',params:{ id: id } });
      }else{
        return false;
      }
    },
    goAuthPage(router){
      if(this.authenticated ){
        if(router==''){
          return
        }
        this.$router.push(router)
      }else{
        if(router=='/users/chathistory'){
          this.toggleMenu('chathistory')
          
        }else{
          this.$router.push('/users/login')
        }
        // this.$router.push('/users/registerEmail')
       
      }
    },
    goCompanyHome() {
            if (this.authenticated && this.user?.company_id) {
                axios.get('/api/companyinfobyid', { params: { id: this.user.company_id } })
                    .then(({ data }) => {
                        this.company_code = data.company.uniq_code;
                        this.$router.push('/digital/home/' + this.company_code)
                    })
                    .catch((response) => {
                        // console.log(response);
                    });
            }else if(!this.authenticated ){
              // this.$router.push('/users/registerEmail')
              this.$router.push('/digital/home')
            }
            else {
                this.$router.push('/digital/home');
            }
        },
    ...mapActions("chatinfo",{
      updateGPTmodel: "updateGPTmodel",
      updateactiveMenu:"updateactiveMenu",
    }),
    isShowMenu(){
      let parts = this.$route.path.split("/");
      let routes = ["ailawyer"];
      return !routes.includes(parts[1]);
    },
    isGPTReveal() {
      let parts = this.$route.path.split("/");
      let routes = ["AIchatbot", "digital", "","ailawyer","AIlawyer"];
      return routes.includes(parts[1]);
    },
    isBackReveal() {
      let parts = this.$route.path.split("/");
      let routes = ["ailawyer", "/"];
      return !routes.includes(parts[1]);
    },
    // getCompanyinfo(path) {
    //   axios.get('/api/companyinfobypath', { params: { uniq_code: path } })
    //     .then((response) => {
    //       console.log(this.$route.path);
    //       if (response.data.company?.company_logo) {
    //         this.company_name = response.data.company.company_name;
    //         //this.logopath = response.data.company.company_logo;
    //       } else if (response.data.company?.id) {
    //         this.company_name = response.data.company.company_name;
    //         this.isCompany = true;
    //       } else {
    //         this.$router.push('/404');
    //       }
    //     })
    //     .catch((error) => {
    //       console.log('companyinfo', error);
    //     });
    // },
    toggleMenu(menuName) {
      if (this.activeMenu === menuName) {
        this.updateactiveMenu({activeMenu:null});
      } else {
        this.updateactiveMenu({activeMenu:menuName});
      }
    },
    changModel() {
      //console.log(this.chatModel);
      this.chatModel = this.chatModel === '3.5' ? '4.0' : '3.5';
      this.updateGPTmodel({gptmodel:this.chatModel})
    },
    ...mapActions({
      signOut: "auth/logout"
    }),
    pageBack() {//返回上一页
      //console.log('back');
      this.$router.go(-1);
    },
    async logout() {
      await axios.post('/logout').then(({ data }) => {
        this.signOut()
        this.$router.push({ name: "login" })
        // this.$store.commit('auth/setAuthenticated', false);
      }).catch(() => {
        this.$router.push({ name: "login" })
      })
    }
  }
};

</script>
  
<style >
/* Add your CSS styles here */
.back-icon-box {
  position: relative;
  /* 添加这行 */
  z-index: 1;
  /* 添加这行 */
}

.gptModel {
  position: relative;
  z-index: 1;
}

.hamburger-box{
  position: relative;
  z-index: 20;
}
.hamburger-nav-box {
  padding-left: 40px; /* 你可以改变这个值，直到找到你需要的位置 */
}
.hamburger-nav ul li{
      line-height: 40px;
  }

  .hamburger2{
        width:fit-content;
        height: fit-content;
        position: absolute;
        bottom: 0;
        left:-400px;
        transition: .3s;
    }

.hamburger2.active{
    left: 0;   /* 修改了这一行 */
}

.hamburger2-nav-box{
    position: relative;
        float: left;
        bottom: 67px;
        left: 15px;
        width: 15em;
        height: fit-content;
        font-size: 14px;
        font-weight: bold;
        border-radius: 18px;
        border:0.5px solid #8c599b ;
        overflow: hidden;
        background-color:white;
        z-index: 101;
        pointer-events: auto;
        padding-left: 40px;
}

.hamburger2-nav-box.active{
    display: block;  /* 修改了这一行 */
    
}

</style>
  