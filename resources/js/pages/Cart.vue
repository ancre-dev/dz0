<template>
    <v-main class="pa-2" fluid>
        
        <v-row>
              
            
        </v-row>

        <v-data-table
            :headers="headers"
            :items="bill"
            :items-per-page="10"
            class="elevation-1">
                <!-- <template v-slot:item.actions="{ item }">

                <v-btn small class="ma-2" @click="edit(item)">
                  <v-icon center>mdi-pencil</v-icon> 
                </v-btn>
                
                </template> -->
        </v-data-table>

        <v-row>
            <v-col>
                <v-autocomplete
                      v-model="editedItem.billItems"
                      :items="merch"
                      label="Add more Merch and Addons"
                      item-text="name"
                      item-value="id"
                      multiple
                      hide-selected
                      hide-no-data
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
                        <template v-if="data.item.category === 'addons'">
                          <v-list-item-content v-text="data.item.name + ' $' + data.item.price"></v-list-item-content>
                        </template>
                        <template v-else>
                          
                          <v-list-item-content>
                            {{data.item.name}} | {{data.item.m_l}} | {{data.item.colour}} | {{data.item.size}} $ {{data.item.price}}
                          </v-list-item-content>
                        </template>
                      </template>
                    </v-autocomplete>
            </v-col>
        </v-row>    
    </v-main>
</template>

<script>
    import { mapState } from 'vuex'

    export default {
        props: { customer_id :  {type : String, default : 0 }},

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
                    
                    billItems :[] 
                },

                valid: true,
                lazy: true,
                //isEditing: null,
                selectedMerch : [],
                
                nameRules: [
                    v => !!v || 'Name is required',
                ],
                priceRules: [
                    v => !!v || 'Price is required',
                ],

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

                this.editedIndex = this.merch.indexOf(item);
                this.editedItem = Object.assign({}, item)

                this.dialog = true
            },

            close () {
                this.dialog = false
                this.$nextTick(() => {
                  this.editedItem = Object.assign({}, this.defaultItem)
                  this.editedIndex = -1
                  
                })
              },


              save () {

                if (this.editedIndex > -1) {


                    axios.put('/api/merch/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            Object.assign(this.merch[this.editedIndex], this.editedItem)
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {


                    axios.post('/api/merch', this.editedItem)
                    .then( response => {

                        this.merch.push(this.editedItem)

                        this.close();
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
                  
                }

              }
        }
    }
</script>