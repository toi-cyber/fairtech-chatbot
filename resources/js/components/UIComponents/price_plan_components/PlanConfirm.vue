<template>
    <div class="popup-center-back" id="close"></div>
    <div class="popup" id="popup">
        <div class="popup-title"> 申し込みが完了しました！</div>
        <div class="popup-content">引き続きサービスをご利用ください。</div>
        <div class="spacebox" style="height: 15px;"></div>
        <div class="popup-close-box">
            <a class="defo-link" href="#">
                <div class="popup-close">閉じる✕</div>
            </a>
        </div>
    </div>

    <div class="title_box">
        <h2 size="4" style="color:  #8c599b;">申込内容を確認</h2>
    </div>

    <form @submit.prevent="submitForm">
        <div class="plan-panel">
            <div class="plan-panel-planname"><span style="font-weight: bold;">{{ plan.name }}</span></div>

            <span style="font-weight: bold;">選択したプラン</span>

            <div class="radio-label-box" v-if="plan">
                <label class="radio-label-plan-panel" style="margin-left:0px;">{{ plan.price }}円
                </label>
                <div class="plan-panel-message-box-02" v-html="plan.period_detail">
                </div>

            </div>
        </div>

        <div class="back-icon-box-02" @click="backpage">
            <a href="#"><img class="back-icon" src="/img/register_img/icon_return.png" alt=""></a>
            <div class="back-icon-label" style="top: -6px;"><span>内容を修正する</span></div>
        </div>
        <div class="underbar"></div>

        <div class="center-box">
            <div class="textbox-001-label" style="font-weight: 500;">
                下記規約に同意の上、お申し込みください。
            </div>
            <input   type="checkbox" required>
                <label  class="message_box">
                    
                    <a href="https://netscape.co.jp/legalai-terms" target="_blank" class="message_box">利用規約</a>に同意する
                </label>
        </div>
        <input class="submit-button" type="submit" value="申し込む" id="send">
    </form>
</template>

<script>
export default {
    data() {
        return {
            plan: {
            }
        }
    },
    mounted() {
        if (this.$route.query.id) {
            let id = this.$route.query.id;
            this.getPlans(id);
        } else {
            return this.$router.push("/price")
        }

    },
    methods: {
        backpage(){
            this.$router.go(-1);
        },
        getPlans(id) {
            axios.get('/api/getplans').then(({ data }) => {
                console.log(data);
                console.log(id);
                this.plan = data?.plans?.find(plan => plan.id == id);
                console.log(this.plan);

                if (!this.plan) {
                    return this.$router.push("/price")
                }
            })
                .catch((response) => {
                    console.log(response);
                })
        },

        submitForm() {
            console.log("#####決済開始#####");
            axios.post('api/stripe/session', { plan_id: this.plan.id })
                .then(res => {
                    console.log(res);
                     const url = res.data.url
                    if(res.data.type=="stripe"){
                        window.location.href = url;
                    }else{
                        this.$router.push(url)
                    }
                })
                .catch(err => { 
                    const url = err.data.url
                    if (url) {
                        this.$router.push(url)
                    }
                })
        },
    },
}
</script>
<style scoped>
/* @media (pointer: coarse) and (hover: none) {
  input[type=checkbox] {
    position: relative;
    top: -8px;
    left: 9px;
  }
} */


</style>
