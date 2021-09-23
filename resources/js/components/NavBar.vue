    <template>
	<div>
        <v-navigation-drawer v-model="drawer" app>
                    <v-list dense>
                        
                    <v-list-item to="/home" link>
                            <v-list-item-action>
                              <v-icon>mdi-airport</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                            <v-list-item-title>Check-in</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item>

                      <v-list-item to="/results" link>
                            <v-list-item-action>
                              <v-icon>mdi-magnify</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>Search</v-list-item-content>
                        </v-list-item>

               
                        
                        <v-list-item to="/Manifest" link>
                            <v-list-item-action>
                              <v-icon>mdi-airplane</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                            <v-list-item-title>Manifest</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item>

                        <v-list-item to="/dailyreport" link>
                            <v-list-item-action>
                              <v-icon>mdi-clipboard-text-outline</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                            <v-list-item-title>Daily Report</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item>


                        <v-list-item to="/transactions" link>
                            <v-list-item-action>
                              <v-icon>mdi-currency-usd</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                            <v-list-item-title>Transactions</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item>
                        




                        <v-list-item to="/rigs" link>
                            <v-list-item-action>
                              <v-icon>mdi-parachute</v-icon>
                            </v-list-item-action>
                            <v-list-item-content>
                            <v-list-item-title>Gear Tracking</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item>



                        <v-list-group 
                        :value="true"
                        prepend-icon="mdi-chart-box"
                        >
                            
                            <template v-slot:activator>
                              <v-list-item-title>Reports</v-list-item-title>
                            </template>

                            <v-list-item
         
                            v-for="item in menu.items"
                            :key="item.title"
                            :to="item.path"  
                            link
                          >
                            
                              <v-list-item-title>{{ item.title }}</v-list-item-title>
                            
                  
                          </v-list-item>

                        </v-list-group>
                        
                    </v-list>

                    <template v-slot:append>
                    <div class="pa-2">
                      <v-btn block to="/settings">
                        <v-icon>mdi-cog-outline</v-icon> &nbsp; Settings
                      </v-btn>
                    </div>
                  </template>
                </v-navigation-drawer>
                <v-app-bar app color="blue-grey lighten-2" dark>
                    <v-app-bar-nav-icon @click.stop="drawer = !drawer" />
                    <v-toolbar-title>Paragon DropZone</v-toolbar-title>
                </v-app-bar>
    </div>
</template>
<script>
  export default {
    data: () => ({
      drawer: true,

      menu : {
        header : "Reports", 
          items : [
            { path: '/instructorsreport', title: 'Loads and Jumps' },
                    // { path: '/rangedetail', title: 'Total Count by Day' },
                    // { path: '/canceled', title: 'Canceled' },
                    //{ path: '/dailyreport', title: 'Daily Report' },
                    { path: '/dailyreportrange', title: 'Report by Date Range'},
                    { path : '/pckgsales', title : 'Packages Sales by Source' },
                    { path : 'componentslog', title : 'Components Log' },
                    { path : 'resourceslog', title : 'Oil and Fuel Logs' }
                  ]
                },
    })
  }
</script>