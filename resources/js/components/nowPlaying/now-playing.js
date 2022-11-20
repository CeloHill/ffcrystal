Vue.component('crystal-now-playing', {
    props: ['tela'],
    template: `
    <section :class="['now-playing', game.selecionado ? 'playing' : '']" v-on:mouseover="mostrar=true" v-on:mouseleave="mostrar=false">
        <i class="bi bi-controller"></i>
        <article class="now-playing-box" v-show="mostrar">
            <div class="bloco-interno">
                <header>
                    <span>
                        <i class="bi bi-controller" style="margin-right: 5px;"></i> Now Playing...
                    </span>
                    <i class="bi bi-x close" v-on:click="mostrar=false"></i>
                </header>
                <div class="game-np-selecionado link-dark-background" v-if="game.selecionado">
                    <a :href="[game.selecionado.url.indexOf('http') === 0 ? game.selecionado.url : site_url() + 'games/' + game.selecionado.url + '/']"><figure class="icone-game-titulo"><img :src="site_url() + 'resources/images/ff-icones/' + game.selecionado.id + '.png'"></figure> {{game.selecionado.title}}</a> <i class="bi bi-eraser" v-on:click="remove"></i>
                </div>
                <div class="crystal-form" v-else>
                    <div class="bloco-form campo" style="border: 0; position: relative;">
                        <div class="bloco-in">
                            <div class="label">O que você está jogando?</div>
                            <div class="field-button">
                                <vue-multiselect 
                                    ref="fieldSex"
                                    v-model="game.selecionado" 
                                    :options="lista"
                                    :placeholder="'Selecione um game'"
                                    :tag-placeholder="''"
                                    :searchable="true"
                                    :multiple="false"
                                    :close-on-select="true"
                                    :taggable="false"
                                    :loading="loader"
                                    :label="'title'"
                                    :track-by="'id'"
                                    @onChange="save"
                                    @remove="onRemove"
                                    @select="save"
                                    @search-change="getRows"
                                    :selectLabel="'Selecionar'"
                                    :selectedLabel="'Selecionado'"
                                    :deselectLabel="'Remover'">
                                </vue-multiselect>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>                                             
    </section>
    `,
    data() {
        return {
            mostrar: false,
            screen: 'edit',
            game: {
                selecionado: '',
                value: ''
            },
            lista:[],
            user: [],
            loader:false
        }
    },
    methods: {
        save(query){
            this.game.selecionado = query;
            axios.post(crystalApi() + 'crystal/nowPlaying/' + this.game.selecionado.id + '/')
            .then(function (response) {
                self.loader = false;
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
            console.log('selected')
        },
        remove(){
            var self = this;
            axios.delete(crystalApi() + 'crystal/nowPlaying/')
            .then(function (response) {
                self.loader = false;
                self.game.selecionado = '';
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
        },
        getRows(query){
            if(query.length > 0){
                var self = this;
                // var data = new FormData();
                //     data.append('q', query);
                //     data.append('area', 'Games');
                this.loader = true;
                console.log('query', query)
                axios.post(crystalApi() + 'crystal/context/search/games/', {"q": query, "area": "Games"})
                .then(function (response) {
                    self.lista   = response.data;
                    self.loader = false;
                })
                .catch(function (error) {
                    console.log(error);
                    self.loader = false;
                });
            }
        },
        onChange(){

        },
        onRemove(){

        },
        onSelect(){

        },
        init(){
            var self = this;
            axios.get(crystalApi() + 'crystal/nowPlaying/')
            .then(function (response) {
                self.loader = false;
                self.game.selecionado = response.data.game;
                console.log('self.game.selecionado', self.game.selecionado);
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