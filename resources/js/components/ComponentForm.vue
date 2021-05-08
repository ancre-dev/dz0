<template>
    <div>

            <v-toolbar color="white"
          flat class="fixed-bar">
          <fieldset class="inline-form input-38">
              <v-text-field
                           v-model="filter"
                           append-icon="mdi-filter"
                           label="Type to filter"
                           
                         ></v-text-field>
              <v-select
                                v-model="selectedRig"
                                :items="rigsDropBox"
                                :menu-props="{ maxHeight: '400' }"
                                label="Select Rig"
                                item-text="rig"
                                item-value="id"
                              ></v-select>
                    <v-btn @click="dialog = true" color="primary" dark>Add Component</v-btn>
          </fieldset>
            </v-toolbar>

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
                                      
                                            <v-select v-model="editedItem.component_type_id"
                                            :items="componentTypes"
                                              item-text="name"
                                            item-value="id"
                                            label="Type"
                                            >
                                            </v-select>
                                        
                                        <fieldset class="inline-form">
                                                <v-text-field label="Number" v-model="editedItem.name"></v-text-field>

                                                <v-text-field label="SN" v-model="editedItem.SN"></v-text-field>

                                            </fieldset>

                                        <fieldset class="inline-form">

                                                
                                            <v-text-field class="date-time-field" type="date" :rules="req"
                                                 v-model="editedItem.madeDate"
                                                 label="Date of Manufacture" 
                                               ></v-text-field>

                                            <v-text-field label="jumps Number Check" v-model="editedItem.jumpNumCheck" required type="number"
                                            ></v-text-field>

                                        </fieldset>

                                         <fieldset class="inline-form" v-if="editedIndex == -1">
                                                

                                            <v-text-field label="Qty" v-model.number="editedItem.qty" type="number"
                                            ></v-text-field>

                                               <v-text-field class="date-time-field" type="date"
                                                 v-model="editedItem.lastInspectionDate"
                                                 label="Last Check" 
                                               ></v-text-field>

                                            </fieldset>



                                <fieldset class="inline-form">
                                    <v-text-field label="Number of" v-model="editedItem.interval" required type="number" :rules="req"
                                                ></v-text-field>
                                    
                                    <v-select v-model="editedItem.intervalType" :rules="req"
                                                :items="['days','months','years']"
                                                item-text="Interval"
                                                item-value="intervalType"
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
            

        <v-data-table
            :search="filter"
            :headers="headers"
            :items="componentsByRig"
            :items-per-page="25"
            class="elevation-1">
                <!-- <template v-slot:item.actions="{ item }">

                    <v-btn icon small class="blue--text" @click="reset(item)">
                      <v-icon center>mdi-update</v-icon>
                    </v-btn>

                    <v-btn icon small @click="edit(item)">
                      <v-icon center>mdi-pencil</v-icon> 
                    </v-btn>

                    <v-btn :disabled="item.status == 1" icon small color="red" @click="deleteComponent(item.id)">
                      <v-icon center>mdi-delete-forever</v-icon> 
                    </v-btn>
                </template> -->

                <template v-slot:item.type="{ item }">
                    {{item.component_type.name}} - {{item.name}} <br /> <small>SN:</small> {{ item.SN }} 
                </template>

                <!-- <template v-slot:item.intervalType="{ item }">                
                    
                    <br />
                    <small>{{item.interval}} {{item.intervalType}}</small> <br />

                </template> -->

                <template v-slot:item.lastInspectionDate="{ item }">
                    <span v-if="item.lastInspectionDate">{{new Date(item.lastInspectionDate).toLocaleString("en-AU",  { timeZone : "UTC", year: 'numeric', month: 'short', day: 'numeric' })}}</span>
                    <!-- <small>{{new Date(item.madeDate).toLocaleString("en-AU",  { timeZone : "UTC", year: 'numeric', month: 'short', day: 'numeric' })}}</small> -->
                </template>

                <template v-slot:item.nextInspectionDate="{ item }">
                    {{new Date(item.nextInspectionDate).toLocaleString("en-AU",  { timeZone : "UTC", year: 'numeric', month: 'short', day: 'numeric' })}}
                    <!-- <small>{{new Date(item.madeDate).toLocaleString("en-AU",  { timeZone : "UTC", year: 'numeric', month: 'short', day: 'numeric' })}}</small> -->
                </template>

                <template v-slot:item.status="{ item }">
                        <v-switch :success="item.status == 1 ? true : false" @change="updateStatus(item)"
                              v-model="item.status"
                              inset
                              :label="getSwitchLabel(item.status)"
                        ></v-switch>

                    <v-btn icon small class="blue--text" @click="reset(item)">
                      <v-icon center>mdi-update</v-icon>
                    </v-btn>

                    <v-btn icon small @click="edit(item)">
                      <v-icon center>mdi-pencil</v-icon> 
                    </v-btn>

                    <v-btn :disabled="item.status == 1" icon small color="red" @click="deleteComponent(item.id)">
                      <v-icon center>mdi-delete-forever</v-icon> 
                    </v-btn>
                </template>
        </v-data-table>
    </div>
</template>

