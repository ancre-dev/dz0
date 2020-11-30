<template>
 <div>
   <v-toolbar flat>
   
    <v-text-field
            v-model="dateRangeText"
            label="Currently viewing data for"
            prepend-icon="mdi-calendar"
            readonly
            
          ></v-text-field>
   <v-spacer></v-spacer>
   <v-btn color="primary" dark @click.stop="dialog = true"><v-icon>mdi-reload</v-icon> Change dates</v-btn>
   </v-toolbar>
   
   <v-dialog v-model="dialog">
    <v-date-picker
            v-model="range"
            range
            :first-day-of-week="4"
            picker-date
          ></v-date-picker>
   </v-dialog>
 </div>
</template>

<script>
import { mapState } from 'vuex'
  export default {

    data: () => ({

      dialog : false,
      //range : 
     
    }),


    computed: {
      //...mapState(['range']),


      range () {
        return this.getDefaultWeek()
          //return this.$store.range
      },

      dateRangeText () {

        return this.$store.getters.dateRangeText
      },


      watch: {

          range (val) {

            
            if (val.length == 2) { //if the two dates have been selected

              this.$store.dispatch('fetchJumpsbyRange', {
               type : this.type,
                range : val

            })

              this.dialog = false

            }
          }
            
        },
        
     
    
    }
  }
</script>