<template>
    <div class="popup-center-back" id="close"></div>
    <div class="popup-center" id="popup">
        <div class="popup-title"> 会員登録はお済みですか？</div>
        <div class="popup-content">こちらのプランをご利用になるには会員登録が必要です。</div>
        <div class="spacebox" style="height: 15px;"></div>
        <input class="submit-button-3" type="submit" value="新規会員登録" style="margin-bottom: 14px;">
        <div class="attention" style="text-align: center;">※会員登録がお済みの方はログインしてください。</div>
        <div class="spacebox" style="height: 5px;"></div>
        <input class="submit-button" type="submit" value="ログイン" style="margin-bottom: 20px;">
    </div>
    <div class="title_box">
        <h2 size="4" style="color:  #8c599b;">料金プラン期間を選択</h2>
    </div>
    <form @submit.prevent="toConfirmPlan()">
        <div class="plan-panel">
            <div class="plan-panel-planname">
                <span style="font-weight: bold;">{{ planName }}</span>
            </div>

            <span style="font-weight: bold;">サブスクリプションのプランを選択</span>

            <div class="radio-label-box" v-if="planlist">
                <div v-for="(plan, index) in planlist" :key="index">

                    <label class="radio-label-plan-panel">
                        <input type="radio" name="plan" :value="plan.id" v-model="checkedPlan" required/>
                        <span class="radio-text-02">{{ plan.price }}円</span>
                    </label>
                    <div class="plan-panel-message-box"  v-html="plan.period_detail">
                    </div>
                </div>
            </div>

            <div class="attention">※価格の変更やキャンセル方法の詳細については、<a href="https://netscape.co.jp/legalai-terms" target="_blank" class="message_box">利用規約</a>をご覧ください。</div>
        </div>

        <div class="underbar"></div>

        <input class="submit-button-3" type="submit" value="カートに追加する" id="send">

    </form>
</template>

<style scoped>

.radio-label-plan-panel {
    margin-left: -12px;
}


</style>
<script>
export default {
    data() {
    return {
        checkedPlan:'',
        planlist:{},
        planName:"",
    }
  },
  mounted(){
    let type = this.$route.query.type;
    console.log('/api/getplans/{'+type+'}')
    this.getPlans(type);
  },
  methods:{
    getPlans(type){

        axios.get('/api/getplans/'+type).then(({data}) => {
            console.log(data);
            if(data?.plans){
                this.planlist=data?.plans;
                this.planlist.sort(function(a, b) {
                    return a.price - b.price;
                });
                this.planName=data?.plans[0]?.name;
            }else{
                this.$router.push("/price")
            }
            console.log(this.planlist);
        })
        .catch((response)=>{
            console.log(response);
            return this.$router.push("/price")
        })
    },
    toConfirmPlan(){
        let confirmplan = this.planlist.find(plan => plan.id === this.checkedPlan);
        console.log('confirmplan');
        console.log(confirmplan);
        return this.$router.push('/price/planconfirm?id='+confirmplan.id)
    }

  },
};
</script>