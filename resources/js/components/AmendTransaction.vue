<template>
  <v-container class="controls">
    <div v-if="item.status === 'paid'" class="v-text-field">

      <v-btn class="red--text" @click="voidItem(item)" v-if="item.category != 'split' && item.category != 'pckg'" icon>
        <v-icon v-if="item.method == 'CC'">mdi-credit-card-refund</v-icon>
        <v-icon v-else>mdi-cash-refund</v-icon>
      </v-btn>

      <v-btn class="red--text" @click="refund(item)" v-if="item.category == 'pckg'" icon>
        <v-icon v-if="item.method == 'CC'">mdi-credit-card-refund</v-icon>
        <v-icon v-else>mdi-cash-refund</v-icon>
      </v-btn>
    </div>


    <div v-else-if="item.status != 'paid'" class="v-text-field">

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

    <v-select :items="paymentMethods" v-model="item.method" width="30px" :loading="savingPaymentMethod"
      @change="changePaymentMethod(item)" />
  </v-container>
</template>


<script>

export default {
  props: ['item', 'items'],

  data() {
    return {
      savingPaymentMethod: false
    }
  },

  computed: {
    paymentMethods() {

      let m = ['CC', 'Cash']

      if (this.item.category == 'pckg') {
        m.push('prepaid')
      }

      return m

    }
  },

  methods: {

    refund(item) {

      const index = this.items.indexOf(item)

      item.status = 'refunded'

      // confirm('Are you sure you want to cancel this item?') && 
      axios.put('/api/customers/refundJump/' + item.customer_id, { item: item })
        .then(response => {
          Object.assign(this.$store.state.transactions[index], item)

        }).catch(err => {

          this.errorMessage = err
          this.errorText = err.response.request.response
          this.errorURL = err.response.request.responseURL
        })
    },

    undoRefund(item) {

      const index = this.items.indexOf(item)

      item.status = 'paid'


      axios.put('/api/customers/undoRefundJump/' + item.customer_id, { item: item })
        .then(response => {
          Object.assign(this.$store.state.transactions[index], item)
        }).catch(err => {

          this.errorMessage = err
          this.errorText = err.response.request.response
          this.errorURL = err.response.request.responseURL
        })

    },

    voidItem(item) {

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

    changePaymentMethod(item) {

      const index = this.items.indexOf(item)

      this.savingPaymentMethod = true

      axios.put('/api/customers/changePaymentMethod/' + item.customer_id, { item: item })
        .then(response => {
          this.savingPaymentMethod = false
          Object.assign(this.$store.state.transactions[index], item)

        }).catch(err => {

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