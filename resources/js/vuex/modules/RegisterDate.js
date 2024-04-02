export default {
    namespaced: true,
    state: {
      registerDate: {
        // user:{},
        // lawyer:{},
        lawyer: {
            lawyer_name: '',
            lawyer_job: '',
            lawyer_intro: '',
            lawyer_gender: 'M',
            lawyer_number: '',
            lawyer_url: '',
            },
        user: {
            firstname: '',
            lastname: '',
            email: '',
            password: '',
            company_name: '',
            }
      }
    },
    mutations: {
      setNewUserDate (state, value) {
        state.registerDate.user = value
      },
      setNewLawyerDate (state, value) {
        state.registerDate.lawyer = value
      }
    },
    actions: {
      updateRegisterDate({ commit }, {lawyer,user}) {
        commit('setNewUserDate', user)
        commit('setNewLawyerDate', lawyer)
      }
    },
    getters: {
      getRegisterUser (state) {
        return state.registerDate.user
      },
      getRegisterLawyer  (state) {
        return state.registerDate.lawyer
      }
    }
  }