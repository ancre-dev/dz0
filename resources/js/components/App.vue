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

        <v-footer color="blue-grey lighten-3" app>
            <span class="white--text">&copy; 2021</span> Beta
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
        this.$store.state.uuid = this.user
        
        if ( this.$store.state.products.length == 0)
        this.$store.dispatch('fetchProducts')
        
        //this.$store.state.range = this.getDefaultWeek()
        
        //console.log( this.$store.state.uuid )

        
    }, 
}
</script>

<style>

</style>