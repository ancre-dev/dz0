<template>
    
            <v-main class="pa-2" fluid>

              <RangePicker @reloadData="loadData"/>

              
              <v-data-table 
                  :headers="headers" 
                  :items="detail" item-key="id">
                   <template v-slot:item="{ item }">
                      <tr>
                          <td>{{item.jumpsDate}}</td>
                          <td>{{item.jumps}}</td>
                          <td>{{item.wc1}}</td>
                          <td>{{item.wc2}}</td>
                          
                      </tr>
                  </template>
                 <template slot="body.append">
                      <tr class="pink--text">
                          <th class="title">Totals</th>
                          <th class="title">{{ sum(detail, 'jumps') }}</th>
                          <th class="title">{{ sum(detail, 'wc1') }}</th>
                          <th class="title">{{ sum(detail, 'wc2') }}</th>
                          
                      </tr>
                  </template>
              </v-data-table>
            </v-main>
    
</template>

<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'

    export default {

      components : { RangePicker }, 
      
        data() {


            return {

              headers : [
              {text : "Date", value: "jumpDate"},
              {text : "Jumps", value: "jumps"},
              {text : "WC1", value: "wc1"},
              {text : "WC2", value: "wc2"},
              ]
             // dialog : false
             
            }
        },

        mounted () {


          this.$store.dispatch('fetchJumpsbyInstructor', {
                range : this.getDefaultWeek()

            })

        },


        computed: {

            ...mapState(['detail']),



            // headers() {
            //   let s = new Set();
            //   var f;


            //   this.detail.forEach(item => {
            //     for (f in item) {
            //       s.add(f)
            //     }
            //   });

            //   return Array.from(s).map(a => {
                
            //     return {

            //       text: a.toUpperCase(),
            //       value: a
            //     }
            //   });
                
            // },            


        },


        

        methods: {

          loadData(range) {

              this.$store.dispatch('fetchJumpsbyInstructor', {
                range : range

            })

          }

        
        }
    }
</script>