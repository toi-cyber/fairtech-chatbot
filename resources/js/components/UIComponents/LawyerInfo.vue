<template>
    <!-- <div class="contentsPanel">
        <dl>
            <dt><img :src="getavatar()" alt=""></dt>
            <dd>
                <h3>{{ lawyer.lawyer_name }}</h3><br>
                {{ lawyer.lawyer_job }}
            </dd>
        </dl>
        <p>{{ lawyer.lawyer_intro }}</p>
        <div class="btnSet clearfix">
            <div class="btn01" @click="goCompanyiChat">
                相談する
            </div>
            <div class="good"><img src="/img/chat_img/icon_good.png" alt="">{{ lawyer.lawyer_likes }}</div>
        </div>
    </div> -->
    <div class="lawyer-view-box-each">
        <div class="lawyer-view-box-content-icon-par">
            <div class="lawyer-view-box-content-icon">
                <img class="lawyer-view-box-content-icon-img" :src="getavatar()" alt="">
            </div>
            <div class="lawyer-view-box-content-icon-right">
                <div class="lawyer-view-box-content-icon-right-name">{{ lawyer.lawyer_name }} </div>
                <span>{{ lawyer.lawyer_job }}</span>
                <div class="spacebox" style="height: 15px;"></div>
                <input class="submit-button" style="margin-left: 0;font-size: 1.2em;" type="submit" value="相談する" @click="goCompanyiChat">
                <div class="view-heart-box">
                    <img class="view-heart-icon" src="/img/register_img/mark_star.png" alt="">
                    {{ lawyer.lawyer_likes }}
                </div>
            </div>
        </div>
        <div class="lawyer-view-box-content-bottombox">
            <p>{{ lawyer.company.company_address }}</p>
            <p>{{ lawyer.company.company_tel_num }}</p> 
            <p>得意分野:<span v-html="lawyer_specialty"></span></p>
            <!-- <p>専門分野:<span v-html="lawyer_specialty"></span></p> -->
            <p>自己紹介:{{ lawyer.lawyer_intro }}</p>
            <!-- <button class="lawyer-view-box-content-bottombox-button">＋ 続きを見る</button> -->
        </div>
    </div>
</template>

<script>
export default {
    props: {
        lawyer:{
            type:Object,
            type:true
        },
        companyCode: {
            type: String,
            required: true,
        }
    },
    data() {
    return {
        lawyer_specialty:'',
        lawyer_good_specialty:'',
    }
  },
    methods: {
        getavatar(){
            if(this.lawyer.lawyer_is_ai_avatar){
                return this.lawyer.lawyer_ai_avatar;
            }else {
                return this.lawyer.lawyer_avatar;
            }
        },
        getSpecialtyAndgood (){
            // 定义映射表
                let valueToText = {
                '1': '#遺産相続',
                '2': '#企業法務・顧問弁護士',
                '3': '#不動産・建築',
                '4': '#交通事故',
                '5': '#離婚・男女問題',
                '6': '#労働問題',
                '7': '#債権回収',
                '8': '#犯罪・刑事事件',
                '9': '#税務訴訟・行政事件',
                '10': '#医療問題',
                '11': '#インターネット問題',
                '12': '#AI・Web3関連',
                '13': '#国際・外国人問題',
                '14': '#借金・債務整理',
                '15': '#詐欺被害・消費者被害',
                '16': '#登記・供託',
                '17': '#簡裁訴訟代理',
                '20': '#契約書作成',
                '21': '#届出・許認可申請',
                '22': '#企業税務',
                '23': '#確定申告',
                '24': '#相続税対策',
                '25': '#決算処理等',
                '26': '#相続・贈与',
                '27': '#内部統制構築',
                '28': '#会計監査',
                '29': '#上場関連',
                '30': '#補助金申請',
                '31': '#労働・社会保険',
                '32': '#給与計算・年金',
                '33': '#特許・商標',
                '34': '#知財調査・訴訟',
                '35': '#国際・外国業務',
                '36': '#その他',
                };

                // 检查哪些选项被选中，并获取相应的文本
                let checkedTexts = [];
                if(this.lawyer.lawyer_good_specialty){
                    Object.entries(this.lawyer.lawyer_good_specialty).forEach(([key, value]) => {
                if (value) {
                    checkedTexts.push(valueToText[key]);
                }
                });
                // 转换为逗号分隔的字符串
                this.lawyer_good_specialty = checkedTexts.join('   &nbsp;    ');
                console.log(this.lawyer_specialty); 

                }
                checkedTexts = [];

                if(this.lawyer.lawyer_specialty){
                   
                Object.entries(this.lawyer.lawyer_specialty).forEach(([key, value]) => {
                if (value) {
                    checkedTexts.push(valueToText[key]);
                }
                });
                // 转换为逗号分隔的字符串
                this.lawyer_specialty = checkedTexts.join('     &nbsp;    ');

                }




            },
        goCompanyiChat() {
            this.$router.push('/AIchatbot/' + this.lawyer.company.company_code+ '/' + this.lawyer.lawyer_id)
        },
    },
    mounted() {
        this. getSpecialtyAndgood ();
        console.log(this.lawyer);
    }
};
</script>

<style scoped>
.lawyer-view-box-content-icon-img{
    border-radius: 50%; /* 让图片呈现为圆形 */
  height: 165px; /* 设定高度 */
  width: 165px; /* 设定宽度 */
  object-fit: cover; /* 让图片自动适应容器，但是可能会有部分被裁剪 */
  object-position: center; /* 将图片居中 */
  overflow: hidden; /* 超出部分隐藏 */
}

</style>
