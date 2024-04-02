<template>

        <div class="header-box"></div>
        <header class="header">
            <a href="#"><img class="header-menu-icon" src="images/icon_menu.png" alt=""></a>
            <a href="#"><img class="logo" src="images/logo.png" alt=""></a>
        </header>
        <div class="back-icon-box">
            <a href="#"><img class="back-icon" src="images/icon_return.png" alt=""></a>
        </div>
        <div class="title_box">
            <h2 class="title-heading" size="4">チームメイトを招待する</h2>
        </div>
        <div class="message_box-002">
            <h2 class="title-heading" size="4">チームメイトを招待して追加登録を行います。</h2>
        </div>
        <form class="" action="#" method="post">
            <label>
                <div class="get-share-link-box">
                    <img class="get-share-link-icon" src="images/icon_link.png" alt="">
                    <div class="get-share-link">共有可能なリンクを取得</div>
                </div>
                <span class="textbox-003-label">メールアドレスを入力</span>
                <input type="email" class="textbox-003" name="email-01" value="" placeholder="abc@legalai.co.jp" require/>
                <input type="email" class="textbox-003" name="email-02" value="" placeholder="abc@legalai.co.jp" />
                <input type="email" class="textbox-003" name="email-03" value="" placeholder="abc@legalai.co.jp" />
            </label>
            <div class="spacebox" style="height: 10px;"></div>
            <div class="">
                <div class="back-icon-box">
                    <a href="#"><img class="add-icon" src="images/icon_add.png" alt=""></a>
                    <div class="back-icon-label-002">項目を追加、もしくは一括で招待</div>
                </div>
            </div>
            <div class="underbar"></div>
            <input class="submit-button" type="submit" value="    招待する    ">
        </form>

</template>

<style scoped>

/* Add your CSS styles here */

.title-heading {
        font-size: 1.5rem; /* Adjust the font size as needed */
        /* Other styles for the heading element */
        }

</style>