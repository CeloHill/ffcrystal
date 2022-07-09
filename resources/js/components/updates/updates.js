Vue.component('crystal-updates', {
    props: ['tela'],
    template: `
        <section class="atualizacoes" v-on:mouseover="show()" v-on:mouseleave="mostrar=false">
            <span class="qtd" v-if="unread > 0">{{ unread }}</span>
            <i class="bi bi-menu-down"></i>
            <div class="lista-ajax-updates" v-show="mostrar">
                <header>
                    <span>
                        <i class="bi bi-menu-down" style="margin-right: 5px;"></i> Atualizações...
                    </span>
                    <i class="bi bi-x close" v-on:click="mostrar=false"></i>
                </header>
                <div class="bloco-scroll">
                    <ul v-if="lista.length > 0">
                        <li v-for="item in lista">
                            <a :href="item.link">
                                <figure v-if="item.img">
                                    <img :src="item.img">
                                </figure>
                                <span class="icone-block" v-else>
                                    <i :class="item.icon"></i>
                                </span>
                                <div class="message-block">
                                    <div  v-html="item.mensagem"></div>
                                    <div class="data" v-html="item.data"></div>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div v-else class="message-no-update"> Nenhuma atualização encontrada</div>
                </div>
            </div>                            
        </section>
    `,
    data() {
        return {
            mostrar: false,
            screen: 'edit',
            newLoad: false,
            unread: 0,
            lista: [
                // {
                //     message:'Spencer se cadastrou na Final Fantasy',
                //     link:'http://www.google.com.br',
                //     img:'',
                //     icon:''
                // },
            ],
        }
    },
    methods: {
        show(){
            var self = this;
            this.mostrar = true;
            if(self.newLoad){
                axios.get(crystalApi() + 'crystal/readUpdates/')
                .then(function (response) {
                    self.newLoad = false;
                    self.loader = false;
                })
                .catch(function (error) {
                    console.log(error);
                    self.newLoad = false;
                    self.loader = false;
                });
            }
        },
        init(){
            var self = this;
            axios.get(crystalApi() + 'crystal/updates/')
            .then(function (response) {
                self.loader = false;
                self.newLoad = true;
                self.unread = response.data.total;
                self.lista = response.data.lista;
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
        }
    },
    mounted() {
        this.init();
    }
});