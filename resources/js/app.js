import './bootstrap';
import { createApp } from 'vue';
import store from './vuex';
import router from './routes';
import App from './App.vue';
// import "../sass/app.scss" ;
import ArcoVue from '@arco-design/web-vue';

import '@arco-design/web-vue/dist/arco.css';

// import { Loading,Overlay } from 'vant';
//Button
import 'vant/lib/index.css';

const app = createApp(App);
// app.use(Loading);
// app.use(Overlay);
// app.use(Button);
app.use(ArcoVue);
app.use(router).use(store).mount('#app');
