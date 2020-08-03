import Vue from 'vue'
import VueRouter from 'vue-router'

//Views
import NotFound from './components/NotFound'

//import Customer from './pages/Customer'
//import Reception from './pages/Reception'
import Agent from './pages/Agent'
//import Instructor from './pages/Instructor'
//import Reports from './pages/Reports'

Vue.use(VueRouter)

export default new VueRouter({
    mode: 'history',
    routes: [
        
        // { 
        //     path: '/customer', 
        //     component: Customer,
        // },
        // { 
        //     path: '/reception', 
        //     name: 'reception',
        //     component: Reception,
        // },
        { 
            path: '/home', 
            component: Agent,
        },
        // { 
        //     path: '/instructor', 
        //     component: Instructor,
        // },
        // { 
        //     path: '/reports', 
        //     component: Reports,
        // }
    ]
})