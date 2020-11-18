<template>
    <v-main class="pa-2" fluid>
        <h1>Weekly Totals</h1>

  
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


             
            }
        },

        props : {
          year: {
            type: Number,
            default: function() {
              var d = new Date();

              return d.getFullYear()
            }
          }
        },

        mounted () {
            this.$store.dispatch('fetchReportsData', this.year)
        },


        computed: {
            ...mapState(['totals']),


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
                
            }



        },

        watch: {
            dialog (val) {
                
              //  val || this.close()
            },
        },
        
        methods: {

        
        }
    }
</script>