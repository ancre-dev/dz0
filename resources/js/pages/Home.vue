<template>
    
<v-main class="pa-2">


<v-row>
  <v-col>
    <v-toolbar
     
          flat
        >

          <v-toolbar-title tag="h1">Today</v-toolbar-title>
    
          <v-spacer></v-spacer>
    
          <v-btn color="primary" dark @click.stop="dialog = true"><v-icon>mdi-plus</v-icon> Add Jump</v-btn>
          <Search @edit-checkedIn="checkIn"/>
        </v-toolbar>
  </v-col>
</v-row>

<v-row>
      <v-col
        cols="12"
        sm="6"
        md="6"
      >
        <v-card
          class="pa-2"
          
          tile
        >
          <!-- .col-12 .col-sm-6 .col-md-8 -->
    

        <v-dialog v-model="dialog">

            <v-card>
                <v-form @submit.prevent="save"
                v-model="valid">
                <v-card-text>
                  
                <v-row>

                    <v-col cols="12" md="6">


                    <v-row>
                       <v-col cols="12" md="6">
                         <label><strong>{{ formTitle }} </strong> {{ editedItem.startTime }}</label>
                         
                         </v-col>
                        <v-col cols="12" md="6">
                         <p v-if="editedItem.bookingNumber">
                                    
                                    {{ editedItem.productName }}<br />
                                    <strong>Booking No.:</strong> {{ editedItem.bookingNumber }} </p>
                         
                                    <v-text-field v-else class="date-time-field" type="datetime-local"
                                     v-model="editedItem.startTime"
                                     label="Date and Time"
                                     :rules="startTimeRules"
                                   ></v-text-field>
                       </v-col>
                     </v-row> 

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
                                    :max="min_dob"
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
                                :rules="countryCodeRules"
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





                                
                                <label for="paymentMethod">Payment Method</label>
                                <v-radio-group class="method" v-model="editedItem.paymentMethod" flex>
                                      <v-radio 
                                        label="CC"
                                        value="CC"
                                      ></v-radio>
                                      <v-radio 
                                        label="Cash"
                                        value="Cash"
                                      ></v-radio>
                                      <v-radio
                                        label="Prepaid"
                                        value="prepaid"
                                      ></v-radio>
                                   
                                    </v-radio-group>

                                
                                
                                  <v-select v-model="editedItem.transport"
                                  :items="['Bus','Airplane','Self Drive']"
                                  required
                                  dense
                                  label="Transport"
                                  >
                                  </v-select>

                                  <v-text-field
                                v-model="editedItem.creationAgent"
                                label="Anget"
                                required
                              ></v-text-field>

                                  <!-- <v-select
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
                                <hr /> -->

                <v-autocomplete
              v-model="editedItem.billItems"
              :items="merch"
              label="Search Merch or Addons"
              item-text="name"
              item-value="id"
              :class="{ hidden : formTitle != 'Check-in' }"
              multiple
              hide-selected
              hide-no-data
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
                                  :items="products"
                                    :rules="codeRules"
                                    item-text="code"
                                            item-value="code"
                                    :value="editedItem.code"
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

                                    <!-- <v-text-field ref="tips" type="number" v-model="editedItem.tips"
                                                 label="Tips"
                                    ></v-text-field> -->
                                    <v-text-field type="number" readonly
                                    v-model="merch_total"
                                    label="Merch & Addons"
                                    :class="{ hidden : formTitle != 'Check-in' }"
                                    ></v-text-field>
                                    <strong>{{total}}</strong>
                            </v-col>

  
                        </v-row>

                        <v-text-field 
                            v-model="editedItem.notes"
                            label="Notes"
                        ></v-text-field>

                  <v-card-actions>

                    <v-row>
                      <v-col cols="12" md="12" lg="6">

                        <v-radio-group v-model="pdf">
                                      <v-radio 
                                            label="Multiple Pages"
                                            value="multi"
                                          ></v-radio>
                                          <v-radio float-right
                                            label="1 Page"
                                            value="single"
                                          ></v-radio>
                                          
                        </v-radio-group>

                        <v-btn :href="waiver"
                        color="green darken-3"
                                          >
                        Get Waiver
                                          </v-btn>
                                          <v-btn @click="finish" :disabled="!saved">
                        <v-icon left>mdi-account-check</v-icon>Paid
                                          </v-btn>
                        </v-col>
                        <v-col cols="12" md="12" lg="6" class="formactions">
                          
                                          <v-btn :class="{ hidden : saved }" color="blue darken-1" text @click="close">Cancel</v-btn>
                                          <v-btn :class="{ hidden : saved }" color="blue darken-1" :disabled="!valid" type="Submit">Save</v-btn>
                      </v-col>
                    </v-row>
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
        :items-per-page="20"
        
        :loading="loaded"
      >
     <!--   <template v-slot:item.startTtime="{ item }">

           <span>WHY{{new Date(item.starttime).getTime()}}</span>
         </template> -->
        <template v-slot:item.actions="{ item }">

            <v-btn icon color="green" class="mx-2" @click="checkIn(item)">
              <v-icon left>mdi-book-check</v-icon>
            </v-btn>
            <v-btn icon small class="ma-2" @click="cancelJump(item)">
              <v-icon left>mdi-cancel</v-icon>
            </v-btn>
        </template>
