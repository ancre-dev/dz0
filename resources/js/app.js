import Vue from 'vue'
import router from './router'
import store from './store'
import Vuetify from 'vuetify'
require('./bootstrap');
window.Vue = require('vue');

Vue.config.productionTip = false

Vue.use(Vuetify)

Vue.mixin({
  methods: {
    globalHelper: function () {
      alert("Hello world")
    },

    getDefaultWeek() {
              var now = new Date(),
               daysAfterLastThursday = (-7 + 4) - now.getDay(), // 7 = number of days in week, 4 = the thursdayIndex (0= sunday)
               currentMs = now.getTime(),
               lastThursday = new Date(currentMs + (daysAfterLastThursday * 24 * 60 * 60 * 1000)),
               endRange = new Date();
               
               endRange.setDate(lastThursday.getDate() + 6);
               

               return [lastThursday.yyyymmdd(), endRange.yyyymmdd()]
          },
          
    sum (items, prop){

                return items.reduce( function(a, b){
                      return a + b[prop];
                  }, 0);

              },
  },
})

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
              //     sum (items, prop){

              //     return items.reduce( function(a, b){
              //         return a + b[prop];
              //     }, 0);
              // },
    }
});


