<template>
    <v-main class="pa-2" fluid>
        <v-row>
            <v-btn @click="dialog = true" color="primary" dark>Add Rig Component</v-btn>
                <v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="600px">
                    <v-card color="lighten-1">
                        <v-toolbar>
                                <v-toolbar-title>
                                    <span class="headline">{{formTitle}}</span>
                                </v-toolbar-title>
                                <v-spacer></v-spacer>
                            </v-toolbar>
                        <v-card-text>
                            <v-container>
                                <v-row>
                                    <v-form ref="form" v-model="valid" class="row">
                                        <v-col cols="12" md="12">
                                        
                                           <!--  <v-select v-model="editedItem.type"
                                            :items="['Main Parachute', 'Reserve Parachute', 'AAD', 'Main Lineset', 'D Bag', 'Drogue', 'Kill line', 'Drogue Bridle upper', 'Drogue Bridle lower', 'Closing loop', 'Risers', 'Toggles', 'reserve handle', 'cutaway handle', 'Freebag', 'Reserve Pilot Chute', 'Slider', 'Disk', 'Disk Cover', 'Recoil ripcord', 'Skyhook']"
                                            item-text="type"
                                              :value="editedItem.type"
                                            label="Type"
                                            >
                                            </v-select> -->
                                            <v-select v-model="editedItem.component_type_id"
                                            :items="componentTypes"
                                              item-text="name"
                                            item-value="id"
                                            label="Type"
                                            >
                                            </v-select>
                                        
                                        <fieldset class="inline-form input-3">
                                                <v-text-field label="Name/Alias" v-model="editedItem.name" required></v-text-field>

                                                <v-text-field :class="{ hidden : editedIndex > -1 }" label="Qty" v-model.number="editedItem.qty" type="number"
                                            ></v-text-field>

                                            <v-text-field label="jumps Number Check" v-model="editedItem.jumpNumCheck" required type="number"
                                            ></v-text-field>
                                            </fieldset>

                                            <fieldset class="inline-form">
                                                <v-text-field label="SN" v-model="editedItem.SN"></v-text-field>

                                                 <v-text-field v-if="!editedItem.bookingNumber" class="date-time-field" type="date"
                                     v-model="editedItem.madeDate"
                                     label="Date of Manufacture" 
                                   ></v-text-field>
                                            </fieldset>



                                <fieldset class="inline-form">
                                    <v-text-field label="Qty Date Check" v-model="editedItem.interval" required type="number"
                                                ></v-text-field>
                                    
                                    <v-select v-model="editedItem.intervalType"
                                                :items="['days','months','years']"
                                                item-text="Interval"
                                                item-value="interval"
                                                  :value="editedItem.intervalType"
                                                label="Interval"
                                                >
                                                </v-select>
                                </fieldset>

                                        <v-text-field label="Description" v-model="editedItem.description"></v-text-field>                                            
                                </v-col>
                                        

                                    </v-form>
                                </v-row>
                            </v-container>
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
                            <v-btn color="blue darken-1" type="submit" @click="save" :disabled="!valid">Save</v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
            
        </v-row>

        <v-data-table
            :headers="headers"
            :items="components"
            :items-per-page="10"
            class="elevation-1">
                <template v-slot:item.actions="{ item }">

                <v-btn icon small @click="edit(item)">
                  <v-icon center>mdi-pencil</v-icon> 
                </v-btn>
                </template>

                <template v-slot:item.type="{ item }">
                {{item.component_type.name}}</template>

                <template v-slot:item.intervalType="{ item }">
                {{item.interval}} {{item.intervalType}}</template>
            </v-data-table>
    </v-main>
</template>

<script>
    import { mapState } from 'vuex'

    export default {
        data() {
            return {
                headers: [
                    { text: 'Type', align: 'start', sortable: true, value: 'type', }, 
                    { text: 'Name/Alias', align: 'start', sortable: true, value: 'name', },
                    { text: 'SN', align: 'start', sortable: true, value: 'SN', }, 
                    { text: 'Jumps Check', align: 'start', sortable: true, value: 'jumpNumCheck', }, 
                    { text: 'Time Check', align: 'start', sortable: true, value: 'intervalType', },
                    { text: 'Description', align: 'start', sortable: true, value: 'description', },
                    { text: '', align: 'start', sortable: true, value: 'actions', },
                ],

                dialog: true,
                editedIndex: -1,
                valid: true,
                lazy: true,
                isEditing: null,

                editedItem: {
                    name: "",
                    qty: 1,
                    
                    component_type_id : null,

                    SN : "", 
                    madeDate : null, 
                    jumpNumCheck : 0,
                    interval : "",
                    intervalType : "", 
                    description : "",
                    client_id : this.$store.state.uuid
                },

                req: [ v => !!(v && v.length) || 'Item is required'],
            }
        },

        mounted () {
            this.$store.dispatch('fetchComponents')
             this.$store.dispatch('fetchComponentTypes')
        
           
        },


        computed: {
            ...mapState(['components']),
            ...mapState(['componentTypes']),

            formTitle () {
                return this.editedIndex === -1 ? 'New Rig Component' : 'Edit Component'
            },
        },

        watch: {
            dialog (val) {
              //  val || this.close()
            },
        },
        
        methods: {

            updateStatus(item) {

                this.editedIndex = this.rigs.indexOf(item)
                this.editedItem = Object.assign({}, item)


                axios.put('/api/components/updateStatus' + this.editedItem.id, this.editedItem)
                        .then( response => {
                            
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

            },

            getSwitchLabel(val) {

                return val ? 'Online' : 'Offline'
            },

            edit(item) { 

                this.editedIndex = this.components.indexOf(item);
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

                this.editedItem.client_id = this.$store.state.uuid
                this.editedItem.description = this.editedItem.description ? this.editedItem.description : " -- "
                if (this.editedIndex > -1) { 


                    axios.put('/api/components/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                                Object.assign(this.components[this.editedIndex], this.editedItem)
                            
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {

                    this.editedItem.name = this.editedItem.name ? this.editedItem.name : " "


                    axios.post('/api/components', this.editedItem)
                    .then( response => {

                        

                        if (this.editedItem.qty == 1)
                            {

                            this.components.push(this.editedItem)

                            } else { 
                                this.$store.dispatch('fetchComponents') 
                            }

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