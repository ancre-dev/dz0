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
        { path : '/transactions', component : Transactions, name : 'transactions',

            beforeEnter (to, from, next) {


                    if (store.getters.ability.lenght == 0 ||
                        !store.getters.ability.includes('sales-access')
                        ){

                        next({ name : "dailyreport"})

                    } else {
                            next()
                    }

                }

         },
        { path : '/jumps', component : Jumps, name : 'jumps',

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

        { path: '/manifest', component: Manifest, name : 'manifest',

            beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('manifest-access')
                            ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
             },

        { path: '/results', component: Results, name : 'jumps-search',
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

        { path : '/rigs', component : Rig, name : 'rigs',

                beforeEnter (to, from, next) {


                    if (store.getters.ability.lenght == 0 ||
                        !store.getters.ability.includes('gear-tracking-access') ){

                        next({ name : "dailyreport"})

                    } else {
                            next()
                    }

                }
         },
        
        { 
            path: '/settings', 
            name : 'settings', 

            component: View, 
            redirect : { name : 'settings-dashboard' },
            children : [
                { path: 'dashboard', component: Dashboard, name : 'settings-dashboard',

                    beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }

                 },
                { path: 'agents', component: Agent, name : 'agents',

                beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
                 },
                { path: 'instructors', component: Instructor, name : 'instructors',

                beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
                 },
                { path: 'addons', component: Addons, name: 'addons',

                    beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
                 },
                { path: 'merch', component: Merch, name : 'merch',
                    beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
                 },
                { path: 'pilots', component: Pilot, name : 'pilots',
                    beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
                 },
                { path: 'aircrafts', component: Plain, name : 'aircrafts',
                    beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
                 },
                { path: 'products', component: Product, name : 'products',
                    beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
                 },
                { path: 'resources', component: Resource, name : 'resources',
                    beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
                 },
                { path : 'packers', component : Packer, name : 'packers',

                    beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
                 },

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
        
        { path : '/pckgsales', component : PckgSales, name : 'pckgsales',

            beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('settings-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }


         },
        { path : '/componentslog', component : ComponentsLog, name : 'componentslog',

            beforeEnter (to, from, next) {

                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('gear-tracking-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
         },
        { path : '/resourceslog', component : ResourcesLog, name : 'resourceslog',

            beforeEnter (to, from, next) {


                        if (store.getters.ability.lenght == 0 ||
                            !store.getters.ability.includes('sales-access') ){

                            next({ name : "dailyreport"})

                        } else {
                                next()
                        }

                    }
         },

        { path: '/notfound', component: NotFound, name : 'notfound' },
        
        
    ]
})


export default router

