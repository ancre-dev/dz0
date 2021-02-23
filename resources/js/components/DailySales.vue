<template>

<section>
<v-toolbar flat dense color="blue-grey lighten-5" class="report_bar">
    <v-toolbar-title class="blue--text">

      Sales <p v-if="currentDateSales" class="reason">{{currentDateSales}}</p>
          </v-toolbar-title>
          <v-btn
              fab
              color="accent-2"
              class="blue--text"
              v-if="isToday && ((currentDateSales && currentDateSales.length == 0) || !currentDateSales)"
              right
              absolute
              @click="openlogSales()"
            >
              <v-icon>mdi-clipboard-edit-outline</v-icon>
            </v-btn>
        </v-toolbar>

<v-row>

  <v-col cols="12" md="6">
<br />
    <p>Prepaid <span v-if="calculatedDailySales" class="float-right">$ {{calculatedDailySales.prepaidSales || 0 }}</span></p>
    <hr class="spacer" />

    <v-subheader>Credit Card</v-subheader>

    <v-data-table v-if="calculatedDailySales && dailySalesReport"
      class="no-footer-table"
                  :headers="ccHeaders" 
                  :items="ccItems"
                  >

 <template v-slot:item.ccSales="{item}">
       <span>$ {{item.ccSales || 0}} </span>
   </template>
   <template v-slot:item.ccTerminal="{item}">
       <span>$ {{item.ccTerminal || 0}} </span>
   </template>
   <template v-slot:item.ccDiscrepancy="{item}">
       <span>$ {{item.ccDiscrepancy || 0}} </span>
   </template>
              </v-data-table>

    <p v-if="currentDateSales" class="reason">{{currentDateSales.ccNotes}}</p>

  </v-col>

  <v-col cols="12" md="6">

    <v-subheader>Cash</v-subheader>

    <v-data-table v-if="calculatedDailySales && dailySalesReport"
      class="no-footer-table"
                  :headers="cashHeaders" 
                  :items="cashItems"
                  >                
              </v-data-table>

    <p v-if="currentDateSales" class="reason">{{currentDateSales.cashNotes}}</p>

    <v-data-table 
    class="no-footer-table"
                  :headers="onHandHeaders" 
                  :items="onHandItems"
                  hide-default-header
                  :mobile-breakpoint="0"
                  >
                 <template slot="body.append">
                      <tr class="blue--text">
                          <th>$1</th>
                          <th>$5</th>
                          <th>$10</th>
                          <th>$20</th>
                          <th>$50</th>
                          <th>$100</th>
                      </tr>
                  </template>
              </v-data-table>
    <v-data-table 
      class="no-footer-table"
                  :headers="cashOutHeaders" 
                  :items="cashOutItems"
                  >                
              </v-data-table>
  </v-col>
  
</v-row>         
	</section>
    
</template>

<style>
p.reason { margin-bottom: 2em; text-align: right; }

hr.spacer { margin-bottom: 4em }
.report_bar { margin-top: 2em }
</style>
<script>
    import { mapState } from 'vuex'
    
    

    export default {

       // props : ['dailysales'],
      
        data() {


            return {

              ccHeaders : [
                  { text : "Calculated", align: 'left', value: "ccSales", sortable: false },
                  { text : "CC Terminal", align: 'left', value: "ccTerminal", sortable: false },
                  { text : "Discrepancy", align: 'left', value: "ccDiscrepancy", sortable: false },
                  
              ],

              cashHeaders : [

                  { text : "Calculated", align: 'left', value: "cashSales", sortable: false },
                  { text : "Start", align: 'left', value: "Start", sortable: false },
                  { text : "On Hand", align: 'left', value: "onHand", sortable: false },
                  { text : "Discrepancy", align: 'left', value: "cashDiscrepancy", sortable: false },
                  
              ],

              onHandHeaders : [

                { text : "$1", align: 'left', value: "ones", sortable: false },
                { text : "$5", align: 'left', value: "fives", sortable: false },
                { text : "$10", align: 'left', value: "tens", sortable: false },
                { text : "$20", align: 'left', value: "twenties", sortable: false },
                { text : "$50", align: 'left', value: "fifties", sortable: false },
                { text : "$100", align: 'left', value: "hundreds", sortable: false },

              ],

              cashOutHeaders : [

                  { text : "Deposited", align: 'left', value: "cashSales", sortable: false },
                  { text : "Tomorrow Start", align: 'left', value: "tomoStart", sortable: false },
              ],

             
            }
        },

        mounted () {


        },


        computed: {


          isToday () {
            return this.$store.state.isToday
          },

          calculatedDailySales() {
                return this.$store.getters.calculatedDailySales
          },


          dailySalesReport() {
                return this.$store.getters.dailySalesReport
          },

          currentDateSales() {
              return this.dailySalesReport ? this.dailySalesReport.currentDate : null
          },

          // prevDateSales() {
          //     return this.dailySalesReport ? this.dailySalesReport.prevDate : null
          // },

          ccItems() {

            const ccSales = this.calculatedDailySales ? this.calculatedDailySales.ccSales : 0

            return [{ "ccSales": ccSales, "ccTerminal": 0, "ccDiscrepancy" : 0} ]
          },

          cashItems() {

            const cashSales = this.calculatedDailySales ? this.calculatedDailySales.cashSales : 0,
              cashStart = this.dailySalesReport ? this.dailySalesReport.cashStart : 0,
              onHand = this.dailySalesReport ? this.dailySalesReport.onHand : 0,
              cashDiscrepancy = this.dailySalesReport ? this.dailySalesReport.cashDiscrepancy : 0


            return [{"Start" : cashStart,"onHand": onHand, "cashSales": cashSales, "cashDiscrepancy" : cashDiscrepancy}]

          },

          cashOutItems() {

            return []

          },


          onHandItems() {

            return [
            {
              ones : 0,
              fives : 0,
              tens : 0,
              twenties : 0,
              fifties : 0,
              hundreds : 0
            }
            ]
          }

        },


        watch : { 


      },
        

        methods: {


          openlogSales() {
            this.$emit('logSales')
          }
      
        
        }
    }
</script>