<script>
    import { mapState } from 'vuex'

    export default {
        data() {
            return {
                headers: [
                //{ text: 'ID', align: 'start', sortable: true, value: 'id', }, 
                    // { text: ' ', align: 'start', sortable: true, value: 'type', }, 
                    { text: 'Type', align: 'start', sortable: true, value: 'component_type.name', }, 
                    { text: 'Number', align: 'start', sortable: true, value: 'name', },
                    { text: 'SN', align: 'start', sortable: true, value: 'SN', },
                     // { text: 'Jumps Check', align: 'start', sortable: true, value: 'jumpNumCheck', }, 
                     
                     { text: 'Last Check', align: 'start', sortable: true, value: 'lastInspectionDate', },
                     { text: 'Check Notes', align: 'start', sortable: true, value: 'lastCheckNotes', },
                    // { text: 'Date of Manufacture', align: 'start', sortable: true, value: 'madeDate', },
                     { text: 'Next Inspection', align: 'start', sortable: true, value: 'nextInspectionDate', },
                    { text: 'Description', align: 'start', sortable: true, value: 'description', },
                    { text: '', align: 'start', sortable: true, value: 'status', },
                    //{ text: '', align: 'start', sortable: true, value: 'actions', },
                ],
                filter: "",
                dialog: false,
                editedIndex: -1,
                valid: true,
                lazy: true,
                isEditing: null,
                selectedRig : null,

                editedItem: {
                    name: "",
                    qty: 1,
                    
                    component_type_id : null,

                    SN : "", 
                    madeDate : null, 
                    jumpNumCheck : 0,
                    interval : 0,
                    intervalType : "", 
                    description : " -- ",
                    lastCheckNotes : "",
                    lastInspectionDate : null,
                    client_id : this.$store.state.uuid
                },



                req: [ v => !!(v && v.length) || 'Item is required'],

                // statusOptions : [
                //     { -2 : "Retired" },
                //     { -1 : "Sold" },
                //     { 0 : "Offline" },
                //     { 1 : "Online" }
                // ]
            }
        },

        mounted () {
            this.$store.dispatch('fetchComponents')
           
        },


        computed: {
            ...mapState(['components']),
            ...mapState(['componentTypes']),
            ...mapState(['rigs']),

            rigsDropBox() {
                
                const allItems = [{id: null, 
                                  rig: "Available Components (no Rig)", 
                                  
                                }]

                 return allItems.concat(this.rigs)
            },

            componentsByRig() {

                if( !this.selectedRig ) {

                return this.components.filter(function(c) {
                    return c.rigs.length == 0
                  })

                } else {

                    const selectedRig = this.selectedRig
                
                    return this.components.filter(function(c) {

                        const ID = c.rigs.length > 0 ? c.rigs[0].id : 0

                        return ID == selectedRig
                      })
                }

            },

            formTitle () {
                return this.editedIndex === -1 ? 'New Component' : 'Edit Component'
            },
        },

        watch: {
            dialog (val) {
                val || this.close()
            },



        },
        
        methods: {

            showSnack(item) {
                  this.$emit('showSnack', item)

                },

            updateStatus(item) {

                this.editedIndex = this.components.indexOf(item)
                this.editedItem = Object.assign({}, item)


                const rid_id = item.rigs.length > 0 ? item.rigs[0].id : 0,

                offline = this.components.filter(function(c) {


                        const rig_ID = c.rigs.length > 0 ? c.rigs[0].id : 0

                        return rig_ID == rid_id && c.status == 0
                      })


                this.editedItem.updateRig = true

                if ( offline.length > 0 && item.status ) {

                     //this.$emit('showSnack')

                     this.editedItem.updateRig = false

                } 

                axios.put('/api/components/updateStatus/' + this.editedItem.id, this.editedItem)
                        .then( response => {
                            

                            const selectedRig = this.selectedRig,
                            newStatus = this.editedItem.status

                            if (this.editedItem.updateRig )

                               {
                                this.rigs.forEach( function(r) {
                               
                                    r.status = r.id == selectedRig ? newStatus : r.status
                               
                                })
                               }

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

                this.editedIndex = this.components.indexOf(item)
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

                        // if (this.editedItem.qty == 1)
                        //     {
                        //     this.components.push(this.editedItem)
                        //    console.log("AQUI")  
                        //    return
                        //     } else { 
                                this.$store.dispatch('fetchComponents') 
                           // }

                        this.close();
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
                  
                }

              },

              deleteComponent(id) {
                confirm('Are you sure you want to delete this Component? This action can not be undone') && 

                axios.delete('/api/components/' + id)
                        .then( response => {

                            const index = this.components.map(function (f) { return f.id }).indexOf(id)

                            this.$store.state.components.splice(index, 1)
                        })
                        .catch( err => {
                            console.log( err )
                        })
              },

              reset(item) {


                var checkNotes = prompt('Inspection Notes', '--') 

                  if ( checkNotes ) {
                        
                        this.editedIndex = this.components.indexOf(item)
                        this.editedItem = Object.assign({}, item)

                        this.editedItem.lastCheckNotes = checkNotes


                        axios.put('/api/components/reset/' + this.editedItem.id, this.editedItem)
                                                .then( response => {
                        

                        this.editedItem.nextInspectionDate = response.data.nextInspectionDate
                        this.editedItem.lastInspectionDate = response.data.lastInspectionDate


                            Object.assign(this.components[this.editedIndex], this.editedItem)


                            if (this.editedItem.rigs.length > 0 )
                                { this.$store.dispatch('fetchRigs') }

                                            this.close();
                                                    
                                                })
                                                .catch( err => {
                                                    console.log( err )
                                                })



                  } else {
                    console.log("Canceled by user");
                  }




              }
          }
    }
</script>