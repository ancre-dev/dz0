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
              @click="logInfo()"
            >
              <v-icon>mdi-clipboard-edit-outline</v-icon>
            </v-btn>

    </v-toolbar>
		<v-row>

            <v-col cols="12" md="8">

<!--
    <v-data-iterator v-if="packers"
      :items="dailypacks.packers"

      hide-default-footer
    >
      <template v-slot:header>
        <v-toolbar
          class="mb-2"
          color="indigo darken-5"
          dark
          flat
        >
          <v-toolbar-title>This is a header</v-toolbar-title>
        </v-toolbar>
      </template>

      <template v-slot:default="{ items }">
        <v-row>
          <v-col
            v-for="item in items"
            :key="item.id"
            cols="12"
            sm="6"
            md="6"
            lg="6"
          >
            <v-card>
              <v-card-title flat dense color="blue-grey lighten-5" class="subheading font-weight-bold">
                {{ item.name }}

                <v-spacer></v-spacer>

                <v-btn class="blue--text" v-if="!item.logID" icon small @click="logInfo(item)">
           <v-icon left>mdi-clipboard-edit-outline</v-icon></v-btn>
          <v-btn class="blue--text" v-else icon small @click="edit(item)">
            <v-icon center>mdi-clipboard-edit</v-icon></v-btn>
              </v-card-title>


              <v-divider></v-divider>

      <v-data-table 
                
                 hide-default-footer
                    :headers="headers"
                    :items="item.packs"
                    :items-per-page="10"
                    flat
                    >
         <template v-slot:item.actions="{ item }">
          <v-btn class="blue--text" v-if="!item.logID" icon small @click="logInfo(item)">
           <v-icon left>mdi-clipboard-edit-outline</v-icon></v-btn>
          <v-btn class="blue--text" v-else icon small @click="edit(item)">
            <v-icon center>mdi-clipboard-edit</v-icon></v-btn>
        </template> 
                    </v-data-table> 


               <v-list dense>
                <v-list-item>
                  <v-list-item-content>Calories:</v-list-item-content>
                  <v-list-item-content class="align-end">
                    {{ item.calories }}
                  </v-list-item-content>
                </v-list-item>

                <v-list-item>
                  <v-list-item-content>Fat:</v-list-item-content>
                  <v-list-item-content class="align-end">
                    {{ item.fat }}
                  </v-list-item-content>
                </v-list-item>

                <v-list-item>
                  <v-list-item-content>Carbs:</v-list-item-content>
                  <v-list-item-content class="align-end">
                    {{ item.carbs }}
                  </v-list-item-content>
                </v-list-item>

                <v-list-item>
                  <v-list-item-content>Protein:</v-list-item-content>
                  <v-list-item-content class="align-end">
                    {{ item.protein }}
                  </v-list-item-content>
                </v-list-item>

                <v-list-item>
                  <v-list-item-content>Sodium:</v-list-item-content>
                  <v-list-item-content class="align-end">
                    {{ item.sodium }}
                  </v-list-item-content>
                </v-list-item>

                <v-list-item>
                  <v-list-item-content>Calcium:</v-list-item-content>
                  <v-list-item-content class="align-end">
                    {{ item.calcium }}
                  </v-list-item-content>
                </v-list-item>

                <v-list-item>
                  <v-list-item-content>Iron:</v-list-item-content>
                  <v-list-item-content class="align-end">
                    {{ item.iron }}
                  </v-list-item-content>
                </v-list-item>
              </v-list> 
            </v-card>
          </v-col>
        </v-row>
      </template>

    </v-data-iterator>-->
              
        
          </v-col>
     
    
          <v-col cols="12" md="4">


                 <v-data-table v-if="dailypacks"
                class="no-footer-table"
                    :headers="totalsHeaders"
                    :items="dailypacks.packsReport"
                    :items-per-page="10"
                    flat
                    >
                    </v-data-table> 

              <p><sub>Reason</sub></p>
          </v-col>

    </v-row>

    <v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="600px">
      <v-form ref="form" v-model="valid" @submit.prevent="saveReport">
                    <v-card color="lighten-1">
                  
                        <v-toolbar>
                                <v-toolbar-title>
                                    <span class="headline">Packing Jobs</span>
                                </v-toolbar-title>
                                <v-spacer></v-spacer>
                            </v-toolbar>
                        <v-card-text>

                          <v-select v-if="activePackers"
                                    v-model="editedItem.packer_id"
                                        :items="activePackers"
                                        item-text="name"
                                        item-value="id"
                                        placeholder="Packer"
                                        hide-no-data
                                        :rules="packerRules"
                                    >

                                     </v-select>

                                  

                          <fieldset v-for="(p, index) in editedItem.packedRigs" class="inline-form input-3">
                            <v-checkbox 
                              v-model="p.sel"
                              :label="'Rig '+ p.rig"
                            ></v-checkbox>
                            <v-text-field  :disabled="!p.sel"
                            :rules="!p.sel ? [] : reqNumber"
                             label="Pack Jobs" v-model.number="p.jobs" type="number"
                            
                                              ></v-text-field>
                            <v-text-field  :disabled="!p.self"
                            label="Cutaways" v-model.number="p.cutaways" type="number"
                                              ></v-text-field>
                           
                          </fieldset>


                          <fieldset class="inline-form input-3">

                            <v-text-field readonly label="Completed Jumps" v-model.number="totalJumps.Complete" type="number"
                                              ></v-text-field>
                            <v-text-field
                            v-model.number="totalJobs" @change="calcDiscrepancy()"
                             readonly label="Total Jobs"  type="number"
                                              ></v-text-field>
                            <v-text-field 
                            label="Discrepancy" readonly
                            v-model.number="editedItem.discrepancy" type="number"
                                              ></v-text-field>

                          </fieldset>
                                        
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
                  { text : "Rig", align: 'left', value: "rig", sortable : false },
                  { text : "Jobs", align: 'left', value: "jobs", sortable : false },
                  { text : "Cutaways", align: 'left', value: "cutaways", sortable : false },
                  // { text : "Oil", align: 'left', value: "oil", sortable : false },
                  // { text : "Fuel", align: 'left', value: "fuel", sortable : false },
                  // { text : "Squawks", align: 'left', value: "squawks", sortable : false },
                  // { text : "", align: 'left', value: "actions", sortable : false },
              ],


              totalsHeaders : [
                { text : "Pack Jobs", align: 'left', value: 'packs', sortable : true },
                { text : "Completed Jumps", align: 'left', value: 'jumps', sortable : true },
                { text : "Discrepancy", align: 'left', value: 'discrepancy', sortable : true }
              ],

              req : [ v => !!(v && v.length) || 'Item is required'],

              reqNumber : [v => Number.isInteger(Number(v)) && v > 0 || "The value must be an integer number"],

              packerRules:[
                        v => !!v || 'Please select an Instructor',
                      ],

              dialog : false,
              valid : false,
              editedIndex: -1,

              //selectedPacker : null,

              editedItem : {

                packedRigs : [],
                packer_id : null,
                jobs : 0,
                discrepancy : 0,
                
              },


              defaultPack : {
                jobs : 0,
                cutaways : 0,
                rig : "",
                rig_id : null,
                packer_id : null,
                packDate : this.currentDate
              }

            }
        },

        mounted () {

          this.$store.dispatch('fetchPacksReportbyDate', 'today')
          this.$store.dispatch('fetchRigs')

          
        },


        computed: {

          ...mapState(['dailypacks']),

          ...mapState(['dailysales']),

          onlineRigs() {

            return this.$store.getters.onlineRigs

           },

           packsReport() {

            return this.$store.getters.dailyPacksReport

           },


           activePackers() {
            return this.$store.getters.activePackers
           },


           // packedRigs () {

           //  return this.packers ? this.packers.filter((el) => { 

           //      return el.rig_id

           //    }) : 0

           // },


           totalJumps () {

              return this.dailysales.totalJumps || 0
            },


           totalJobs () {

            const totalJobs = this.editedItem.packedRigs ? this.sum(this.editedItem.packedRigs,'jobs') : 0

            this.editedItem.discrepancy = this.totalJumps ? this.totalJumps.Complete - totalJobs : 0

            return totalJobs
           },


            discrepancy () {

              return ( this.totalJobs && this.totalJumps ) ? (this.totalJumps - this.totalJobs) : 0

            },

            // formTitle () {
            //     return this.editedIndex === -1 ? 'Packing Jobs' + this.editedItem.name : 'Packing Jobs by ' + this.editedItem.name
            // },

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

        selectedPacker  (val) {
            console.log(val)
          },
      },
        

        methods: {

          calcDiscrepancy(val) {
            console.log(val)
          },

          
          makeFields() {

          
            const fields = [],
            selectedPacker = this.editedItem.packer_id,
            defaultPackField = this.defaultPack


            this.onlineRigs.forEach(function (r){

              const field = Object.assign({}, defaultPackField)

              field.rig_id = r.id
              field.packer_id = selectedPacker
              field.rig = r.rig
              fields.unshift(field)
            })



          return fields
          },

          logInfo(item) { 

           this.editedItem.packedRigs = this.makeFields()

            this.dialog = true
          },


          // edit(item) { 

          //       this.editedIndex = this.packers.indexOf(item);
          //       this.editedItem = Object.assign({}, item)

          //       this.dialog = true
          //   },

          // logInfo(item) {

          //   this.editedItem.plain_id = item.plainID
          //   this.dialog = true

          // },

          close () {

            this.dialog = false

            this.$nextTick(() => {
              this.editedItem = Object.assign({}, this.defaultItem)
              this.editedIndex = -1
                  
              })
          },


              saveReport () {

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
