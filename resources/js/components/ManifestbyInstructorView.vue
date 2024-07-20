<template>
    <div>

        <v-data-table :headers="headers" :items="formattedFlights">

        </v-data-table>

    </div>
</template>

<script>
export default {
    props: ['flights'],

    computed : {
        instructorNames() {
            return this.$store.getters.activeInstructors.map(instructor => instructor.name.toUpperCase())
        },


        formattedFlights() {
            return this.flights.map(flight => {
                let transformedFlight = { ...flight }

                flight.assigned_jumps.forEach(assignedJump => {
                    transformedFlight[assignedJump.instructorName] = `${assignedJump.code} - ${assignedJump.fullName}`
                });
                // Remove the 'assigned_jumps' property from the transformed flight
                delete transformedFlight.assigned_jumps
                return transformedFlight
            });
        },
        headers() {

            let allHeadears = this.getHeaders(this.formattedFlights)
            const listHeaders = ['NUMBER'].concat(this.instructorNames)
            return allHeadears.filter(header => listHeaders.includes(header.text))
        }

    }

}
</script>
