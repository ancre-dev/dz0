<template>
    <v-main class="pa-2" fluid>

        <v-toolbar flat>

            <v-spacer></v-spacer>
            <RangePicker @reloadData="loadData" :range="selectedRange" />
        </v-toolbar>

        <v-row>

        </v-row>
        <!-- {{ wages_report }} -->
        <v-data-table hide-default-footer :headers="headers" :items="wages_report" :items-per-page="-1" class="elevation-1">
            <template v-slot:item.actions="{ item }">


            </template>
            <template v-slot:item.startDate="{ item }">
                <span>
                    {{ new Date(item.startDate).toLocaleString("en-AU", {
                        timeZone: "UTC", weekday: 'short', month: 'short',
                        day: 'numeric'
                    }) }}</span> -
                <span>
                    {{ new Date(item.endDate).toLocaleString("en-AU", {
                        timeZone: "UTC", weekday: 'short', year: 'numeric',
                        month: 'short', day: 'numeric'
                    }) }}</span>

            </template>
            <template v-slot:item.amount_paid="props">

                <v-edit-dialog :return-value.sync="props.item.amount_paid" @save="addIndex(props.item)"
                    @open="edit(props.item)">
                    {{ props.item.amount_paid }}
                    <template v-slot:input>
                        <v-text-field v-model="props.item.amount_paid" label="Edit" single-line
                            type="number"></v-text-field>
                    </template>
                </v-edit-dialog>
            </template>

            <template v-slot:item.detail="props">
                <v-edit-dialog :return-value.sync="props.item.detail" @open="edit(props.item)" @save="save">
                    {{ props.item.detail }}
                    <template v-slot:input>
                        <v-text-field v-model="props.item.detail" label="Reason for pay over or under"></v-text-field>
                    </template>
                </v-edit-dialog>
            </template>
        </v-data-table>

        <v-row>
            <v-col>
                <v-subheader>Staff Tips</v-subheader>
                <div class="auto-grid">
                    <v-data-table hide-default-footer :headers="tipsHeaders" :items="staff_tips" :items-per-page="-1">
                        <template v-slot:item.created_at="{ item }">
                            <span>
                                {{ new Date(item.created_at).toLocaleString("en-AU", {
                                    timeZone: "UTC", weekday: 'short', month: 'short',
                                    day: 'numeric'
                                }) }}</span>
                        </template>
                        <template v-slot:item.amount="{ item }">
                            <span>${{ item.amount }} </span>
                        </template>
                    </v-data-table>
                    <!-- {{ totals }} -->
                    <v-data-table hide-default-footer :headers="totalsHeaders" :items="totals" :items-per-page="-1">

                    </v-data-table>
                </div>
            </v-col>
        </v-row>



    </v-main>
</template>

<script>
import { mapState } from 'vuex'
import RangePicker from '../components/RangePicker.vue'

