<template>
	<div>
		<v-badge
          color="blue"
          content="6"
        >
        <v-btn @click="landedLoadsSheet = true"><v-icon>mdi-airplane</v-icon> Landed Loads</v-btn>
        </v-badge>
		
		
		    <v-bottom-sheet v-model="landedLoadsSheet">
	
		      <v-list>
		        <v-subheader>Landed Loads</v-subheader>
		        <v-list-item 
		          v-for="f in landedloads"
		          :key="f.number"
		          @click="landedLoadsSheet = false"
		        >
		          <v-list-item-avatar>
		            <v-avatar 
		              size="32px"
		              tile
		            >
		              <!-- <img
		                :src="`https://cdn.vuetifyjs.com/images/bottom-sheets/${tile.img}`"
		                :alt="tile.title"
		              > -->dkdkdkd
		            </v-avatar>
		          </v-list-item-avatar>
		          <v-list-item-title>LOAD {{ f.number }}</v-list-item-title>
		        </v-list-item>
		      </v-list>
		    </v-bottom-sheet>
	</div>
  
</template>

<script>


  export default {
    data: () => ({

      tiles: [
        { img: 'keep.png', title: 'Keep' },
        { img: 'inbox.png', title: 'Inbox' },
        { img: 'hangouts.png', title: 'Hangouts' },
        { img: 'messenger.png', title: 'Messenger' },
        { img: 'google.png', title: 'Google+' },
      ],
    }),

    computed : {

    	...mapState(['flights']),
    
    	landedloads () {

              return this.fligths.filter((el) => { 

                return el.status == 4
              })

            },
    }
  }
</script>