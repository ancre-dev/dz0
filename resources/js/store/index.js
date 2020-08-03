import Vue from 'vue'
import Vuex from 'vuex'

//import Api from '@/services/api'

Vue.use(Vuex)

export default new Vuex.Store({
    state: {
        agents: [],
        instructors: [],
    },

    mutations: {
        SET_AGENTS (state, agents) {
            state.agents = agents
        },
        SET_INTRUCTORS (state, instructors) {
            state.instructors = instructors
        },
    },

    actions: {
        async fetchData ({ commit }) {
            const response = await axios.get(`/api/agents`)
            const agents = response.data
            commit('SET_AGENTS', agents)

            // const respInstructors = await axios.get(`/api/instructors`)
            // const instructors = respInstructors.data.data
            // commit('SET_INTRUCTORS', instructors)
        }
    },

    modules: {
    },

    getters: {
    }
})