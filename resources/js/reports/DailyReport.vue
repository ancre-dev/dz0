<template>
    
        <v-main class="pa-2 report_detail" fluid>
          <h1>Daily Report</h1>
          <DailySales />
          <v-subheader>Staff</v-subheader>
          <AircraftLogs />
          <v-subheader>Packing</v-subheader> 
          <DayPicker @reloadData="loadData"/>
        </v-main>
    
</template>
<style>.report_detail td { text-align: left; }
/*.report_detail .v-text-field__details { display: none; }*/
.report_detail .v-subheader { color: #000000; }
</style>
<script>
    import { mapState } from 'vuex'
    import AircraftLogs from '../components/AircraftLogs.vue'
    import DailySales from '../components/DailySales.vue'
    import DayPicker from '../components/DayPicker.vue'
    

    export default {

      components : { AircraftLogs, DailySales, DayPicker }, 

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

              viewingToday : true
             // dialog : false
             
            }
        },

        mounted () {

          this.$store.dispatch('fetchReportsbyDate', 'today')


        },


        computed: {

            //...mapState(['detail']),
            

        },


        watch : { 


      },
        

        methods: {


          edit(item) { 

                this.editedIndex = this.plains.indexOf(item);
                this.editedItem = Object.assign({}, item)

                this.dialog = true
            },

            close () {
                this.dialog = false
                this.$nextTick(() => {
                  this.editedItem = Object.assign({}, this.defaultItem)
                  this.editedIndex = -1
                  
                })
              },


              save () {

                if (this.editedIndex > -1) {


                    axios.put('/api/plains/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            Object.assign(this.plains[this.editedIndex], this.editedItem)
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {


                    axios.post('/api/plains', this.editedItem)
                    .then( response => {

                        this.plains.push(this.editedItem)

                        this.close();
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
                  
                }

              },


              loadData(day) {


                const date = new Date(day + "T00:00:00")
                
                this.viewingToday = date.isToday() ? true : false
                this.$store.dispatch('fetchReportsbyDate', day)
                
                this.viewJumpersList = false
                this.selectedJumps = null

          }, 

      
        
        }
    }
</script>