import Vue from 'vue'
import VueRouter from 'vue-router'
import store from './store/index.js'

//Views
import NotFound from './components/NotFound'

// import Customer from './pages/Customer'
// import Reception from './pages/Reception'
import Agent from './pages/Agent'
import Home from './pages/Home'
import Instructor from './pages/Instructor'
//import Totals from './pages/Totals'
//import Canceled from './pages/Canceled'
import Addons from './pages/Addons'
import Merch from './pages/Merch'
import Pilot from './pages/Pilot'
import Plain from './pages/Plain'
import Manifest from './pages/Manifest'
import Results from './pages/Results'
import Dashboard from './pages/Dashboard'
import Product from './pages/Product'
//import Cart from './pages/Cart'
//import WeeklyJumps from './pages/WeeklyJumps'
//import RangeDetail from './reports/RangeDetail'
import InstructorsReport from './reports/InstructorsReport'
import Resource from './pages/Resource'
import DailyReport from './reports/DailyReport'
import ReportbyDateRange from './reports/ReportbyDateRange'
//import rigComponent from './pages/Component'
import Rig from './pages/Rig'
import PckgSales from './reports/PckgSales'
import ComponentsLog from './reports/ComponentsLog'
import Packer from './pages/Packer'
import ResourcesLog from './reports/ResourcesLog'
import Transactions from './reports/Transactions'
import Jumps from './pages/Jumps'

const View = { template: '<router-view></router-view>' }

Vue.use(VueRouter)

let router = new VueRouter({
    mode: 'history',
    routes: [
        { 
            path: '/home', 
            component: Home, 
            name : 'check-in',

            beforeEnter (to, from, next) {


                if (store.getters.ability.lenght == 0 ||
                    !store.getters.ability.includes('checkin-access')
                    ){

                    next({ name : "dailyreport"})

                } else {
                        next()
                }

            }

            
        },
        { path : '/transactions', component : Transactions, name : 'transactions' },
        { path : '/jumps', component : Jumps, name : 'jumps' },
        { path: '/manifest', component: Manifest, name : 'manifest' },
        { path: '/results', component: Results, name : 'jumps-search' },
        { path : '/rigs', component : Rig, name : 'rigs' },
        
        { 
            path: '/settings', 
            name : 'settings', 

            component: View, 
            redirect : { name : 'settings-dashboard' },
            children : [
                { path: 'dashboard', component: Dashboard, name : 'settings-dashboard' },
                { path: 'agents', component: Agent, name : 'agents' },
                { path: 'instructors', component: Instructor, name : 'instructors' },
                { path: 'addons', component: Addons, name: 'addons', },
                { path: 'merch', component: Merch, name : 'merch' },
                { path: 'pilots', component: Pilot, name : 'pilots' },
                { path: 'aircrafts', component: Plain, name : 'aircrafts' },
                { path: 'products', component: Product, name : 'products' },
                { path: 'resources', component: Resource, name : 'resources' },
                { path : 'packers', component : Packer, name : 'packers' },

            ]
        },


        

        // { path: '/cart/:customer_id', component: Cart,  props: true },
        // { path: '/totals/:type/:year', component: Totals,  props: true },
        // { path: '/weeklyjumps', component: WeeklyJumps,  props: true },
        //{ path: '/jumpsbydates', component: JumpsbyRange },
        //{ path: '/rangereport/:type', component: ReportbyDateRange,  props: true },
       
        { path: '/instructorsreport', component: InstructorsReport, name : 'rangereport' },
        //{ path: '/rangedetail', component: RangeDetail, name : 'rangedetail' },

        
        {path : '/dailyreport', component: DailyReport, name : 'dailyreport' },
        {path : '/dailyreportrange', component: ReportbyDateRange, name : 'dailyreportrange'},
        //{path : '/components', component: rigComponent },
        
        { path : '/pckgsales', component : PckgSales, name : 'pckgsales' },
        { path : '/componentslog', component : ComponentsLog, name : 'componentslog' },
        { path : '/resourceslog', component : ResourcesLog, name : 'resourceslog' },

        { path: '/notfound', component: NotFound, name : 'notfound' },
        
        
    ]
})

// router.beforeResolve((to, from, next) => {

// //console.log(this.$store.state.rules)

// console.log(router.app.$store.getters.ability)

//   // if (  ) next({ name: 'Login' })

//   // else next()
// })

//export async function on



// router.beforeEach((to, from, next) => {

//     // console.log("next", next)
//     // console.log("to", to)

//      console.log(router.app.$store.getters.ability)
//     if(router.app.$store.getters.ability.length == 0) {

//         //next({ name : 'dailyreport'})
//         router.push('/dailyreport');

//     } else {
//         next({ name : 'check-in' })
//     }

//     //next({ name : 'check-in' })

//     //storeInit.then((next)).catch( e => { console.log(e) })

    

// })



// async function checkAbilities (gate) {

//     store.dispatch('getAbilities').then(() =>{

//         //console.log()
//         return response.data


//     })

// }

export default router

