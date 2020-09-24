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

    //props: ['source', 'user'],
    props: ['source'],

    data: () => ({
        
    }),

    created() {
        //window.token = this.user.api_token
        //console.log( this.user )

        // axios.interceptors.request.use( (config) => {
        //     //console.log(config)
        //     if( config.method === "get" ) {
        //         config.url = `${config.url}?api_token=${this.user.api_token}`
        //     } else {
        //         config.data = {
        //             ...config.data,
        //             api_token: this.user.api_token
        //         }
        //     }
        //     return config
        // })
    }, 
}
</script>

<style>

</style>