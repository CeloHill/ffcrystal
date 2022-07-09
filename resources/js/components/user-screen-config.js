Vue.component('crystal-user-screen-config', {
    props: ['user'],
    template: `
        <div class="corpo container">
            <header class="row">
                <h3>
                    Configurações da conta
                    <span class="subtitulo">Controle sua conta na Final Fantasy Crystal</span>
                </h3>
            </header>
            <section class="crystal-form">
                <div :class="['alerta', message.type]" v-if="message.text.length > 0">
                    {{message.text}}
                    <i class="bi bi-check-circle alerta-icone" v-if="message.type == 'success'"></i>
                    <i class="bi bi-exclamation-triangle alerta-icone" v-if="message.type == 'error'"></i>
                    <i class="bi bi-info-circle alerta-icone" v-if="message.type == 'info'"></i>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <label>Receber Newsletters da Final Fantasy Crystal</label>
                    </div>
                    <div class="col-md-5">
                        <crystal-switch :model="configs.newsletter" prop="newsletter" @changeValue="switchValue"></crystal-switch>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <label>Permitir que outros usuários me adicionem como amigo</label>
                    </div>
                    <div class="col-md-5">
                        <crystal-switch :model="configs.beAddedByUsers" prop="beAddedByUsers" @changeValue="switchValue"></crystal-switch>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <label>Permitir ser encontrado em pesquisa</label>
                    </div>
                    <div class="col-md-5">
                        <crystal-switch :model="configs.beFoundBySearch" prop="beFoundBySearch" @changeValue="switchValue"></crystal-switch>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <label>Quem pode enviar mensagem privada</label>
                    </div>
                    <div class="col-md-5">
                        <div class="campo" style="margin-bottom:0">
                            <vue-multiselect 
                            ref="userConsoles"
                            v-model="configs.privateMessages" 
                            :options="options"
                            :placeholder="'Selecione uma opção'"
                            :tag-placeholder="''"
                            :multiple="false"
                            :close-on-select="true"
                            :taggable="false"
                            :label="'title'"
                            :track-by="'id'"
                            @onChange="onChange"
                            @remove="onRemove"
                            @select="onSelect"
                            :selectLabel="'Selecionar'"
                            :selectedLabel="'Selecionado'"
                            :deselectLabel="'Remover'"></vue-multiselect>
                        </div>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <label>Mostrar quando eu estiver online</label>
                    </div>
                    <div class="col-md-5">
                        <crystal-switch :model="configs.showOnline" prop="showOnline" @changeValue="switchValue"></crystal-switch>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <label>Executar automaticamente vídeos na página</label>
                    </div>
                    <div class="col-md-5">
                        <crystal-switch :model="configs.autoPlayVideos" prop="autoPlayVideos" @changeValue="switchValue"></crystal-switch>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <label>Enviar atualizações de games que eu sigo para o meu e-mail.</label>
                    </div>
                    <div class="col-md-5">
                        <crystal-switch :model="configs.gamesUpdatesByEmail" prop="gamesUpdatesByEmail" @changeValue="switchValue"></crystal-switch>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7">
                        <label>Desativar conta.</label>
                    </div>
                    <div class="col-md-5">
                        
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <button :class="['salvar', loader ? 'disabled' : '']" v-on:click="save()">
                            <span v-if="loader === false">Salvar</span>
                            <span v-if="loader === true"><i class="bi bi-disc faster-spin"></i></span>
                        </button>
                    </div>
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
            loader:false,
            options:[
                {
                    id: 1,
                    title: 'Todos usuários'
                },
                {
                    id: 2,
                    title: 'Somente amigos e amigos de amigos'
                },
                {
                    id: 3,
                    title: 'Somente amigos'
                },
                {
                    id: 4,
                    title: 'Ninguém'
                }
            ],
            configs:{
                privateMessages: null,
                newsletter: false,
                gamesUpdatesByEmail: false,
                beAddedByUsers: false,
                beFoundBySearch: false,
                showOnline: false,
                autoPlayVideos: false,
                disableAccount: false
            }
        }
    },
    methods: {
        switchValue(bool, prop){
            console.log(bool, prop)
            this.configs[prop] = bool;
        },
        save(){
            if(!this.loader){
                console.log('configs', this.configs);
                var self = this;
                var data = new FormData();
                    data.append('privateMessages', this.configs.privateMessages !== null ? this.configs.privateMessages.id : null);
                    data.append('newsletter', this.configs.newsletter);
                    data.append('gamesUpdatesByEmail', this.configs.gamesUpdatesByEmail);
                    data.append('beAddedByUsers', this.configs.beAddedByUsers);
                    data.append('beFoundBySearch', this.configs.beFoundBySearch);
                    data.append('showOnline', this.configs.showOnline);
                    data.append('autoPlayVideos', this.configs.autoPlayVideos);
                    data.append('disableAccount', this.configs.disableAccount);

                self.loader = true;
                axios.post(crystalApi() + 'crystal/user/configs/', data)
                .then(function (response) {
                    console.log(response.data);
                    if(response.data.success !== undefined && response.data.success == true){
                        self.message.text = "Dados salvos com sucesso";
                        self.message.type = "success";
                    }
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
        init() {
            var self = this;
            axios.get(crystalApi() + 'crystal/user/configs/')
            .then(function (response) {
                if(response.data.newsletter !== undefined){
                    self.options.map(option => {
                        console.log('map', option);
                        if(option.id === parseInt(response.data.private_messages)){
                            self.configs.privateMessages = option
                        }
                    })
                    self.configs.newsletter = parseInt(response.data.newsletter)
                    self.configs.gamesUpdatesByEmail = parseInt(response.data.games_updates_by_email)
                    self.configs.beAddedByUsers = parseInt(response.data.be_added_by_users)
                    self.configs.beFoundBySearch = parseInt(response.data.be_found_by_search)
                    self.configs.showOnline = parseInt(response.data.show_online)
                    self.configs.autoPlayVideos = parseInt(response.data.auto_play_videos)
                    self.configs.disableAccount = parseInt(response.data.disable_account)
                }
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
        },
    },
    mounted() {
        this.init()
    }
});