<template>

	<section>
		
		<v-row>
      <v-col cols="12" md="8">
        <v-subheader>Aircraft Info</v-subheader>
        <v-data-table
                class="no-footer-table"
                    :headers="headers"
                    :items="plain_logs"
                    :items-per-page="10"
                    flat
                    >
                         <template v-slot:item.actions="{ item }">
                        <v-btn class="blue--text" v-if="!item.logID" small @click.stop="dialog = true">
                         <v-icon left>mdi-book-check</v-icon>
                          Log Info
                        </v-btn>
                        <v-btn class="blue--text" v-else small @click="edit(item)">
                          <v-icon center>mdi-pencil</v-icon> Edit
                        </v-btn>
                        </template>
                    </v-data-table>
              
          </v-col>
          <v-col cols="12" md="4">
                <v-list>
                    
                      <v-subheader>Stock</v-subheader>
                      <v-list-item 
                        v-for="r in resources"
                        :key="r.id"
                      >
                        <v-list-item-content>{{r.name}} {{r.qty}}</v-list-item-content>
                      </v-list-item>
                </v-list>
                    </v-col>
      
    </v-row>

    <v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="600px">
      <v-form ref="form" v-model="valid" @submit.prevent="save">
                    <v-card color="lighten-1">
                  
                        <v-toolbar>
                                <v-toolbar-title>
                                    <span class="headline">{{formTitle}}</span>
                                </v-toolbar-title>
                                <v-spacer></v-spacer>
                            </v-toolbar>
                        <v-card-text>
                            <!-- <v-container> -->
                                <!-- <v-row> -->
                                    
                                        
                                        <!-- <v-col cols="12" md="12"> -->

                          <fieldset class="inline-form input-4">
                            <v-text-field label="Hobbs" v-model="editedItem.hobbs" :rules="req" required type="number"
                                              ></v-text-field>
                            <v-text-field label="Tachtime" v-model.number="editedItem.tachtime" :rules="req" required type="number"
                                              ></v-text-field>
                            <v-text-field label="Oil" v-model.number="editedItem.oil" :rules="req" required type="number"
                                              ></v-text-field>
                            <v-text-field label="Fuel" v-model.number="editedItem.fuel" :rules="req" required type="number"
                                              ></v-text-field>
                          </fieldset>
                          <v-text-field label="Squacks" v-model="editedItem.squaks"></v-text-field>
                                        <!-- </v-col> -->
                                    
                                <!-- </v-row> -->
                            <!-- </v-container> -->
                        </v-card-text>
                        <v-card-actions>
                            <v-spacer></v-spacer>
                            <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
                            <v-btn color="blue darken-1" type="submit" :disabled="!valid">Save</v-btn>
                        </v-card-actions>
                    </v-card>
                    </v-form>
                </v-dialog>
	</section>
    
</template>

<style>

</style>
<script>
    import { mapState } from 'vuex'
    
    

    export default {

      // props : { id : {type : String, default : "0" }},
      
        data() {


            return {

              headers : [
                  {text : "Aircraft", align: 'left', value: "name", sortable : false},
                  {text : "Hobbs", align: 'left', value: "hobbs", sortable : false},
                  {text : "Tachtime", align: 'left', value: "tachtime", sortable : false},
                  {text : "Oil", align: 'left', value: "oil", sortable : false},
                  {text : "Fuel", align: 'left', value: "fuel", sortable : false},
                  {text : "Squacks", align: 'left', value: "squacks", sortable : false},
                  {text : "", align: 'left', value: "actions", sortable : false},
              ],

              req: [ v => !!(v && v.length) || 'Item is required'],

              dialog : false,
              valid : false,
              editedIndex: -1,

              editedItem : {
                hobbs : 0,
                tachtime : 0,
                oil : 0,
                fuel : 0,
                squacks : ''
              }

            }
        },

        mounted () {

        },


        computed: {

            ...mapState(['plain_logs']),
            ...mapState(['resources']),


            formTitle () {
                return this.editedIndex === -1 ? 'Log Aircraft Info' : 'Edit Aircraft Info'
            },
        },


        watch : { 
          dialog (val) {
                val || this.close()
            },
      },
        

        methods: {

          edit(item) { 

                this.editedIndex = this.plains.indexOf(item);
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


                    axios.put('/api/plains/' + this.editedItem.id, this.editedItem)
                        .then( response => {

                            Object.assign(this.plains[this.editedIndex], this.editedItem)
                            this.close();
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {


                    axios.post('/api/plains', this.editedItem)
                    .then( response => {

                        this.plains.push(this.editedItem)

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
