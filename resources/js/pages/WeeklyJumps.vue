<template>
    <v-main class="pa-2" fluid>

<v-toolbar
  flat
>
  <v-toolbar-title>Total jumps by week</v-toolbar-title>
  <v-spacer></v-spacer>
 <!--  <v-menu>
      <template v-slot:activator="{ on, attrs }">
        <v-btn
          color="primary"
          dark
          v-bind="attrs"
          v-on="on"
        >
          Instructors
          <v-icon>mdi-filter</v-icon>
        </v-btn>
      </template>
      <v-list>
        <v-list-item v-model="currentInstructor"
          v-for="(item, index) in instructors"
          :key="index"
        >
          <v-list-item-title @click="changefilter('instructors',item.id)">{{ item.name }}</v-list-item-title>
        </v-list-item>
      </v-list>
    </v-menu> -->
    <v-select max-widh="30%" v-model="currentInstructor"
                                  :items="instructors"
                                  required
                                  dense
                                  item-text="name"
                                  item-value="id"
                                  label="Filter by Instructor"
                                  >
                                  </v-select>
<v-btn :disabled="filter.type == 'type'" @click="changefilter('type')">By type</v-btn>
</v-toolbar>
        <v-data-table
            :headers="headers"
            :items="totals"
            :items-per-page="10"
            class="elevation-1"></v-data-table>
    </v-main>
</template>

<script>
    import { mapState } from 'vuex'

    export default {
        data() {
            return {

              filter : {
                type : this.type,
                year : this.year,
                id : null
              },
              currentInstructor : ''

             
            }
        },

        props : {

          year: {
            type: String,
            default: function() {
              var d = new Date();

              return d.getFullYear().toString()
            }
          },

          type :  { type : String, default : 'type' }
        },

        mounted () {
            this.$store.dispatch('fetchJumpsbyWeek', this.filter)
            this.$store.dispatch('fetchInstructors')
        },


        computed: {
            ...mapState(['totals']),
            ...mapState(['instructors']),


            headers() {
              let s = new Set();
              var f;


              this.totals.forEach(item => {
                for (f in item) {
                  s.add(f)
                }
              });

              return Array.from(s).map(a => {
                
                return {

                  text: a.toUpperCase(),
                  value: a
                }
              });
                
            }



        },

        watch: {


          currentInstructor (val) {

            this.changefilter ('instructors', val)

          }
           
        },
        
        methods: {

          changefilter (by, id) {


            this.filter.type = by
            this.filter.id = id

            this.$store.dispatch('fetchJumpsbyWeek', this.filter)

          }
        
        }
    }
</script>