<template>
    <v-main class="pa-2" fluid>
<RangePicker/>
<v-toolbar
  flat
>
  <v-toolbar-title>Total jumps by week</v-toolbar-title>

  <v-spacer></v-spacer>


    <!-- <v-select max-widh="30%" v-model="currentInstructor"
                                  :items="instructors"
                                  required
                                  dense
                                  item-text="name"
                                  item-value="id"
                                  label="Filter by Instructor"
                                  >
                                  </v-select> -->
<v-btn :disabled="filter.type == 'type'" @click="changefilter('type')">By type</v-btn>
</v-toolbar>
        <v-data-table
            :headers="headers"
            :items="totals"
            :items-per-page="10"
            class="elevation-1">

              <template v-slot:item.detail="{ item }">

            <v-btn small v-if="filter.type == 'instructors'" class="ma-2" blue @click="detail('instructors',currentInstructor, item.detail)">
              <v-icon left>mdi-account-details</v-icon> Detail
            </v-btn>
            <!-- <v-btn small class="ma-2" @click="cancelJump(item)">
              <v-icon left>mdi-cancel</v-icon> Cancel
            </v-btn> -->
        </template>
            </v-data-table>


<v-dialog v-model="detailsDialog">
  <v-card>
    <v-card-text>
      <v-data-table
                  :headers="detailsHeaders"
                  :items="details"
                  :items-per-page="10"
                  class="elevation-1">
      
                  </v-data-table>
    </v-card-text>
  </v-card>
</v-dialog>


    </v-main>
</template>

<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'

    export default {
        data() {
            return {

              filter : {
                type : this.type,
                year : this.year,
                id : null
              },
              currentInstructor : '',
              details : [],
              

              detailsHeaders: [
                    { text: '', value: 'data-table-expand' },
                    { text: 'Date', align: 'start', sortable: true, value: 'startTime', },
                    { text: 'Jumps', align: 'start', sortable: true, value: 'jumps', },
                    { text: 'WC1', align: 'start', sortable: true, value: 'wc1', },
                    { text: 'WC2', align: 'start', sortable: true, value: 'wc2', },
                ],

                detailsDialog : false,

             
            }
        },

        props : {

          year: {
            type: String,
            default: function() {
              var d = new Date();

              return d.getFullYear().toString()
            }
          },

          type :  { type : String, default : 'type' }
        },

        mounted () {
            this.$store.dispatch('fetchJumpsbyWeek', this.filter)
           // this.$store.dispatch('fetchInstructors')
        },


        computed: {
            ...mapState(['totals']),
           // ...mapState(['instructors']),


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


          currentInstructor (val) {

            this.changefilter('instructors', val)

          }
           
        },
        
        methods: {

          changefilter (by, id) {


            this.filter.type = by
            this.filter.id = id

            this.$store.dispatch('fetchJumpsbyWeek', this.filter)

          },

          detail(type, id, weeknum) {

          let params = {
                        type : type,
                        id : id,
                        weeknum : weeknum
                      };
            
            axios.get(`/api/jumps/getweekdetail`, {params})
                .then(res => {
                    
                    this.details = res.data
                        console.log(res.data)

                }).catch(err => {
                console.log(err)
            })


            this.detailsDialog = true;
              //console.log(type, id, weeknum)
          }
        
        }
    }
</script>