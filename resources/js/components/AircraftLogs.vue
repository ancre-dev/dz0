<template>

	<section>
		<v-subheader>Aircraft Info</v-subheader>
		<v-data-table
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
                  {text : "Aircraft", align: 'left', value: "name"},
                  {text : "Hobbs", align: 'left', value: "hobbs"},
                  {text : "Tachtime", align: 'left', value: "tachtime"},
                  {text : "Oil", align: 'left', value: "oil"},
                  {text : "Fuel", align: 'left', value: "fuel"},
                  {text : "Squacks", align: 'left', value: "squacks"},
                  {text : "", align: 'left', value: "actions"},
              ],

              
             
            }
        },

        mounted () {

           



        },


        computed: {

            //...mapState(['']),
            plain_logs () {

            	return this.$store.state.plain_logs

            }
            

        },


        watch : { 


      },
        

        methods: {
      
        
        }
    }
</script>
