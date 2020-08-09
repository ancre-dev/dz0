<template>
    <v-main class="pa-2" fluid>
        <h1>Weekly Totals</h1>

        Only completed jumps are added to the report
  

        <v-data-table
            :headers="headers"
            :items="totals"
            :items-per-page="10"
            class="elevation-1"></v-data-table>
    </v-main>
</template>

<script>
    import { mapState } from 'vuex'

    export default {
        data() {
            return {
                // headers: [
                //     { text: '', value: 'data-table-expand' },
                //     { text: 'Name', align: 'start', sortable: true, value: 'name', },
                //     { text: 'Email', align: 'start', sortable: true, value: 'email', },
                // ],

                items: [{
          id: 1,
          item: 'apple',
          taste: 'good',
          item2: 'papaya',
          taste2: 'bad'
        }, {
          id: 2,
          item: 'melon',
          taste: 'bad'
        },
        {
          id: 3,
          item: 'orange',
          taste: 'good',
          item2: 'banana',
          taste2: 'bad',
          item3: 'grape',
          taste3: 'good'
        }
      ]
    
                
                
                
             
            }
        },

        mounted () {
            this.$store.dispatch('fetchData')


        },


        computed: {
            ...mapState(['totals']),
            ...mapState(['agents']),


            headers() {
              let s = new Set();
              var f;


              this.totals.forEach(item => {
                for (f in item) {
                  s.add(f)
                }
              });

              return Array.from(s).map(a => {
                return {
                  text: a.toUpperCase(),
                  value: a
                }
              });

            }

        },

        watch: {
            dialog (val) {
                
              //  val || this.close()
            },
        },
        
        methods: {





        }
    }
</script>