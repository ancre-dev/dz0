<template>
    
<v-main class="pa-2" fluid>
        <h1>Upcoming Jumps</h1>

        <v-dialog v-model="dialog">
          <template v-slot:activator="{ on }">
                    <v-btn color="primary" dark v-on="on">Add a Jump</v-btn>
                </template>
            <v-card>
                <v-form @submit.prevent="save"
                v-model="valid">
                <v-card-text>
                  
                <v-row>
                    <v-col cols="12" md="6">
                    <label><strong>{{ formTitle }} </strong> {{ editedItem.startTime }}</label>

                          <v-row>
                              <v-col cols="12" md="6">
                                <v-text-field 
                        v-model="editedItem.fullName"
                        label="Full Name"
                        required
                        ></v-text-field>
                                  <v-text-field
                                    v-model="editedItem.dateOfBirth" type="date"
                                    label="DOB"
                                    required
                                  ></v-text-field>

                                  <v-text-field type="number"
                                    v-model="editedItem.weight"
                                    label="Weight"
                                    :rules="weightRules"
                                    ></v-text-field>
                              </v-col>

                               <v-col cols="12" md="6">
                                 <v-text-field
                            v-model="editedItem.IDnumber"
                            label="Photo Identification #"
                            required
                          ></v-text-field>
                                   <v-radio-group v-model="editedItem.gender">
                                      <v-radio
                                        label="Male"
                                        value="Male"
                                      ></v-radio>
                                      <v-radio float-right
                                        label="Female"
                                        value="Female"
                                      ></v-radio>
                                   
                                    </v-radio-group>

                                    <v-text-field type="number"
                                    v-model="editedItem.height"
                                    label="Height"
                                    ></v-text-field>
                               </v-col>
                          </v-row>

                            <v-text-field
                            v-model="editedItem.address1"
                            label="Address"
                            required
                          ></v-text-field>
                        <v-row>
                            <v-col cols="12" md="6">
                                <v-text-field
                                v-model="editedItem.city"
                                label="City"
                                required
                              ></v-text-field>
                              <v-text-field
                                v-model="editedItem.postcode"
                                label="Zip Code"
                                required
                              ></v-text-field>
                              <v-text-field
                                v-model="editedItem.phoneNumber"
                                label="Phone Number"
                                required
                              ></v-text-field>
                              
                            </v-col>
                            
                            <v-col cols="12" md="6">
                                <v-text-field
                                v-model="editedItem.state"
                                label="State"
                                required
                              ></v-text-field>
                              <v-text-field
                                v-model="editedItem.countryCode"
                                label="Country"
                                required
                              ></v-text-field>

                                <v-text-field
                                v-model="editedItem.emailAddress"
                                :rules="emailRules"
                                label="E-mail"
                                required
                              ></v-text-field>
                              
                            </v-col>
                            
                        </v-row>
                    </v-col>
            
                    <v-col cols="12" md="6">
     
                        <v-row>
                            <v-col>



                              <p v-if="editedItem.bookingNumber">
                               
                               <strong>Bookeo:</strong> {{ editedItem.productName }}<br />
                               <strong>Booking No.:</strong> {{ editedItem.bookingNumber }} </p>

                               <v-text-field v-else type="datetime-local"
                                v-model="editedItem.startTime"
                                label="Date and Time"
                                :rules="startTimeRules"
                              ></v-text-field> 

                                
                                <label for="paymentMethod">Payment Method</label>
                                <v-radio-group v-model="editedItem.paymentMethod">
                                      <v-radio
                                        label="CC"
                                        value="CC"
                                      ></v-radio>
                                      <v-radio float-right
                                        label="Cash"
                                        value="Cash"
                                      ></v-radio>
                                   
                                    </v-radio-group>

                                
                                
                                  <v-select v-model="editedItem.transport"
                                  :items="['Bus','Airplane','Self Drive']"
                                  required
                                  dense
                                  label="Transport"
                                  >
                                  </v-select>

                                  <v-select
                                  v-model="editedItem.agent_id"
                                  :items="agents"
                                  ref="agent"
                                  label="Agent"
                                  item-text="name"
                                  item-value="id"
                                  :value="editedItem.agent_id || null"
                                  persistent-hint
                                  dense
                                  outlined
                                  hide-details
                                ></v-select>
                                <hr />

                                <!--  <v-select
                                  v-model="editedItem.instructor_id"
                                  :items="instructors"
                                  ref="instructor"
                                  label="Assigned Instructor"
                                  item-text="name"
                                  item-value="id"
                                  :value="editedItem.instructor_id || null"
                                  persistent-hint
                                  dense
                                  outlined
                                  hide-details
                                ></v-select>
                                
                                <hr />
                                 <v-select
                                  v-model="addon"
                                  :items="addons"
                                  ref="addon_id"
                                  label="Addon"
                                  item-text="name"
                                  item-value="id"
                                  :value="editedItem.addon_id || null"
                                  persistent-hint
                                  return-object
                                  dense
                                  
                                  hide-details
                                ></v-select>
                                <hr /> -->

                                <!-- <v-select
                                  v-model="merch_item"
                                  :items="merch"
                                  ref="merch_id"
                                  label="Merch"
                                  
                                  :item-text="merch_item => merch_item.name + ' | '+ (merch_item.m_l || '') +' | '+ (merch_item.colour || '') + ' | '+ (merch_item.size || '')"
                                  :item-value="merch_item => merch_item.id"
                                  :value="editedItem.merch_id || null"
                                  persistent-hint
                                  return-object
                                  dense
                                  outlined
                                  hide-details
                                ></v-select> -->
                                <v-autocomplete
              v-model="billItems"
              
              :items="merch"
              filled
              
              
              label="Merch and Addons"
              item-text="name"
              item-value="id"

              multiple
            >
              <template v-slot:selection="data">
                <template v-if="data.item.category === 'addons'">
                  <v-chip 
                    v-bind="data.attrs"
                    :input-value="data.selected"
                    close
                    @click="data.select"
                    @click:close="removeBillItem(data.item)"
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
                    <!-- <v-list-item-title v-html="data.item.name"></v-list-item-title> -->
                    <!-- <v-list-item-subtitle v-html="'$' + data.item.price"></v-list-item-subtitle> -->
                    {{data.item.name}} | {{data.item.m_l}} | {{data.item.colour}} | {{data.item.size}} $ {{data.item.price}}


                  </v-list-item-content>
                </template>
              </template>
            </v-autocomplete>

                            </v-col>

                            <v-col>
                               <v-select v-model="editedItem.code"
                                  :items="['NS','CExp','EExp','LS','Comp','PPNS','PPCExp','PPEExp','GVNS','GVCExp','GVEExp']"
                                  :rules="codeRules"
                                  label="Package Code"
                                  >
                                  </v-select>

                                <v-text-field ref="price" readonly type="number" v-model="price"
                                                 label="Price"
                                    ></v-text-field>
                                
                                    <v-text-field type="number" readonly
                                    v-model="overweight"
                                    label="Overweight Surcharge"
                                    ></v-text-field>
                                
                                    <v-text-field class="discount" ref="discount" type="number" v-model="editedItem.discount" value="0"
                                                 label="Discount"
                                    ></v-text-field>

                                    <v-text-field ref="tips" type="number" v-model="editedItem.tips"
                                                 label="Tips"
                                    ></v-text-field>
                                    <!-- <v-text-field type="number" readonly
                                    v-model="addon_price"
                                    label="Addon Price"
                                    ></v-text-field> -->
                                    <v-text-field type="number" readonly
                                    v-model="merch_price"
                                    label="Merch & Addon Price"
                                    ></v-text-field>
                                    <strong>{{total}}</strong>
                            </v-col>

  
                        </v-row>

                        <v-text-field 
                            v-model="editedItem.notes"
                            label="Notes"
                        ></v-text-field>
                  <v-card-actions>

                    <v-radio-group v-model="pdf" :disabled="!saved">
                                      <v-radio
                                        label="1 Page"
                                        value="single"
                                      ></v-radio>
                                      <v-radio float-right
                                        label="Multiple Pages"
                                        value="multi"
                                      ></v-radio>
                                    </v-radio-group>
                    
                    <v-btn :href="waiver" :disabled="!saved"
                    color="green darken-3"
                  >
                    Get Waiver
                  </v-btn>
                  <v-btn @click="finish" :disabled="!saved">
                    <v-icon left>mdi-close</v-icon>Finish
                  </v-btn>

                  <v-spacer></v-spacer>
                  <v-btn :class="{ hidden : saved }" color="blue darken-1" text @click="close">Cancel</v-btn>
                  <v-btn color="blue darken-1" :disabled="!valid" type="Submit">Save</v-btn>
                </v-card-actions>
                    </v-col>

                </v-row>
                </v-card-text>
            
                
                </v-form>
            </v-card>
        </v-dialog>


    <v-data-table
        :headers="headers"
        :items="jumps"
        :items-per-page="10"
        class="elevation-1"
        :loading="loaded"
      >
        <template v-slot:item.actions="{ item }">

            <v-btn small class="ma-2 success" @click="checkIn(item)">
              <v-icon left>mdi-book-check</v-icon> Check-in
            </v-btn>
            <v-btn small class="ma-2" @click="cancelJump(item)">
              <v-icon left>mdi-cancel</v-icon> Cancel
            </v-btn>
        </template>
    </v-data-table>
