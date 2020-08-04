<template>
    
<v-main class="pa-2" fluid>
        <h1>Upcoming Jumps</h1>

    <v-data-table
        :headers="headers"
        :items="jumps"
        :items-per-page="10"
        class="elevation-1"
      >

        <template v-slot:item.actions="{ item }">

         <v-btn small class="ma-2" @click="show(item)">
          <v-icon left>mdi-cancel</v-icon> Cancel
        </v-btn>

        <v-btn small class="ma-2 success"
  to="/reception"
  >
      Check-in
  </v-btn>
        </template>


        
    </v-data-table>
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
                    { text: '', value: 'actions', sortable: false },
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

            show() { alert(item); }
            
        }
    }
</script>

<style>

</style>