<template>
    <div class="title_box">
        <h2 class="title-heading" size="4">登録内容を確認</h2>
    </div>
    <form class="label" @submit.prevent="registSubmit">
        <label>
            <span class="textbox-001-label">資格者種別</span>
            <input type="text" class="textbox-002" name="company_name" v-model="lawyer.lawyer_job" disabled />
        </label>
        <div style="display: flex; justify-content: space-between;">
            <label style="flex: 1; margin-right: 10px;">
                <span class="textbox-001-label">姓</span>
                <input type="text" class="textbox-001" name="name" v-model="user.lastname" disabled style="width: 80%; box-sizing: border-box;"/>
            </label>
            <label style="flex: 1;">
                <span class="textbox-001-label">名</span>
                <input type="text" class="textbox-001" name="name" v-model="user.firstname" disabled style="width: 80%; box-sizing: border-box;"/>
            </label>
        </div>

        <label>
            <span class="textbox-001-label">法人名（もしくは屋号）</span>
            <input type="text" class="textbox-001" name="company_name" v-model="user.company_name" disabled />
        </label>



        <!-- <label>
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
                <input type="radio" name="gender" value="F" v-model="lawyer.lawyer_gender" disabled />
                <span class="radio-text">女性</span>
            </label>
        </div>
        <label>
            <span class="textbox-001-label">メールアドレス</span>
            <input type="email" v-model="user.email" class="textbox-001" name="email" disabled />
        </label>

        <label>
            <span class="textbox-001-label">パスワード</span>
            <input type="password" v-model="user.password" class="textbox-001" name="password" placeholder="・・・・・・・・"
                disabled />
        </label>
        <div class="icon-box-parent">
            <slot></slot>
            <!-- <div class="icon-box">
                        <span class="textbox-001-label">マイアイコン</span>
                        <div class="attachment-1">
                             <label><input type="file" name="my-icon" class="" disabled></label>
                        </div>
                    </div>

                    <div class="icon-box">
                        <span class="textbox-001-label">企業アイコン(※白1色データのみ)</span>
                        <div class="attachment-2">
                             <label><input type="file" name="my-icon" class="" disabled></label>
                        </div>
                    </div> -->

        </div>
        <div class="back-icon-box">
            <a @click="backReset">
                <img class="back-icon custom-vertical-align" src="/img/register_img/icon_return.png" alt="">
                <div class="back-icon-label">入力内容を修正する</div>
            </a>
        </div>
        <div class="underbar"></div>
        <div class="center-box">
            <div class="textbox-001-label">
                下記規約に同意の上、会員登録をお願いします。
            </div>
            <input id="checkbox" class="checkbox" type="checkbox" required>
            <label for="checkbox" class="message_box custom-display"><a href="https://netscape.co.jp/legalai-terms"
                    target="_blank" class="message_box">利用規約</a>に同意する</label>
        </div>
        <input class="submit-button" type="submit" value="        登録        ">
    </form>
</template>
  
<script>
import { mapGetters } from 'vuex'
export default {
    name: 'Body',
    computed: {
        ...mapGetters('registerDate', ['getRegisterUser', 'getRegisterLawyer']),
        user() {
            return this.getRegisterUser;
        },
        lawyer() {
            return this.getRegisterLawyer;
        },
    },
    methods: {
        backReset() {
            const value = 'Back to Form';
            this.$emit('custom-event', value);
        },
        registSubmit() {
            const value = 'submit';
            this.$emit('custom-event', value);

        }

    },
    mounted() {
        console.log(this.user);
    }
};
</script>
  
<style scoped>
/* Add your CSS styles here */
.custom-vertical-align {
    vertical-align: baseline !important;
}

.custom-display {
    display: contents !important;
}

input[type="checkbox"]::before,
input[type="checkbox"]::after {
    box-sizing: unset;
}

.label .radio-label-box label {
    display: contents !important;
}
</style>
  