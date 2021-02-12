<template>
    
        <v-main class="pa-2 report_detail" fluid>

          <h1>Daily Report</h1>
          <section>
            <v-row>
              <v-col cols="12" md="4">
                <v-subheader>Notes</v-subheader>
                <p>
                </v-btn>
                </p>
                <v-subheader>From day before</v-subheader>
              </v-col>

              <v-col cols="12" md="8">
              <v-subheader>Day Status</v-subheader>

              <v-data-table 
              class="no-footer-table"
                :headers="countsHeaders"
                :items="dayTotals">
            </v-data-table>
              </v-col>
            </v-row>
          </section>

          <DailySales @logSales="openDialog"/>
          <v-subheader>Staff</v-subheader>
          Under Construction
          <AircraftLogs />
          <v-subheader>Packing</v-subheader> 
          Under Construction
          <DayPicker @reloadData="loadData"/>

<!-- 
          <v-dialog v-model="dialogNotes" @keydown.esc="dialogNotes = false" persistent max-width="600px">
      <v-form @submit.prevent="save">
                    <v-card>
                        <v-card-text>
                          
          
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
                            <v-btn color="blue darken-1" type="submit">Save</v-btn>
                        </v-card-actions>
                    </v-card>
                    </v-form>
                </v-dialog>

 -->
  <v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="600px">
      <v-form v-model="valid" @submit.prevent="save">
                    <v-card>
                        <v-card-text>
                          
                          <fieldset class="inline-form input-6">
                            <legend>Cash</legend>
                            
                            <v-text-field ref="ones" label="$1" v-model="editedItem.ones" type="number"
                                              ></v-text-field>
                            <v-text-field ref="fives" label="$5" v-model="editedItem.fives" type="number"
                                              ></v-text-field>
                            <v-text-field ref="tens" label="$10" v-model="editedItem.tens" type="number"
                                              ></v-text-field>
                            <v-text-field ref="twenties" label="$20" v-model="editedItem.twenties" type="number"
                                              ></v-text-field>
                            <v-text-field ref="fifties" label="$50" v-model="editedItem.fifties" type="number"
                                              ></v-text-field>
                            <v-text-field ref="hundreds" label="$100" v-model="editedItem.hundreds" type="number"
                                              ></v-text-field>
                           
                          </fieldset>

                          <fieldset class="inline-form input-3">
                            <v-text-field
                            prefix="$" readonly
                             type="number" label="Cash on Hand" v-model="onHand"></v-text-field>

                             <v-text-field   
                                prefix="$" readonly
                                 type="number" label="Cash Discrepancy" v-model="cashDiscrepancy"></v-text-field>
                             <v-text-field
                            prefix="$"
                             type="number" label="Cash Deposited" v-model="editedItem.deposited"></v-text-field>

                          </fieldset>

                          <v-text-field label="Reason for Discrepancy"  v-model="editedItem.cashNotes"></v-text-field> 
                         
                          <fieldset class="inline-form">

                            <legend>Credit Card</legend>

                             <v-text-field 
                          prefix="$"
                          type="number" label="CC Terminal" v-model="editedItem.ccTerminal"></v-text-field>
                            <v-text-field   
                                prefix="$" readonly
                                 type="number" label="CC Discrepancy" v-model="ccDiscrepancy"></v-text-field>
                           
                          </fieldset>


                          <v-text-field label="Reason for Discrepancy"  v-model="editedItem.ccNotes"></v-text-field> 
      
                          <hr/>

                                   <v-text-field label="Notes" v-model="editedItem.notes"></v-text-field>     
                        </v-card-text>

                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
                            <v-btn color="blue darken-1" type="submit" :disabled="!valid">Save</v-btn>
                        </v-card-actions>
                    </v-card>
                    </v-form>
                </v-dialog>
        </v-main>
    
