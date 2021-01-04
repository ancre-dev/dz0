<template>
    <v-card
          class="mx-auto"
          
          
        >
    <v-data-table
      
        :headers="headers"
        :items="customers"
        :items-per-page="30"
        show-expand
        :expanded.sync="expanded"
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


<template v-slot:expanded-item="{ headers, item }">

      <td :colspan="headers.length" v-if="item.notes || item.billItems.length > 0">
        <Purchased :items="item.billItems" />
        <p>Notes: {{item.notes}}</p>
      </td>
    </template>

<!-- <template
        
        v-slot:header="{ props: { headers } }"
      >
        <thead>
          <tr>
            <th v-for="h in headers">
          <v-btn @click="!openExpand" icon v-if="h.value == 'ExpandAll'"> <v-icon>mdi-chevron-up</v-icon></v-btn>
        <span v-else>{{h.text}}</span>
           </th>
          </tr>
        </thead>
      </template> -->

  </v-data-table>


        </v-card>
</template>
<style>.v-data-table tbody tr.v-data-table__expanded__content { box-shadow: none }
th { text-align: left; }
</style>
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
       { text: '', align: 'start', value: 'ExpandAll',  },
      { text: 'Pckg', align: 'start', sortable: true, value: 'code', },
      { text: 'Jumper', align: 'start', sortable: true, value: 'fullName', },
      // { text: 'Addons', align: 'start', sortable: true, value: 'billItems', },
      { text: '', value: 'actions', sortable: false },
    ],
    openExpand : true
   
   }),

	mounted () {

		this.$store.dispatch('fetchCustomersWithAddons')

	},

	computed : {

		...mapState(['customers']),

    expanded : {

      get(){
             if (this.openExpand == true)
              return this.customers;
              else return []
           },

           set(items){
             return items
           } 



      
    },





	},

  watch : {

    // expanded (val) {
    //   console.log("expanded", val)
    // },
    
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