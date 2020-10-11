<template>
    <v-app id="inspire">
        <NavBar/> 

        <v-main>
            <v-container fluid>
                <v-row>
                    <v-col class="text-center">
                        <router-view></router-view>
                    </v-col>
                </v-row>
            </v-container>
        </v-main>

        <v-footer color="indigo" app>
            <span class="white--text">&copy; 2020</span>
        </v-footer>
    </v-app>
</template>

<script>
import NavBar from './NavBar.vue'

export default {
     components: { 
         NavBar
     },

    props: ['source'],

    data: () => ({
        
    }),

    created() {
        
    }, 
}
</script>

<style>

</style>