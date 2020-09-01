<template>
  <v-container class="grey lighten-5">

    <v-row>
      <v-dialog v-model="dialog" @keydown.esc="dialog = false" persistent max-width="600px">
                  <template v-slot:activator="{ on }">
                      <v-btn class="float-right" color="primary" dark v-on="on">Add Load</v-btn>
                  </template>
                  <v-card color="lighten-1">
                      
                              
                      <v-card-text>
                          <v-container>
                              <v-row>
                                  <v-form ref="form" v-model="valid" class="row">

                                      <v-select
                                  v-model="newItem.plain_id"
                                  :items="plains"
                                  ref="plain"
                                  label="Aircraft"
                                  item-text="name"
                                  item-value="id"
                                  :value="newItem.plain_id"
                                  persistent-hint
                                  dense
                                  outlined
                                  hide-details
                                  :rules="plainRules"
                                ></v-select>
                                      
                                          <v-select
                                            v-model="newItem.pilot_id"
                                            :items="pilots"
                                            ref="pilot"
                                            label="Pilot"
                                            item-text="name"
                                            item-value="id"
                                            :value="newItem.pilot_id"
                                            persistent-hint
                                            dense
                                            outlined
                                            hide-details
                                            :rules="pilotRules"
                                  ></v-select>
                                  <v-text-field label="Notes" v-model="newItem.notes"></v-text-field>
                                      
                                  </v-form>
                              </v-row>
                          </v-container>
                      </v-card-text>
                      <v-card-actions>
                          <v-spacer></v-spacer>
                          <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
                          <v-btn color="blue darken-1" type="smallmit" @click="create" :disabled="!valid">Save</v-btn>
                      </v-card-actions>
                  </v-card>
              </v-dialog>
    </v-row>

    <v-row>
      <v-col
        cols="6"
        md="3"
      >
        <v-card
          class="pa-2 selectedJumps"
          outlined
          tile
        >
         
        
      <v-list-item-group v-model="selectedJumps" multiple>
          <template v-for="(item, i) in checkedin">
                <v-list-item
                  
                  :key="`item-${i}`"
                  :value="item.id"
                  active-class="deep-purple--text text--accent-4"
                >
                  <div>
                    <em>{{item.code}}</em>
                    <span> {{item.fullName }} <small>({{item.customerW}})</small></span>
                    <span class="instructorName">{{ item.instructorName }} <small>({{ item.instructorW }})</small></span>
                  </div>
          </v-list-item>
          </template>
        </v-list-item-group>


        </v-card>
      </v-col>
      <v-col
        cols="12"
        md="9"
      >
        <v-card
          class="pa-2"
          outlined
          tile
        >
          
          <v-item-group v-model="activeLoad">
            <v-row>
             
                <v-col v-for="(flight, f) in flights"
                :key="`flight-${f}`"
                  :value="flight.id"
                  active-class="deep-purple--text text--accent-4"
                
                cols="6"
                md="4"
              >

              <v-item v-slot:default="{ active, toggle }">
                <v-card :color="active ? 'deep-purple lighten-4' : ''"
                  class="pa-2"
                  outlined
                  tile
                   @click="toggle"
                >

                <h3>LOAD {{flight.number}}</h3>
                    
                    <v-row>

                        <v-col cols="12" md="6" class="load_info">
                          <strong class="status">{{flight.status}}</strong>
                          <span class="aircraft">{{flight.aircraft}}</span>
                          <span class="pilot">{{flight.pilotName}} <small>({{flight.pilotWeight}})</small></span>
                        </v-col>

                        <v-col cols="12" md="6">
                          <time class="booked">{{flight.booked_time}}</time>
                          <time class="depart">{{flight.departed_time}}</time>
                          <time class="land">{{flight.land_time}}</time>
                        </v-col>
                       <v-col>
                           <v-chip-group 
                            column
                            active-class="primary--text"
                                                   >
                            <v-chip close  v-for="(assigned_jump, j) in flight.assigned_jumps" :key="assigned_jump.jumpId"

                            @click:close="remove_jump(flight.id, assigned_jump.jumpId, f)"
                            >
                              <span>  <strong>{{assigned_jump.code}}</strong>
                                {{ assigned_jump.fullName }} <small>{{ assigned_jump.customerW }}</small> </br>
                                  {{ assigned_jump.instructorName }} <small>{{ assigned_jump.instructorW }}</small>
                              
                              </span>
                           
                            </v-chip>
                            </v-chip-group>
                         </v-col>
                    </v-row>

                  <v-row>
                    <v-col>


                      <p>Notes: {{flight.notes}}</p>
                    </v-col>
                  </v-row>

                  <v-row>
                    <v-col cols="12"
                md="6">
                  <v-text-field type="number"
                  v-model="flight.total_weight"
                  label="Total Weight"
                  dense
                  required
                  ></v-text-field>
                </v-col>
                <v-col cols="12"
                md="6">
                  <v-text-field type="number"
                  v-model="flight.canopies"
                  label="Canopies"
                  dense
                  required
                  ></v-text-field>
                </v-col>
                  </v-row>
                
                  

                </v-card>
              </v-item>
              </v-col>
        </v-row>    
          
          </v-item-group>

        </v-card>
      </v-col>
    </v-row>
  </v-container>

