<template>
  <section>
      <v-toolbar flat dense color="blue-grey lighten-5" class="report_bar">
        <v-toolbar-title>
          Staff
              </v-toolbar-title>
              <v-spacer></v-spacer>
              
              <v-btn @click="openDialog"
                  icon
                  color="accent-2"
                  class="blue--text"
                >
                  <v-icon>mdi-clipboard-edit-outline</v-icon>
                </v-btn>
      
         <!--  <v-btn
                  icon
                  class="blue--text"
                >
                  <v-icon>mdi-clipboard-edit</v-icon>
                </v-btn> -->
            </v-toolbar>

<v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="600px">
                <!-- <template v-slot:activator="{ on }">
                    <v-btn color="primary" dark v-on="on">Add new Pilot</v-btn>
                </template> -->
                <v-card color="lighten-1">
                  <!--   <v-toolbar>
                        <v-toolbar-title>
                            <span class="headline">New Pilot</span>
                        </v-toolbar-title>
                        <v-spacer></v-spacer>
                    </v-toolbar> -->
                    <v-card-text>
                        <v-container>
                            <v-form ref="form" v-model="valid">
                            <v-row>
                                    <v-col cols="12" md="12">

                                        <!-- :readonly="users.length == 1" -->
                                        <v-select 
                                        v-model="editedItem.user_id"
                                            :items="users"
                                            item-text="name"
                                            item-value="id"
                                            placeholder="Select someone"
                                            :rules="nameRules"
                                        >

                                         </v-select>
                                    </v-col>
                                   
                                
                            </v-row>
                            <v-row>
                                    <v-col cols="6" md="6">
                                        <v-text-field label="Start Time" v-model="editedItem.start_time" :rules="nameRules" required type="time"
                                        ></v-text-field>
                                    </v-col>
                                    <v-col cols="6" md="6">
                                        <v-text-field label="End Time" v-model="editedItem.end_time" :rules="nameRules" required type="time"
                                        ></v-text-field>
                                    </v-col>
                                
                            </v-row>
                            <v-row>
                                    <v-col cols="6" md="6">
                                        <v-text-field label="Break" v-model="editedItem.break"  type="number" hint="in minutes"
                                        ></v-text-field>
                                    </v-col>
                                    <v-col cols="6" md="6">
                                        <v-text-field label="Not Working/Down Time" v-model="editedItem.notworking"  type="number"
                                        ></v-text-field>
                                    </v-col>
                                
                            </v-row>

                             <v-row>
                                    <v-col cols="12" md="12">
                                        
                                        <v-autocomplete
                                        multiple
                                        chips
                                        v-model="editedItem.tasks"
                                            :items="user_tasks"
                                            item-text="name"
                                            item-value="id"
                                            placeholder="Completed tasks"
                                            hide-no-data
                                            :rules="nameRules"
                                            prepend-icon="mdi-magnify"
                                        >

                                         </v-autocomplete>
                                    </v-col>
                                   
                                
                            </v-row>

                            </v-form>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
                        <v-btn color="blue darken-1" type="submit" @click="save" :disabled="!valid">Save</v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
  </section>
</template>

<script>
    import { mapState } from 'vuex'
    export default {

        data() {
            return {
                dialog : false,
                valid : true,

                editedItem : {
                    user_id : null,
                    start_time : '',
                    end_time : '',
                    break : 0,
                    notworking : 0,
                    tasks : []
                },

                nameRules: [
                    v => !!v || 'Name is required',
                ],
            }
        },

           

            computed : {
                ...mapState(['wages','users']),


                user_tasks() {

                    let user_id = this.editedItem.user_id,

                     userInd = this.users.findIndex(function(u){
                        return u.id == user_id
                    })


                    return user_id  ? this.users[userInd].tasks : []

                }

            },

        mounted() {

            this.$store.dispatch('fetchWagesReportbyDate','today')

            if( this.users.length == 0 )
            this.$store.dispatch('fetchUsers')
            
        },


        methods : {

            edit(item) { 

                this.editedIndex = this.wages.indexOf(item)
                this.editedItem = Object.assign({}, item)

                this.dialog = true
            },

            openDialog() {


                if(this.users.length === 1) {

                  this.editedItem.user_id = this.users[0].id

                }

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


                    axios.put('/api/wages/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            Object.assign(this.wages[this.editedIndex], this.editedItem)
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {


                    axios.post('/api/wages', this.editedItem)
                    .then( response => {

                        this.wages.push(this.editedItem)

                        this.close();
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
                  
                }

              },
        }
    }
</script>
