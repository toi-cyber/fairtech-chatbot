<template>
    <div class="">
        <div class="lawyer-view-box">
            <lawyer-info v-for="(lawyer, index) in lawyers" :key="index" :lawyer="lawyer"
                :company-code="company.uniq_code" />
        </div>
    </div>
    <div class="loader" v-show="page < maxpage" ref="loader">Loading...</div>
</template>

<script>
import axios from "axios";
import LawyerInfo from "./LawyerInfo.vue";
import { Pagination, Icon } from 'vant';
import { ref } from 'vue';
import { mapActions, mapState, mapGetters } from "vuex";

export default {
    components: {
        LawyerInfo,
        [Pagination.name]: Pagination,
        [Icon.name]: Icon,
    },
    setup() {
        const currentPage = ref(1);
        return { currentPage };
    },
    data() {
        return {
            maxpage:1,
            page:1,
            // totalItems: 0,
            company: {
                "company_name": "",
                "company-description": "",
                "uniq_code": "",
            },
            lawyers: [],
            // thisPageLawyers: [],
        };
    },
    computed: {
        ...mapGetters('chatinfo', ['getGPTmodel', 'getactiveMenu']),
        gptmodel() {
            return this.getGPTmodel;
        },
        activeMenu() {
            return this.getactiveMenu;
        },
        ...mapState({
            user: state => state.auth.user
        }),
    },
    beforeUnmount() {
        // 移除滚动监听器
        window.removeEventListener('scroll', this.handleScroll);
    },

    mounted() {
        if(this.$route.query.stage){
            console.log(this.$route.query.stage);
            this.toggleMenu(this.$route.query.stage);
        }

        //|| this.user.company_code;
        window.addEventListener('scroll', this.handleScroll);

        if (this.user.role == 'lawyer'|| this.user.role == 'admin') {
            axios.get('/api/companyinfobypath', { params: { uniq_code: this.user.company_code } }).then(response => {
                if (response.data.company?.id) {
                    this.company = response.data.company;
                    axios.get('/api/lawyersbycompanyid', { params: { "company_id": this.company.id,"is_verified":false } })
                        .then(response => {
                            this.lawyers = response.data.lawyers;
                            // this.totalItems = response.data.lawyers.length;
                            // this.getthisPageLawyers();
                        })
                        .catch(error => {
                            console.log(error);
                        });
                } else {

                    axios.get('/api/alllawyers', { params: { "page": 1 ,"is_verified": true} })
                        .then(response => {
                            this.lawyers = response.data.data.lawyers;
                            console.log(this.lawyers)
                        })
                        .catch(error => {
                            console.log(error);
                        });
                }

            }).catch(error => {
                console.error(error);
            });

        } else {
            axios.get('/api/alllawyers', { params: { "page": this.page,"is_verified": false } })
                        .then(response => {
                            console.log(response)
                            this.lawyers = response.data.data.lawyers;
                            this.maxpage=response.data.meta.last_page;
                            console.log(this.maxpage)
                        })
                        .catch(error => {
                            console.log(error);
                        });
        }

    },
    methods: {
        toggleMenu(menuName) {
        if (this.activeMenu === menuName) {
            this.updateactiveMenu({activeMenu:null});
        } else {
            this.updateactiveMenu({activeMenu:menuName});
        }
        },
        ...mapActions("chatinfo",{
        updateGPTmodel: "updateGPTmodel",
        updateactiveMenu:"updateactiveMenu",
        }),
        async handleScroll() {
            const nearBottom = window.innerHeight + window.scrollY >= document.body.offsetHeight - 500;
            if (nearBottom && this.page < this.maxpage) {
                this.page += 1;
                try {
                    console.log('load');
                    let response = await axios.get('/api/alllawyers', { params: { "page": this.page,"is_verified": false } });
                    this.lawyers = [...this.lawyers, ...response.data.data.lawyers];
                } catch (error) {
                    console.log(error);
                }
            }
        },
    }
}
</script>

<style scoped>

.loader {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100px;  /* 需要设置一个高度，否则 flex 布局可能不会生效 */
    text-align: center;
}

</style>