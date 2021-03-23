<template>
    <v-main class="pa-2 range-report" fluid>
<RangePicker @reloadData="loadData"/>

<v-subheader>Sales</v-subheader>        
          <v-data-table
              :headers="salesHeaders"
              :items="salesreport"
              :items-per-page="31"
              class="elevation-1 align-right">

              <template v-slot:item.T_Date="{ item }">
                {{new Date(item.T_Date).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}
            </template>
            <template slot="body.append">
                      <tr class="pink--text">
                          <th class="title">Totals</th>
                          <th class="title">${{ sum(salesreport, 'totalSales') }}</th>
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

              dialog : false,
              currentPlain : 1
             
            }
        },


        mounted () {

            this.$store.dispatch('fetchSalesReportbyRange', {
                range : this.getDefaultWeek()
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
            
            
            salesHeaders () {
              return this.headers(this.salesreport)
            },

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