export default {
    props: ['range'],
    components: { RangePicker },
    data() {
        return {
            //range : [],
            headers: [
                { text: '', value: 'data-table-expand' },
                { text: 'Dates', align: 'start', sortable: true, value: 'startDate', },
                { text: 'Name', align: 'start', sortable: true, value: 'user.name', },
                { text: 'Jumps', align: 'start', sortable: true, value: 'jumps', },
                { text: 'Packs', align: 'start', sortable: true, value: 'packs' },
                { text: 'Loads', align: 'start', sortable: true, value: 'flights' },
                { text: 'Hrs', align: 'start', sortable: true, value: 'hrs' },
                { text: 'WC', align: 'start', sortable: true, value: 'wc' },
                { text: 'lb/wc', align: 'start', sortable: true, value: 'wc2' },
                { text: 'Tips', align: 'start', sortable: true, value: 'tips' },
                { text: 'Tips -3%', align: 'start', sortable: true, value: 'tips_cc' },
                { text: 'Owed', align: 'start', sortable: true, value: 'amount_owed' },
                { text: 'Paid', align: 'start', sortable: true, value: 'amount_paid' },
                { text: 'Over or Under', align: 'start', sortable: true, value: 'over_under' },
                { text: 'Detail', align: 'start', sortable: true, value: 'detail' },
                { text: '', align: 'start', sortable: true, value: 'actions' },
            ],

            totalsHeaders: [
                { text: 'Total', value: '1' },
                { text: 'T/3', value: '3' },
                { text: 'T/4', value: '4' },
                { text: 'T/5', value: '5' },
            ],
            datePicker: false,
            dialog: false,
            editedIndex: -1,
            editedIndexes: [],
            valid: true,
            lazy: true,
            isEditing: null,
            editedItem: {
                startDate: '',
                endDate: '',
                wages: []
            },
            loadingForm: true,


            nameRules: [
                v => !!v || 'Name is required',
            ],

        }
    },

    mounted() {
        // if( this.wages_reports.length == 0 )

        let r = this.range.split('_')

        this.$store.dispatch('fetchWagesReportsbyRange', {
            range: r
        })

        this.$store.dispatch('fetchStaffTips', {
            range: r
        })
    },



    computed: {
        ...mapState(['wages_reports', 'wagesbyrange', 'staff_tips']),

        wages_report() {
            return this.wages_reports.map(w => {
                w.tips_cc = (w.tips * .97).toFixed(2)
                return w
            })
        },

        totals() {
            let dividedBy = [1, 3, 4, 5],
                total = this.sum(this.staff_tips, 'amount'),
                amounts = [1, 0.97];



            const array_totals = []


            amounts.forEach(a => {
                const totals = {}
                let calc = a * total

                dividedBy.forEach(e => {

                    totals[e] = (calc / e).toFixed(2)

                })

                array_totals.push(totals)
            })


            return array_totals



        },

        selectedRange() {
            return this.range.split('_')
        },

        dateRangeText() {
            return this.range.join(' to ')

        },

        formHeaders() {
            return this.getHeaders(this.wagesbyrange)
        },

        reportHeaders() {
            return this.getHeaders(this.wages_report)
        },

        tipsHeaders() {
            return this.getHeaders(this.staff_tips)
        },
        // totalsHeaders() {
        //     return this.getHeaders(this.totals)
        // }

    },


    watch: {

        dialog(val) {
            val || this.close()
        },

        range(val) {


            if (val.length == 2) { //if the two dates have been selected

                this.loadFormData(val)
                //this.reloadData(val)
                this.datePicker = false
                this.loadingForm = false

            }
        }
    },

    methods: {


        addIndex(item) {

            // this.editedIndexes.push(this.wagesbyrange.indexOf(item))

            item.over_under = parseInt(item.amount_paid) - item.amount_owed


            if (this.editedIndex > -1) {

                this.save()

            }

        },



        loadFormData(range) {

            this.editedItem.startDate = range[0]
            this.editedItem.endDate = range[1]

            this.$store.dispatch('fetchWagesbyRange', {
                range: range
            })

            this.dialog = true
        },


        loadData(range) {

            this.$store.dispatch('fetchWagesReportsbyRange', {
                range: range

            })

            this.$store.dispatch('fetchStaffTips', {
                range: range
            })

        },

        edit(item) {
            this.editedIndex = this.wages_reports.indexOf(item)
            //this.editedItem = Object.assign({}, item)
            this.editedItem = this.wages_reports[this.editedIndex]
            //this.dialog = true
        },

        close() {
            this.dialog = false
            this.$nextTick(() => {
                this.editedItem = Object.assign({}, this.defaultItem)
                this.editedIndex = -1

            })
        },


        save() {

            if (this.editedIndex > -1) {

                axios.put('/api/wages_reports/' + this.editedItem.id, this.editedItem)
                    .then(response => {
                        // Object.assign(this.wages_reports[this.editedIndex], this.editedItem)
                        this.close()

                    })
                    .catch(err => {
                        console.log(err)
                    })


            } else {

                this.editedItem.wages = this.wagesbyrange

                axios.post('/api/wages_reports', this.editedItem)
                    .then(response => {

                        //this.$store.dispatch('fetchWagesReportsbyRange')
                        //  this.wages_reports.push(this.editedItem)
                        this.wages_reports = response.data

                        this.close()

                    })
                    .catch(err => {
                        console.log(err)
                    })

            }

        },

        updateStatus(item) {

            this.editedIndex = this.wages_reports.indexOf(item)
            this.editedItem = Object.assign({}, item)

            axios.put('/api/wages_reports/updateStatus/' + this.editedItem.id, this.editedItem)
                .then(response => {

                    this.close()

                })
                .catch(err => {
                    console.log(err)
                })
        },


        deleteReport(id) {

            confirm('Are you sure you want to delete this Report? This action can not be undone') &&

                axios.delete('/api/wages_reports/' + id)
                    .then(response => {

                        const index = this.wages_reports.map(function (f) { return f.id }).indexOf(id)

                        this.$store.state.wages_reports.splice(index, 1)
                    })
                    .catch(err => {
                        console.log(err)
                    })
        }
    }
}
</script>