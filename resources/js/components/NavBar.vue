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
                                Agents
                            </v-list-item-content>
                        </v-list-item>
                        <!-- <v-list-item link>
                            <v-list-item-action>
                                <v-icon>mdi-map-marker</v-icon>
                            </v-list-item-action>
                            <v-list-item-content>
                                <v-list-item-title>Locations</v-list-item-title>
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
                        <v-list-item to="/customers" link>
                            <v-list-item-action>
                              
                            </v-list-item-action>
                            <v-list-item-content>
                                Customers
                            </v-list-item-content>
                        </v-list-item>
        
                    </v-list>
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