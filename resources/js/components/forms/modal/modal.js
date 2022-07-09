Vue.component('crystal-modal', {
    props: ['titulo', 'mostrarFechar', 'confirmText'],
    template: `
    <div class="user-screen-block" v-if="mostrar">
        <div class="structure-modal">
            <h3>{{titulo}}<i class="bi bi-x icone-fechar" v-if="mostrarFechar !== false" v-on:click="fechar()"></i></h3>
            <div class="corpo_modal">
                <slot></slot>
            </div>
            <div class="botoes_modal">
                <span class="bt-confirm" v-on:click="confirm" v-html="confirmText == undefined ? 'Confirmar' : confirmText"></span>
            </div>
        </div>
    </div>
    `,
    data() {
        return {
            mostrar:false
        }
    },
    methods: {
        abrir(){
            this.mostrar = true;
        },
        fechar(){
            this.mostrar = false;
        },
        init(){

        },
        confirm(){
            this.$emit('onConfirm', this);
        }
    },
    mounted() {
    }
});