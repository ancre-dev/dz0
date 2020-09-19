<template>
    <v-main class="pa-2" fluid>
        <h1>Addons</h1>
        <v-row>
            <v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="600px">
                <template v-slot:activator="{ on }">
                    <v-btn color="primary" dark v-on="on">Add new Addon</v-btn>
                </template>
                <v-card color="lighten-1">
                    <v-toolbar>
                        <v-toolbar-title>
                            <span class="headline">New Addon</span>
                        </v-toolbar-title>
                        <v-spacer></v-spacer>
                    </v-toolbar>
                    <v-card-text>
                        <v-container>
                            <v-row>
                                <v-form ref="form" v-model="valid" class="row">
                                    <v-col cols="12" md="12">
                                        <v-text-field label="Name" v-model="addon_data.name" :rules="nameRules" required></v-text-field>
                                    </v-col>
                                    <v-col cols="12" md="12">
                                        <v-text-field label="Price" v-model="addon_data.price"  :rules="priceRules" required></v-text-field>
                                    </v-col>
                                </v-form>
                            </v-row>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="dialog = false">Cancel</v-btn>
                        <v-btn color="blue darken-1" type="submit" @click="createAddon" :disabled="!valid">Create Addon</v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </v-row>

        <v-data-table
            :headers="headers"
            :items="addons"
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
                    { text: 'Price', align: 'start', sortable: true, value: 'price', },
                ],

                dialog: false,
                editedIndex: -1,
                valid: true,
                lazy: true,
                isEditing: null,
                addon_data: {
                    'name': '',
                    'price': '',
                    'category' : 'addons'
                },
                nameRules: [
                    v => !!v || 'Name is required',
                ],
                priceRules: [
                    v => !!v || 'Price is required',
                ],
            }
        },

        mounted () {
            this.$store.dispatch('fetchAddons')
        },


        computed: {
            ...mapState(['addons']),

            formTitle () {
                return this.editedIndex === -1 ? 'New Item' : 'Edit Item'
            },
        },

        watch: {
            dialog (val) {
                
                val || this.close()
            },
        },
        
        methods: {

            close () {
                this.dialog = false
                this.$nextTick(() => {
                  this.editedItem = Object.assign({}, this.defaultItem)
                  this.editedIndex = -1
                  
                })
              },

            createAddon() {

                console.log(this.addon_data);
            
            axios.post('/api/merch', this.addon_data)
                .then( response => {

                     var new_row = {
                    'name': response.data.name,
                    'price': response.data.price,
                    
                    }
                    
                    this.dialog = false;
                    this.addons.push(new_row);
                    this.$refs.form.reset();
                    
                })
                .catch( err => {
                    console.log( err )
                })
        }
        }
    }
</script>