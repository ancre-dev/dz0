<template>
 <div class="range-picker">
   <!-- <v-toolbar flat> -->
  
    <v-text-field
            v-model="dateRangeText"
            label="Currently viewing data for"
            append-outer-icon="mdi-calendar"
            @click="dialog = true"
            readonly
          ></v-text-field>

   <!-- <v-btn color="primary" dark @click.stop="dialog = true"><v-icon>mdi-reload</v-icon> Change dates</v-btn> -->

<!-- <v-btn v-if="isByDay" color="green" class="mx-2" to="/instructorsreport" link>
    <v-icon left>mdi-calendar-range</v-icon> View All
    </v-btn>
    <v-btn v-else color="green" class="mx-2" to="/rangedetail" id="detail-btn" link>
    <v-icon left>mdi-account-details</v-icon> Detail by Day
    </v-btn> -->
   <!-- </v-toolbar> -->
   
   <v-dialog @keydown.esc="dialog = false" v-model="dialog">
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

    
    data() {
            return {

              range : this.$route.name == 'pckgsales' ? this.getCurrentMonth() : this.getDefaultWeek(),
              dialog : false
             
            }
        },

    mounted ()  {
     //this.range = this.getDefaultWeek()

    },

    computed: {

      // range : {
      //   get() {
      //         return this.$route.name == 'pckgsales' ? this.getCurrentMonth() : this.getDefaultWeek() 
          
      //       },

      //     set(item) {
      //       return item
      //     }
      //     },


      isByDay () {
        return this.$route.name == 'rangedetail'
      },


      dateRangeText () {
        return this.range.join(' ~ ')

        //return this.$store.getters.dateRangeText
        }
      },


      watch: {

          range (val) {

            
            if (val.length == 2) { //if the two dates have been selected

            
                this.$emit('reloadData', val)
              //this.reloadData(val)
              this.dialog = false

            }
          }
            
        },


        methods : {

            loadData(range) { this.$emit('reloadData', range) }
        }
        
     
    
    
  }
</script>