</template>

<style>.v-card .v-list-item div {
  list-style: none; text-align: left; padding-left: 0; width: 100% } 

.v-list-item em { font-weight: bold; font-style: normal;  float: left; margin-right: 1%; }
 .v-list-item span { display: block; }
   span.instructorName { text-indent: 3em; font-style: italic;  }

   .checkedin .v-list-item { padding: 0 }

@media (min-width: 1200px) {
.container {
    max-width: 1400px;
}
}

.load_info {
  text-align: left;
}
.load_info span, .load_info time { display: block; text-align: left; }

time { display: block; text-align: left; }

.load_info span:before, time:before {
    font-size: 83%;
    /*position: absolute;*/
    top: -5px;
}
.load_info li { width: 50%; float: left; }

.booked:before { content: "Booked:" }
.depart:before { content: "Depart:" }
.land:before { content: "Land:" }
.selectedJumps {
    position: fixed;
    width: 19%;
}

.float-right { float: right; }

.v-chip.v-size--default { height: inherit; }

</style>
<script>
import { mapState } from 'vuex'

  export default {
        data() {
            return {

              dialog: false,
              //Form:
                valid : true,
                editedIndex: -1,

                pilotRules:[
                        v => !!v || 'A Pilot must be selected',
                      ],
                plainRules:[
                        v => !!v || 'An Aircraft must be selected',
                      ],

                newItem: {
                  number: 0,
                  booked_time : '',
                  plain_id : 0,
                  pilot_id : 0,
                  notes : '',
                  assigned_jumps : []
                },

                editedItem: {
                  number : 0,
                  booked_time : '',
                  plain_id : 0,
                  pilot_id : 0,

                  departed_time : '',
                  land_time : '',
                  total_weight : 0,
                  canopies : 0,
                  notes : '',
                  assigned_jumps : []
                  
                },

                selectedJumps : [],
                activeLoad : null,
                flight_indexes : null,
                chips : []
                
        }
      },

        mounted () {
            this.$store.dispatch('fetchManifestData')
            this.$store.dispatch('reloadManifest')
            
        },
        
        computed : {

            ...mapState(['checkedin']),
            ...mapState(['pilots']),
            ...mapState(['plains']),
            ...mapState(['flights']),
           
        },

        watch: {

          selectedJumps(val) {

            console.log("selJ: ", val)

          },

          activeLoad(val) {

            console.log('activeLoad: ', val)


            if ( this.selectedJumps.length > 0 && val !== null) {


                var ids = [];

                for (var i = this.selectedJumps.length - 1; i >= 0; i--) {


                      ids.push(this.checkedin[this.selectedJumps[i]].jumpId);
                }



              axios.post('/api/jumps/assign/' + this.flights[val].id, ids)
                    .then( response => {

                      for (var i = this.selectedJumps.length - 1; i >= 0; i--) {

                            //this.checkedin.splice(this.selectedJumps[i], 1)
                            //this.flights[val].assigned_jumps = response.data
                            this.$store.dispatch('reloadManifest')

                            this.selectedJumps = []

                            this.activeLoad = null
                            
                      }
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
            }
            
          },

          flight_indexes(val) {
            console.log("v-chip-group", val)
          }
         
        },

        methods: {

          create() {


               this.newItem.number = Object.keys(this.flights).length + 1;


            axios.post('/api/flights', this.newItem)
                    .then( response => {

                        this.flights.push(response.data)

                        this.close();
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })
                
            },

            close () {
                this.dialog = false
                // this.$nextTick(() => {

                //   this.editedItem = Object.assign({}, this.defaultItem)

                //   this.editedIndex = -1
                  

                // })
              },


              remove_jump(flightId, jumpId, activeLoad) {

                axios.post('/api/jumps/unassign/' + flightId, {"jumpId": jumpId})
                    .then( response => {


                            this.$store.dispatch('reloadManifest').then(() => {


                              const index = this.checkedin.map(function (jump) { return jump.jumpId; }).indexOf(jumpId)

                              this.selectedJumps.push(index);


                       // this.selectedJumps.push(this.checkedin.map(function (jump) { return jump.jumpId; }).indexOf(jumpId))

                                
                              });
                            //this.flights[activeLoad].assigned_jumps = response.data


                            

                      
                        
                    })
                    .catch( err => {
                        console.log( err )
                    })

              }

              
            
        }
    }
</script>