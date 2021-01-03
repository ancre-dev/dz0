<template>
    <v-card
          class="mx-auto"
          
          
        >


    <v-data-table
        :headers="headers"
        :items="customers"
        :items-per-page="30"
      >
     
        <template v-slot:item.actions="{ item }">

            <v-btn v-if="item.status >= 1" icon small class="ma-2" @click="edit(item)">
              <v-icon left>mdi-pencil</v-icon>
            </v-btn>
            <v-btn v-else icon small class="ma-2 red--text" @click="edit(item)">
              <v-icon left>mdi-cash-refund</v-icon>
            </v-btn>

           <!--  <v-btn icon small class="ma-2" :to="/cart/ + item.customer_id" link>
              <v-icon left>mdi-basket-plus</v-icon>
            </v-btn> -->
            <v-btn icon small class="ma-2" @click="addMerch(item)">
              <v-icon left>mdi-basket-plus</v-icon>
            </v-btn>
            <StatusChip v-if="item.status != 2" :status="item.status" />
        </template>

        <template v-slot:item.billItems="{ item }">
          <Purchased :items="item.billItems" />
        </template>

       
    </v-data-table>
  


        </v-card>
</template>

<script>
import { mapState } from 'vuex'
import StatusChip from '../components/StatusChip.vue'
import Purchased from '../components/Purchased.vue'

export default {
  components : {
    StatusChip,
    Purchased
  },

   data: () => ({
    headers : [
      { text: 'Pckg', align: 'start', sortable: true, value: 'code', },
      { text: 'Jumper', align: 'start', sortable: true, value: 'fullName', },
      { text: 'Addons', align: 'start', sortable: true, value: 'billItems', },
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
        },
    addMerch(item) {
      this.$emit('addMerchStep', item)
     // this.$emit('edit-checkedIn', item)
    }
  }

}
</script>

<style>

</style>