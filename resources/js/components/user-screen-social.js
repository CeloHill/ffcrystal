Vue.component('crystal-user-screen-social', {
    props: ['user'],
    template: `
        <div class="corpo container">
            <header class="row">
                <h3>
                    Redes Sociais
                    <span class="subtitulo">Adicione suas redes</span>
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
                    <div class="col-md-6">
                        <label><i class="bi bi-facebook"></i>Facebook</label>
                        <div class="campo"><input placeholder="https://www.facebook.com/perfil/" maxlength="500" v-model="social.facebook" type="text"></div>
                    </div>
                    <div class="col-md-6">
                        <label><i class="bi bi-twitter"></i>Twitter</label>
                        <div class="campo"><input placeholder="https://www.twitter.com/perfil/" maxlength="500" v-model="social.twitter" type="text"></div>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                      <label><i class="bi bi-instagram"></i>Instagram</label>
                      <div class="campo"><input placeholder="https://www.instagram.com/perfil/" maxlength="500" v-model="social.instagram" type="text"></div>
                  </div>
                  <div class="col-md-6">
                      <label><i class="bi bi-youtube"></i>YouTube</label>
                      <div class="campo"><input placeholder="https://www.youtube.com/perfil/" maxlength="500" v-model="social.youtube" type="text"></div>
                  </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                      <label><i class="bi bi-twitch"></i>Twitch</label>
                      <div class="campo"><input placeholder="https://www.twitch.tv/perfil/" maxlength="500" v-model="social.twitch" type="text"></div>
                  </div>
                  <div class="col-md-6">
                      <label><i class="bi bi-link-45deg"></i>Site / Blog</label>
                      <div class="campo"><input placeholder="https://www.seusite.com.br/" maxlength="500" v-model="social.site" type="text"></div>
                  </div>
                </div>
            </section>
            <header class="row" style="margin-top:30px">
                <h3>
                    Videogames Networks
                    <span class="subtitulo">Adicione os usuários de suas plataformas</span>
                </h3>
            </header>
            <section class="crystal-form">
              <div class="row">
                  <div class="col-md-6">
                      <label><i class="bi bi-playstation"></i>PlayStation</label>
                      <div class="campo"><input v-model="social.playstation" maxlength="50" type="text"></div>
                  </div>
                  <div class="col-md-6">
                      <label><i class="bi bi-xbox"></i>Xbox</label>
                      <div class="campo"><input v-model="social.xbox" maxlength="50" type="text"></div>
                  </div>
              </div>
              <div class="row divisor-inside">
                  <div class="col-md-12">
                      <span class="divisor"></span>
                  </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                    <label><i class="bi bi-nintendo-switch"></i>Nintendo</label>
                    <div class="campo"><input v-model="social.nintendo" maxlength="50" type="text"></div>
                </div>
                <div class="col-md-6">
                    <label><i class="bi bi-steam"></i>Steam</label>
                    <div class="campo"><input v-model="social.steam" maxlength="50" type="text"></div>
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
            social: {
              facebook: null,
              twitter:null,
              instagram:null,
              youtube:null,
              twitch: null,
              site: null,
              playstation: null,
              xbox: null,
              nintendo: null,
              playstation: null
            }
        }
    },
    methods: {
        save(){
          if(!this.loader){
            var self = this;
            var data = new FormData();
                data.append('facebook', this.social.facebook);
                data.append('twitter', this.social.twitter);
                data.append('instagram', this.social.instagram);
                data.append('youtube', this.social.youtube);
                data.append('twitch', this.social.twitch);
                data.append('site', this.social.site);
                data.append('playstation', this.social.playstation);
                data.append('xbox', this.social.xbox);
                data.append('nintendo', this.social.nintendo);
                data.append('steam', this.social.steam);

            self.loader = true;
            axios.post(crystalApi() + 'crystal/user/social/', data)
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
        init() {
          var self = this;
          axios.get(crystalApi() + 'crystal/user/social/')
          .then(function (response) {
            const social = response.data
            self.social.facebook = social.facebook !== undefined ? social.facebook : null;
            self.social.twitter = social.twitter !== undefined ? social.twitter : null;
            self.social.instagram = social.instagram !== undefined ? social.instagram : null;
            self.social.youtube = social.youtube !== undefined ? social.youtube : null;
            self.social.twitch = social.twitch !== undefined ? social.twitch : null;
            self.social.site = social.site !== undefined ? social.site : null;
            self.social.playstation = social.playstation !== undefined ? social.playstation : null;
            self.social.xbox = social.xbox !== undefined ? social.xbox : null;
            self.social.nintendo = social.nintendo !== undefined ? social.nintendo : null;
            self.social.steam = social.steam !== undefined ? social.steam : null;
            console.log(self.social);
          })
          .catch(function (error) {
              console.log(error);
          })
        },
    },
    mounted() {
        this.init();
        // this.screen = this.tela;

    }
});