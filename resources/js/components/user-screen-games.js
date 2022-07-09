Vue.component('crystal-user-screen-games', {
    props: ['user'],
    template: `
        <div class="corpo container">
            <header class="row">
                <h3>
                    Lista de Games
                    <span class="subtitulo">Seus games na Final Fantasy Crystal</span>
                </h3>
            </header>
            <section class="crystal-form">
                <div class="game-list" v-if="!loader">
                    <div v-if="lista.length > 0">
                        <div class="box-profile">
                            <div class="header">
                                <div class="title">Game</div>
                                <div class="icones">
                                    Listas
                                </div>
                            </div>
                        </div>
                        <div class="box-profile" v-for="game in lista">
                            <div class="box-game" :style="'background-image:url(' + game.capa + ')'"></div>
                            <div class="title"><a :href="site_url() + 'games/' + game.url + '/'">{{ game.title }}</a></div>
                            <div class="icones">
                                <i v-on:click="game.listas.includes('1') ? save('delete', game.id, 1, $event) : save('add', game.id, 1, $event)" :class="['bi bi-gift-fill', game.listas.includes('1') ? 'selecionado' : '']" data-bs-toggle="tooltip" :title="game.listas.includes('1') ? 'Remover de Desejo' : 'Adicionar em Desejo'" data-bs-placement="top"></i>
                                <i v-on:click="game.listas.includes('2') ? save('delete', game.id, 2, $event) : save('add', game.id, 2, $event)" :class="['bi bi-collection-fill', game.listas.includes('2') ? 'selecionado' : '']" data-bs-toggle="tooltip" :title="game.listas.includes('2') ? 'Remover da Coleção' : 'Adicionar na Coleção'" data-bs-placement="top"></i>
                                <i v-on:click="game.listas.includes('3') ? save('delete', game.id, 3, $event) : save('add', game.id, 3, $event)" :class="['bi bi-heart-fill', game.listas.includes('3') ? 'selecionado' : '']" data-bs-toggle="tooltip" :title="game.listas.includes('3') ? 'Remover dos Favoritos' : 'Adicionar aos Favoritos'" data-bs-placement="top"></i>
                                <i v-on:click="game.listas.includes('4') ? save('delete', game.id, 4, $event) : save('add', game.id, 4, $event)" :class="['bi bi-flag-fill', game.listas.includes('4') ? 'selecionado' : '']" data-bs-toggle="tooltip" :title="game.listas.includes('4') ? 'Remover dos Zerados' : 'Adicionar aos Zerados'" data-bs-placement="top"></i>
                            </div>
                        </div>
                    </div>
                    <div :class="['alerta', message.type]" v-else>
                        {{message.text}}
                        <i class="bi bi-check-circle alerta-icone" v-if="message.type == 'success'"></i>
                        <i class="bi bi-exclamation-triangle alerta-icone" v-if="message.type == 'error'"></i>
                        <i class="bi bi-info-circle alerta-icone" v-if="message.type == 'info'"></i>
                    </div>
                </div>
                <div v-else>
                    <i class="bi bi-disc faster-spin"></i>
                </div>
            </section>
        </div>
    `,
    data() {
        return {
            message:{
                text: '',
                type: 'info'
            },
            lista:[],
            loader:true
        }
    },
    methods: {
        init() {
            console.log('this.user', this.user)
            var self = this;
            axios.get(crystalApi() + 'crystal/user/games/')
            .then(function (response) {
                if(response.data.success !== undefined && response.data.success == true){
                    self.lista = [];
                    if(response.data.games !== undefined){
                        Object.entries(response.data.games).forEach(([key, value]) => {
                            self.lista.push(value);
                        });
                        // self.games.push(response.data.games);
                        self.activateTooltip();
                    }
                }
                self.loader = false;
                if(self.lista.length == 0){
                    self.message.text = 'Você ainda não adicionou nenhum game nas suas listas.'
                }
                console.log('self.games', self.lista, response.data);
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
        },
        save(type, game, lista, e){
            var self = this;
            var data    = new FormData();
            e.target.classList.remove('bi-gift-fill', 'bi-collection-fill', 'bi-heart-fill', 'bi-flag-fill');
            e.target.classList.add('fas', 'bi-disc', 'faster-spin');
            data.append('type', type);
            data.append('game', game);
            data.append('list', lista);
            // if(obj.selected){
            //     obj.selected = false;
            // }else{
            //     obj.selected = true;
            // }
            self.hideTooltips();
            axios.post(crystalApi() + 'crystal/user/games/', data)
            .then(function (response) {
                console.log('response.data', response.data);
                if(response.data.success !== undefined && response.data.success == true){
                    self.init();
                }
                self.loader = false;
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
        },
        hideTooltips(){
            // var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            // var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            //     var tooltip = new bootstrap.Tooltip(tooltipTriggerEl, {
            //         sanitizeFn: function (content) {
            //           return DOMPurify.sanitize(content)
            //         }
            //     });
            //     tooltip.hide();
            // });
        },
        activateTooltip(){
            // this.hideTooltips();
            // this.$nextTick(() => {
            //     var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            //     var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            //         return new window.bootstrap.Tooltip(tooltipTriggerEl)
            //     });
            // });
        }
    },
    mounted() {
        this.init();
        this.activateTooltip();
        // this.screen = this.tela;

    }
});