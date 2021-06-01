<template>
     <div> 
     	<v-list v-for="item in items" :key="item.id" class="purchased">

           <v-list-item v-if="isPast(item.pivot.created_at) && item.category != 'merch'" :class="item.pivot.paymentStatus">

            <v-list-item-content>

               <span class="credit">
                  <span v-if="item.category == 'pckg'">{{ item.code }}</span> 
                  <span v-else>{{ item.pivot.notes }}</span>
                 <span class="green--text">-${{item.price}}</span>
               </span>

               <small>Paid on {{new Date(item.pivot.created_at).toLocaleString("en-AU",  { timeZone : "UTC", weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}}</small>
               </v-list-item-content>


                    <v-list-item-content class="align-end green--text">
                         credit
                         <small>&nbsp;</small>
                       </v-list-item-content>
                       <v-list-item-content class="align-end">
                         {{ item.pivot.paymentStatus }}
                         <small>&nbsp;</small>
                       </v-list-item-content>


                    <v-list-item-content class="align-end">
                         {{ item.pivot.paymentMethod }}
                         <small>&nbsp;</small>
                       </v-list-item-content>

             
             <!--  <v-list-item-avatar v-if="item.pivot.paymentStatus === 'paid' && status >= 2">
                       <v-avatar 
                   tile
                 > 
                   <v-btn @click="voidItem(item)" v-if="item.category != 'ow' && item.category != 'pckg' && item.category != 'split'" icon><v-icon>mdi-cash-refund</v-icon></v-btn>
                 </v-avatar>
                   </v-list-item-avatar> -->

                    <!-- <v-list-item-avatar v-else-if="status == 1 || item.pivot.paymentStatus == 'pending'"
                   tile>
             
                      <v-avatar
                      > 
             <v-btn @click="deleteItem(item)" v-if="item.category != 'ow' && item.category != 'pckg' && item.category != 'split'" icon class="red--text"><v-icon>mdi-delete-forever</v-icon></v-btn>
                      </v-avatar>
                    </v-list-item-avatar> -->
           </v-list-item>


           <v-list-item v-else-if="!isPast(item.pivot.created_at)" :class="item.pivot.paymentStatus">

               
             <v-list-item-content v-if="item.category === 'merch'">
                      {{item.pivot.notes}}  {{item.m_l}}  {{item.colour}}  {{item.size}} ${{item.price}}
                       </v-list-item-content>
                       
                       
                     <v-list-item-content  v-else-if="item.category === 'tips'">
                       {{ item.name }} {{ item.pivot.notes }} ${{item.pivot.price}}
                       </v-list-item-content>
                       
               
                     <v-list-item-content v-else-if="item.category === 'split'">
                       {{ item.pivot.notes }} ${{item.pivot.price}}
                       </v-list-item-content>

                       
                    <v-list-item-content v-else>
               {{item.pivot.notes}} ${{item.pivot.price}}
                      </v-list-item-content>

                  
                       <v-list-item-content class="align-end">
                         {{ item.pivot.paymentStatus }}
                       </v-list-item-content>


                    <v-list-item-content class="align-end">
                         {{ item.pivot.paymentMethod }}
                       </v-list-item-content>

             
              <v-list-item-avatar v-if="item.pivot.paymentStatus === 'paid' && status >= 2">
                       <v-avatar 
                   tile
                 > 
                   <v-btn @click="voidItem(item)" v-if="item.category != 'ow' && item.category != 'pckg' && item.category != 'split'" icon><v-icon>mdi-cash-refund</v-icon></v-btn>
                 </v-avatar>
                   </v-list-item-avatar>
           </v-list-item>
      </v-list>
     </div>
</template>
<style> .purchased.v-list{ padding : 0;  }
.v-data-table__expanded__content .purchased.v-list { max-width: 85%; margin: auto; }
.voided .v-list-item__content, .canceled .v-list-item__content, .refunded .v-list-item__content { text-decoration: line-through; }
.pending .v-list-item__content { font-style: italic }
.deleted { display: none }
.credit { display: inline; }
 .v-list-item .credit span { display: inline }
 </style>
}


<script>

export default {
	props : ['items', 'customer_id', 'status'],

	methods : {


		voidItem(item) {


       const index = this.items.indexOf(item)

			 item.pivot.paymentStatus = 'canceled'

              // confirm('Are you sure you want to cancel this item?') && 
              axios.put('/api/customers/void/' + this.customer_id, { item : item })
                        .then( response => {

                          // console.log(response.data)
                            
                        })
                        .catch( err => {
                            console.log( err )
                        })
            
		},

		deleteItem(item) {

			const index = this.items.indexOf(item)
			item.pivot.paymentStatus = 'deleted'


              axios.put('/api/customers/void/' + this.customer_id, { item : item })
                        .then( response => {


                        this.items.splice(index, 1)
                        this.$emit('removefromBasket', item)

                        })
                        .catch( err => {
                            console.log( err )
                        })

		},

		removefromBasket(item) {
			this.$emit('removefromBasket', item)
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