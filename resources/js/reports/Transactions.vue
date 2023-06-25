<template>

<div>

     <v-row>

                <v-col cols="12" md="6">
         
                  <v-text-field
                       v-model="filter"
                       prepend-icon="mdi-currency-usd"
                       label="Filter transactions"
                       
                     ></v-text-field>
                </v-col>
                <v-col cols="12" md="6">
                  <RangePicker @reloadData="loadData" :range="this.getDefaultWeek()" />
                </v-col>
              </v-row>
                         

        <v-data-table 
        :search="filter"
        :items-per-page="-1"
        @current-items="getFiltered"
                        :headers="headers" 
                        :items="transactions" item-key="id">
                        <template v-slot:item.price="{ item }">
                    <span >${{item.price}} </span>
                  </template>
                  <template v-slot:item.created_at="{ item }">
               <span>{{new Date(item.created_at).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}</span>
             </template>

             <template v-slot:item.notes="{ item }">
               <ul>
                 <li v-if="item.notes">{{item.notes}}</li>
                 <li v-if="item.loadNotes"><small>load Notes: </small>{{item.loadNotes}}</li>
               </ul>
             </template>
                        <template slot="body.append">
                            <tr class="pink--text">
                                <th class="title">Total</th>
                                <th class="title">${{ total }}</th>
                            </tr>
                        </template>

                    </v-data-table>

  
</div>
    
</template>

<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'
  

    export default {

        components : { RangePicker },
      
        data() {


            return {

              dialog : false,
              filter : '',
              total : 0
             
            }
        },

        mounted () {
          this.$store.dispatch('fetchTransactions', {
                range : this.getDefaultWeek()
            })

        },


        computed: {

            ...mapState(['transactions']),

         

          filtered() {

            return this.getFiltered()
            
          },

            headers() {

              return this.getHeaders(this.transactions)
            },            


        },


        methods: {

          getFiltered(e){
            this.total = this.sum(e, 'price')
           },

           loadData(range) {

              this.$store.dispatch('fetchTransactions', {
                range : range

            })


          },
        }
    }
</script>