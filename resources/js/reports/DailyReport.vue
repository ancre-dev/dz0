<template>
    
        <v-main class="pa-2 report_detail" fluid>
          <h1>Daily Report</h1>
          <h2>Sales</h2>
          <h2>Staff</h2>
          <h2>Aircraft</h2>
          <h2>Packing</h2> 
        </v-main>
    
</template>
<style>.report_detail td { text-align: left; }
/*.report_detail .v-text-field__details { display: none; }*/
</style>
<script>
    import { mapState } from 'vuex'
    

    export default {

     // components : { RangePicker }, 

      // props : { id : {type : String, default : "0" }},
      
        data() {


            return {

              headers : [
                  {text : "Date", align: 'left', value: "startTime"},
                  {text : "Jumps", align: 'left', value: "jumps"},
                  {text : "WC1", align: 'left', value: "wc1"},
                  {text : "WC2", align: 'left', value: "wc2"},
              ],


              loadsHeaders : [
                {text : "Date", align: 'left', value: "loadDate"},
                { text : "Loads", align: 'left', value: "total" }
              ],

              currentInstructor : null,
              currentPilot : null
             // dialog : false
             
            }
        },

        mounted () {

          // this.$store.dispatch('fetchInstructors')
          // this.$store.dispatch('fetchPilots')


          // this.$store.dispatch('fetchJumpsbyInstructor', {
          //       range : this.getDefaultWeek()

          //   })

          // this.$store.dispatch('fetchLoadsbyPilot', {
          //       range : this.getDefaultWeek()

          //   })


        },


        computed: {

            //...mapState(['detail']),
            

        },


        watch : { 


      },
        

        methods: {

      
        
        }
    }
</script>