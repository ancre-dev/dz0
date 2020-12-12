<template>
    <v-main class="pa-2" fluid>
        

    <v-row>
            <v-col>
                <v-form ref="form" v-model="valid" @submit.prevent="save">
                <v-card>
                    <v-card-actions>
                            Total: <strong>{{merch_total}}</strong>
                          <v-spacer></v-spacer>                          
                          <v-btn color="blue" type="Submit" :disabled="!valid">Save and go to <v-icon>mdi-home</v-icon>     Home</v-btn>
                          <v-btn @click="gotomanifest" color="blue darken-1" type="Submit" :disabled="!valid">Save and go to 
                          <v-icon>mdi-airplane-takeoff</v-icon>    Manifest</v-btn>

                      </v-card-actions>
                        <v-card-text>
                          <!-- <label for="paymentMethod">Payment Method</label> -->
                          
<label for="">Filter Merch Items</label>
                          <FilterMerch />
                            <v-autocomplete
                                  v-model="editedItem.billItems"
                                  :items="filteredMerch"
                                  :rules="mRules"
                                  label="Search Merch - Addons - Tips"
                                  item-text="name"
                                  item-value="id"
                                  multiple
                                  hide-selected
                                  hide-no-data
                                  required
                                  prepend-icon="mdi-magnify"
                                >
                                  <template v-slot:selection="data">
                                    <template v-if="data.item.category === 'addons'">
                                      <v-chip 
                                        v-bind="data.attrs"
                                        :input-value="data.selected"
                                        close
                                        @click="data.select"
                                        @click:close="removeBillItem(data.item)"
                                        outlined
                                        label
                                      >
                                        
                                        {{ data.item.name }} ${{data.item.price}}
                                      </v-chip>
                                    </template>
                            
                                    <template v-else>
                                      <v-chip 
                                          v-bind="data.attrs"
                                          :input-value="data.selected"
                                          close
                                          @click="data.select"
                                          @click:close="removeBillItem(data.item)"
                                          outlined
                                        label
                                        >
                                          
                                          {{data.item.name}} | {{data.item.m_l}} | {{data.item.colour}} | {{data.item.size}} $ {{data.item.price}}
                                        </v-chip>
                                    </template>
                            
                            
                                  </template>
                                  <template v-slot:item="data">

                                    <template v-if="data.item.category === 'merch'">  
                                      <v-list-item-content>
                                        {{data.item.name}} | {{data.item.m_l}} | {{data.item.colour}} | {{data.item.size}} $ {{data.item.price}}
                                      </v-list-item-content>
                                    </template>
                                      <template v-else>
                                      <v-list-item-content v-text="data.item.name + ' $' + data.item.price"></v-list-item-content>
                                    </template>

                                  </template>
                                </v-autocomplete>

                                 <v-radio-group v-model="editedItem.paymentMethod">
                                      <v-radio
                                        label="CC"
                                        value="CC"
                                      ></v-radio>
                                      <v-radio float-right
                                        label="Cash"
                                        value="Cash"
                                      ></v-radio>
                                      <!-- <v-radio
                                        label="prepaid"
                                        value="prepaid"
                                      ></v-radio> -->
                                   
                                    </v-radio-group>

                                
                        </v-card-text>
                    
                </v-card>
                </v-form>
            </v-col>
        </v-row>  

          <!--  <v-data-table
            :headers="headers"
            :items="bill"
            :items-per-page="10"
            class="elevation-1">
                <template v-slot:item.actions="{ item }">

                <v-btn small class="ma-2" @click="edit(item)">
                  <v-icon center>mdi-pencil</v-icon> 
                </v-btn>
                
                </template>
        </v-data-table>         -->
          
    </v-main>
</template>

<script>
    import { mapState } from 'vuex'
    import FilterMerch from '../components/FilterMerch.vue'

    export default {
        props: { customer_id :  {type : String, default : 0 }},

        components : { FilterMerch },

        data() {
            return {
                headers: [
                    { text: '', value: 'data-table-expand' },
                    { text: 'Name', align: 'start', sortable: true, value: 'name', },
                    { text: 'Men/Ladies', align: 'start', sortable: true, value: 'm_l', },
                    { text: 'Colour', align: 'start', sortable: true, value: 'colour', },
                    { text: 'Size', align: 'start', sortable: true, value: 'size', },
                    { text: 'Price', align: 'start', sortable: true, value: 'price', },
                    //{ text: 'Quantity', align: 'start', sortable: true, value: 'qty', },
                    // { text: '', align: 'start', sortable: false, value: 'actions', },
                ],

               // dialog: false,
                editedIndex: -1,

                editedItem : {
                    
                    id : this.customer_id,
                    billItems :[] ,

                },
                //bill : [],

                valid: false,
                lazy: true,
                //isEditing: null,
                selectedMerch : [],
                
                mRules: [
                    v => !!v || 'Select at least one item',
                ],
                // priceRules: [
                //     v => !!v || 'Price is required',
                // ],
                r : '/home'

            }
        },

        mounted () {
            
            this.$store.dispatch('fetchCustomerMerch', this.customer_id)
            this.$store.dispatch('fetchAllMerch')
            
            
            
        },


        computed: {
            ...mapState(['merch']),
            ...mapState(['addons']),
            ...mapState(['bill']),
            

            filteredMerch() {
              return this.$store.getters.filteredMerch.filter((el) => { 
              
                return !this.bill.includes(el.id) 
              })
            },

    
            merch_total (){

              this.selectedMerch = []

              if (this.editedItem.billItems && this.editedItem.billItems.length > 0) {


                for (var i = this.editedItem.billItems.length - 1; i >= 0; i--) {


                  const selMerchObject = this.merch.find(x => x.id === this.editedItem.billItems[i])

                  if (typeof selMerchObject !== 'undefined')
                    this.selectedMerch.push( selMerchObject )

                } 

                return this.selectedMerch.length > 0 ? this.$root.sum(this.selectedMerch,'price') : 0 

              } else {

                  return 0;
                
            }

            },



        },

        watch: {
            // dialog (val) {
            // val || this.close()
            // }
        },
        
        methods: {

 
            edit(item) { 

               // this.editedIndex = this.bill.length + 1;
              //  this.editedItem = Object.assign({}, item)

            },


            gotomanifest() {

                this.r = '/manifest'
                this.save()
            },


            save () {

               // if (this.editedIndex > -1) {


                    axios.put('/api/customers/shop/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            
                            //this.$store.state.bill = this.bill.concat(this.selectedMerchObjs)
                            //this.close();
                            this.editedIndex = -1

                            //this.$store.dispatch('fetchCustomerMerch', this.customer_id)
                            
                            this.$router.push({ path: this.r }).catch(()=>{})

                            

                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                // } //else {


                //     axios.post('/api/merch', this.editedItem)
                //     .then( response => {

                //         this.merch.push(this.editedItem)

                //         this.close();
                        
                //     })
                //     .catch( err => {
                //         console.log( err )
                //     })
                  
                // }

              },

              removeBillItem(item){
                const index = this.editedItem.billItems.indexOf(item.id)

                        if (index >= 0) this.editedItem.billItems.splice(index, 1)
            }
        }
    }
</script>