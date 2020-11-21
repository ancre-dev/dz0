<template>
  <div>
<v-btn icon @click="sheet = !sheet">
        <v-icon>mdi-basket-plus</v-icon>
      </v-btn>
    <v-bottom-sheet v-model="sheet"
      
    >
      <v-sheet>
        <v-card-text>
          <v-autocomplete
            v-model="selectedResult"
            :items="results"
            :loading="isLoading"
            :search-input.sync="search"
            hide-no-data
            hide-selected
            hide-no-data
            item-text="fullName"
            item-value="id"
            placeholder="Only jumpers booked for today appear on this search"
            prepend-icon="mdi-database-search"
            return-object
            autofocus
          ></v-autocomplete>
        </v-card-text>
        <!-- <v-divider></v-divider> -->
        
        <v-card-actions>
          <v-expand-transition>
          <v-card-text v-if="selectedResult" class="lighten-3">

            <v-btn class="ma-2" color="primary" :to="/cart/ + selectedResult.customer_id" link>
                       <v-icon left>mdi-basket-plus</v-icon>
                       Add Merch
                     </v-btn>
                
                <v-btn class="ma-2" @click="edit(selectedResult)">
                       <v-icon left>mdi-pencil</v-icon> Edit
                     </v-btn>

                     

                     <strong>{{selectedResult.code}}</strong> {{selectedResult.startTime}} {{selectedResult.fullName}}
          </v-card-text>
        </v-expand-transition>
          <v-spacer></v-spacer>
          <v-btn
            :disabled="!selectedResult"
            color="grey"
            @click="clear"
            small
          >
            Clear
            <v-icon right>mdi-close-circle</v-icon>
          </v-btn>
        </v-card-actions>
      </v-sheet>
    </v-bottom-sheet>
  </div>
</template>

<script>
  import { mapState } from 'vuex'
  export default {
    data: () => ({
      
      isLoading: false,
      selectedResult: null,
      search: null,
      sheet: false,

      filter : {
        type : 'today'
      }
    }),


    computed: {


      ...mapState(['results'])

      
    },

    watch: {

      search (val) {
        // Items have already been loaded
        if (this.results.length > 0) return

        // Items have already been requested
        if (this.isLoading) return

        this.isLoading = true

      this.$store.dispatch('fetchResults', this.filter)

    
      },
    },

    mounted () {

      this.$store.state.results = [];

    },

    methods: {

        edit(item) {
              this.$emit('edit-checkedIn', item)
        },

        clear () {
          this.selectedResult = null;
          this.sheet = false;
        }
    }
  }
</script>