</v-main>

</template>
<style>hr { margin: 1em 0 1em 0  }
.v-input--radio-group--column .v-input--radio-group__input {
    flex-direction: row;
    justify-content: space-around;

    label { margin:0; }
}

h3 { text-align: right; }

.hidden { display: none; }

 </style>
}

<script>
import { mapState } from 'vuex'

  export default {
        data() {
            return {
                dialog: false,

                headers: [
                    { text: '', value: 'data-table-expand' },
                    { text: 'Date', align: 'start', sortable: true, value: 'startTime', },
                    { text: 'Type', align: 'start', sortable: true, value: 'code', },
                    { text: 'Customer', align: 'start', sortable: true, value: 'fullName', },
                    { text: 'Notes', align: 'start', sortable: true, value: 'notes', },
                    { text: '', value: 'actions', sortable: false },
                ],

                //Form:
                valid : true,
                editedIndex: -1,
                saved: false,
                loaded : false,
                waiver : '/fillwaiver/',
                billItems : [],

                //Placeholder :
                editedItem: {
                    fullName: '',
                    dateOfBirth:'',
                    gender:'',
                    weight: 0,
                    height: 0,

                    address1:'',
                    city:'',
                    postcode:'',
                    phoneNumber:'',
                    state:'',
                    countryCode:'',
                    emailAddress:'',
                    
                    startTime: '',
                    

                    overweight: 0,
                    instructor_id: null,
                    agent_id: null,
                    discount: 0,
                    price: 0,
                    paymentMethod: '',
                    transport: '',
                    tips: 0,
                    addon_id : null,
                    merch_id : null,
                    notes : '',
                    code :''

                  },


                  fullName: '',
                    
                    dateOfBirth:'',
                    gender:'',
                    weight: 0,
                    height: 0,
                    address1:'',
                    city:'',
                    postcode:'',
                    phoneNumber:'',
                    state:'',
                    countryCode:'',
                    emailAddress:'',
                    
                     addon: null,
                    merch_item: {
                      id : 0,
                      name : '',
                      price: 0,
                      m_l : '',
                      colour : '',
                      size : '',

                    },
                    
                    discount: 0,
                    // price: 0,
                    paymentMethod: '',
                    transport: '',
                    tips: 0,

                    pdf: 'single',

                    emailRules: [
                        v => !!v || 'E-mail is required',
                        v => /.+@.+\..+/.test(v) || 'E-mail must be valid',
                      ],
                    weightRules: [
                        v => !!v || 'Weight is required',
                      ],
                    codeRules: [
                        v => !!v || 'Pleae select a code',
                      ],
                    startTimeRules : [

                    v => !!v || 'Pleae enter a date and time of jump',
                    ],
                    // addon_price : 0,
                    merch_price : 0,


            }
        },

        mounted () {
            this.$store.dispatch('fetchData')
            
        },
        
        computed : {

            ...mapState(['jumps']),
            ...mapState(['addons']),
            ...mapState(['merch']),

            // instructors() {  
            //   this.$store.state.instructors.unshift({id: null, name: "-- --", email: null})
            //   return this.$store.state.instructors;
            // },

            agents() {  
              this.$store.state.agents.unshift({id: null, name: "-- --", email: null})
              return this.$store.state.agents;
            },

            formTitle () {
            return this.editedIndex === -1 ? 'New Jump' : 'Check-in'
            },

            price() {


              if(this.editedIndex === -1) {

                  switch(this.editedItem.code) {

                      case  "NS" :

                     return this.editedItem.price = 299;

                      break;

                      case  "CExp" :

                     return this.editedItem.price = 439;

                      break;

                      case  "EExp" :

                     return this.editedItem.price = 479;

                      break;


                      case  "LS" :

                     return this.editedItem.price = 209;

                      break;

                      default :

                      return this.editedItem.price = 0;

                      break;


                  }

              } else {

                return this.editedItem.price

              }


              

              

            },

            overweight () {

                var w = parseFloat(this.editedItem.weight); 

                if (  w >= 210 && w <= 230 ) 

                  return 35;

                else if ( w > 230 ) 

                  return 60;

                 else 
                  return 0;
                
            },

            

            total () {

                var p = parseFloat(this.editedItem.price);

                return (( p + parseFloat(this.overweight) + parseFloat(this.editedItem.tips) + this.addon_price + this.merch_price ) - parseFloat(this.editedItem.discount))
            }

        },

        watch: {
          dialog (val) {
            val || this.close()
            },
          addon (val) {
           this.addon_price = val.price;
           this.editedItem.addon_id = val.id;
          },

          merch_item (val) {
            this.merch_price = val.price;
           this.editedItem.merch_id = val.id;
          },

          saved (val) {

            this.waiver = '/fillwaiver/' + this.pdf + '/' + this.editedItem.customer_id;

          },


          pdf (format) {
            this.waiver = '/fillwaiver/' + format + '/' + this.editedItem.customer_id;
          },

          valid (valid) {
            

            if (!valid) 
              {
                this.editedItem.discount = !("discount" in this.editedItem) ? 0 : this.editedItem.discount;
                this.editedItem.tips = !("tips" in this.editedItem) ? 0 : this.editedItem.tips;
              }
          }



        },

        methods: {

            cancelJump(item) { 


              const index = this.jumps.indexOf(item)


              confirm('Are you sure you want to cancel this jump?') && 
              axios.put('/api/jumps/cancel/' + item.id)
                        .then( response => {

                        this.jumps.splice(index, 1)
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

            },

            finish(item) {
              this.close();
            },

            checkIn(item) { 

                this.editedIndex = this.jumps.indexOf(item);
                this.editedItem = Object.assign({}, item)


                this.dialog = true
            },

            close () {
                this.dialog = false
                this.$nextTick(() => {

                  this.editedItem = Object.assign({}, this.defaultItem)

                  this.editedIndex = -1
                  this.saved = false;

                })
              },

            save() {

                if (this.editedIndex > -1) {

                    //Im not sure how to do this correctly
                    this.editedItem.overweight = this.overweight;
                    this.editedItem.price = this.price;

                    axios.put('/api/jumps/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            Object.assign(this.jumps[this.editedIndex], this.editedItem)
                        this.saved = true;
                        this.jumps.splice(this.editedIndex, 1)

                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {

                  this.editedItem.discount = !("discount" in this.editedItem) ? 0 : this.editedItem.discount;
                  this.editedItem.tips = !("tips" in this.editedItem) ? 0 : this.editedItem.tips;


                    axios.post('/api/jumps', this.editedItem)
                    .then( response => {

                            this.editedItem.customer_id = response.data.customer_id;


                        this.jumps.push(this.editedItem)
                        this.saved = true;
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
                  
                }

            },

            removeBillItem(){
                const index = this.billItems.indexOf(item.name)
                        if (index >= 0) this.billItems.splice(index, 1)
            }
            
        }
    }
</script>
