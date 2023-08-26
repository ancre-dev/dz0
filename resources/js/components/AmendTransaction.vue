<template>
  <v-container class="controls" v-if="checkGate('void-transaction')">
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
      savingPaymentMethod: false,
      errorMessage: false,
      errorText: "",
      errorURL: ""
    }
  },

  computed: {
    paymentMethods() {

      let m = ['CC', 'Cash']

      if (this.item.category == 'pckg') {
        m.push('prepaid')
      }

      return m

    },


  },

  methods: {

    refund(item) {

      item.status = 'refunded'

      axios.put('/api/customers/refundJump/' + item.customer_id, { item: item })
        .then(response => {

          this.calculateTotal(item)
          //item.price = -item.price

        }).catch(err => {

          // this.errorMessage = err
          // if (err) {
          //   this.errorText = err.response.request.response
          //   this.errorURL = err.response.request.responseURL
          // }
        })
    },

    undoRefund(item) {
      item.status = 'paid'


      axios.put('/api/customers/undoRefundJump/' + item.customer_id, { item: item })
        .then(response => {

          this.calculateTotal(item)
          //item.price = item.price * 1
        }).catch(err => {

          // this.errorMessage = err

          // if (err) {
          //   this.errorText = err.response.request.response
          //   this.errorURL = err.response.request.responseURL
          // }
        })

    },

    voidItem(item) {

      item.status = 'refunded'


      axios.put('/api/sales/voidTransaction/' + item.customer_id, { item: item })
        .then(response => {

          this.calculateTotal(item)
          //item.price = -item.price

        })
        .catch(err => {
          // this.errorMessage = err
          // if (err) {
          //   this.errorText = err.response.request.response
          //   this.errorURL = err.response.request.responseURL
          // }
        })

    },

    undoVoidItem(item) {

      item.status = 'paid'

      axios.put('/api/sales/undoVoidTransaction/' + item.customer_id, { item: item })
        .then(response => {

          this.calculateTotal(item)
          //item.price = item.price * 1
        })
        .catch(err => {
          // this.errorMessage = err
          // if (err) {
          //   this.errorText = err.response.request.response
          //   this.errorURL = err.response.request.responseURL
          // }
        })
    },

    changePaymentMethod(item) {



      this.savingPaymentMethod = true

      axios.put('/api/customers/changePaymentMethod/' + item.customer_id, { item: item })
        .then(response => {

          this.savingPaymentMethod = false
          //this.calculateTotal(item)
        }).catch(err => {

          // this.errorMessage = err
          // if (err) {
          //   this.errorText = err.response.request.response
          //   this.errorURL = err.response.request.responseURL
          // }
        })

    },

    calculateTotal(item) {

      const index = Object.assign(this.$store.state.transactions[index], item).indexOf(item)
      Object.assign(this.$store.state.transactions[index], item)

      const total = item.status == 'refunded' ? this.total + this.price : this.total - this.price
      //const items = this.items
      //Object.assign(items[index], item)

      //const items = this.items
      console.log("item b4 emiting price", item.price)
      console.log("items b4 emiting ", items)

      //const total = this.sum(items, 'price')

      this.$emit('reCalculateTotal', item.price)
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