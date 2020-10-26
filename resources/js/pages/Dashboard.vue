<template>
  <v-card
    class="pa-12 dashboard"
    flat
  >
    <v-col
      elevation="2"
      cols="4" md="4" sm="12"
      v-for="menu in menus"
            :key="menu.header"
            
    >
     <v-card>
       <v-subheader :inset="true">
          {{menu.header}}
        </v-subheader>
        <v-navigation-drawer
          floating
          permanent
        >
          <v-list
            dense
            rounded
          >
            <v-list-item
       
              v-for="item in menu.items"
              :key="item.title"
              :to="item.path"  
              link
            >
              <v-list-item-content>
                <v-list-item-title>{{ item.title }}</v-list-item-title>
              </v-list-item-content>
            </v-list-item>
          </v-list>
        </v-navigation-drawer>
     </v-card>
    </v-col>
  </v-card>
</template>

<style> div.dashboard { display: flex } </style>

<script>
  export default {
    data () {
      return {

        menus: [
           { 
            header : "Settings", 
            items : [
              { title: 'Products',  },
              // { path: '/customers', title: 'Customers' },
              { path: '/agents', title: 'Agents' },
              { path: '/addons', title: 'Addons' },
              { path: '/merch', title: 'Merch Stock' },
            ]
           },
           {
            header : "Manifest", 
              items : [
              { path: '/instructors', title: 'Instructors' },
              { path: '/pilots', title: 'Pilots' },
              { path: '/aircrafts', title: 'Plains' },
              ]
           },
           {
            header : "Reports", 
            items : [
              { path: '/totals', title: 'Totals' },
              { path: '/canceled', title: 'Canceled' },
              { path: '/results', title: 'Search' },
            ]
          }
        ],

      }
    },
  }
</script>
