<template>
	<v-form @submit.prevent="save"
                v-model="valid">
     <v-text-field
        v-model="search"
        append-icon="mdi-magnify"
        label="Search"
        single-line
        hide-details
      ></v-text-field>

    </v-form>

    <v-data-table
        :headers="headers"
        :items="jumps"
        :items-per-page="10"
        class="elevation-1"
        :loading="loaded"
      >
      	<template v-slot:item.actions="{ item }">

            <v-btn small class="ma-2 success" @click="edit(item)">
              <v-icon left>mdi-pencil</v-icon> Check-in
            </v-btn>
            <!-- <v-btn small class="ma-2" @click="cancelJump(item)">
              <v-icon left>mdi-cancel</v-icon> Cancel
            </v-btn> -->
        </template>
      </v-data-table>



</template>
<script>
  export default {
    data: () => ({
      //drawer: null,
      valid : true,
      search: '',
    })
  }
</script>