<template>
     <div>
     	<v-list v-for="item in items" :key="item.id">
     	                                 <template v-if="item.category === 'addons'">
     	                                       <v-list-item 
     	
     	                                       >
     	                                         {{ item.name }} ${{item.price}}
     	                                       </v-list-item>
     	                                     </template>
     	                     
     	                                     <template v-else-if="item.category === 'merch'">
     	                                       <v-list-item 
     	                                         >
     	                                           
     	                                           {{item.name}} | {{item.m_l}} | {{item.colour}} | {{item.size}} ${{item.price}}
     	                                           <v-list-item-avatar>
     	                                             <v-avatar  
     	                                               small class="red--text"
     	                                               tile
     	                                             >
     	                                               <v-icon>mdi-delete-forever</v-icon>
     	                                             </v-avatar>
     	                                           </v-list-item-avatar>
     	                                         </v-list-item>
     	                                     </template>
     	
     	                                     <template v-else-if="item.category === 'tips'">
     	                                       <v-list-item 
     	                                         >
     	                                           
     	                                           {{ item.name }} {{ item.notes }} ${{item.price}}
     	                                         </v-list-item>
     	                                     </template>
     	
     	                                     <template v-else-if="item.category === 'split'">
     	                                       <v-list-item 
     	                                         >
     	                                           
     	                                           {{ item.name }} ${{item.price}}
     	                                         </v-list-item>
     	                                     </template>
     	                               </v-list>
     </div>
</template>

<script>

export default {
	props : ['items']


}
</script>

<style>

</style>