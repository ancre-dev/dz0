<template>
	 <v-main class="pa-2" fluid>
      
       <v-form  @submit.prevent="search"
                       v-model="valid">
              <v-row>
                <v-col cols="12" class="inline-form">

                  <v-text-field
                     v-model="name"
                     append-icon="mdi-magnify"
                     label="Customer, Merch or Addons"
                   ></v-text-field>
                  
                        <SearchRangePicker @reloadData="search"/>
                
                </v-col>
              </v-row>

              <v-row>
                <v-col cols="12" md="12" class="inline-form filters">
                  <v-select
                            v-model="selectedCodes"
                            :items="codes"
                            :menu-props="{ maxHeight: '400' }"
                            label="Package"
                            multiple
                            persistent-hint
                          ></v-select>
                        <v-select
                            v-model="status"
                            :items="statusOpts"
                            :menu-props="{ maxHeight: '400' }"
                            item-text="text"
                            item-value="id"
                            label="Status"
                            multiple
                            persistent-hint
                          ></v-select>
                         <v-select v-model="transport"
                            :items="['Bus','Airplane','Self Drive']"
                              
                              
                              label="Transport"
                              multiple
                              >
                          </v-select> 
                          <v-select v-model="transport"
                            :items="['CC','Cash','prepaid']"
                              
                              
                              label="Payment Method"
                              multiple
                              >
                          </v-select> 
                          <v-select 
                          
                              label="Agent"
                              multiple
                              >
                          </v-select>
                </v-col>
              </v-row>

<v-card-actions>
  <v-btn type="submit">Apply Filters</v-btn>
</v-card-actions>
            
           </v-form>
    
     
         <v-data-table
             :headers="headers"
             :items="results"
             :items-per-page="30"
             :search="name"
           >
             <template v-slot:item.actions="{ item }">
                 <v-btn v-if="item.incomplete" small class="success ma-2" @click="reschedule(item)">
                   <v-icon left>mdi-book-check</v-icon> Reschedule
                 </v-btn>

                 <StatusChip v-if="!item.incomplete" :status="item.status" />
     
             </template>

             <template v-slot:item.startTime="{ item }">
               <span>{{new Date(item.startTime).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}</span>
             </template>
           </v-data-table>
   </v-main>
</template>
<style>
.v-card__actions.inline-form { display: block; }

@media (min-width: 768px) {
 .range-picker, .inline-form { display: flex; justify-content: space-between; }

 .range-picker { min-width: 58% }
/*.inline-form .v-input {max-width: 27%}*/

 /*.inline-form div.range-picker .v-input.v-input--is-readonly { max-width:  inherit; }*/
 .filters .v-input { max-width: 19% }
}


 </style>
}
<script>
  import { mapState } from 'vuex'
  import StatusChip from '../components/StatusChip.vue'
  import SearchRangePicker from '../components/SearchRangePicker.vue'
  export default {

    components : {
      StatusChip, SearchRangePicker
    },

    data: () => ({
      
      
      valid: true,

                headers: [
                  //  { text: '', value: 'data-table-expand' },
                    { text: 'Date', align: 'start', sortable: true, value: 'startTime', dataType: "Date" },
                    { text: 'Pckg', align: 'start', sortable: true, value: 'code', },
                    { text: 'Customer', align: 'start', sortable: true, value: 'fullName', },
                    { text: 'Status', value: 'actions', sortable: false },
                    { text: 'Addons', align: 'start', sortable: true, value: 'names', },
                    { text: 'Transport', align: 'start', sortable: true, value: 'transport', },
                    { text: 'Agent', align: 'start', sortable: true, value: 'creationAgent', },
                    { text: 'Notes', align: 'start', sortable: true, value: 'notes', },


                     
                ],
      name: '',
      filter : {
        type : 'range',
        start: '',
        end:''
      },
      selectedCodes : [],

      statusOpts : [
          { id : -1, text: "Cancelled after Take Off"},
          { id : 0, text: "Cancelled DZ/Weather"},
          // { id : 1, text: "Booked", color : "" },
          // { id : 2, text: "Checked-in", color : "green"},
          // { id : 3, text: "In Progress"},
          { id : 4, text: "Landed"},
      ],
      status : [],
      transport : []
    }),

    mounted () {
            this.$store.dispatch('fetchResults')
            
        },

    computed : {

            ...mapState(['results']),

            codes()  {
                return this.$store.state.products.map(p => p.code);
            }

          },

    methods : {

      search(range) {

        this.filter.start = range[0]
        this.filter.end = range[1]

        this.$store.dispatch('fetchResults', this.filter)

      },


        reschedule(item) { 


              const index = this.results.indexOf(item)


              confirm('Are you sure you want to Reschedule for today?') && 
              axios.put('/api/jumps/reschedule/' + item.id)
                        .then( response => {

                        this.results.splice(index, 1)
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

            },

    }
    
  }
</script>