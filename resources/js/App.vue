<template>
  <div id="appArea" class="container">
      <!--<router-view name="header"></router-view>-->
      <!--<router-view name="navbar"></router-view>-->
      <!-- <transition name="fade"
      mode="out-in"> -->
      <router-view></router-view>
      <!-- </transition> -->
      <!--<router-view name="default"/>-->
      <!--<router-view v-slot="{ Component, route }">-->
          <!--<transition name="fade"-->
                      <!--mode="out-in">-->
              <!--<component :is="Component" :key="route.path"/>-->
          <!--</transition>-->
      <!--</router-view>-->
      <!--<router-view name="footer"></router-view>-->
  </div>
</template>




<script>
  export default {
      created: function () {
      },
  }
</script>
<style>
  @import '../css/app.css';
  .container {
  overflow: auto;
  scrollbar-width: none; /* Firefox */
}

.container::-webkit-scrollbar {
  display: none; /* Chrome, Safari and Opera */
}


</style>
