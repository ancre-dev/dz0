<template>
    
        
          
       <!--      <v-data-table
                :headers="headers"
                :items="detail"
                :items-per-page="10"
                class="elevation-1">
                </v-data-table> -->
<v-data-table 
                :headers="headers" 
                :items="detail" item-key="id">
                <template v-slot:item="{ item }">
                    <tr>
                        <td>{{item.name}}</td>
                        <td>{{item.jumps}}</td>
                        <td>{{item.wc1}}</td>
                        <td>{{item.wc2}}</td>
                        
                    </tr>
                </template>
                <template slot="body.append">
                    <tr class="pink--text">
                        <th class="title">Totals</th>
                        <th class="title">{{ sum('jumps') }}</th>
                        <th class="title">{{ sum('wc1') }}</th>
                        <th class="title">{{ sum('wc1') }}</th>
                        
                    </tr>
                </template>
            </v-data-table>
    
</template>

<script>
    import { mapState } from 'vuex'
  

    export default {
      
        data() {


            return {

              
             // dialog : false
             
            }
        },


        computed: {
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


        },


        

        methods: {



        
        }
    }
</script>