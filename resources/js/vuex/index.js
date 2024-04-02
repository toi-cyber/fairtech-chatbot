import { createStore } from "vuex";
import auth from '@/vuex/modules/auth'
import registerDateModule from "@/vuex/modules/RegisterDate";
import chatinfo from "@/vuex/modules//chatinfo";


const store = createStore({
    modules: {
        auth,
        registerDate: registerDateModule,
        chatinfo,
    }
})

export default store;