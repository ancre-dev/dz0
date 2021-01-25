<template>

	<section>

    
            <v-subheader>Sales</v-subheader>
  
<v-row>

  <v-col cols="12" md="6">
    <p>Prepaid <strong v-if="calculatedDailySales" class="float-right">$ {{calculatedDailySales.prepaidSales }}</strong></p>
    <hr />
  </v-col>

</v-row>

<v-row>

  <v-col cols="12" md="6">
    <v-subheader>Credit Card</v-subheader>

    <v-data-table 
      class="no-footer-table"
                  :headers="ccHeaders" 
                  :items="ccItems"
                  >                
              </v-data-table>

    <p>Reason</p>

  </v-col>
  <v-col cols="12" md="6">
    <v-subheader>Cash</v-subheader>

    <v-data-table 
      class="no-footer-table"
                  :headers="cashHeaders" 
                  :items="cashItems"
                  >                
              </v-data-table>

    <p>Reason</p>
  </v-col>
  
</v-row>
	</section>
    
</template>

<style>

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
                  { text : "Start", align: 'left', value: "Start", sortable: false },
                  { text : "On Hand", align: 'left', value: "onHand", sortable: false },
                  { text : "Calculated", align: 'left', value: "cashSales", sortable: false },
                  { text : "Discrepancy", align: 'left', value: "cashDiscrepancy", sortable: false },
                  
              ],
             
            }
        },

        mounted () {


        },


        computed: {


          calculatedDailySales() {
                return this.$store.getters.calculatedDailySales
          },


          dailySalesReport() {
                return this.$store.getters.dailySalesReport
          },

          ccItems() {

            const ccSales = this.calculatedDailySales ? this.calculatedDailySales.ccSales : 0

            return [{"ccSales": ccSales, "ccTerminal": 0, "ccDiscrepancy" : 0}]
          },

          cashItems() {

            const cashSales = this.calculatedDailySales ? this.calculatedDailySales.cashSales : 0

            return [{"Start" : 50,"onHand": 0, "cashSales": cashSales, "cashDiscrepancy" : 0}]

          }



        },


        watch : { 


      },
        

        methods: {
      
        
        }
    }
</script>
