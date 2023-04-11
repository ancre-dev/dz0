<template>
 <div class="range-picker">
    <v-text-field
            v-model="dateRangeText"
            label="Currently viewing data for"
            append-icon="mdi-calendar"
            @click:append="dialog = true"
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
    props : ['range'],
    
    data() {
            return {
              //range : this.$route.name == 'pckgsales' ? this.getCurrentMonth() : this.getDefaultWeek(),
              dialog : false
            }
        },

    computed: {
      dateRangeText () {

        return this.range.join(' ~ ')

        }
      },


      watch: {

          range (val) {
            
            if (val.length == 2) { //if the two dates have been selected

                this.$emit('reloadData', val)
                this.dialog = false

            }
          }
            
        },

        methods : {

            loadData(range) { this.$emit('reloadData', range) }
        }
    
  }
</script>