<template>
	 <v-main class="pa-2" fluid>
     <v-form @submit.prevent="save"
                     v-model="valid">
          <v-text-field
             v-model="search"
             append-icon="mdi-magnify"
             label="Type a customers name"
             single-line
             hide-details
           ></v-text-field>
     
         </v-form>
     
         <v-data-table
             :headers="headers"
             :items="results"
             :items-per-page="10"
             :search="search"
           >
             <template v-slot:item.actions="{ item }">
     
                 <v-btn small class="ma-2" @click="edit(item)">
                   <v-icon left>mdi-pencil</v-icon> Edit
                 </v-btn>
     
             </template>
           </v-data-table>
   </v-main>
</template>
<script>
  import { mapState } from 'vuex'
  export default {

    data: () => ({
      
      dialog: false,
      valid: true,
      search: '',

                headers: [
                    { text: '', value: 'data-table-expand' },
                    { text: 'Date', align: 'start', sortable: true, value: 'startTime', },
                    { text: 'Type', align: 'start', sortable: true, value: 'code', },
                    { text: 'Customer', align: 'start', sortable: true, value: 'fullName', },
                    { text: 'Notes', align: 'start', sortable: true, value: 'notes', },
                    { text: '', value: 'actions', sortable: false },
                ],
    }),

    mounted () {
            this.$store.dispatch('fetchResults')
            
        },

    computed : {

            ...mapState(['results'])
          },
    
  }
</script>