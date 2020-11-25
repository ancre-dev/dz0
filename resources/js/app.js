import Vue from 'vue'
import router from './router'
import store from './store'
import Vuetify from 'vuetify'
require('./bootstrap');
window.Vue = require('vue');

Vue.config.productionTip = false

Vue.use(Vuetify)

import App from './components/App'

const app = new Vue({
    el: '#app',
    vuetify: new Vuetify ({
      //theme: {dark : true }

    }),
    components: {
        App
    },
    router,
    store,
    methods : {
                  sum (items, prop){

                  return items.reduce( function(a, b){
                      return a + b[prop];
                  }, 0);
              },
    }
});
