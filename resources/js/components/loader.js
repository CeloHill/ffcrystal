Vue.component('crystal-loader', {
    props: ['color'],
    template: `
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    `,
    data() {
        return {
        }
    },
    methods: {
    },
    mounted() {
    }
});