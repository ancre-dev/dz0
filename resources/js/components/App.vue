<template>
    <v-app id="inspire">

        <v-app-bar app color="blue-grey lighten-2" dark>
                    <v-app-bar-nav-icon @click.stop="drawer = !drawer" />
                    <v-toolbar-title>Paragon DropZone</v-toolbar-title>
                    <v-spacer></v-spacer>



    <v-toolbar-items class="upper-corner">
    
      <v-avatar
      color="indigo" size="36"
    >
      <span class="white--text text-h6">{{ getInitials(this.user.name) }}</span>
    </v-avatar>

      <v-divider vertical></v-divider>

      <v-btn icon @click.prevent="logout">
        <v-icon>mdi-logout-variant</v-icon>
      </v-btn>

      <v-divider vertical></v-divider>
    </v-toolbar-items>

   <!--  <v-app-bar-nav-icon></v-app-bar-nav-icon> -->
  </v-toolbar>


                </v-app-bar>

        <v-navigation-drawer v-model="drawer" app>

{{ $route.matched.some(({ name }) => name === 'settings') }}

            <!-- <NavBar/> --> 
            
            <template v-slot:append>
                <div class="pa-2">
                    <v-btn block to="/settings">
                        <v-icon>mdi-cog-outline</v-icon> &nbsp; Settings
                    </v-btn>
                </div>
            </template>
        </v-navigation-drawer>


        <v-main>
            <v-container fluid>
                <v-row>
                    <v-col>
                        <router-view></router-view>
                    </v-col>
                </v-row>
            </v-container>
        </v-main>

        <v-footer color="blue-grey lighten-2" app>
            <span class="white--text">&copy; 2021 Beta</span> 
        </v-footer>
    </v-app>
</template>

<script>
import NavBar from './NavBar.vue'

export default {

     components: { 
         NavBar
     },

    props: ['source','user'],

    data: () => ({

              drawer: false,
        
    }),

    created() {


        this.$store.state.uuid = this.user.client_id
        
        if ( this.$store.state.products.length == 0)
        this.$store.dispatch('fetchProducts')
  
        
    },

    methods: {
    logout() {
      axios
        .request({ baseURL: '/', url: 'logout', method: 'post' })
        .then(() => location.assign('/'))
        }
    },

    watch: {
    $route: {
      handler() {
        axios.get('api/abilities').then(response => {


            console.log(response.data)

          // this.$ability.update([
          //   { subject: 'all', actions: response.data.data }
          // ])
        })
      },
      immediate: true
    }
  }
}
</script>

<!-- <style>

</style> -->