<!-- <template v-slot:item.startTime="{ item }">
               <span>{{new Date(item.startTime).toLocaleString("en-AU",{timeZone : "UTC-7", hour12 : true })}}</span>
               {{item.startTime}}
             </template> -->
       
    </v-data-table>


        </v-card>
      </v-col>

      <v-col
        cols="12"
        sm="6"
        md="6"
      >
        <WithAddons @edit-checkedIn="checkIn" />
      </v-col>
    </v-row>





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
a:hover, a:focus { text-decoration: none; }

input[type=datetime-local], .date-time-field { width: 80% }



.method.v-input--radio-group--column .v-input--radio-group__input {
 flex-direction: column;
}

@media only screen 
and (min-device-width : 768px) 
and (max-device-width : 1024px)  { 

form .v-input--radio-group--column .v-input--radio-group__input {
 flex-direction: column;
}

form .v-card__actions .v-input--radio-group--column .v-input--radio-group__input { flex-direction: row; }

}


.formactions {    display: flex;
    align-items: flex-end;
    justify-content: flex-end; }

</style>


<script>
import { mapState } from 'vuex'
import Search from '../components/Search.vue'
import WithAddons from '../components/WithAddons.vue'

  export default {
    components: { 
         Search,
         WithAddons
     },
        data() {
            return {
                dialog: false,

                headers: [
                   // { text: '', value: 'data-table-expand' },
                    { text: 'Date', align: 'start', sortable: false, value: 'startTime', dataType: "Date"},
                    { text: 'Pckg', align: 'start', sortable: true, value: 'code', },
                    { text: 'Jumper', align: 'start', sortable: true, value: 'fullName', },
                   // { text: 'Notes', align: 'start', sortable: true, value: 'notes', },
                    { text: '', value: 'actions', sortable: false },
                ],

                //Form:
                valid : true,
                editedIndex: -1,
                saved: false,
                loaded : false,
                waiver : '/fillwaiver/',
                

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
                    creationAgent : '',
                    
                    startTime: '',
                    billItems : [],
                    

                    overweight: 0,
                    instructor_id: null,
                    agent_id: null,
                    discount: 0,
                    price: 0,
                    paymentMethod: '',
                    transport: '',
                    tips: 0,
                    notes : '',
                    code :''

                  },
                    
                     addon: null,
                    
                    selectedMerch :[],
                    
                    discount: 0,

                    paymentMethod: '',
                    transport: '',
                    tips: 0,
                    

                    pdf: 'multi',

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

                    countryCodeRules : [
                    v => !!v || 'Pleae select a Country Code',
                    ]
                    


            }
        },

        mounted () {

            this.$store.dispatch('fetchData')
            this.$store.dispatch('fetchAllMerch')
            
        },
        
        computed : {

            ...mapState(['jumps']),
            ...mapState(['addons']),
            ...mapState(['merch']),
            ...mapState(['products']),
            ...mapState(['customers']),
            

            min_dob () {
              var d = new Date();

              d.setFullYear(d.getFullYear() - 18)
              d.toLocaleString({timeZone: 'America/Phoenix'})

              var month = '' + (d.getMonth() + 1),
              day = '' + d.getDate(),
              year = d.getFullYear();

              if (month.length < 2) 
                  month = '0' + month;
              if (day.length < 2) 
                  day = '0' + day;

              return [year, month, day].join('-');
            },


            agents() {  
              this.$store.state.agents.unshift({id: null, name: "-- --", email: null})
              return this.$store.state.agents;
            },

            formTitle () {

              //console.log(this.editedItem)

              if(this.editedItem.id) {

                if( this.editedItem.status === 1 ) 
                  { return 'Check-in'; } 
                else { return 'Edit'; }

              } else { return 'New Jump'; }

            },

            price() {
                

                const selProdObject = this.editedItem.code ? this.products.find(x => x.code === this.editedItem.code) : null;


                return this.editedItem.price = this.editedItem.code ? selProdObject.price : 0;
                  


            },

            overweight () {

                var w = parseFloat(this.editedItem.weight); 

                if (  w >= 210 && w <= 230 ) 

                  return this.$store.state.owc.wc1;

                else if ( w > 230 ) 

                  //const ow = ;
                  

                  return ((w - 230) * this.$store.state.owc.wc2) + this.$store.state.owc.wc1

                 else 
                  return 0;
                
            },

            merch_total (){

              this.selectedMerch = []

              if (this.editedItem.billItems && this.editedItem.billItems.length > 0) {


                for (var i = this.editedItem.billItems.length - 1; i >= 0; i--) {


                  const selMerchObject = this.merch.find(x => x.id === this.editedItem.billItems[i])

                  if (typeof selMerchObject !== 'undefined')
                    this.selectedMerch.push( selMerchObject )

                } 

                return this.selectedMerch.length > 0 ? this.sum(this.selectedMerch,'price') : 0 

              } else {

                  return 0;
                
            }

            },

            total () {

                var p = parseFloat(this.editedItem.price);

                return (( p + parseFloat(this.overweight) + (parseFloat(this.editedItem.tips) || 0)  +  this.merch_total ) - (parseFloat(this.editedItem.discount)) || 0) || 0
            },


        },

        watch: {

          dialog (val) {
            val || this.close()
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


                this.editedIndex = this.jumps.indexOf(item)
                this.editedItem = Object.assign({}, item)

                this.waiver = '/fillwaiver/' + this.pdf + '/' + this.editedItem.customer_id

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

                  if( this.formTitle !=='New Jump' ) {


                    //Im not sure how to do this correctly
                    this.editedItem.overweight = this.overweight;
                    this.editedItem.price = this.price;

                    axios.put('/api/jumps/' + this.editedItem.id, this.editedItem)
                        .then( response => {
                  
                       
                        this.editedItem.status = 2 //checkin

                        this.saved = true;

                        this.formTitle ==='Check-in'
                        this.jumps.splice(this.editedIndex, 1)

                        this.editedItem.billItems = this.editedItem.billItems !== undefined ? this.editedItem.billItems : [];

                          if ( this.editedItem.billItems.length > 0 ) {

                            this.$store.dispatch('fetchCustomersWithAddons')


                            } else {

                              this.$store.state.customers.push(this.editedItem)

                            }

                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {

                  this.editedItem.discount = !("discount" in this.editedItem) ? 0 : this.editedItem.discount;
                  this.editedItem.tips = !("tips" in this.editedItem) ? 0 : this.editedItem.tips;

                  this.editedItem.client_id = this.$store.state.uuid




                     axios.post('/api/jumps', this.editedItem)
                     .then( response => {


                        
                        console.log(this.editedItem)
                        this.jumps.push(this.editedItem)
                        this.saved = true;
                        
                     })
                     .catch( err => {
                         console.log( err )
                     })
                  
                }

                //this.$store.dispatch('fetchResults')

            },

            removeBillItem(item){
                const index = this.editedItem.billItems.indexOf(item.id)

                        if (index >= 0) this.editedItem.billItems.splice(index, 1)
            }
            
        }
    }
</script>
