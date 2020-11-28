<template>
    <v-main class="pa-2" fluid>

        <RangePicker/>

  
        <v-data-table
            :headers="headers"
            :items="totals"
            :items-per-page="10"
            class="elevation-1"></v-data-table>
    </v-main>
</template>

<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'

    export default {
      components : {
        RangePicker
      },
        data() {
            return {

              filter : {
                type : this.type,
                
              }

             
            }
        },

        props : {


          type :  { type : String, default : 'jumps' }
        },

        mounted () {
            this.$store.dispatch('fetchReportsData', this.filter)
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