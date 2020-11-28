<template>
  <v-row>
    <v-col
      cols="12"
      sm="6"
    >
      <v-date-picker
        v-model="getDefaultWeek"
        range
        :first-day-of-week="4"
        :no-title="true"
      ></v-date-picker>
    </v-col>
    <v-col
      cols="12"
      sm="6"
    >
      <v-text-field
        v-model="dateRangeText"
        label="Select a week"
        prepend-icon="mdi-calendar"
        readonly
        
      ></v-text-field>
      model: {{ dates }}
    </v-col>
  </v-row>
</template>

<script>
  Date.prototype.yyyymmdd = function() {
  var mm = this.getMonth() + 1; // getMonth() is zero-based
  var dd = this.getDate();

  return [this.getFullYear(),
          (mm>9 ? '' : '0') + mm,
          (dd>9 ? '' : '0') + dd
         ].join('-');
};

  export default {

    data: () => ({
      dates: ['2020-11-19', '2019-09-25'],
    }),

    computed: {
      dateRangeText () {
        return this.dates.join(' ~ ')
      },

      getDefaultWeek() {
        var now = new Date(),
         daysAfterLastThursday = (-7 + 4) - now.getDay(), // 7 = number of days in week, 4 = the thursdayIndex (0= sunday)
         currentMs = now.getTime(),
         lastThursday = new Date(currentMs + (daysAfterLastThursday * 24 * 60 * 60 * 1000)),
         endRange = new Date();
         
         endRange.setDate(lastThursday.getDate() + 6);
         

         return [lastThursday.yyyymmdd(), endRange.yyyymmdd()]
    },

    methods : {

      
      }
    }
  }
</script>