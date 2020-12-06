<template>
 <div>
   <!-- <v-toolbar flat> -->


  <v-text-field
            @click.stop="dialog = true"
            label="Click here to change the date"
            prepend-icon="mdi-calendar"
            readonly
            :value="day"
          ></v-text-field>

   <!-- <v-spacer></v-spacer> -->
   <!-- </v-toolbar> -->
   
   <v-dialog v-model="dialog">
    <v-date-picker
            v-model="day"
            :first-day-of-week="4"
            picker-date
            :max="nowDate"
          ></v-date-picker>
   </v-dialog>
 </div>
</template>

<script>
import { mapState } from 'vuex'
  export default {

    data() {
            return {

              day : new Date().toISOString().substr(0, 10),
              dialog : false,
              nowDate: new Date().toISOString().slice(0,10),
             
            }
        },

    mounted ()  {

      


    },

    computed: {

    //   getEndDate() {
    //  var endDate = new Date(this.date.getFullYear(), this.date.getMonth() );
    //  return endDate.toISOString().slice(0,10)
    // }
    

      },


      watch: {

          day (val) {
              this.$emit('reloadData', val)
             this.dialog = false

          }
            
        },


        methods : {

            loadData(day) { this.$emit('reloadData', day) }
        }
        
     
    
    
  }
</script>