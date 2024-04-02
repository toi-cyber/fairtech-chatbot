export default {
    namespaced: true,
    state: {
      chatinfo: {
        gptmodel:'4.0',
        activeMenu:null,
      }
    },
    mutations: {
      setGPTmodel (state, value) {
        state.chatinfo.gptmodel = value
      },
      setMenuActive(state, value){
        state.chatinfo.activeMenu = value
      }
    },
    actions: {
      updateGPTmodel({ commit }, {gptmodel}) {
        commit('setGPTmodel', gptmodel)
      },
      updateactiveMenu({ commit }, {activeMenu}) {
        commit('setMenuActive', activeMenu)
      },
    },
    getters: {
      getGPTmodel (state) {
        return state.chatinfo.gptmodel
      },
      getactiveMenu(state){
        return state.chatinfo.activeMenu
      }
    }
  }