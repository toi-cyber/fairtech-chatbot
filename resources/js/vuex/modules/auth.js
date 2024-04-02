import axios from 'axios'
import { isLoggedIn, logIn, logOut } from '@/mixins/Auth.js'

export default {
    namespaced: true,
    state: {
        authenticated: isLoggedIn(),
        user: {}
    },
    mutations: {
        SET_AUTHENTICATED(state, value) {
            state.authenticated = value
        },
        SET_USER(state, value) {
            state.user = value
        },
        CLEAR(state) {
            //仓库中用户信息清空
            state.authenticated = '';
            state.user = {};
            //本地存储数据清空
            logOut();
        }
    },
    actions: {
        login({ commit }) {
            return axios.get('/api/user').then(({ data }) => {
                commit('SET_USER', data.user)
                commit('SET_AUTHENTICATED', true)
                logIn()
            }).catch(() => {
                commit("CLEAR");
            })
        },
        logout({ commit }) {
            commit("CLEAR");
        }
    }
}