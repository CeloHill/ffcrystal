Vue.component('crystal-add-game-list', {
    props: ['game'],
    template: `
    <li class="addbt crystal-add-game-list logged" v-on:mouseover="mouseover" v-on:mouseleave="mouseleave" data-bs-toggle="tooltip" data-bs-placement="top" title="Adicionar a lista">
        <span class="selecionado">
            <span class="bloco"> 
                <i class="bi bi-controller" v-if="selecionado == ''"></i>
                <i class="bi bi-heart-fill" v-if="selecionado == 1"></i>
                <i class="bi bi-gift-fill" v-if="selecionado == 2"></i>
                <i class="bi bi-flag-fill" v-if="selecionado == 3"></i>
                <i class="bi bi-collection-fill" v-if="selecionado == 4"></i>
            </span>
        </span>
        <div :class="['opts-list', mostrar ? 'show' : '']">
            <span v-on:click="!item.disabled ? select(item) : ''" :class="['block-opt-gl', item.selected ? 'selecionado' : '', item.disabled ? 'disabled' : '']" v-for="item in lista">
                <i :class="item.icon"></i>
                <i class="bi bi-check2 icon-checked"></i>
                <i class="bi bi-x icon-checked-remove"></i>
                <span class="list-name">{{ item.name }}</span>
            </span>
        </div>
    </li>
    `,
    data() {
        return {
            selecionado: '',
            tooltip: 'Adicionar a lista',
            loader:false,
            lista: [],
            mostrar:false,
        }
    },
    methods: {
        mouseover(){
            this.mostrar = true;
        },
        mouseleave(){
            this.mostrar = false;
        },
        select(obj){
            if(obj.selected){
                this.save('delete', obj);
            }else{
                this.save('add', obj);
            }
        },
        setTooltip(){
            var retorno = 'Adicionar à lista';
            if(this.selecionado == 1){
                retorno = 'Meu Favorito';
            }else if(this.selecionado == 2){
                retorno = 'Desejo Ter';
            }else if(this.selecionado == 3){
                retorno = 'Já terminei';
            }else if(this.selecionado == 4){
                retorno = 'Na minha coleção';
            }
            this.tooltip = retorno;
        },
        save(type, obj){
            var self = this;
            var data    = new FormData();
            data.append('type', type);
            data.append('game', this.game);
            data.append('list', obj.id);
            // if(obj.selected){
            //     obj.selected = false;
            // }else{
            //     obj.selected = true;
            // }

            axios.post(crystalApi() + 'crystal/user/games/', data)
            .then(function (response) {
                console.log('response.data', response.data);
                if(response.data.success !== undefined && response.data.success == true){
                    if(type == 'add'){
                        obj.selected = true;
                    }else if(type == 'delete'){
                        obj.selected = false;
                    }
                }
                self.loader = false;
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
        },
        init(){
            var self = this;
            this.setTooltip();
            // axios.get(crystalApi() + 'crystal/user/games/')
            var data    = new FormData();
            data.append('game', this.game);

            axios.post(crystalApi() + 'crystal/getUsersGamesLists/', data)
            .then(function (response) {
                self.lista = response.data;
                self.loader = false;
                self.activateTooltip();
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
        },
        confirm(){
            this.$emit('onConfirm', this);
        },
        activateTooltip(){
            this.$nextTick(() => {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                });
            });
        }
    },
    mounted() {
        this.setTooltip();
        this.init();
        this.activateTooltip();
    }
});