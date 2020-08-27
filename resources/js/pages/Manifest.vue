<template>
  <v-container class="grey lighten-5">
    <v-row>
      <v-col
        cols="12"
        md="4"
      >
        <v-card
          class="pa-2"
          outlined
          tile
        >
         
        
      <v-list-item-group v-model="checkedin" multiple>
          <template v-for="(item, i) in checkedin">
               

                <v-list-item
                  
                  :key="`item-${i}`"
                  :value="item.id"
                  active-class="deep-purple--text text--accent-4"
                >
                  [ {{item.code}} ] {{item.fullName }} ({{ item.customerW }}) - 
                  {{ item.instructorName }} ({{item.instructorW}})
          </v-list-item>
          </template>
        </v-list-item-group>


        </v-card>
      </v-col>
      <v-col
        cols="6"
        md="8"
      >
        <v-card
          class="pa-2"
          outlined
          tile
        >
          .col-6 .col-md-4
        </v-card>
      </v-col>
    </v-row>

    

  </v-container>
</template>
<script>
import { mapState } from 'vuex'

  export default {
        data() {
            return {


                
        }
      },

        mounted () {
            this.$store.dispatch('fetchManifestData')
        },
        
        computed : {

            ...mapState(['checkedin']),
           
        },

        watch: {
         
        },

        methods: {

            
            
        }
    }
</script>