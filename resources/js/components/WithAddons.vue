<template>
    <v-card
          class="mx-auto"
          
          
        >
         

      <v-row v-if="customers.length == 0">
        <v-col>
          <p >Jumpers that have Video or Photo addons will appear here</p>
        </v-col>
      </v-row>


    <template v-for="(item, i) in customers">
      <v-list-item>
        <v-list-item-content>
          <v-list-item-title><strong>{{item.code}}</strong> {{item.fullName}}</v-list-item-title>
          <v-list-item-subtitle v-if="item.names">{{item.names}}</v-list-item-subtitle>
        </v-list-item-content>
      </v-list-item>
      
        
      </v-list-item>
    </template>
  


        </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {

	mounted () {

		this.$store.dispatch('fetchCustomersWithAddons')

	},

	computed : {

		...mapState(['customers'])

	}

}
</script>

<style>

</style>