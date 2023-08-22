<template>
  <div>
    <div v-if="item.status === 'paid'">

      <v-btn class="red--text" @click="voidItem(item)" v-if="item.category != 'split' && item.category != 'pckg'" icon>
        <v-icon v-if="item.method == 'CC'">mdi-credit-card-refund</v-icon>
        <v-icon v-else>mdi-cash-refund</v-icon>
      </v-btn>

      <v-btn class="red--text" @click="refund(item)" v-if="item.category == 'pckg'" icon>
        <v-icon v-if="item.method == 'CC'">mdi-credit-card-refund</v-icon>
        <v-icon v-else>mdi-cash-refund</v-icon>
      </v-btn>
    </div>


    <div v-else-if="item.status != 'paid'">

      <v-btn class="green--text" @click="undoVoidItem(item)" v-if="item.category != 'split' && item.category != 'pckg'"
        icon>
        <v-icon v-if="item.method == 'CC'">mdi-credit-card-plus</v-icon>
        <v-icon v-else>mdi-cash-plus</v-icon>
      </v-btn>

      <v-btn class="green--text" @click="undoRefund(item)" v-if="item.category == 'pckg'" icon>
        <v-icon v-if="item.method == 'CC'">mdi-credit-card-plus</v-icon>
        <v-icon v-else>mdi-cash-plus</v-icon>
      </v-btn>
    </div>

  </div>
</template>


<script>

export default {
  props: ['item', 'items'],

  methods: {

    refund(item) {

      const index = this.items.indexOf(item)

      item.status = 'refunded'

      // confirm('Are you sure you want to cancel this item?') && 
      axios.put('/api/customers/refundJump/' + item.customer_id, { item: item })
        .then(response => {


          //this.$store.dispatch('fetchData')
          //this.$store.dispatch('fetchCustomersWithAddons')
          Object.assign(this.$store.state.transactions[index], item)
          //Object.assign(this.items[this.editedIndex], this.editedItem)

        }).catch(err => {

          this.errorMessage = err
          this.errorText = err.response.request.response
          this.errorURL = err.response.request.responseURL
        })
    },

    undoRefund(item) {

      const index = this.items.indexOf(item)

      item.status = 'paid'

      // confirm('Are you sure you want to cancel this item?') && 
      axios.put('/api/customers/undoRefundJump/' + item.customer_id, { item: item })
        .then(response => {

          //this.$store.dispatch('fetchData')
          //this.$store.dispatch('fetchCustomersWithAddons')

        }).catch(err => {

          this.errorMessage = err
          this.errorText = err.response.request.response
          this.errorURL = err.response.request.responseURL
        })

    },

    voidItem(item) {

      const index = this.items.indexOf(item)

      // confirm('Are you sure you want to cancel this item?') && 
      axios.put('/api/sales/voidTransaction/' + item.customer_id, { item: item })
        .then(response => {

          item.status = 'refunded'

        })
        .catch(err => {
          this.errorMessage = err
          this.errorText = err.response.request.response
          this.errorURL = err.response.request.responseURL
        })

    },

    undoVoidItem(item) {
      const index = this.items.indexOf(item)

      axios.put('/api/sales/undoVoidTransaction/' + item.customer_id, { item: item })
        .then(response => {

          item.status = 'paid'

        })
        .catch(err => {
          this.errorMessage = err
          this.errorText = err.response.request.response
          this.errorURL = err.response.request.responseURL
        })
    },


    isPast(transactionDate) {

      var today = new Date().yyyymmdd()
      today = new Date(today + "T00:00:00")

      transactionDate = new Date(transactionDate).yyyymmdd()
      transactionDate = new Date(transactionDate + "T00:00:00")

      return transactionDate.getTime() < today.getTime()

    },
  }
}
</script>