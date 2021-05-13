<template>

	<section>
    <v-toolbar flat dense color="blue-grey lighten-5" class="report_bar">
      <v-toolbar-title>Packing</v-toolbar-title>

       <v-spacer></v-spacer>

    
          <v-btn
              icon
              color="accent-2"
              class="blue--text"
              v-if="packsReport == 0"
              @click="dialog = true"
            >
              <v-icon>mdi-clipboard-edit-outline</v-icon>
            </v-btn>

    </v-toolbar>
		<v-row>

    
          <v-col cols="12" md="4">


                 <v-data-table v-if="dailypacks"
                class="no-footer-table"
                    :headers="totalsHeaders"
                    :items="dailypacks.packsReport"
                    :items-per-page="10"
                    flat
                    >
                    </v-data-table> 
          </v-col>

            <v-col cols="12" md="8">
        
        <v-data-table v-if="packedRigs"
                class="no-footer-table"
                    :headers="headers"
                    :items="dailypacks.packs"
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
              
          </v-col>
      
    </v-row>

    <v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="600px">
      <v-form ref="form" v-model="valid" @submit.prevent="save">
                    <v-card color="lighten-1">
                  
                        <v-toolbar>
                                <v-toolbar-title>
                                    <span class="headline">{{formTitle}}</span>
                                </v-toolbar-title>
                                <v-spacer></v-spacer>
                            </v-toolbar>
                        <v-card-text>

                          <fieldset v-for="(p, index) in dailypacks.packs" class="inline-form input-3">
                            <v-checkbox 
                              v-model="p.rig_id"
                              :label="p.name"
                              :value="p.rigID"

                            ></v-checkbox>

                            <v-text-field :disabled="!p.rig_id"
                             label="Pack Jobs" v-model="p.jobs" type="number"
                            
                                              ></v-text-field>
                            <v-text-field :disabled="!p.rig_id"
                            label="Cutaways" v-model="p.cutaways" type="number"
                                              ></v-text-field>
                           
                          </fieldset>


                          <fieldset class="inline-form input-3">
                            <v-text-field v-if="totalJumps" readonly label="Completed Jumps" v-model="totalJumps.Complete" type="number"
                                              ></v-text-field>


                            <v-text-field
                            v-model="totalJobs" @change="calcDiscrepancy()"
                             readonly label="Total Jobs"  type="number"
                                              ></v-text-field>
                            <v-text-field 
                            label="Discrepancy" readonly
                            v-model="editedItem.discrepancy" type="number"
                                              ></v-text-field>

                          </fieldset>
                          <v-text-field label="Reason" v-model="editedItem.reason"
                                              ></v-text-field>
                                        
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
                            <v-btn color="blue darken-1" type="submit" :disabled="!valid">Save</v-btn>
                        </v-card-actions>
                    </v-card>
                    </v-form>
                </v-dialog>
	</section>
    
</template>


<script>
    import { mapState } from 'vuex'


    export default {
      
        data() {

            return {

              headers : [
                  { text : "Rig", align: 'left', value: "name", sortable : false },
                  { text : "Jobs", align: 'left', value: "jobs", sortable : false },
                  { text : "Cutaways", align: 'left', value: "cutaways", sortable : false },
                  // { text : "Oil", align: 'left', value: "oil", sortable : false },
                  // { text : "Fuel", align: 'left', value: "fuel", sortable : false },
                  // { text : "Squawks", align: 'left', value: "squawks", sortable : false },
                  { text : "", align: 'left', value: "actions", sortable : false },
              ],


              totalsHeaders : [
                { text : "Pack Jobs", align: 'left', value: 'packs', sortable : true },
                { text : "Completed Jumps", align: 'left', value: 'jumps', sortable : true },
                { text : "Discrepancy", align: 'left', value: 'discrepancy', sortable : true }
              ],

              req: [ v => !!(v && v.length) || 'Item is required'],

              dialog : true,
              valid : false,
              editedIndex: -1,

              editedItem : {

                packedRigs : [],
                jobs : 0,
                discrepancy : 0,
                
              },

              
               

            }
        },

        mounted () {

          this.$store.dispatch('fetchPacksReportbyDate', 'today')

          
        },


        computed: {

          ...mapState(['dailypacks']),

          ...mapState(['dailysales']),

           packsReport() {

            return this.$store.getters.dailyPacksReport

           },


           packsByRig() {
            return this.$store.getters.packsByRig
           },


           packedRigs () {

            return this.packsByRig ? this.packsByRig.filter((el) => { 

                return el.rig_id

              }) : 0

           },


           totalJumps () {

              return this.dailysales.totalJumps
            },


           totalJobs () {

            const totalJobs = this.packedRigs ? this.sum(this.packedRigs,'jobs') : 0

            this.editedItem.discrepancy = this.totalJumps ? this.totalJumps.Complete - totalJobs : 0

            return totalJobs
           },


            


            discrepancy () {

              return ( this.totalJobs && this.totalJumps ) ? (this.totalJumps - this.totalJobs) : 0

            },


            formTitle () {
                return this.editedIndex === -1 ? 'Packing Jobs by Rig' : 'Edit Packing Jobs Info'
            },

            currentDate () {
              return this.$store.state.currentDate
            }, 

            isToday () {
              return this.$store.state.isToday
            }

        },


        watch : { 
          dialog (val) {
                val || this.close()
            },
      },
        

        methods: {

          calcDiscrepancy(val) {
            console.log(val)
          },

          edit(item) { 

                this.editedIndex = this.onlineRigs.indexOf(item);
                this.editedItem = Object.assign({}, item)

                this.dialog = true
            },

          logInfo(item) {

            this.editedItem.plain_id = item.plainID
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

                this.editedItem.packDate = this.currentDate
                this.editedItem.jobs = this.totalJobs
                this.editedItem.packedRigs = this.packedRigs


                if (this.editedIndex > -1) {
                    axios.put('/api/packing_jobs/' + this.editedItem.logID, this.editedItem)

                        .then( response => {
                            
                            //Object.assign(this.onlineRigs[this.editedIndex], this.editedItem)

                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {


                    axios.post('/api/packing_jobs', this.editedItem)
                    .then( response => {

                        this.$store.dispatch('fetchPacksReportbyDate', this.currentDate)

                        this.close();
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
                  
                }

              },
      
        
        }
    }
</script>
