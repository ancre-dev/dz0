<template>
    <div>
    	    <v-chip label v-if="status == 0" color="indigo darken-4" text-color="#FFFFFF">
    	    Cancelled Airport
    	    </v-chip>
    	    <v-chip label v-if="status == 2" color="green" text-color="#FFFFFF">
    	    READY
    	    </v-chip>
    	    <v-chip label v-if="status == 3" color="blue lighten-1">
    	    In Progress
    	    </v-chip>
    	    <v-chip label v-if="status == 4" color="green lighten-5" text-color="light-green darken-4">
    	    Landed
    	    </v-chip>
    </div>
</template>

<script>
export default {
	props : ['status'],
	data: () => ({
      
      options : [
                
                { id : 0, text: "Cancelled DZ/Weather", color : "indigo darken-4" },
                { id : 2, text: "READY", color : "green"},
                { id : 3, text: "In Progress", color : "blue lighten-1" },
                { id : 4, text: "Landed", color : "green lighten-5"},
                ] 
    }),

    methods : {

    	getStatus(val) {//para poner el color

            const index = this.options.map(function (s) { return s.id; }).indexOf(val);
            return this.options[index]

          },
    }

	

}
</script>

<style>

</style>