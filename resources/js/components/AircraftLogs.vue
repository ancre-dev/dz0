<template>

	<section>
		<v-subheader>Aircraft Info</v-subheader>
		<v-data-table
        class="no-footer-table"
		            :headers="headers"
		            :items="plain_logs"
		            :items-per-page="10"
		            flat
		            >
		                 <template v-slot:item.actions="{ item }">
		
		                <v-btn v-if="!item.logID" icon small @click="edit(item)">
		                 <v-icon left>mdi-book-check</v-icon>
		                  Log Info
		                  
		                </v-btn>

		                <v-btn v-else icon small @click="edit(item)">
		                  <v-icon center>mdi-pencil</v-icon> Edit
		                </v-btn>
		
		                </template>
		            </v-data-table>
	</section>
    
</template>

<style>

</style>
<script>
    import { mapState } from 'vuex'
    
    

    export default {

      // props : { id : {type : String, default : "0" }},
      
        data() {


            return {

              headers : [
                  {text : "Aircraft", align: 'left', value: "name", sortable : false},
                  {text : "Hobbs", align: 'left', value: "hobbs", sortable : false},
                  {text : "Tachtime", align: 'left', value: "tachtime", sortable : false},
                  {text : "Oil", align: 'left', value: "oil", sortable : false},
                  {text : "Fuel", align: 'left', value: "fuel", sortable : false},
                  {text : "Squacks", align: 'left', value: "squacks", sortable : false},
                  {text : "", align: 'left', value: "actions", sortable : false},
              ],

              
             
            }
        },

        mounted () {

        },


        computed: {

            ...mapState(['plain_logs']),
            ...mapState(['resources']),
            

        },


        watch : { 


      },
        

        methods: {
      
        
        }
    }
</script>
