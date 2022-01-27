import Vue from 'vue'
import VueRouter from 'vue-router'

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

export default new VueRouter({
    mode: 'history',
    routes: [
        { path: '/home', component: Home },
        { path : '/transactions', component : Transactions, name : 'transactions' },
        { path : '/jumps', component : Jumps, name : 'jumps' },
        { path: '/manifest', component: Manifest },
        { path: '/results', component: Results },
        {path : '/rigs', component : Rig },
        
        { 
            path: '/settings', 
            name : 'settings', 

            component: View, 
            redirect : { name : 'settings-dashboard' },
            children : [
                { path: 'dashboard', component: Dashboard, name : 'settings-dashboard' },
                { path: 'agents', component: Agent },
                { path: 'instructors', component: Instructor },
                { path: 'addons', component: Addons },
                { path: 'merch', component: Merch },
                { path: 'pilots', component: Pilot },
                { path: 'aircrafts', component: Plain },
                { path: 'products', component: Product },
                { path: 'resources', component: Resource },
                { path : 'packers', component : Packer, name : 'packer' },

            ]
        },


        

        // { path: '/cart/:customer_id', component: Cart,  props: true },
        // { path: '/totals/:type/:year', component: Totals,  props: true },
        // { path: '/weeklyjumps', component: WeeklyJumps,  props: true },
        //{ path: '/jumpsbydates', component: JumpsbyRange },
        //{ path: '/rangereport/:type', component: ReportbyDateRange,  props: true },
       
        { path: '/instructorsreport', component: InstructorsReport, name : 'rangereport' },
        //{ path: '/rangedetail', component: RangeDetail, name : 'rangedetail' },

        
        {path : '/dailyreport', component: DailyReport },
        {path : '/dailyreportrange', component: ReportbyDateRange},
        //{path : '/components', component: rigComponent },
        
        { path : '/pckgsales', component : PckgSales, name : 'pckgsales' },
        { path : '/componentslog', component : ComponentsLog, name : 'componentslog' },
        
        { path : '/resourceslog', component : ResourcesLog, name : 'resourceslog' },
        
        
    ]
})