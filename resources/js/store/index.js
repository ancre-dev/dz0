import Vue from 'vue'
import Vuex from 'vuex'

//import Api from '@/services/api'

Vue.use(Vuex)

export default new Vuex.Store({
    state: {
        agents: [],
        instructors: [],
        customers: [],
        jumps: [],
        totals:[],
        canceled:[],
        addons: [],
        merch: [],
        pilots: []
    },

    mutations: {
        SET_AGENTS (state, agents) {
            state.agents = agents
        },
        SET_INTRUCTORS (state, instructors) {
            state.instructors = instructors
        },

        SET_CUSTOMERS (state, customers) {
            state.customers = customers
        },

        SET_JUMPS (state, jumps) {
            state.jumps = jumps
        },

        SET_TOTALS (state, totals) {
            state.totals = totals
        },

        SET_CANCELED (state, canceled) {
            state.canceled = canceled
        },

        SET_ADDONS (state, addons) {
            state.addons = addons
        },

        SET_MERCH (state, merch) {
            state.merch = merch
        },

        SET_PILOT (state, pilots) {
            state.pilots = pilots
        },
    },

    actions: {
        async fetchData ({ commit }) {
            const response = await axios.get(`/api/agents`)
            const agents = response.data
            commit('SET_AGENTS', agents)

            const respInstructors = await axios.get(`/api/instructors`)
            const instructors = respInstructors.data
            commit('SET_INTRUCTORS', instructors)


            const rCustomers = await axios.get(`/api/customers`)
            const customers = rCustomers.data
            commit('SET_CUSTOMERS', customers)

            const rJumps = await axios.get(`/api/jumps`)
            const jumps = rJumps.data
            commit('SET_JUMPS', jumps)

            const rTotals = await axios.get(`/api/jumps/totals`)
            const totals = rTotals.data
            commit('SET_TOTALS', totals)

            const rCanceled = await axios.get(`/api/jumps/canceled`)
            const canceled = rCanceled.data
            commit('SET_CANCELED', canceled)

            const rAddons = await axios.get(`/api/addons`)
            const addons = rAddons.data
            commit('SET_ADDONS', addons)

            const rMerch = await axios.get(`/api/merch`)
            const merch = rMerch.data
            commit('SET_MERCH', merch)

            const rPilot = await axios.get(`/api/pilots`)
            const pilots = rPilot.data
            commit('SET_PILOT', pilots)
        }
    },

    modules: {
    },

    getters: {
    }
})