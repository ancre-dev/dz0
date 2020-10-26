<template>
  <v-card
    class="pa-12"
    flat
  >
    <v-card
      elevation="12"
      width="256"
    >
     <v-subheader :inset="inset">
        Settings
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

            v-for="item in items"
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
  </v-card>
</template>

<script>
  export default {
    data () {
      return {

        menus: [
         { 
          header : "Settings", 
          items : [
            { title: 'Products', icon: 'mdi-view-dashboard' },
            { path: '/customers', title: 'Customers' },
            { path: '/agents', title: 'Agents' },
            { path: '/addons', title: 'Addons' },
            { path: '/merch', title: 'Merch' },
          ]
       },
       {
        header : "Manifest", 
          items : [
          { path: '/pilots', title: 'Pilots' },
          { path: '/aircrafts', title: 'Plains' },
          { path: '/instructors', title: 'Instructors' },
          ]
       }
        ],

        items: [
          { title: 'Products', icon: 'mdi-view-dashboard' },
          { path: '/customers', title: 'Customers' },
        { path: '/agents', title: 'Agents' },
        { path: '/addons', title: 'Addons' },
        { path: '/merch', title: 'Merch' },
        

        { path: '/totals', title: 'Totals' },
        { path: '/canceled', title: 'Canceled' },
        
        { path: '/pilots', title: 'Pilots' },
        { path: '/aircrafts', title: 'Plains' },
        { path: '/instructors', title: 'Instructors' },

        { path: '/results', title: 'Results' },
        // { path: '/dashboard', title: 'Dashboard' },
        ],
      }
    },
  }
</script>
