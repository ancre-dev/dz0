<template>
    
<v-main class="pa-2" fluid>
        <h1>Upcoming Jumps</h1>

          <v-data-table
    :headers="headers"
    :items="jumps"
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
                    { text: 'Date', align: 'start', sortable: true, value: 'startTime', },
                    { text: 'Type', align: 'start', sortable: true, value: 'productName', },
                    { text: 'Customer', align: 'start', sortable: true, value: 'fullName', },
                    // { text: '', align: 'start', sortable: true, value: 'id', },
                ]
                
            }
        },

        mounted () {
            this.$store.dispatch('fetchData')
        },

        computed : {

            ...mapState(['jumps'])
        },
        
        methods: {
            
        }
    }
</script>

<style>

</style>