<template>
    <v-main class="pa-2" fluid>
        
        <v-toolbar flat> 
            <!-- <v-autocomplete
            v-model="selectedResult"
            :items="results"
            :loading="isLoading"
            :search-input.sync="search"
            hide-no-data
            hide-selected
            item-text="fullName"
            item-value="id"
            placeholder="Only jumpers booked for today appear on this search"
            prepend-icon="mdi-database-search"
            return-object
            autofocus
          ></v-autocomplete> -->
                        <v-spacer></v-spacer>
                        <RangePicker @reloadData="loadData" :range="selectedRange" />
        </v-toolbar>

        <v-row>
            <!--
            <v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="auto">
                <v-card color="lighten-1">
                    <v-toolbar>
                        <v-toolbar-title>
                            
                            <span class="headline">New Report</span> from {{dateRangeText}}
                        </v-toolbar-title>
                        <v-spacer></v-spacer>
                    </v-toolbar>
                    <v-form ref="form" v-model="valid" @submit.prevent="save">
                    <v-card-text>
                        <v-container>
                            <v-row>
                                
                                    
         <v-data-table v-if="wagesbyrange.length > 0"
            :headers="formHeaders"
            :items="wagesbyrange"
            :items-per-page="50"
            :loading="loadingForm"
            class="elevation-1 wagesForm">

                <template v-slot:item.amount_paid="props">

                    <v-edit-dialog
                    :return-value.sync="props.item.amount_paid"
                    @save="addIndex(props.item)"
                    >
                        {{ props.item.amount_paid }}
                        <template v-slot:input>
                            <v-text-field
                              v-model="props.item.amount_paid"
                              label="Edit"
                              single-line
                              type="number"
                            ></v-text-field>
                        </template>
                    </v-edit-dialog>
                </template>

                <template v-slot:item.detail="props">
                    <v-edit-dialog
                    :return-value.sync="props.item.detail"
                    @open="edit"
                    >
                        {{ props.item.detail }}
                        <template v-slot:input>
                            <v-text-field
                              v-model="props.item.detail"
                              label="Reason for pay over or under"
                            ></v-text-field>
                        </template>
                    </v-edit-dialog>
                </template>
            </v-data-table> 
                            </v-row>
                        </v-container>
                    </v-card-text>
                    </v-form>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
                        <v-btn color="blue darken-1" type="submit" @click="save" :disabled="!valid">Save</v-btn>
                    </v-card-actions>
                </v-card>
                
            </v-dialog> -->
        </v-row>

        <v-data-table
            :headers="headers"
            :items="wages_reports"
            :items-per-page="10"
            class="elevation-1">
                <template v-slot:item.actions="{ item }">

               <!--  <v-btn icon small @click="edit(item)">
                  <v-icon center>mdi-pencil</v-icon> 
                </v-btn> -->

                <!-- <v-btn icon small color="red" @click="deleteReport(item.id)">
                  <v-icon center>mdi-delete-forever</v-icon> 
                </v-btn> -->

                

                </template>
                <template v-slot:item.startDate="{ item }">
                <span>
                {{new Date(item.startDate).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short',  month: 'short', day: 'numeric' })}}</span> - 
                <span>
                {{new Date(item.endDate).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}</span>
                
             </template>
             <template v-slot:item.amount_paid="props">

                    <v-edit-dialog
                    :return-value.sync="props.item.amount_paid"
                    @save="addIndex(props.item)"
                    @open="edit(props.item)"
                    >
                        {{ props.item.amount_paid }}
                        <template v-slot:input>
                            <v-text-field
                              v-model="props.item.amount_paid"
                              label="Edit"
                              single-line
                              type="number"
                            ></v-text-field>
                        </template>
                    </v-edit-dialog>
                </template>

                <template v-slot:item.detail="props">
                    <v-edit-dialog
                    :return-value.sync="props.item.detail"
                    @open="edit(props.item)"
                    @save="save"

                    >
                        {{ props.item.detail }}
                        <template v-slot:input>
                            <v-text-field
                              v-model="props.item.detail"
                              label="Reason for pay over or under"
                            ></v-text-field>
                        </template>
                    </v-edit-dialog>
                </template>




            </v-data-table>
    </v-main>
</template>

<script>
    import { mapState } from 'vuex'
    import RangePicker from '../components/RangePicker.vue'

    export default {
        props : ['range'],
        components : { RangePicker },
        data() {
            return {
                //range : [],
                headers: [
                    { text: '', value: 'data-table-expand' },
                    { text: 'Dates', align: 'start', sortable: true, value: 'startDate', },
                    { text: 'Name', align: 'start', sortable: true, value: 'user.name', },
                    { text: 'Jumps', align: 'start', sortable: true, value: 'jumps', },
                    { text: 'Packs', align: 'start', sortable: true, value: 'packs' },
                    { text: 'Loads', align: 'start', sortable: true, value: 'flights' },
                    { text: 'Hrs', align: 'start', sortable: true, value: 'hrs' },
                    { text: 'WC', align: 'start', sortable: true, value: 'wc' },
                    { text: 'lb/wc', align: 'start', sortable: true, value: 'wc2' },
                    { text: 'Owed', align: 'start', sortable: true, value: 'amount_owed' },
                    { text: 'Paid', align: 'start', sortable: true, value: 'amount_paid' },
                    { text: 'Over or Under', align: 'start', sortable: true, value: 'over_under' },
                    { text: 'Detail', align: 'start', sortable: true, value: 'detail' },
                    { text: '', align: 'start', sortable: true, value: 'actions' },
                ],
                datePicker : false,
                dialog: false,
                editedIndex: -1,
                editedIndexes : [],
                valid: true,
                lazy: true,
                isEditing: null,
                editedItem: {
                    startDate : '',
                    endDate : '',
                    wages : []
                },
                loadingForm : true,

          
                nameRules: [
                    v => !!v || 'Name is required',
                ],
             
            }
        },

        mounted () {
            // if( this.wages_reports.length == 0 )

            let r = this.range.split('_')
            
              this.$store.dispatch('fetchWagesReportsbyRange', {
                range : r
                
            })
        },



        computed: {
            ...mapState(['wages_reports','wagesbyrange']),
           
            selectedRange() {
                return this.range.split('_')
            },

            dateRangeText () {
                return this.range.join(' to ')

                },

            formHeaders() {

                return this.getHeaders(this.wagesbyrange)

            },

            reportHeaders() {

                return this.getHeaders(this.wages_reports)

            }

        },


        watch: {

            dialog (val) {
                val || this.close()
            },

            range (val) {

            
            if (val.length == 2) { //if the two dates have been selected

                this.loadFormData(val)
              //this.reloadData(val)
              this.datePicker = false
              this.loadingForm = false

            }
          }
        },
        
        methods: {

            // edited_classes (item) {

            //     if (this.editedIndexes.includes(this.wagesbyrange.indexOf(item)))
            //         return "editedRow"

            // },

            addIndex(item) {

               // this.editedIndexes.push(this.wagesbyrange.indexOf(item))
            
                item.over_under = parseInt(item.amount_paid) - item.amount_owed


                if( this.editedIndex > -1 ) {

                   this.save()

                }

            },



            loadFormData(range) {

                this.editedItem.startDate = range[0]
                this.editedItem.endDate = range[1]

              this.$store.dispatch('fetchWagesbyRange', {
                range : range
            })  

              this.dialog = true
          },


          loadData(range) {

            this.$store.dispatch('fetchWagesReportsbyRange', {
                range : range
                
            })

          },

            edit(item) { 
                this.editedIndex = this.wages_reports.indexOf(item)
                //this.editedItem = Object.assign({}, item)
                this.editedItem = this.wages_reports[this.editedIndex]
                //this.dialog = true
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

                    axios.put('/api/wages_reports/' + this.editedItem.id, this.editedItem)
                        .then( response => {
                            // Object.assign(this.wages_reports[this.editedIndex], this.editedItem)
                            this.close()
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })

                  
                } else {

                this.editedItem.wages = this.wagesbyrange

                    axios.post('/api/wages_reports', this.editedItem)
                    .then( response => {

                    //this.$store.dispatch('fetchWagesReportsbyRange')
                      //  this.wages_reports.push(this.editedItem)
                            this.wages_reports = response.data

                        this.close()
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
                  
                }

              },

              updateStatus(item) {

                this.editedIndex = this.wages_reports.indexOf(item)
                this.editedItem = Object.assign({}, item)

                axios.put('/api/wages_reports/updateStatus/' + this.editedItem.id, this.editedItem)
                        .then( response => {
                            
                            this.close()
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })
            },


              deleteReport(id) {

                confirm('Are you sure you want to delete this Report? This action can not be undone') && 

                axios.delete('/api/wages_reports/' + id)
                        .then( response => {

                            const index = this.wages_reports.map(function (f) { return f.id }).indexOf(id)

                            this.$store.state.wages_reports.splice(index, 1)
                        })
                        .catch( err => {
                            console.log( err )
                        })
              }
          }
    }
</script>