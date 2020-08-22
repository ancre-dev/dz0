<template>
    
<v-main class="pa-2" fluid>
        <h1>Customers</h1>

          <v-data-table
    :headers="headers"
    :items="customers"
    :items-per-page="10"
    class="elevation-1"

  ></v-data-table>
    </v-main>

</template>

<script>
import { mapState } from 'vuex'

  export default {
        data() {
            return {
                headers: [
                    { text: '', value: 'data-table-expand' },
                    { text: 'Name', align: 'start', sortable: true, value: 'fullName', },
                    { text: 'Email', align: 'start', sortable: true, value: 'emailAddress', },
                ]
                
            }
        },

        mounted () {
            this.$store.dispatch('fetchData')
        },

        computed : {

            ...mapState(['customers'])
        },
        
        methods: {
            
        }
    }
</script>

<style>

</style>