Vue.component('crystal-user-screen', {
    props: ['tela'],
    template: `
        <div class="user-screen-block" v-if="mostrar">
            <div class="structure-box">
                <div class="menu">
                    <span v-on:click="changeScreen('edit')" :class="['opt', (screen == 'edit') ? 'selecionado' : '']"><i class="bi bi-pencil-square"></i></span>
                    <span v-on:click="changeScreen('games')" :class="['opt', (screen == 'games') ? 'selecionado' : '']"><i class="bi bi-controller"></i></span>
                    <span v-on:click="changeScreen('config')" :class="['opt', (screen == 'config') ? 'selecionado' : '']"><i class="bi bi-gear-wide"></i></span>
                    <span v-on:click="changeScreen('social')" :class="['opt', (screen == 'social') ? 'selecionado' : '']"><i class="bi bi-grid-fill"></i></span>
                    <span v-on:click="changeScreen('security')" :class="['opt', (screen == 'security') ? 'selecionado' : '']"><i class="bi bi-shield-lock"></i></span>
                </div>    
                <div class="main-box">
                    <div class="topo">
                        <figure v-on:click="modalAvatar()">
                            <img :src="user.avatar.value">
                        </figure>
                        <div class="user-info">
                            <div class="name">
                                <span class="span"><a :href="site_url() + 'membros/' + user.username.value">{{user.username.value}}</a></span>
                                <div class="list-opts">
                                    <i class="bi bi-x" v-on:click="hide()"></i>
                                </div>
                            </div>
                            <div class="lvl">
                                <div class="num">Level {{user.level.value}}</div>
                                <div class="barra"><div class="barra-atual" :style="'width:' +  user.level_perc.value +'%;'"></div></div>
                            </div>
                        </div>
                    </div>
                    <crystal-user-screen-edit :user="user" v-if="screen == 'edit'"></crystal-user-screen-edit>
                    <crystal-user-screen-games :user="user" v-if="screen == 'games'"></crystal-user-screen-games>
                    <crystal-user-screen-config :user="user" v-if="screen == 'config'"></crystal-user-screen-config>
                    <crystal-user-screen-social :user="user" v-if="screen == 'social'"></crystal-user-screen-social>
                    <crystal-user-screen-security :user="user" v-if="screen == 'security'"></crystal-user-screen-security>
                </div>    
            </div>
            <crystal-modal-avatar :user="user" ref="modalAvatar"></crystal-modal-avatar>
        </div>
    `,
    data() {
        return {
            mostrar: false,
            screen: 'edit',
            user: [],
        }
    },
    methods: {
        modalAvatar(){
            this.$refs.modalAvatar.abrir();
        },
        init() {
            var self = this;

            axios.get(crystalApi() + 'crystal/user/info/')
            .then(function (response) {
                self.user = response.data;
                console.log(self.user);
            })
            .catch(function (error) {
                console.log(error);
            })
        },
        changeScreen(screen){
            this.screen = screen;
        },
        hide(){
            this.mostrar = false;
        },
        show(tela){
            this.mostrar = true;
            this.screen  = tela; 
        }
    },
    mounted() {
        this.init();
        this.screen = this.tela;

    }
});