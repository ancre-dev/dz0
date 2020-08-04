import Vue from 'vue'
import VueRouter from 'vue-router'

//Views
import NotFound from './components/NotFound'

import Customer from './pages/Customer'
//import Reception from './pages/Reception'
import Agent from './pages/Agent'
import Home from './pages/Home'
import Instructor from './pages/Instructor'
//import Reports from './pages/Reports'

Vue.use(VueRouter)

export default new VueRouter({
    mode: 'history',
    routes: [
        
        { 
            path: '/customers', 
            component: Customer,
        },
        { 
            path: '/agents', 
            component: Agent,
        },
        { 
            path: '/home', 
            component: Home,
        },
        { 
            path: '/instructors', 
            component: Instructor,
        },
        // { 
        //     path: '/reports', 
        //     component: Reports,
        // }
    ]
})