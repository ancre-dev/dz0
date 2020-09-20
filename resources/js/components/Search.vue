<template>
  <div>
    <!-- <v-btn
        color="blue"
        dark
        @click="sheet = !sheet"
      >
        Search
      </v-btn> -->
<v-btn icon @click="sheet = !sheet">
        <v-icon>mdi-magnify</v-icon>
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
            color="white"
            hide-no-data
            hide-selected
            item-text="fullName"
            item-value="id"
            placeholder="Start typing to Search"
            prepend-icon="mdi-database-search"
            return-object
          ></v-autocomplete>
        </v-card-text>
        <!-- <v-divider></v-divider> -->
        
        <v-card-actions>
          <v-expand-transition>
          <v-card-text v-if="selectedResult" class="lighten-3">
                
                <v-btn small class="ma-2" @click="edit(selectedResult)">
                       <v-icon left>mdi-pencil</v-icon> Edit
                     </v-btn><strong>{{selectedResult.code}}</strong> {{selectedResult.startTime}} {{selectedResult.fullName}}
          </v-card-text>
        </v-expand-transition>
          <v-spacer></v-spacer>
          <v-btn
            :disabled="!selectedResult"
            color="grey"
            @click="clear"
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
      sheet: false
    }),


    computed: {

      fields () {
        if (!this.selectedResult) return []

        return Object.keys(this.selectedResult).map(key => {

          return {
            key,
            value: this.selectedResult[key] || 'n/a',
          }
        })
      },

      ...mapState(['results'])

      
    },

    watch: {

      selectedResult (val) {
        //console.log("ENWATCH", val)
      },


      search (val) {
        // Items have already been loaded
        if (this.results.length > 0) return

        // Items have already been requested
        if (this.isLoading) return

        this.isLoading = true

      this.$store.dispatch('fetchResults')

    
      },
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
