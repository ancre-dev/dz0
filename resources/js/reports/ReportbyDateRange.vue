<template>
    <v-main class="pa-2" fluid>
<RangePicker @reloadData="loadData"/>

<v-subheader>Sales</v-subheader>        
          <v-data-table
              :headers="salesHeaders"
              :items="salesreport"
              :items-per-page="31"
              class="elevation-1">

              <template v-slot:item.T_Date="{ item }">

                {{new Date(item.T_Date).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}

            </template>
            <template slot="body.append">
                      <tr class="pink--text">
                          <th class="title">Totals</th>
                          <th class="title">${{ sum(salesreport, 'PP_Sales') }}</th>
                          <th class="title">${{ sum(salesreport, 'calcCCSales')}}</th>
                    <th class="title">${{ sum(salesreport, 'ccTerminal') }}</th>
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

<sub-header>Aicrafts Log</sub-header>
           <v-data-table
                    :headers="headers"
                    :items="plain_logs"
                    :items-per-page="10"
                    flat
                    >
                  <template v-slot:item.oil="{ item }">
                    <span v-if="item.oil">{{item.oil}} qts</span></template>
                  <template v-slot:item.fuel="{ item }">
                    <span v-if="item.fuel">{{item.fuel}} gal</span></template>
                      <template v-slot:item.actions="{ item }">
                        <v-btn class="blue--text" v-if="!item.logID" icon small @click="logInfo(item)">
                         <v-icon left>mdi-clipboard-edit-outline</v-icon></v-btn>
                        <v-btn class="blue--text" v-else icon small @click="edit(item)">
                          <v-icon center>mdi-clipboard-edit</v-icon></v-btn>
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


        mounted () {

            this.$store.dispatch('fetchSalesReportbyRange', {
                range : this.getDefaultWeek()
            })
        },


        computed: {
            ...mapState(['salesreport']),
            
            salesHeaders () {
              return this.headers(this.salesreport)
            }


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

          headers(items) {
              let s = new Set();
              var f;


              items.forEach(item => {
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

        
        }
    }
</script>