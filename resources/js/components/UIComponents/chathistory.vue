<template>
  <div>
    <div class="tab-container title_box">

      <button class="tab" :class="{ active: activeTab === 'tab1' }" @click="openTab('tab1')">質問・回答リスト</button>

      <button class="tab tab2" :class="{ active: activeTab === 'tab2' }" @click="openTab('tab1')">足跡</button>
    </div>
    <!-- 改tab2恢复 -->
    <div id="tab2" class="tab-content" v-if="activeTab == 'tab2'">
      <div class="member-box">
        <div class="member" v-for="(chat, index) in historyList_law" :key="chat.chat_id">
          <!-- <img class="member-icon" :src=lawyer.lawyer_ai_avatar alt=""> -->
          <div class="member-name-box">{{ chat.lawyer_name }} <br/><span class="grayfont" >{{ chat.chat_list[0].created_at }}</span></div>
          <div class="member-right-box">
            <a  @click="deletehistory('lawyer',chat.lawyer_id)" class="member-link">削除</a>
          </div>
          <div>
            <div class="price-ditail-box" :id="'tab-' + (index+1)" v-bind:class="{ active: showDetails[index] }" >
              {{ index }}
            </div>
            <div class="float-left-box">
              <button class="detail-button" :id="'open-' + (index+1)" v-show="!showDetails[index]" @click="showDetails[index] = true">詳細を見る＋ </button>
            </div>
            <div class="float-left-box">
              <button class="detail-close-button" :id="'close-' + (index+1)" v-bind:class="{ active: showDetails[index] }" @click="showDetails[index] = false">閉じる✕ </button>
            </div> 
          </div>
        </div>
        <!--ここまで-->
      </div>
      <br/>
    </div>

    <div id="tab1" class="tab-content" v-if="activeTab == 'tab1'">
      <div class="member-box">
        <div class="member" v-for="(chat, index) in historyList_chat" :key="chat.chat_id">
          <!-- <img class="member-icon" :src=lawyer.lawyer_ai_avatar alt=""> -->
          <div class="member-chat-name-box flex-container">
            <div>
            {{ chat.created_at }}  {{ chat.lawyer_name }}
          </div>
            <!-- <span class="grayfont" >{{ chat.lawyer_name }}</span> -->
            <a @click="deletehistory('chat',chat.chat_id)" class="member-link">[削除]</a>
          </div>
          <!-- <div class="member-right-box">
            <a @click="deletehistory('chat',chat.chat_id)" class="member-link">[削除]</a>
          </div> -->
          <div>
            <div class="price-ditail-box" :id="'tab-' + (index+1)" v-bind:class="{ active: showDetails[index] }" >
              質問：{{ chat.question }}<br/>
              回答：{{ chat.answer }}
              <br/>
            </div>
            <div class="float-left-box">
              <button class="detail-button" :id="'open-' + (index+1)" v-show="!showDetails[index]" @click="showDetails[index] = true">＋続きをる</button>
            </div>
            <div class="float-left-box">
              <button class="detail-close-button" :id="'close-' + (index+1)" v-bind:class="{ active: showDetails[index] }" @click="showDetails[index] = false">閉じる✕ </button>
            </div> 
          </div>
        </div>
        <!--ここまで-->
      </div>
    </div>
  </div>
</template>
  
  <script>
import { showConfirmDialog,Col, Row} from 'vant';
import { ref, reactive } from 'vue';

  export default {
    setup() {
      let showDetails = reactive([]);


      return {
          showDetails,

      };
  },
    data() {
      return {
        activeTab: 'tab1',
        historyList_law:[],
        historyList_chat:[],
      };
    },
    mounted() {
      this.getHistorybylawyer();
      this.getHistory();

    },
    methods: {
      openTab(tabName) {
        this.activeTab = tabName;
        console.log(this.activeTab);
      },
      getHistorybylawyer(){
        axios.get('/api/chat', {params: { "isOrderBy": true,"isGroupBy": true} })
            .then(response => {
                console.log(response.data);
                this.historyList_law = response.data.chats;
            })
            .catch(error => {
                console.log(error);
            });
      },
      getHistory(){
        axios.get('/api/chat')
            .then(response => {
                console.log(response.data);
                this.historyList_chat = response.data.chats;
            })
            .catch(error => {
                console.log(error);
            });

      },
      deletehistory(type,id){
        showConfirmDialog({
                  confirmButtonText: '削除',
                  cancelButtonText: 'キャンセル',
                  title: '削除確認',
                  confirmButtonColor: 'red',
                  message:
                      '削除してもよろしいですか？',
              })
                  .then(() => {
                      axios.delete('/api/chat', { params: { "id": id, "type": type } })
                          .then(response => {
                              console.log(response.data);
                              console.log('delete success');
                              this.getHistorybylawyer();
                              this.getHistory();

                          })
                          .catch(error => {
                              console.log(error);
                          });
                  })
                  .catch(() => {
                      // on cancel
                  });
      },

    }
  };
  </script>
  
  <style scoped>
 .tab-container {
  position: relative;
  overflow: hidden;
}

.tab {
background-color: #fff;  /* 修改背景颜色为白色 */
  border: 1px solid #8c599b;
  color: #8c599b;
  padding: 5px 17px;
  max-width: 200px;
  min-width: 110px;
  cursor: pointer;
  flex: 1;
  font-weight: bold;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
  position: relative; /* 为使 z-index 属性生效，设置 position 属性为除 static 外的任何值 */
  z-index: 1;
}
.tab2{
    margin: 0 -7px;
}



/* .tab:hover {
  background-color: #8c599b;
} */

.tab.active {
  background-color: #8c599b;
  color: white;
  z-index: 2;
}
.grayfont{
  color: gray; 
  font-size: small;
}
.member-chat-name-box{
  padding-top: 9px;
  color: #8c599b;
  display: flex;
  justify-content: space-between;
  font-size: 16px;
        /* width: fit-content; */
  position: relative;
  white-space: nowrap; /* 防止文本换行 */
  overflow: hidden; /* 隐藏超出的内容 */
  text-overflow: ellipsis; /* 当文本溢出时显示省略号 */
}

.member {
    width: 100%;
    height: auto;
    border-bottom: #e0c9e1 2px solid;
}
.price-ditail-box.active{
       height: auto;
    }
.price-ditail-box{
       height: 30px;
    }
.member-link{
  text-decoration: none;
}

.flex-container {
    display: flex;
    justify-content: space-between;
    align-items: center;  
}

  </style>
  