<template>
    <v-main class="pa-2" fluid>
        <h1>Agents</h1>
        <v-row>
            
                <v-card color="lighten-1">
                    <v-toolbar>
                        <v-toolbar-title>
                            <span class="headline">New Agent</span>
                        </v-toolbar-title>
                        <v-spacer></v-spacer>
                    </v-toolbar>
                    <v-card-text>
                        <v-container>
                            <v-row>
                                <v-form ref="form" v-model="valid" class="row">
                                    <v-col cols="12" md="12">
                                        <v-text-field label="Name" v-model="editedItem.name" :rules="nameRules" required></v-text-field>
                                    </v-col>
                                    <v-col cols="12" md="12">
                                        <v-text-field label="Spots" v-model="editedItem.spots" :rules="spotsRules" required type="number"
                                        ></v-text-field>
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
            
        </v-row>

        <v-data-table
            :headers="headers"
            :items="agents"
            :items-per-page="10"
            class="elevation-1"></v-data-table>
    </v-main>
</template>

<script>
    import { mapState } from 'vuex'

    export default {
        data() {
            return {
                headers: [
                    { text: '', value: 'data-table-expand' },
                    { text: 'Name', align: 'start', sortable: true, value: 'name', },
                    { text: 'Spots', align: 'start', sortable: true, value: 'spots', },
                ],

                dialog: false,
                editedIndex: -1,
                valid: true,
                lazy: true,
                isEditing: null,
                editedItem: {
                    'name': '',
                    'email': '',
                    'prepaid' : 0,
                    'phone' : null,
                    'commission' : 0,
                },
                nameRules: [
                    v => !!v || 'Name is required',
                ],
                spotsRules: [
                    v => !!v || 'Spot is required',
                ],
            }
        },

        mounted () {
            this.$store.dispatch('fetchManifestData')
        },


        computed: {
            ...mapState(['agents']),

            formTitle () {
                return this.editedIndex === -1 ? 'New Item' : 'Edit Item'
            },
        },

        watch: {
            dialog (val) {
              //  val || this.close()
            },
        },
        
        methods: {

            edit(item) { 

                this.editedIndex = this.agents.indexOf(item);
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


                    axios.put('/api/agents/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            Object.assign(this.agents[this.editedIndex], this.editedItem)
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {


                    axios.post('/api/agents', this.editedItem)
                    .then( response => {

                        this.agents.push(this.editedItem)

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