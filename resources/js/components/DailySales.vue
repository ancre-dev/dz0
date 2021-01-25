<template>

	<section>

    
            <v-subheader>Sales</v-subheader>
  
<v-row>
  <v-col cols="12" md="4">
    Prepaid <strong class="float-right">${{dailysales.totalSales.prepaidSales}}</strong>
    <v-subheader>Credit Card</v-subheader>

  </v-col>
  <v-col cols="12" md="8">
    <v-subheader>Cash</v-subheader>
  </v-col>
  
</v-row>
	</section>
    
</template>

<style>

</style>
<script>
    import { mapState } from 'vuex'
    
    

    export default {

       // props : { dailysales },
      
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

              methods : ['prepaid','CC','Cash']

              
             
            }
        },

        mounted () {


        },


        computed: {

          ...mapState(['dailysales']),

        },


        watch : { 


      },
        

        methods: {
      
        
        }
    }
</script>
