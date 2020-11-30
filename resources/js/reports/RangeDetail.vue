<template>
    <v-main class="pa-2" fluid>
        
          <v-data-table
              :headers="headers"
              :items="totals"
              :items-per-page="10"
              class="elevation-1">
                <template v-slot:item.detail="{ item }">

            <v-btn icon color="green" class="mx-2" @click="getdetail(item)">
              <v-icon left>mdi-account-details</v-icon>
            </v-btn>

        </template>
              </v-data-table>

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
          // year: {
          //   type: String,
          //   default: function() {
          //     var d = new Date();

          //     return d.getFullYear().toString()
          //   }
          //},
          // range : { type : Array, default : }
        },

        mounted () {
            this.$store.dispatch('fetchJumpsbyRange', {
               type : this.type,
                range : this.range

            })
        },


        computed: {
            ...mapState(['totals']),
            ...mapState(['range']),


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

            
            if (val.length == 2) { //if the two dates have been selected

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


          getdetail() {


            //fetchData

          }

          

        
        }
    }
</script>