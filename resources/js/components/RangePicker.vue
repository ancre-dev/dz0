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