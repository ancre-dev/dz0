<template>
    <v-main class="pa-2" fluid>
        <h1>Instructors</h1>
        <v-row>
            <v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="600px">
                <template v-slot:activator="{ on }">
                    <v-btn color="primary" dark v-on="on">Add new Instructor</v-btn>
                </template>
                <v-card color="lighten-1">
                    <v-toolbar>
                        <v-toolbar-title>
                            <span class="headline">New Instructor</span>
                        </v-toolbar-title>
                        <v-spacer></v-spacer>
                    </v-toolbar>
                    <v-card-text>
                        <v-container>
                            <v-row>
                                <v-form ref="form" v-model="valid" class="row">
                                    <v-col cols="12" md="12">
                                        <v-text-field label="Name" v-model="instructor_data.name" :rules="nameRules" required></v-text-field>
                                    </v-col>
                                    <v-col cols="12" md="12">
                                        <v-text-field label="Email" v-model="instructor_data.email" :rules="emailRules" required></v-text-field>
                                    </v-col>
                                </v-form>
                            </v-row>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="dialog = false">Cancel</v-btn>
                        <v-btn color="blue darken-1" type="submit" @click="createInstructor" :disabled="!valid">Create Instructor</v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </v-row>

        <v-data-table
            :headers="headers"
            :items="instructors"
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
                    { text: 'Email', align: 'start', sortable: true, value: 'email', },
                ],

                dialog: false,
                editedIndex: -1,
                valid: true,
                lazy: true,
                isEditing: null,
                instructor_data: {
                    'name': '',
                    'email': ''
                },
                nameRules: [
                    v => !!v || 'Name is required',
                ],
                emailRules: [
                    v => !!v || 'E-mail is required',
                    v => /.+@.+\..+/.test(v) || 'E-mail must be valid',
                ],
            }
        },

        mounted () {
            this.$store.dispatch('fetchData')
        },


        computed: {
            ...mapState(['instructors']),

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

            createInstructor() {
            
            axios.post('/api/instructors', this.instructor_data)
                .then( response => {

                    var new_row = {
                    'name': response.data.name,
                    'email': response.data.email
                    }

                    this.dialog = false;
                    this.instructors.push(new_row);
                    this.$refs.form.reset();
                    
                })
                .catch( err => {
                    console.log( err )
                })
        }
        }
    }
</script>