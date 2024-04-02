<template>
    <footer class="footer">
        <div class="footer-content-box">
            <div class="footer-flex-box">
                <div class="icon-box-par">
                    <router-link to="/freechat"><img class="footer-icon" src="/img/register_img/icon_home.png" alt=""></router-link>
                </div>
                <div class="icon-box-par">
                    <a @click="goCompanyHome"><img class="footer-icon" src="/img/register_img/icon_people.png" alt=""></a>
                </div>
                <div class="icon-box-par" >
                    <a @click.prevent="toggleMenu('lawyer')"><img id="icon-libra" class="footer-icon"
                        src="/img/register_img/icon_libra.png" alt="" @click="toggleNormalMenu"></a>
                </div>
                <div class="icon-box-par">
                    <a><img class="footer-icon" src="/img/register_img/icon_medal.png" alt=""></a>
                </div>
                <div class="icon-box-par">
                    <a ><img class="footer-icon" src="/img/register_img/icon_text.png" alt=""></a>
                </div>
            </div>
        </div>
    </footer>
    <div class="footer-box"></div>
</template>
  
<script>
import { Popover, Icon } from 'vant';
import axios from "axios";
import { mapActions, mapState,mapGetters } from "vuex";

export default {
    name: 'DefaultFooter',
    components: {
        [Popover.name]: Popover,
        [Icon.name]: Icon,
    },
    data() {
        return {
            company_code: '',
            authenticated: this.$store.state.auth.authenticated
        }
    },
    computed: {
        ...mapGetters('chatinfo', ['getactiveMenu']),
    activeMenu(){
      return this.getactiveMenu;
    },
        ...mapState({
            user: state => state.auth.user
        }),
    },
    methods: {
        ...mapActions("chatinfo",{
      updateactiveMenu:"updateactiveMenu",
    }),
        toggleMenu(menuName) {
      if (this.activeMenu === menuName||this.user.role!='lawyer'||!this.authenticated) {
        this.updateactiveMenu({activeMenu:null});
      } else {
        this.updateactiveMenu({activeMenu:menuName});
      }
    },
        getLawyerByEmail() {
      if (this.authenticated) {
        axios.get('/api/lawyerinfoByUserId', { params: { id: this.user.id } })
          .then(({ data }) => {
            var id = data.lawyer.lawyer_id;
            this.$router.push( {name:'editlawyer',params:{ id: id } });
          })
          .catch((response) => {
            console.log(response);
          });
      }
      else {
        this.$router.push('/login');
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
                        console.log(response);
                    });
            }
            else {
                this.$router.push('/digital/home');
            }
        },


    }

};
</script>
  
  <style scoped>

  /* Add your CSS styles here */





  
  </style>
  