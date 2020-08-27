<template>
    
<v-main class="pa-2" fluid>
        <h1>Upcoming Jumps</h1>

        <v-dialog v-model="dialog">
            <v-card>
                <v-form @submit.prevent="save"
                v-model="valid">
                <v-card-text>
                  
                <v-row>
                    <v-col cols="12" md="6">
                    <label><strong>{{ formTitle }} Booking No.:</strong> {{ editedItem.bookingNumber }}</label>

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
                              <!-- <v-text-field number
                                v-model="editedItem.uspaNum"
                                label="USPA Number"
                                required
                              ></v-text-field> -->
                              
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
                              <!-- <v-text-field number
                                v-model="editedItem.previousJumps"
                                label="Number of previous Jumps"
                                required
                              ></v-text-field> -->
                            </v-col>
                            
                        </v-row>
                    </v-col>
            
                    <v-col cols="12" md="6">
     
                        <v-row>
                            <v-col>
                              <p> bookeo: {{ editedItem.productName }} </p>
                                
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
                                  :value="editedItem.agent_id"
                                  persistent-hint
                                  dense
                                  outlined
                                  hide-details
                                ></v-select>
                                <hr />

                                 <v-select
                                  v-model="editedItem.instructor_id"
                                  :items="instructors"
                                  ref="instructor"
                                  label="Assigned Instructor"
                                  item-text="name"
                                  item-value="id"
                                  :value="editedItem.instructor_id"
                                  persistent-hint
                                  dense
                                  outlined
                                  hide-details
                                  :rules="instructorRules"
                                ></v-select>
                                
                                <hr />
                                 <v-select
                                  v-model="addon"
                                  :items="addons"
                                  ref="addon_id"
                                  label="Addon"
                                  item-text="name"
                                  item-value="id"
                                  :value="editedItem.addon_id"
                                  persistent-hint
                                  return-object
                                  dense
                                  outlined
                                  hide-details
                                ></v-select>
                                <hr />

                                <v-select
                                  v-model="merch_item"
                                  :items="merch"
                                  ref="merch_id"
                                  label="Merch"

                                  :item-text="merch_item => merch_item.name + ' | '+ merch_item.m_l +' | '+ merch_item.colour + ' | '+ merch_item.size"
                                  :item-value="merch_item => merch_item.id"
                                  :value="editedItem.merch_id"
                                  persistent-hint
                                  return-object
                                  dense
                                  outlined
                                  hide-details
                                ></v-select>
                                <hr />

                            </v-col>

                            <v-col>
                               <v-select v-model="editedItem.code"
                                  :items="['NS','CExp','EExp','LS','Comp','PPNS','PPCExp','PPEExp','GVNS','GVCExp','GVEExp']"
                                  required
                                  label="Package Code"
                                  >
                                  </v-select>

                                <v-text-field ref="price" readonly type="number" v-model="editedItem.price"
                                                 label="Price"
                                    ></v-text-field>
                                
                                    <v-text-field type="number" readonly
                                    v-model="overweight"
                                    label="Overweight Surcharge"
                                    ></v-text-field>
                                
                                    <v-text-field class="discount" ref="discount" type="number" v-model="editedItem.discount"
                                                 label="Discount"
                                    ></v-text-field>

                                    <v-text-field ref="tips" type="number" v-model="editedItem.tips"
                                                 label="Tips"
                                    ></v-text-field>
                                    <v-text-field type="number" readonly
                                    v-model="addon_price"
                                    label="Addon Price"
                                    ></v-text-field>
                                    <v-text-field type="number" readonly
                                    v-model="merch_price"
                                    label="Merch Price"
                                    ></v-text-field>
                                    <strong>{{total}}</strong>
                            </v-col>

  
                        </v-row>

                        <v-text-field 
                                    v-model="editedItem.notes"
                                    label="Notes"
                                    ></v-text-field>
                  
                  <v-card-actions>
                    <v-btn v-bind:href="waiver" :disabled="!saved"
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
                    { text: '', value: 'actions', sortable: false },
                ],

                //Form:
                valid : true,
                editedIndex: -1,
                saved: false,
                loaded : false,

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
                    previousJumps: null,
                    

                    overweight: 0,
                    instructor_id: 0,
                    agent_id: 0,
                    discount: 0,
                    price: 0,
                    paymentMethod: '',
                    transport: '',
                    tips: 0,
                    addon_id : 0,
                    merch_id : 0,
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
                    previousJumps: null,
                    

                    instructor_id: 0,
                    agent_id: 0,
                    addon_id : 0,
                    merch_id : 0,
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
                    price: 0,
                    paymentMethod: '',
                    transport: '',
                    tips: 0,

                    emailRules: [
                        v => !!v || 'E-mail is required',
                        v => /.+@.+\..+/.test(v) || 'E-mail must be valid',
                      ],
                    weightRules: [
                        v => !!v || 'Weight is required',
                      ],
                    instructorRules: [
                        v => !!v || 'An Instructor must be selected',
                      ],
                    addon_price : 0,
                    merch_price : 0,

            }
        },

        mounted () {
            this.$store.dispatch('fetchData')
            
        },
        
        computed : {

            ...mapState(['jumps']),
            ...mapState(['instructors']),
            ...mapState(['agents']),
            ...mapState(['addons']),
            ...mapState(['merch']),

            formTitle () {
            return this.editedIndex === -1 ? 'New Jump' : 'Check-in'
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

                return (( p + parseFloat(this.overweight) + parseFloat(this.editedItem.tips) + this.addon_price ) - parseFloat(this.editedItem.discount))
            },
            waiver () {

                return '/fillwaiver/' + this.editedItem.customer_id;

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

              this.jumps.splice(this.editedIndex, 1)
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

                    axios.put('/api/jumps/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            Object.assign(this.jumps[this.editedIndex], this.editedItem)
                        this.saved = true;
                            //this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {


                    axios.post('/api/jumps', this.editedItem)
                    .then( response => {

                        this.jumps.push(this.editedItem)

                        //this.close();
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
                  
                }

            },
            
        }
    }
</script>
