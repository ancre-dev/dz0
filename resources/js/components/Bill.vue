<template>
     <div> 
     	<v-list v-for="item in items" :key="item.id" class="purchased">
  <!-- <template v-if="(item.category === 'addons') || ( item.category === 'ow')" :class="item.pivot.paymentStatus">
  	
 <v-list-item-content>
       {{item.pivot.notes}} ${{item.pivot.price}}
   </v-list-item-content>
  	
  </template> -->

           <v-list-item>
             <template v-if="item.category === 'merch'">
               
             <v-list-item-content 
                       >
                         
                      {{item.pivot.notes}}  {{item.m_l}}  {{item.colour}}  {{item.size}} ${{item.price}}
                         
                       </v-list-item-content>
               
                      </template>
                       
                       <template v-else-if="item.category === 'tips'">
                     <v-list-item-content 
                       >
                         
                       {{ item.name }} {{ item.pivot.notes }} ${{item.pivot.price}}
                       </v-list-item-content>
                      </template>
                       
                       <template v-else-if="item.category === 'split'">
               
                     <v-list-item-content>
                       {{ item.pivot.notes }} ${{item.pivot.price}}
                       </v-list-item-content>
                       
               
                      </template>
                      
                      <template v-else-if="isCredit(item.pivot.created_at)">
               <v-list-item-content class="credit">
               <sub>Credit:</sub> {{ item.code }} <span class="green--text dark">-${{item.price}}</span>
               </v-list-item-content>
               <v-list-item-content class="align-end">
                         {{ item.pivot.paymentMethod }}
                       </v-list-item-content>
                    </template>
             
                    <template v-else :class="item.pivot.paymentStatus">
                       
                    <v-list-item-content>
               {{item.pivot.notes}} ${{item.pivot.price}}
                      </v-list-item-content>
                       
                     </template>
             
                    <v-list-item-avatar v-if="item.pivot.paymentStatus === 'paid' && status >= 2">
                       <v-avatar 
                   tile
                 > 
                   <v-btn @click="voidItem(item)" v-if="item.category != 'ow' && item.category != 'pckg' && item.category != 'split'" icon><v-icon>mdi-cash-refund</v-icon></v-btn>
                 </v-avatar>
                   </v-list-item-avatar>
                    <v-list-item-avatar v-else-if="status == 1 || item.pivot.paymentStatus == 'pending'"
                   tile>
             
                      <v-avatar
                      > 
             <v-btn @click="deleteItem(item)" v-if="item.category != 'ow' && item.category != 'pckg' && item.category != 'split'" icon class="red--text"><v-icon>mdi-delete-forever</v-icon></v-btn>
                      </v-avatar>
                    </v-list-item-avatar>
           </v-list-item>
      </v-list>
     </div>
</template>
<style> .purchased.v-list{ padding : 0;  }
.v-data-table__expanded__content .purchased.v-list { max-width: 85%; margin: auto; }
.voided, .canceled { text-decoration: line-through; }
.deleted { display: none }
.v-list-item__content.credit { display: inline; }
 .v-list-item .credit span { display: inline; }

 </style>
}


<script>

export default {
	props : ['items', 'customer_id', 'status'],

	methods : {


    isCredit(transactionDate) {

      var today = new Date().yyyymmdd()
      today = new Date(today + "T00:00:00")

      transactionDate = new Date(transactionDate).yyyymmdd()
      transactionDate = new Date(transactionDate + "T00:00:00")
      console.log("today", today)
      console.log("transactionDate", transactionDate)
      return transactionDate.getTime() < today.getTime()

    },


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

                          // console.log(response.data)

                        this.items.splice(index, 1)
                        this.$emit('removefromBasket', item)

                        })
                        .catch( err => {
                            console.log( err )
                        })

		},

		removefromBasket(item) {
			this.$emit('removefromBasket', item)
		}
	}
}
</script>

<style>

</style>