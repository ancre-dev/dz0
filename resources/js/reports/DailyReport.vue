<template>
    
        <v-main class="pa-2 report_detail" fluid>

          <h1>Daily Report</h1>

          <section>
            <v-row>
              <v-col cols="12" md="8">
              <v-subheader>Day Status</v-subheader>

              <v-data-table 
              class="no-footer-table"
                :headers="countsHeaders"
                :items="dayTotals">
                <!-- <template v-slot:item="{ item }">
                    <tr>
                        <th v-if="item.Complete">Complete</th>
                        <th v-if="item.Icomplete">Incomplete</th>
                        <th v-if="item.Cancelled">Cancelled</th>
                        <th v-if="item.TakenOffandCancelled">Taken Off and Cancelled</th>
                        
                    </tr>
                </template>
                <template slot="body.append">
                    <tr class="pink--text">
                        <td>{{item.Complete}}</td>
                        <td>{{item.Incomplete}}</td>
                        <td>{{item.Cancelled}}</td>
                        <td>{{item.TakenOffandCancelled}}</td>
                        
                    </tr>
                </template> -->
            </v-data-table>

              </v-col>

              <v-col cols="12" md="4">
                <v-subheader>Notes</v-subheader>
                <hr />
                <v-subheader>From day before</v-subheader>
              </v-col>

            </v-row>
          </section>

          <DailySales />
          <v-subheader>Staff</v-subheader>
          <AircraftLogs />
          <v-subheader>Packing</v-subheader> 
          <DayPicker @reloadData="loadData"/>
        </v-main>
    
</template>
<style>
.report_detail td { text-align: left; }
/*.report_detail .v-subheader { color: #000000; }*/
.no-footer-table .v-data-footer { display: none; }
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
                {text : "Total", align: 'left', value: "Total", sortable : false},
                {text : "Complete", align: 'left', value: "Complete", sortable : false},
                { text : "Incomplete", align: 'left', value: "Incomplete", sortable : false },
                { text : "Cancelled", align: 'left', value: "Cancelled", sortable : false },
                { text : "Taken Off and Cancelled", align: 'left', value: "TakenOffandCancelled", sortable : false }
              ],

              viewingToday : true
             // dialog : false
             
            }
        },

        mounted () {
          this.$store.dispatch('fetchSalesReportbyDate', '2021-01-23')
          this.$store.dispatch('fetchPlainReportbyDate', '2021-01-23')
          
        },


        computed: {

            ...mapState(['dailysales']),


            dayTotals () {

              return [this.dailysales.totalJumps, this.dailysales.totalLoads]
            },

             headers() {
              let s = new Set();
              var f;


              this.dayTotals.forEach(item => {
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


        watch : { 


      },
        

        methods: {


          edit(item) { 

                this.editedIndex = this.plains.indexOf(item);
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


                    axios.put('/api/plains/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            Object.assign(this.plains[this.editedIndex], this.editedItem)
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {


                    axios.post('/api/plains', this.editedItem)
                    .then( response => {

                        this.plains.push(this.editedItem)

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
                this.$store.dispatch('fetchSalesReportbyDate', day)
                this.$store.dispatch('fetchPlainReportbyDate', day)
          }, 

      
        
        }
    }
</script>