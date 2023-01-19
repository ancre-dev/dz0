<template>
    
            <v-main class="pa-2 report_detail" fluid>

        <v-row>

                <v-col cols="12" md="4">
         
                  
                </v-col>
                <v-col cols="12" md="8">
                  <RangePicker @reloadData="loadData"/>
                </v-col>
              </v-row>
                          
              <v-row>
                <v-col cols="12" md="6">
                
                    <v-select v-model="currentInstructor"
                                        :items="instructors"
                                        
                                        item-text="name"
                                        item-value="id"
                                        label="Select Instructor"
                                        >
                                        </v-select>
                
                
                  <v-data-table 
                      no-data-text="Select an Instructor from the list above"
                      :headers="headers" 
                      :items="detailbyID" item-key="id">
                       <template v-slot:item="{ item }">
                          <tr>
                              <td>
                                {{new Date(item.startTime).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}
                               </td>
                              <td>{{item.jumps}}</td>
                              <td>{{item.wc}}</td>
                              <td>{{item.wc2}}</td>
                              
                          </tr>
                      </template>
                     <template slot="body.append">
                          <tr class="pink--text">
                              <th class="title">Totals</th>
                              <th class="title">{{ sum(detailbyID, 'jumps') }}</th>
                              <th class="title">{{ sum(detailbyID, 'wc') }}</th>
                              <th class="title">{{ sum(detailbyID, 'wc2') }}</th>
                              
                          </tr>
                      </template>
                  </v-data-table>
                </v-col>
                
                            
                <v-col cols="12" md="6">
                  
                  
                    <v-select  v-model="currentPilot"
                                            :items="pilots"
                                            
                                            item-text="name"
                                            item-value="id"
                                            label="Select Pilot"
                                            >
                                            </v-select>
                  
                  
                  <v-data-table 
                      :headers="loadsHeaders" 
                      no-data-text="Select a Pilot from the list above"
                      :items="loadsByPilot" item-key="id">
                       <template v-slot:item="{ item }">
                          <tr>
                              <td>
                                {{new Date(item.loadDate).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}
                               </td>
                              <td>{{item.completed}}</td>
                          </tr>
                      </template>
                     <template slot="body.append">
                          <tr class="pink--text">
                              <th class="title">Totals</th>
                              <th class="title">{{ sum(loadsByPilot, 'completed') }}</th>
                              
                          </tr>
                      </template>
                  </v-data-table>
                </v-col>
              </v-row>
              <v-toolbar flat>
              <v-select max-width="30%"  v-model="currentPacker"
                                            :items="packers"
                                            
                                            item-text="name"
                                            item-value="id"
                                            label="Select Packer"
                                            >
                                            </v-select>
                                            <v-spacer></v-spacer>
            </v-toolbar>

              <v-data-table 
                      :headers="packingJobsbyRigHeaders" 
                      no-data-text="Select a Packer from the list above"
                      :items="jobsByPacker">
                       <template v-slot:item.packDate="{ item }">
                                {{new Date(item.packDate).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}

                      </template>
                     <template slot="body.append">
                          <tr class="pink--text">
                              <th v-for="(item, index) in packingJobsbyRigHeaders" class="title">
{{ index > 2 ? sum(jobsByPacker, item.value) : " " }}
                          </th>
                              
                          </tr>
                      </template>
                  </v-data-table>
            </v-main>
    
</template>
<style>.report_detail td { text-align: left; }
.report_detail .v-text-field__details { display: none; }
</style>
<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'

    export default {

      components : { RangePicker }, 

      // props : { id : {type : String, default : "0" }},
      
        data() {


            return {

              headers : [
                  {text : "Date", align: 'left', value: "startTime"},
                  {text : "Jumps", align: 'left', value: "jumps"},
                  {text : "WC", align: 'left', value: "wc"},
                  {text : "lb/wc1", align: 'left', value: "wc2"},
              ],


              loadsHeaders : [
                {text : "Date", align: 'left', value: "loadDate"},
                { text : "Loads", align: 'left', value: "total" }
              ],

              currentInstructor : null,
              currentPilot : null,
              currentPacker : null
             
            }
        },

        mounted () {
          console.log("MOUNTED  ___RangeDetail    ")

          if ( this.instructors.length == 0)
          this.$store.dispatch('fetchInstructors')

        if ( this.pilots.length == 0)
          this.$store.dispatch('fetchPilots')

        if ( this.packers.length == 0)
          this.$store.dispatch('fetchPackers')


          this.$store.dispatch('fetchJumpsbyInstructor', {
                range : this.getDefaultWeek()

            })

          this.$store.dispatch('fetchLoadsbyPilot', {
                range : this.getDefaultWeek()

            })

          this.$store.dispatch('fetchDetailJobsbyPacker', {
                range : this.getDefaultWeek()

            })


        },


        computed: {
            ...mapState(['pilots']),
            ...mapState(['detail']),
            ...mapState(['pilots_detail']),
            
            ...mapState(['instructors']),
            ...mapState(['detailbypacker']),
            ...mapState(['packers']),

            packingJobsbyRigHeaders () {
              return this.getHeaders(this.detailbypacker)
            },


          detailbyID () {

            if (this.detail.length > 0)

           return this.getDetailbyID(this.currentInstructor)

         else return []
          },


          loadsByPilot() {

            return this.pilots_detail.filter(detail => detail.id == this.currentPilot)
          },

          jobsByPacker() {

            return this.detailbypacker.filter(detail => detail.id == this.currentPacker)

          }

        },


        methods: {

          loadData(range) {

              this.$store.dispatch('fetchJumpsbyInstructor', {
                range : range

            })


            this.$store.dispatch('fetchLoadsbyPilot', {
                range : range

            })


            this.$store.dispatch('fetchDetailJobsbyPacker', {
                range : range

            })

          },

          getDetailbyID (id) {

           return this.detail.filter(detail => detail.id == id)

          },

        
        }
    }
</script>