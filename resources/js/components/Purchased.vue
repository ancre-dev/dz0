<template>
     <div> 
     	<v-list v-for="item in items" :key="item.id" class="purchased">
     	                                 <v-list-item :class="{ voided : item.paymentStatus !== 'paid' }">
     	                                 	<!-- {{item}} -->
     	                                 	<template v-if="item.category === 'addons' || item.category === 'ow'">
     	                                 	      <v-list-item-content 
     	                                 	     	
     	                                 	      >
     	                                 	        {{item.notes}} ${{item.price}} 
     	                                 	      </v-list-item-content>
     	                                 	    </template>
     	                                 	     	                     
     	                                 	    <template v-else-if="item.category === 'merch'">
     	                                 	      <v-list-item-content 
     	                                 	        >
     	                                 	          
     	                                 	          {{item.notes}}  {{item.m_l}}  {{item.colour}}  {{item.size}} ${{item.price}}
     	                                 	          
     	                                 	        </v-list-item-content>
     	                                 	    </template>
     	                                 	     	
     	                                 	    <template v-else-if="item.category === 'tips'">
     	                                 	      <v-list-item-content 
     	                                 	        >
     	                                 	          
     	                                 	          {{ item.name }} {{ item.notes }} ${{item.price}}
     	                                 	        </v-list-item-content>
     	                                 	    </template>
     	                                 	     	
     	                                 	    <template v-else-if="item.category === 'split'">
     	                                 	      <v-list-item-content 
     	                                 	        >
     	                                 	          
     	                                 	          {{ item.notes }} ${{item.price}}
     	                                 	        </v-list-item-content>
     	                                 	    </template>
     	                                 	    
     	                                 	    <v-list-item-avatar>

     	                                 	            <v-avatar  v-if="item.paymentStatus === 'paid'"
     	                                 	              tile
     	                                 	            >
     	                                 	              <v-btn v-if="item.category != 'ow' && item.category != 'pckg' && item.category != 'split'" icon class="red--text"><v-icon>mdi-delete-forever</v-icon></v-btn>
     	                                 	            </v-avatar>
     	                                 	          </v-list-item-avatar>
     	                                 </v-list-item>
     	                               </v-list>
     </div>
</template>
<style> .purchased.v-list{ padding : 0 }
.voided { text-decoration: line-through; }
 </style>

<script>

export default {
	props : ['items'],







}
</script>

<style>

</style>