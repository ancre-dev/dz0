<template>
    <v-main class="pa-2 range-report" fluid>
<RangePicker @reloadData="loadData"/>

<v-subheader>Sales</v-subheader>
    
          <v-data-table
              :headers="salesHeaders"
              :items="salesreport"
              :items-per-page="31"
              show-expand
              :expanded.sync="expanded"
              class="elevation-1">

           

            <template v-slot:expanded-item="{ salesHeaders, item }">

              <td :colspan="12" v-if="item.Notes != null || item.ccNotes != null || item.cashNotes != null">
              <ul class="notes">
                <li><sub>Notes</sub><p>{{item.Notes}}</p></li>
                <li><sub>Reason for CC Discrepancy</sub> <p>{{item.ccNotes}}</p></li>
                <li><sub>Reason for Cash Discrepancy</sub> <p>{{item.cashNotes}}</p></li>
              </ul>

          
              </td>
            </template>
   <template v-slot:item.T_Date="{ item }">
                {{new Date(item.T_Date).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}
            </template>
            <template slot="body.append">
                      <tr class="pink--text">
                        <th class="title">&nbsp;</th>
                        <th class="title">Totals</th>
                        <th class="title">${{ sum(salesreport, 'totalSales') }}</th>
                        <th class="title">${{ sum(salesreport, 'PP_Sales') }}</th>
                        <th class="title">${{ sum(salesreport, 'calcCCSales')}}</th>
                        <th class="title">${{ sum(salesreport, 'ccTerminal') }}</th>
                        <th class="title">${{ sum(salesreport, 'ccDiscrepancy') }}</th>
                        <th class="title">${{ sum(salesreport, 'calcCashSales') }}</th>
                        <th class="title">${{ sum(salesreport, 'cashTotal') }}</th>
                        <th class="title">${{ sum(salesreport, 'cashOnHand') }}</th>
                        <th class="title">${{ sum(salesreport, 'cashDiscrepancy') }}</th>
                        <th class="title">${{ sum(salesreport, 'deposited') }}</th>
                    </tr>
                  </template>
          </v-data-table>

  <v-subheader>Aicrafts Log</v-subheader>
  <v-select max-widh="30%" v-model="currentPlain"
                                      :items="plains"
                                      
                                      item-text="name"
                                      item-value="id"
                                      label="Select Aircraft"
                                      >
                                      </v-select>
           <v-data-table
                    :headers="logHeaders"
                    :items="logsByPlain"
                    :items-per-page="10"
                    flat
                    >
                <template v-slot:item.loadDate="{ item }">
                {{new Date(item.loadDate).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}
            </template>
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

                      <template slot="body.append">
                      <tr class="pink--text">
                          <th class="title">Totals</th>
                          <th class="title">{{ sum(logsByPlain, 'hobbs') }}</th>
                          <th class="title">{{ sum(logsByPlain, 'tachtime') }}</th>
                          <th class="title">{{ sum(logsByPlain, 'oil') }} qts</th>
                          <th class="title">{{ sum(logsByPlain, 'fuel') }} gal</th>
                          
                      </tr>
                  </template>
                    </v-data-table>

    </v-main>
</template>

<style>
  .v-application .align-right .text-start,
  .v-application .align-right th.title
   {
      text-align: right !important  }

  .range-report a.v-btn { display: none; } /*hide Detail by day button*/

  ul.notes { display: grid; 
    grid-template-columns: repeat(3, 1fr);
    grid-gap: 1em;
    /*grid-auto-rows: minmax(320px, 33.3%);*/
    list-style: none;
    line-height: 1.5
  }


</style>

<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'
    //import RangeDetailsTable from '../components/RangeDetailsTable.vue'
  

    export default {
        components : { RangePicker },
      
        data() {

            return {
              logHeaders : [
                  {text : "Date", align: 'left', value: "loadDate", sortable : false},
                  {text : "Hobbs", align: 'left', value: "hobbs", sortable : false},
                  {text : "Tachtime", align: 'left', value: "tachtime", sortable : false},
                  {text : "Oil", align: 'left', value: "oil", sortable : false},
                  {text : "Fuel", align: 'left', value: "fuel", sortable : false},
                  {text : "Squawks", align: 'left', value: "squawks", sortable : false},
              ],

              salesHeaders : [
                // { text: '', align: 'start', value: 'ExpandAll' }
                { text : "Date", align: 'left', value: "T_Date", sortable : true },
                { text : "Total Calc", align: 'left', value: "totalSales", sortable : false },
                { text : "Prepaid", align: 'left', value: "PP_Sales", sortable : false },

                { text : "CC", align: 'left', value: "calcCCSales", sortable : false },
                { text : "Terminal", align: 'left', value: "ccTerminal", sortable : false },
                { text : "CC Disc", align: 'left', value: "ccDiscrepancy", sortable : false },


                { text : "Cash", align: 'left', value: "calcCashSales", sortable : false },
                { text : "Total", align: 'left', value: "cashTotal", sortable : false },
                // { text : "Start", align: 'left', value: "cashStart", sortable : false },
                { text : "On Hand", align: 'left', value: "cashOnHand", sortable : false },
                { text : "Cash Disc", align: 'left', value: "cashDiscrepancy", sortable : false },
                { text : "Cash Disc", align: 'left', value: "deposited", sortable : false },

              ],

              dialog : false,
              currentPlain : 1
             
            }
        },


        mounted () {

            this.$store.dispatch('fetchSalesReportbyRange', {
                //range : this.getDefaultWeek()
                range : ["2021-04-22", "2021-05-02"]
            })
            this.$store.dispatch('fetchPlains')
            this.$store.dispatch('fetchLogsbyPlain', {
                range : this.getDefaultWeek()
            })
        },


        computed: {
            ...mapState(['salesreport']),
            ...mapState(['logsbyplainrange']),
            ...mapState(['plains']),

            // expanded () {
            //   return this.salesreport.filter(
            //     //console.log(s.Notes)
            //    s => s.Notes != "")
            // },
            

            expanded : {

              get(){

// this.salesreport.forEach(function (f) {

//                   console.log(f.Notes)
                
//                 })

                       return this.salesreport.filter(
            
               s => s.Notes != null)
                       //return []
                   },

                   set(items){
                     return items
                   } 
            },
            
            // salesHeaders () {
            //   return this.getHeaders(this.salesreport)
            // },

            logsByPlain() {

            return this.logsbyplainrange.filter(detail => detail.plain_id == this.currentPlain)
          }


        },

        
        methods: {


          loadData(range) {

            this.$store.dispatch('fetchSalesReportbyRange', {
                range : range

            })


            this.$store.dispatch('fetchLogsbyPlain', {
                range : range
            })

          },


           

        
        }
    }
</script>