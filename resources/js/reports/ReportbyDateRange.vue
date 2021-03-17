<template>
    <v-main class="pa-2" fluid>
<RangePicker />

        
          <v-data-table
              :headers="headers"
              :items="salesreport"
              :items-per-page="10"
              class="elevation-1">
                <template v-slot:item.detail="{ item }">

                  <v-btn icon color="green" class="mx-2" @click="getdetail(item)">
                    <v-icon left>mdi-account-details</v-icon>
                  </v-btn>

              </template>
          </v-data-table>

  <v-dialog v-model="dialog">
    <RangeDetailsTable />
  </v-dialog>
    </v-main>
</template>

<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'
    import RangeDetailsTable from '../components/RangeDetailsTable.vue'
  

    export default {
        components : { RangePicker, RangeDetailsTable },
      
        data() {


            return {

              dialog : false
              
             
            }
        },

        // props : {


        //   type :  { type : String, default : 'instructors' },
       
        // },

        mounted () {


            this.$store.dispatch('fetchSalesReportbyRange', {
                range : this.getDefaultWeek()

            })
        },


        computed: {
            ...mapState(['salesreport']),
            


            headers() {
              let s = new Set();
              var f;


              this.salesreport.forEach(item => {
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
                
            },            


        },

        // watch: {

        //   range (val) {

            
        //     if (val.length == 2) { //if the two dates have been selected

        //       this.$store.dispatch('fetchJumpsbyRange', {
        //        type : this.type,
        //         range : val

        //     })

        //       this.dialog = false

        //     }
        //   }
            
        // },
        
        methods: {


          loadData(range) {

            this.$store.dispatch('fetchSalesReportbyRange', {
               
                range : range

            })

          },

          

        
        }
    }
</script>