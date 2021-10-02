    <template>
	<div>
        <v-navigation-drawer v-model="drawer" app>
                    <v-list dense>
                        
                    <v-list-item to="/home" link>
                            <v-list-item-action>
                              <v-icon>mdi-airport</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                            Check-in
                            </v-list-item-content>
                        </v-list-item>


                      <v-list-item to="/Manifest" link>
                            <v-list-item-action>
                              <v-icon>mdi-airplane</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                            Manifest
                            </v-list-item-content>
                        </v-list-item>

                        <v-list-item to="/jumps" link>
                            <v-list-item-action>
                              <v-icon>mdi-parachute</v-icon>
                            </v-list-item-action>
                            <v-list-item-content>Jumps</v-list-item-content>
                        </v-list-item>


                        <v-list-item to="/transactions" link>
                            <v-list-item-action>
                              <v-icon>mdi-currency-usd</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                            Transactions
                            </v-list-item-content>
                        </v-list-item>
                        

                        <v-list-item to="/dailyreport" link>
                            <v-list-item-action>
                              <v-icon>mdi-clipboard-text-outline</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                            Daily Report
                            </v-list-item-content>
                        </v-list-item>


                        
                        <v-list-item to="/rigs" link>
                            <v-list-item-action>
                              <v-icon>mdi-folder-cog-outline</v-icon>
                            </v-list-item-action>
                            <v-list-item-content>
                            Gear Tracking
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
                            
                              <v-list-item-content>{{ item.title }}</v-list-item-content>
                            
                  
                          </v-list-item>

                        </v-list-group>
                     <!--  <v-list-item to="/results" link>
                            <v-list-item-action>
                              <v-icon>mdi-magnify</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>Old Search</v-list-item-content>
                        </v-list-item> -->
                        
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
      drawer: false,

      menu : {
        header : "Reports", 
          items : [
            { path: '/instructorsreport', title: 'Totals by Person' },
                    // { path: '/rangedetail', title: 'Total Count by Day' },
                    // { path: '/canceled', title: 'Canceled' },
                    //{ path: '/dailyreport', title: 'Daily Report' },
                    { path: '/dailyreportrange', title: 'Totals by Date'},
                    { path : '/pckgsales', title : 'Packages Sales by Source' },
                    { path : 'componentslog', title : 'Components Log' },
                    { path : 'resourceslog', title : 'Oil and Fuel Logs' }
                  ]
                },
    })
  }
</script>