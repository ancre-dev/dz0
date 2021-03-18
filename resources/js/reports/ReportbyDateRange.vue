<template>
    <v-main class="pa-2" fluid>
<RangePicker @reloadData="loadData"/>

<v-subheader>Sales</v-subheader>        
          <v-data-table
              :headers="headers"
              :items="salesreport"
              :items-per-page="31"
              class="elevation-1">

              <template v-slot:item.T_Date="{ item }">

                {{new Date(item.T_Date).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}

            </template>
            <template slot="body.append">
                      <tr class="pink--text">
                          <th class="title">Totals</th>
                          <th class="title">${{ sum(salesreport, 'PP_Sales') || 0 }}</th>
                          <th class="title">${{ sum(salesreport, 'calcCCSales') || 0 }}</th>
                    <th class="title">${{ sum(salesreport, 'ccTerminal') || 0 }}</th>
                    <th class="title">${{ sum(salesreport, 'ccDiscrepancy') }}</th>
                          <th class="title"> -- </th>
                          <th class="title">${{ sum(salesreport, 'calcCashSales') }}</th>
                          <th class="title">${{ sum(salesreport, 'cashTotal') }}</th>
                          <th class="title">${{ sum(salesreport, 'cashOnHand') }}</th>
                          <th class="title">${{ sum(salesreport, 'cashDiscrepancy') }}</th>
                          <th class="title">${{ sum(salesreport, 'deposited') }}</th>
                          <th class="title"> -- </th>
                          <th class="title"> -- </th>
                      </tr>
                  </template>
          </v-data-table>

    </v-main>
</template>

<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'
    //import RangeDetailsTable from '../components/RangeDetailsTable.vue'
  

    export default {
        components : { RangePicker },
      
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