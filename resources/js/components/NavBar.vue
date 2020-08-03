<template>
	<div>
        <v-navigation-drawer v-model="drawer" app>
                    <v-list dense>
                        <!-- <v-list-item to="/reception" link>
                            <v-list-item-action>
                                <v-icon>mdi-home</v-icon>
                            </v-list-item-action>
                            <v-list-item-content>
                                <v-list-item-title>Reception</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item> -->
                    <v-list-item to="/agent" link>
                            <v-list-item-action>
                                
                            </v-list-item-action>
                            <v-list-item-content>
                                Vendors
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
                        <!-- <v-list-item to="/instructor" link>
                            <v-list-item-action>
                                
                            </v-list-item-action>
                            <v-list-item-content>
                                Instructors
                            </v-list-item-content>
                        </v-list-item> -->
                        <!-- <v-list-item to="/customer" link>
                            <v-list-item-action>
                                <v-icon>mdi-home</v-icon>
                            </v-list-item-action>
                            <v-list-item-content>
                                <v-list-item-title>Customers</v-list-item-title>
                            </v-list-item-content>
                        </v-list-item> -->
        
                    </v-list>
                </v-navigation-drawer>
                <v-app-bar app color="indigo" dark>
                    <v-app-bar-nav-icon @click.stop="drawer = !drawer" />
                    <v-toolbar-title>Paragon DZ Management</v-toolbar-title>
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