</template>
<style>
.report_detail td { text-align: left; }
/*.report_detail .v-subheader { color: #000000; }*/
.no-footer-table .v-data-footer { display: none; }
.short-field { max-width: 45% }
.inline-form legend { margin-top: 2em }
</style>
<script>
    import { mapState } from 'vuex'
    import AircraftLogs from '../components/AircraftLogs.vue'
    import DailySales from '../components/DailySales.vue'
    import DayPicker from '../components/DayPicker.vue'
    

    export default {

      components : { AircraftLogs, DailySales, DayPicker }, 

      // props : { id : {type : String, default : "0" }},
      
        data() {


            return {

              countsHeaders : [
                {text : "", align: 'left', value: "name", sortable : false},
                {text : "Complete", align: 'left', value: "Complete", sortable : false},
                { text : "Incomplete", align: 'left', value: "Incomplete", sortable : false },
                { text : "Cancelled", align: 'left', value: "Cancelled", sortable : false },
                { text : "Taken Off and Cancelled", align: 'left', value: "TakenOffandCancelled", 
                sortable : false },
                {text : "Total", align: 'left', value: "Total", sortable : false},
              ],

              viewingToday : true,

              dialog: false,
              // dialogNotes :false,
              editedIndex: -1,
              valid: true,

              editedItem: {
                ones : 0,
                fives : 0,
                tens : 0,
                twenties : 0,
                fifties : 0,
                hundreds : 0,
                deposited : 0,
                ccTerminal : 0,
                ccDiscrepancy : 0,
                cashNotes : "",
                ccNotes : "",
                client_id : this.$store.state.uuid
              },

              //onlyNotes : false,

              req: [
                        v => !!v || 'Required',
                      ],
             
            }
        },

        mounted () {
          this.$store.dispatch('fetchSalesReportbyDate', 'today')
          this.$store.dispatch('fetchPlainReportbyDate', 'today')
          
        },


        computed: {

            ...mapState(['dailysales']),


            dayTotals () {

              return [this.dailysales.totalJumps, this.dailysales.totalLoads]
            },

            formTitle () {
                return this.editedIndex === -1 ? 'Log Sales' : 'Edit Sales'
            },

            onHandItems() {
                return this.$store.getters.onHandItems
          },


          onHand () {

               return (this.editedItem.ones * 1) + (this.editedItem.fives * 5) + (this.editedItem.tens *10) + (this.editedItem.twenties * 20) + (this.editedItem.fifties * 50) + (this.editedItem.hundreds * 100) || 0
          },

          dailySalesReport() {
            return this.$store.getters.dailySalesReport

          },
          calculatedDailySales() {
                return this.$store.getters.calculatedDailySales
          },

          ccDiscrepancy () {
            if (this.editedItem.ccTerminal ) {
                        return (this.calculatedDailySales ? this.calculatedDailySales.ccSales : 0) - this.editedItem.ccTerminal || 0
                       } else { return 0 }
          },


          cashDiscrepancy () {

            return this.onHand != 0 ? this.calculatedDailySales.cashSales - this.onHand : 0

          }


            //  headers() {
            //   let s = new Set();
            //   var f;


            //   this.dayTotals.forEach(item => {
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


        watch : { 


          valid(val) {
            console.log("val", val)
          }


      },
        

        methods: {


          openDialog() {
            this.dialog = true
          },


          edit(item) { 

                this.editedIndex = this.sales.indexOf(item);
                this.editedItem = Object.assign({}, item)

                this.dialog = true
            },

            close () {
                this.dialog = false
                this.$nextTick(() => {
                  this.editedItem = Object.assign({}, this.defaultItem)
                  this.editedIndex = -1
                  
                })
              },


              save () {

                if (this.editedIndex > -1) {


                    axios.put('/api/sales/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            Object.assign(this.sales[this.editedIndex], this.editedItem)
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {


                    axios.post('/api/sales', this.editedItem)
                    .then( response => {

                        //this.sales.push(this.editedItem)
                      this.$store.dispatch('fetchSalesReportbyDate', 'today')
                        this.close();
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
                  
                }

              },


              loadData(day) {


                const date = new Date(day + "T00:00:00")
                
                this.viewingToday = date.isToday() ? true : false


                this.$store.commit('SET_CURRENTDATE', date)
                this.$store.dispatch('fetchSalesReportbyDate', day)
                this.$store.dispatch('fetchPlainReportbyDate', day)
          }, 

      
        
        }
    }
</script>