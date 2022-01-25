<template>
    <v-app id="inspire">
        <NavBar/> 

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
        
    }),

    created() {


        this.$store.state.uuid = this.user.client_id
        
        if ( this.$store.state.products.length == 0)
        this.$store.dispatch('fetchProducts')
  
        
    },

    // watch : {

    //     $route: handler ()

    // }
}
</script>

<!-- <style>

</style> -->