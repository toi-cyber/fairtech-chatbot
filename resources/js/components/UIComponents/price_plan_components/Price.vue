<template>
    <div class="title_box" style="margin-top: -12px;">
        <h2 size="4" style="color:  #8c599b;">料金プランを選択</h2>
    </div>
    <div class="spacebox" style="height: 15px;"></div>
    <div class="pricing-content-box">
        <form @submit.prevent="toConfirmPlan()">
            <div class="pricing-content-box-each" v-for="(plans, type) in planlist_orderbyType" :key="type">
                <!-- <router-link :to="'/price/plan?type='+plan.type" class="defo-link"> -->
                <div class="plan-label">
                    <div class="plan-labe-inner">
                        <div class="plan-name">{{ plans[0].name }}</div>
                        <!-- <div class="price">{{ plan.price }}円</div> -->
                    </div>
                    <!-- <img class="next-icon" src="/img/register_img/icon_next.png" alt=""> -->
                </div>
                <!-- </router-link> -->
                <div class="price-ditail">
                    <div class="plan-panel">
                        <span style="font-weight: bold;">サブスクリプションのプランを選択</span>
                        <div class="radio-label-box" v-if="planlist">
                            <div v-for="(plan, index) in plans" :key="plan.name">
                                <label class="radio-label-plan-panel" :class="{ 'disabled-option': (plan.type === 'business' && (user.role=='general_user'||!user.role))||(plan.type === 'basic' && user.role!='general_user') }">
                                    <input v-if="!shouldDisable(plan.type, plan.period)" type="radio" name="plan" :value="plan.id" v-model="checkedPlan" :disabled="(plan.type === 'business' && (user.role=='general_user'||!user.role))||(plan.type === 'basic' && user.role!='general_user')" required />
                                    <span class="radio-text-02">{{ plan.price }}円</span>
                                    <span v-if="shouldDisable(plan.type, plan.period)">-購読中</span>
                                </label>
                                <div class="plan-panel-message-box" v-html="plan.period_detail">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="price-ditail-box" :id="'tab-' + (index+1)" v-bind:class="{ active: showDetails[index] }" v-html="plan.detail">
                  </div>
                  <div class="float-right-box">
                      <button class="detail-button" :id="'open-' + (index+1)" v-show="!showDetails[index]" @click="showDetails[index] = true">詳細を見る＋ </button>
                  </div>
                  <div class="float-right-box">
                      <button class="detail-close-button" :id="'close-' + (index+1)" v-bind:class="{ active: showDetails[index] }" @click="showDetails[index] = false">閉じる✕ </button>
                  </div>  -->
            </div>
            <div class="attention">※価格の変更やキャンセル方法の詳細については、<a href="https://netscape.co.jp/legalai-terms" target="_blank"
                    class="message_box">利用規約</a>をご覧ください。</div>
                    <div class="underbar"></div>
            <input v-if="!subscriping" class="submit-button-3" type="submit" value="カートに追加する" id="send">
        </form>
    </div>
</template>

<script>
import axios from 'axios';
import { ref, reactive, onMounted } from 'vue';
import { mapActions,mapState } from "vuex";
export default {
  setup() {

      let showDetails = reactive([]);


      return {
          showDetails,

      };
  },
  computed:{
    ...mapState({
            user: state => state.auth.user
        }),
  },
  data() {
    return {
        subscriping:false,
        checkedPlan:'',
        authenticated: this.$store.state.auth.authenticated,
        planlist:{},
        planlist_orderbyType:{}

    }
  },
  mounted(){
    console.log(this.user)
    this.updateactiveMenu({activeMenu:null});
    this.getPlans();
  },
  methods:{
    ...mapActions("chatinfo",{
      updateGPTmodel: "updateGPTmodel",
      updateactiveMenu:"updateactiveMenu",
    }),
    shouldDisable(planType, planPeriod) {
        if(this.user.plan_type === planType && this.user.plan_period === planPeriod){
            this.subscriping=true;
            return true;
        }
            
    },
    toConfirmPlan(){
        let confirmplan = null;

        // 遍历每个类型中的计划列表
        for (const type in this.planlist_orderbyType) {
            confirmplan = this.planlist_orderbyType[type].find(plan => plan.id === this.checkedPlan);
            
            // 如果找到了匹配的计划，就跳出循环
            if (confirmplan) {
                break;
            }
        }

        if (confirmplan) {
            console.log('confirmplan');
            console.log(confirmplan);
            return this.$router.push('/price/planconfirm?id=' + confirmplan.id);
        } else {
            console.log('没有找到匹配的计划');
            // 可以添加一些用户提示，比如弹窗或者其他方式
        }
    },
    getPlans(){
        axios.get('/api/getplans').then(({data}) => {
            console.log(data);
            let seenTypes = {};
            let sortplan=data?.plans.sort(function(a, b) { return a.price - b.price;});
            this.planlist=sortplan.filter((plan) => {
                // 如果已经看到过这个类型，就跳过这个元素
                if (seenTypes[plan.type]) {
                    return false;
                }else if(plan.type=='free'&& this.authenticated){
                    return false;
                }
                // 否则，我们记录这个类型，并包含这个元素
                seenTypes[plan.type] = true;
                return true;
            });
            
            console.log(this.planlist);
            this.planlist_orderbyType = this.groupByType(data?.plans);
            
        })
        .catch((response)=>{
            console.log(response);
        })
    },
    groupByType(plans) {
        return plans.reduce((acc, plan) => {
            if (plan.type === 'free' && this.authenticated) {
                return acc;
            }
            (acc[plan.type] = acc[plan.type] || []).push(plan);
            return acc;
        }, {});
    }

  },
};
</script>

<style scoped>
.radio-label-plan-panel {
    margin-left: -12px;
}
.radio-text-02:before {
    width: 10px;
    height: 10px;
}

.disabled-option {
    color: #aaa; /* 灰色字体 */
    background-color: #f0f0f0; /* 浅灰色背景 */
    cursor: not-allowed; /* 禁止符号的鼠标光标 */
  }
</style>
