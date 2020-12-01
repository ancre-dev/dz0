<template>
    <v-main class="pa-2" fluid>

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
  
        
          <v-data-table
              :headers="headers"
              :items="totals"
              :items-per-page="10"
              class="elevation-1"></v-data-table>

    </v-main>
</template>

<script>
    import { mapState } from 'vuex'
  

    export default {
      
        data() {


            return {

              range : this.getDefaultWeek(),
              dialog : false
             
            }
        },

        props : {


          type :  { type : String, default : 'instructors' },
          year: {
            type: String,
            default: function() {
              var d = new Date();

              return d.getFullYear().toString()
            }
          },
          // range : { type : Array, default : }
        },

        mounted () {

            this.$store.dispatch('fetchJumpsbyRange', {
               type : this.type,
                range : this.getDefaultWeek()

            })

            this.$store.dispatch('fetchJumpsbyInstructor', {
                range : this.getDefaultWeek()

            })
        },


        computed: {
            ...mapState(['totals']),
            ...mapState(['detail']),



            headers() {
              let s = new Set();
              var f;


              this.totals.forEach(item => {
                for (f in item) {
                  s.add(f)
                }
              });

              return Array.from(s).map(a => {
                
                return {

                  text: a.toUpperCase(),
                  value: a
                }
              });
                
            },            


          dateRangeText () {
              return this.range.join(' ~ ')
            },

        },

        watch: {

          range (val) {

            
            if (val.length == 2) {

              this.$store.dispatch('fetchJumpsbyRange', {
               type : this.type,
                range : val

            })

              this.dialog = false

            }
          }
            // dialog (val) {
                
            //   //  val || this.close()
            // },
        },
        
        methods: {

          

        
        }
    }
</script>