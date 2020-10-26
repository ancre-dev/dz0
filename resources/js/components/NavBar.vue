    <template>
	<div>
        <v-navigation-drawer v-model="drawer" app>
                    <v-list dense>
                        
                    <v-list-item to="/home" link>
                            <v-list-item-action>
                              <v-icon>mdi-home</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                            <v-list-item-title>Home</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item>

                        <v-list-item to="/agents" link>
                            <v-list-item-action>
                                
                            </v-list-item-action>
                            <v-list-item-content>
                                Sales Agents
                            </v-list-item-content>
                        </v-list-item>
                        <!-- <v-list-item to="/reception" link>
                            <v-list-item-action>
                                
                            </v-list-item-action>
                            <v-list-item-content>
                                <v-list-item-title>Reception</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item>
        
                         <v-list-item to="/gear-set-tracking" link>
                            <v-list-item-action>
                                <v-icon>mdi-home</v-icon>
                            </v-list-item-action>
                            <v-list-item-content>
                                <v-list-item-title>Gear Tracking</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item> -->
                        <v-list-item to="/instructors" link>
                            <v-list-item-action>
                                
                            </v-list-item-action>
                            <v-list-item-content>
                                Instructors
                            </v-list-item-content>
                        </v-list-item>
                       <!--  <v-list-item to="/customers" link>
                            <v-list-item-action>
                              
                            </v-list-item-action>
                            <v-list-item-content>
                                Customers
                            </v-list-item-content>
                        </v-list-item> -->
                        <v-list-item to="/addons" link>
                            <v-list-item-action>
                              
                            </v-list-item-action>
                            <v-list-item-content>
                                Addons
                            </v-list-item-content>
                        </v-list-item>

                        <v-list-item to="/merch" link>
                            <v-list-item-action>
                              
                            </v-list-item-action>
                            <v-list-item-content>
                                Merch Stock
                            </v-list-item-content>
                        </v-list-item>
                        
                        <v-list-item to="/Manifest" link>
                            <v-list-item-action>
                              <v-icon>mdi-airplane-takeoff</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                            <v-list-item-title>Manifest</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item>
                        <v-list-item to="/pilots" link>
                            <v-list-item-action>
                              
                            </v-list-item-action>
                            <v-list-item-content>
                                Pilots
                            </v-list-item-content>
                        </v-list-item>
                        <v-list-item to="/aircrafts" link>
                            <v-list-item-action>
                              
                            </v-list-item-action>
                            <v-list-item-content>
                                Aircrafts
                            </v-list-item-content>
                        </v-list-item>

                        <v-list-item to="/results" link>
                              <v-list-item-action>
                              <v-icon>mdi-magnify</v-icon>    
                            </v-list-item-action>
                            <v-list-item-content>
                                Search
                            </v-list-item-content>
                        </v-list-item>

                        <v-list-item-content>
                          <v-list-item-title class="title">
                            Reports
                          </v-list-item-title>
                          <v-list-item to="/totals" link>
                            <v-list-item-action>
                              
                            </v-list-item-action>
                            <v-list-item-content>
                                Totals
                            </v-list-item-content>
                        </v-list-item>
                        <v-list-item to="/canceled" link>
                            <v-list-item-action>
                              
                            </v-list-item-action>
                            <v-list-item-content>
                                Lost Jumps
                            </v-list-item-content>
                        </v-list-item>
                        <v-list-item>
                            <v-list-item-action>
                              
                            </v-list-item-action>
                            <v-list-item-content>
                                Jumps by Instructor
                            </v-list-item-content>
                        </v-list-item>
                        <v-list-item>
                            <v-list-item-action>
                              
                            </v-list-item-action>
                            <v-list-item-content>
                                Jumps by Agent
                            </v-list-item-content>
                        </v-list-item>
                        </v-list-item-content>
        
                    </v-list>

                    <template v-slot:append>
                    <div class="pa-2">
                        
            
            
                      <v-btn block to="/dashboard">
                        <v-icon>mdi-view-dashboard</v-icon> &nbsp;     Dashboard
                      </v-btn>
                    </div>
                  </template>
                </v-navigation-drawer>
                <v-app-bar app color="indigo" dark>
                    <v-app-bar-nav-icon @click.stop="drawer = !drawer" />
                    <v-toolbar-title>Paragon DropZone</v-toolbar-title>
                </v-app-bar>
    </div>
</template>
<script>
  export default {
    data: () => ({
      drawer: null,
    })
  }
</script>