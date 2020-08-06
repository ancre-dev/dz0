<template>
    
<v-main class="pa-2" fluid>
        <h1>Upcoming Jumps</h1>

        <v-dialog v-model="dialog">
            <v-card>
                <v-card-title>
                  <span class="headline">{{ formTitle }}</span>
                </v-card-title>
            
                <v-form @submit.prevent="save"
                v-model="valid">
                <v-card-text>
                  
                <v-row>
                    <v-col cols="12" md="6">
                    <label><strong>Booking No.:</strong> {{ editedItem.bookingNumber }}</label>
                        <v-text-field 
                        v-model="editedItem.fullName"
                        label="Name"
                        required
                        ></v-text-field>

                        <v-row>
                            <v-col cols="12" md="6">
                                <v-text-field type="number"
                                v-model="editedItem.weight"
                                label="Weight"
                                ></v-text-field>
                            </v-col>
                            <v-row>
                                <v-col>
                                    <v-text-field type="number"
                                    v-model="editedItem.height"
                                    label="Weight"
                                    ></v-text-field>
                                </v-col>
                            </v-row>
                        </v-row>

                    </v-col>
            
                    <v-col cols="12" md="6">
                        <label><strong>Type: </strong> {{ editedItem.productName }}</label>
     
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
                          required
                        ></v-select>
                        
                        <hr />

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

                        <v-text-field type="number"
                        v-model="overweight"
                        label="Overweight Surcharge"
                        ></v-text-field>
                  
                    </v-col>
                </v-row>
                </v-card-text>
            
                <v-card-actions>
                    <v-btn disabled
                color="green darken-3"
              >
                Get Waiver
              </v-btn> 
                  <v-spacer></v-spacer>
                  <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
                  <v-btn color="blue darken-1" text type="Submit">Save</v-btn>
                </v-card-actions>
                </v-form>
            </v-card>
        </v-dialog>


    <v-data-table
        :headers="headers"
        :items="jumps"
        :items-per-page="10"
        class="elevation-1"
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

<script>
import { mapState } from 'vuex'

  export default {
        data() {
            return {
                dialog: false,

                headers: [
                    { text: '', value: 'data-table-expand' },
                    { text: 'Date', align: 'start', sortable: true, value: 'startTime', },
                    { text: 'Type', align: 'start', sortable: true, value: 'productName', },
                    { text: 'Customer', align: 'start', sortable: true, value: 'fullName', },
                    { text: '', value: 'actions', sortable: false },
                ],

                //Form:
                valid : true,
                editedIndex: -1,

                //Placeholder :
                editedItem: {
                    fullName: '',
                    weight: 0,
                    height: 0,

                    instructor_id: 0,
                    agent_id: 0,
                    overweight: 0,

                  },

                //Customer
                fullName : '',
                weight: 0,
                height: 0,


                //Jump
                instructor_id : null,
                agent_id: 0,
                
            }
        },

        mounted () {
            this.$store.dispatch('fetchData')
        },
        
        computed : {

            ...mapState(['jumps']),
            ...mapState(['instructors']),
            ...mapState(['agents']),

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
        },

        watch: {
          dialog (val) {
            val || this.close()
            }
        },

        methods: {

            cancelJump(item) { console.log(item); },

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
                })
              },

            save() {

                if (this.editedIndex > -1) {


                    this.editedItem.overweight = this.overweight;//Im not sure how to do this correctly
                    
                    axios.put('/api/jumps/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            Object.assign(this.jumps[this.editedIndex], this.editedItem)
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {


                    axios.post('/api/jumps', this.editedItem)
                    .then( response => {

                        this.jumps.push(this.editedItem)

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
<style>hr { margin: 1em 0 1em 0  } </style>
