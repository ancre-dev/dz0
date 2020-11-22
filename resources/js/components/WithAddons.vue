<template>
    <v-card
          class="mx-auto"
          
          
        >


    <v-data-table
        :headers="headers"
        :items="customers"
        :items-per-page="20"
      >
     
        <template v-slot:item.actions="{ item }">

            <v-btn icon small class="ma-2" @click="edit(item)">
              <v-icon left>mdi-pencil</v-icon>
            </v-btn>

            <v-btn icon small class="ma-2" :to="/cart/ + item.customer_id" link>
              <v-icon left>mdi-basket-plus</v-icon>
            </v-btn>
            <StatusChip v-if="item.status != 2" :status="item.status" />
        </template>

       
    </v-data-table>
  


        </v-card>
</template>

<script>
import { mapState } from 'vuex'
import StatusChip from '../components/StatusChip.vue'

export default {
  components : {
    StatusChip
  },

   data: () => ({
    headers : [
      { text: 'Pckg', align: 'start', sortable: true, value: 'code', },
      { text: 'Jumper', align: 'start', sortable: true, value: 'fullName', },
      { text: 'Addons', align: 'start', sortable: true, value: 'names', },
      { text: '', value: 'actions', sortable: false },
    ]
   }),

	mounted () {

		this.$store.dispatch('fetchCustomersWithAddons')

	},

	computed : {

		...mapState(['customers'])

	},

  methods : {

    edit(item) {
              this.$emit('edit-checkedIn', item)
        }
  }

}
</script>

<style>

</style>