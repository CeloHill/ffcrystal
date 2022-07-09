Vue.component('DatePicker', {
    props: ['model', 'field', 'format', 'label', 'noButtonNow', 'maxDate'],
    template: `
        <div style="width: 100%;">
            <vue-ctk-date-time-picker
                :format="format"
                formatted="ll"
                :onlyDate="true"
                :label="label"
                :noLabel="true"
                :inputSize="'sm'"
                :noButtonNow="noButtonNow"
                :maxDate="maxDate"
                v-model="model[field]">
             
            </vue-ctk-date-time-picker>
        </div>
    `,
    data() {
        return {
        }
    },
    methods: {
        init: function(){

        },
        update(){
        }
    },
    mounted() {
    }
});