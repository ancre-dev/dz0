<template>
    
            <v-main class="pa-2 pcksgreport" fluid>

            <RangePicker @reloadData="loadData"/>

            <v-subheader>Package Sales by Source</v-subheader>
              <v-data-table
              
                  :headers="headers"
                  :items="totalsbysource"
                  :items-per-page="30"
                  how-group-by
                  group-by="agentName"
                  >
                
              <template slot="body.append">
                      <tr class="pink--text">
                          <th v-for="(item, index) in headers" class="title">

{{index > 0 && index % 2 == 0 ? "$" : "" }}{{ index > 0 ? sum(totalsbysource, item.value) : " " }}
                            
                          </th>
                          
                      </tr>
                  </template>
                  </v-data-table>
    

              
            </v-main>
    
</template>
<style>
.pink--text th.title:first-child,
.pcksgreport table .mdi-close,
.pcksgreport #detail-btn
 { display: none; }
</style>
<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'

    export default {

      components : { RangePicker }, 
      
        // data() {
        // },

        mounted () {

          this.$store.dispatch('fetchPckgbySource', {
                range : this.getCurrentMonth()

            })

        },


        computed: {
            ...mapState(['totalsbysource']),

            headers () {

              return this.getHeaders(this.totalsbysource)

            }

        },
        

        methods: {

          loadData(range) {

              this.$store.dispatch('fetchJPckgbySource', {
                range : range

            })


          }, 

        
        }
    }
</script>