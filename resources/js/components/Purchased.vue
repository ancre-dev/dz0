<template>
     <div> 
     	<v-list v-for="item in items" :key="item.id">
     	                                 <v-list-item>
     	                                 	{{item}}
     	                                 	<template v-if="item.category === 'addons'">
     	                                 	      <v-list-item-content 
     	                                 	     	
     	                                 	      >
     	                                 	        {{item.notes}} ${{item.price}} 
     	                                 	      </v-list-item-content>
     	                                 	    </template>
     	                                 	     	                     
     	                                 	    <template v-else-if="item.category === 'merch'">
     	                                 	      <v-list-item-content 
     	                                 	        >
     	                                 	          
     	                                 	          {{item.notes}} | {{item.m_l}} | {{item.colour}} | {{item.size}} ${{item.price}}
     	                                 	          
     	                                 	        </v-list-item-content>
     	                                 	    </template>
     	                                 	     	
     	                                 	    <template v-else-if="item.category === 'tips'">
     	                                 	      <v-list-item-content 
     	                                 	        >
     	                                 	          
     	                                 	          {{ item.notes }} {{ item.notes }} ${{item.price}}
     	                                 	        </v-list-item-content>
     	                                 	    </template>
     	                                 	     	
     	                                 	    <template v-else-if="item.category === 'split'">
     	                                 	      <v-list-item-content 
     	                                 	        >
     	                                 	          
     	                                 	          {{ item.notes }} ${{item.price}}
     	                                 	        </v-list-item-content>
     	                                 	    </template>
     	                                 	    <v-list-item-content-avatar>
     	                                 	            <v-avatar  
     	                                 	              tile
     	                                 	            >
     	                                 	              <v-icon class="red--text">mdi-delete-forever</v-icon>
     	                                 	            </v-avatar>
     	                                 	          </v-list-item-content-avatar>
     	                                 </v-list-item>
     	                               </v-list>
     </div>
</template>

<script>

export default {
	props : ['items'],




}
</script>

<style>

</style>