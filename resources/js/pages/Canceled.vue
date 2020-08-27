<template>
    
<v-main class="pa-2" fluid>
        <h1>Lost Jumps</h1>

Total Canceled jumps by day
    <v-data-table
        :headers="headers"
        :items="canceled"
        :items-per-page="10"
        class="elevation-1"
      >
        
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
                    { text: 'Jumps', align: 'start', sortable: true, value: 'jumps', },
                    
                ]
            }
        },

        mounted () {
            this.$store.dispatch('fetchReportsData')
        },
        
        computed : {

            ...mapState(['canceled']),
           
        },

        watch: {
         
        },

        methods: {

            
            
        }
    }
</script>
<style>hr { margin: 1em 0 1em 0  }
.v-input--radio-group--column .v-input--radio-group__input {
    flex-direction: row;
    justify-content: space-around;

    label { margin:0; }
}

h3 { text-align: right; }

.hidden { display: none; }
 </style>
}
