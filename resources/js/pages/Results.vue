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
             <!-- <template v-slot:item.actions="{ item }">
     
                 <v-btn small class="ma-2" @click="edit(item)">
                   <v-icon left>mdi-pencil</v-icon> Edit
                 </v-btn>
     
             </template> -->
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
  export default {

    data: () => ({
      
      dialog: false,
      valid: true,

                headers: [
                    { text: '', value: 'data-table-expand' },
                    { text: 'Date', align: 'start', sortable: true, value: 'startTime', },
                    { text: 'Type', align: 'start', sortable: true, value: 'code', },
                    { text: 'Customer', align: 'start', sortable: true, value: 'fullName', },
                    { text: 'Notes', align: 'start', sortable: true, value: 'notes', },
                    // { text: '', value: 'actions', sortable: false },
                ],
      name: '',
      filter : {
        start: '',
        end:''
      }
    }),

    mounted () {
            this.$store.dispatch('fetchResults')
            
        },

    computed : {

            ...mapState(['results'])
          },

    methods : {

      search() {

        this.$store.dispatch('fetchResults', this.filter)

      }
    }
    
  }
</script>