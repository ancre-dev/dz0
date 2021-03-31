<template>
    <v-main class="pa-2" fluid>

        <v-row>
        <v-col
            cols="12"
            md="4"
            lg="4"
        >
        <v-btn @click="dialog = true" color="primary" dark>Add Rig</v-btn>
            <v-data-table
                :headers="headers"
                :items="rigs"
                :items-per-page="10"
                class="elevation-1">
                    <template v-slot:item.actions="{ item }">
            
                    <v-btn icon small @click="edit(item)">
                      <v-icon center>mdi-pencil</v-icon> 
                    </v-btn>
                    </template>
            
                    <!-- <template v-slot:item.intervalType="{ item }">
                    {{item.interval}} {{item.intervalType}}</template> -->
                </v-data-table>
                </v-col>
            <v-col
        cols="12"
        md="8"
        lg="8"
      >

      <ComponentForm />

            </v-col>
                <v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="98%">
                    <v-card color="lighten-1">
                        <v-toolbar>
                                <v-toolbar-title>
                                    <span class="headline">{{formTitle}}</span>
                                </v-toolbar-title>
                                <v-spacer></v-spacer>
                            </v-toolbar>
                        <v-card-text>
                            

                            <v-form ref="form" v-model="valid" class="row">
                                    
                                <v-col cols="3" md="3" v-for="field in fields" :key="field.id">

                                    <v-select v-if="field != 'name' && field != 'client_id'"  v-model="editedItem.field"
                                            :items="getComponentsByType(field)"
                                            :item-text="field"
                                            
                                            :label="field"
                                            >
                                            </v-select>
                                    <v-text-field v-else-if="field == 'name'" label="Name/Alias" v-model="editedItem.name" required></v-text-field>

                                </v-col>

                            </v-form>

                            
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
                            <v-btn color="blue darken-1" type="submit" @click="save" :disabled="!valid">Save</v-btn>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                
        </v-row>

    </v-main>
</template>

<script>
    import { mapState } from 'vuex'
    import ComponentForm from '../components/ComponentForm.vue'


    

    export default {
        components: { ComponentForm },
        data() {
            return {
                headers: [
                    // { text: 'Type', align: 'start', sortable: true, value: 'type', }, 
                    { text: 'Name/Alias', align: 'start', sortable: true, value: 'name', },
                    { text: 'Upcoming Inspection', align: 'start', sortable: true, value: 'upcoming_inspection', }, 
                    // { text: 'Description', align: 'start', sortable: true, value: 'description', },
                    { text: '', align: 'start', sortable: true, value: 'actions', },
                ],

                dialog: false,
                editedIndex: -1,
                valid: true,
                lazy: true,
                isEditing: null,

                editedItem : {
                    name : "",
                    mainParachute_id : null,
                    reserveParachute_id : null,
                    AAD_id : null,
                    mainLineset_id : null,
                    Dbag_id : null,
                    Drogue_id : null,
                    killLane_id : null,
                    killLane_id : null,
                    drogueBridleUpper_id : null,
                    drogueBridleLower_id : null,
                    closingLoop_id : null,
                    risers_id : null,
                    toggles_id : null,
                    reserveHandle_id : null,
                    cutawayHandle_id : null,
                    freebag_id : null,
                    reservePilotChute_id : null,
                    slider_id : null,
                    disk_id : null,
                    diskCover_id : null,
                    recoilRipcord_id : null,
                    skyhook_id : null,
                    sliderBumpers_id : null,
                    client_id : this.$store.state.uuid
                },

                defaultItem : {
                    name : "",
                    mainParachute_id : null,
                    reserveParachute_id : null,
                    AAD_id : null,
                    mainLineset_id : null,
                    Dbag_id : null,
                    Drogue_id : null,
                    killLane_id : null,
                    killLane_id : null,
                    drogueBridleUpper_id : null,
                    drogueBridleLower_id : null,
                    closingLoop_id : null,
                    risers_id : null,
                    toggles_id : null,
                    reserveHandle_id : null,
                    cutawayHandle_id : null,
                    freebag_id : null,
                    reservePilotChute_id : null,
                    slider_id : null,
                    disk_id : null,
                    diskCover_id : null,
                    recoilRipcord_id : null,
                    skyhook_id : null,
                    sliderBumpers_id : null,
                    client_id : this.$store.state.uuid
                },

                req: [ v => !!(v && v.length) || 'Item is required'],
            }
        },

        mounted () {
            this.$store.dispatch('fetchRigs')
            // this.$store.dispatch('fetchComponents')
            this.$store.dispatch('fetchComponentTypes')


        },


        computed: {
            ...mapState(['rigs']),
           // ...mapState(['components']),
            ...mapState(['componentTypes']),

            formTitle () {
                return this.editedIndex === -1 ? 'New Rig' : 'Edit Rig'
            },


            fields () {
                return Object.keys(this.editedItem)
            }
        },

        watch: {
            dialog (val) {
              //  val || this.close()
            },
        },
        
        methods: {

            getComponentsByType(field) {

               // console.log('field',field)

                return ['Main Parachute', 'Reserve Parachute', 'AAD', 'Main Lineset', 'D Bag', 'Drogue', 'Kill line', 'Drogue Bridle upper', 'Drogue Bridle lower', 'Closing loop', 'Risers', 'Toggles', 'reserve handle', 'cutaway handle', 'Freebag', 'Reserve Pilot Chute', 'Slider', 'Disk', 'Disk Cover', 'Recoil ripcord', 'Skyhook']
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

                console.log("this.editedItem",this.editedItem)

                if (this.editedIndex > -1) {


                    axios.put('/api/rigs/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                                Object.assign(this.components[this.editedIndex], this.editedItem)
                            
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {

                    this.editedItem.name = this.editedItem.name ? this.editedItem.name : " "


                    axios.post('/api/rigs', this.editedItem)
                    .then( response => {

                        

                        if (this.editedItem.qty == 1)
                            {

                            this.components.push(this.editedItem)

                            } else { 
                                this.$store.dispatch('fetchRigs') 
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