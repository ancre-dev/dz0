<template>
	 <v-main class="pa-2" fluid>
      
       <v-form  @submit.prevent="search"
                       v-model="valid">

            <v-card-actions class="inline-form">

              <v-text-field
                 v-model="filter.start"
                 type="date"
                 label="From"
                 required
               ></v-text-field>
               <v-text-field
                 v-model="filter.end"
                 type="date"
                 label="To"
                 required
               ></v-text-field>
                     <v-btn color="blue darken-1" type="submit" @click="search" :disabled="!valid">Select Dates</v-btn>
              <v-text-field
                 v-model="name"
                 append-icon="mdi-magnify"
                 label="Type a customers name"
               ></v-text-field>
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
.v-card__actions.inline-form { display: flex; justify-content: space-between; }
.inline-form .v-input {max-width: 27%}
}


 </style>
}
<script>
  import { mapState } from 'vuex'
  import StatusChip from '../components/StatusChip.vue'
  export default {

    components : {
      StatusChip
    },

    data: () => ({
      
      dialog: false,
      valid: true,

                headers: [
                  //  { text: '', value: 'data-table-expand' },
                    { text: 'Date', align: 'start', sortable: true, value: 'startTime', dataType: "Date" },
                    { text: 'Pckg', align: 'start', sortable: true, value: 'code', },
                    { text: 'Customer', align: 'start', sortable: true, value: 'fullName', },
                    { text: '', value: 'actions', sortable: false },
                    { text: 'Addons', align: 'start', sortable: true, value: 'names', },
                     
                ],
      name: '',
      filter : {
        type : 'range',
        start: '',
        end:''
      }
    }),

    mounted () {
            this.$store.dispatch('fetchResults')
            
        },

    computed : {

            ...mapState(['results']),

          },

    methods : {

      search() {

        this.$store.dispatch('fetchResults', this.filter)

      },

      isToday(startTime){



        var date1 = new Date(),
          date2 = new Date(startTime)

        date1.toLocaleString({timeZone: 'America/Phoenix'})

        return date1.getFullYear() === date2.getFullYear() &&
          date1.getMonth() === date2.getMonth() &&
          date1.getDay() === date2.getDay()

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