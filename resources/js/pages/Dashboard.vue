<template>
  <v-card
    class="pa-12 dashboard"
    flat
  >
    <v-row>
      <v-col
        elevation="2"
        cols="12" md="4" sm="12"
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
              <v-list-item>
              <!-- <v-btn small v-if="menu.header == 'Bookeo'" :href="'https://signin.bookeo.com/?authappid=JRC94TKRAMCL&permissions=bookings_r_all,customers_r_all&state=' + uuid" 
                              color="green"
                            >
          <v-icon left>mdi-pipe</v-icon>Connect 
                    </v-btn> -->
            </v-list-item>
            </v-list>
            
          </v-navigation-drawer>
       </v-card>
      </v-col>
    </v-row>
  </v-card>
</template>



<script>
  export default {
    data () {
      return {

        menus: [
           { 
            header : "Check-in", 
            items : [
              // { path: '/customers', title: 'Customers' },
              { title: 'Packages',  path : 'Products' },
              { path: '/agents', title: 'Agents' },
              { path: '/addons', title: 'Addons' },
              { path: '/merch', title: 'Merch Stock' },
              //{ path: '/components', title: 'Rig Components' },
            ]
           },
           {
            header : "Manifest", 
              items : [
              { path: '/instructors', title: 'Instructors' },
              { path: '/pilots', title: 'Pilots' },
              { path: '/packers', title: 'Packers' },
              { path: '/aircrafts', title: 'Aircrafts' },
              { path: '/resources', title: 'Resources' },
              // { path: '/rigs', title: 'Rigs' },
              ]
           },
           { 
            header : "Users Management", 
            items : [
              // { title: 'Packages',  path : 'Products' },
              ]
            }

          //  {
          //   header : "Reports", 
          //   items : [
          //     { path: '/instructorsreport', title: 'Loads and Jumps' },
          //     // { path: '/rangedetail', title: 'Total Count by Day' },
          //     // { path: '/canceled', title: 'Canceled' },
          //     { path: '/dailyreport', title: 'Daily Report' },
          //     { path: '/dailyreportrange', title: 'Report by Date Range'},
          //     { path : '/pckgsales', title : 'Packages Sales by Source' },
          //     { path : 'componentslog', title : 'Components Log' },
          //     { path : 'resourceslog', title : 'Oil and Fuel Logs' }
          //   ]
          // },
          // { 
          //   header : "Bookeo", 
          //   items : [
          //     { title: 'Packages',  path : 'Products' },
          //     ]
          //   }
        ],

        uuid : this.$store.state.uuid

      }
    },



  }
</script>
