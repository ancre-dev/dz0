<template>
    
            <v-main class="pa-2 report_detail" fluid>

        <v-row>

                <v-col cols="12" md="4">
         
                    <v-select max-widh="30%" v-model="currentInstructor"
                                      :items="instructors"
                                      
                                      item-text="name"
                                      item-value="id"
                                      label="Select Instructor"
                                      >
                                      </v-select>
                </v-col>
                <v-col cols="12" md="8">
                  <RangePicker @reloadData="loadData"/>
                </v-col>
              </v-row>
                          
              <v-data-table 
                  :headers="headers" 
                  :items="detailbyID" item-key="id">
                   <template v-slot:item="{ item }">
                      <tr>
                          <td>
                            {{new Date(item.startTime).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}
                           </td>
                          <td>{{item.jumps}}</td>
                          <td>{{item.wc1}}</td>
                          <td>{{item.wc2}}</td>
                          
                      </tr>
                  </template>
                 <template slot="body.append">
                      <tr class="pink--text">
                          <th class="title">Totals</th>
                          <th class="title">{{ sum(detailbyID, 'jumps') }}</th>
                          <th class="title">{{ sum(detailbyID, 'wc1') }}</th>
                          <th class="title">{{ sum(detailbyID, 'wc2') }}</th>
                          
                      </tr>
                  </template>
                  <!-- <template v-slot:item.startTime="{ item }">
               <span>{{new Date(item.startTime).toLocaleString("en-AU",  { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}</span>
             </template> -->
              </v-data-table>
            </v-main>
    
</template>
<style>.report_detail td { text-align: left; }
.report_detail  .v-text-field__details { display: none; }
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
              {text : "WC1", align: 'left', value: "wc1"},
              {text : "WC2", align: 'left', value: "wc2"},
              ],

              currentInstructor : null
             // dialog : false
             
            }
        },

        mounted () {

          this.$store.dispatch('fetchInstructors')

          this.$store.dispatch('fetchJumpsbyInstructor', {
                range : this.getDefaultWeek()

            })


        },


        computed: {

            ...mapState(['detail']),
          ...mapState(['instructors']),

          detailbyID () {

            if (this.detail.length > 0)

           return this.getDetailbyID(this.currentInstructor)

         else return []
           // return this.$store.getters.getDetailById(this.intID)
          },

        },


        watch : { 

          // currentInstructor(val) {
          //   console.log("currentInstructor", val)

          //   //this.detailbyID(val)
          // }

      },
        

        methods: {

          loadData(range) {

              this.$store.dispatch('fetchJumpsbyInstructor', {
                range : range

            })

          },

          getDetailbyID (id) {

           return this.detail.filter(detail => detail.id == id)
           // return this.$store.getters.getDetailById(this.intID)
          },

        
        }
    }
</script>