<template>
    
            <v-main class="pa-2" fluid>

            <RangePicker @reloadData="loadData"/>
            <v-subheader>Instructors</v-subheader>
              <v-data-table
                  :headers="headers"
                  :items="totals"
                  :items-per-page="10"
                  >
                  <!-- <template v-slot:item.detail="{ item }">

                  <v-btn icon color="green" class="mx-2" :to="/rangedetail/ + item.detail" link>
                    <v-icon left>mdi-account-details</v-icon>
                  </v-btn>

              </template> -->
              <template slot="body.append">
                      <tr class="pink--text">
                          <th class="title">Totals</th>
                          <th class="title">{{ sum(totals, 'jumps') }}</th>
                          <th class="title">{{ sum(totals, 'wc1') }}</th>
                          <th class="title">{{ sum(totals, 'wc2') }}</th>
                          
                      </tr>
                  </template>
                  </v-data-table>
          <v-subheader>Loads</v-subheader>
               <v-data-table
                  :headers="loadsHeaders"
                  :items="flightsTotals"
                  :items-per-page="10"
                  >

                   <template slot="body.append">
                      <tr class="pink--text">
                          <th class="title">Totals</th>
                          <th class="title">{{ sum(flightsTotals, 'total') }}</th>
                          
                      </tr>
                  </template>
              
                  </v-data-table>

              
            </v-main>
    
</template>

<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'

    export default {

      components : { RangePicker }, 
      
        data() {


            return {

              headers : [
                { text : "Instructor Name", align: 'left', value: "name" },
                { text : "Jumps", align: 'left', value: "jumps" },
                { text : "WC1", align: 'left', value: "wc1" },
                { text : "WC2", align: 'left', value: "wc2" },
              ],

              loadsHeaders : [
                { text : "Pilot Name", align: 'left', value: "name" },
                { text : "Loads", align: 'left', value: "total" }
              ]
             // dialog : false

             
            }
        },

        mounted () {

          this.$store.dispatch('fetchJumpsbyRange', {
               type : 'instructors',
                range : this.getDefaultWeek()

            })


          this.$store.dispatch('fetchLoadsbyRange', {
               
                range : this.getDefaultWeek()

            })


        },


        computed: {
            ...mapState(['totals']),
            ...mapState(['flightsTotals']),


            // headers() {
            //   let s = new Set();
            //   var f;


            //   this.totals.forEach(item => {
            //     for (f in item) {
            //       s.add(f)
            //     }
            //   });

            //   return Array.from(s).map(a => {
                
            //     return {

            //       text: a.toUpperCase(),
            //       value: a
            //     }
            //   });
                
            // },            


        },


        

        methods: {

          loadData(range) {

              this.$store.dispatch('fetchJumpsbyRange', {
               type : 'instructors',
                range : range

            })

            this.$store.dispatch('fetchLoadsbyRange', {
               
                range : range

            })

          }, 




        
        }
    }
</script>