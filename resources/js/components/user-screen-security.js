Vue.component('crystal-user-screen-security', {
    props: ['user'],
    template: `
        <div class="corpo container">
            <header class="row">
                <h3>
                    Segurança e Acesso
                    <span class="subtitulo">Edite suas informações de acesso</span>
                </h3>
            </header>
            <section class="crystal-form">
                <div class="row">
                    <div class="col-md-6">
                        <label>
                            Nome de Usuário
                            <div class="descricao">Não é possível trocar o seu usuário.</div>
                        </label>
                        <div class="campo"><input v-model="user.username.value" disabled="disabled" type="type"></div>
                    </div>
                    <div class="col-md-6">
                        <label>
                            E-Mail
                            <div class="descricao">Não é possível trocar o seu e-mail.</div>
                        </label>
                        <div class="campo"><input v-model="user.email.value" disabled="disabled" type="type"></div>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row" v-if="!user.google_user.value">
                    <div class="col-md-6">
                        <label>
                            Nova Senha
                            <div class="descricao" v-html="user.google_user.value ? 'Você não possui senha por utilizar uma conta da Google.' : 'A Senha deve conter no mínimo 8 digítos. Deve ter pelo menos um número e uma letra.'"></div>
                        </label>
                        <div class="campo"><input :class="[password.error ? 'error' : '']" v-model="password.value" :disabled="user.google_user.value ? 'disabled' : false" type="password"></div>
                        <div class="mensagem-erro" v-if="password.error !== false" v-html="password.error"></div>
                    </div>
                    <div class="col-md-6">
                        <label>
                            Senha Atual
                            <div class="descricao" v-html="user.google_user.value ? '' : 'Para efetuar a alteração de senha é obrigatório informar sua senha atual.'"></div>
                        </label>
                        <div class="campo"><input :class="[actualPassword.error ? 'error' : '']" v-model="actualPassword.value"  :disabled="user.google_user.value ? 'disabled' : false" type="password"></div>
                        <div class="mensagem-erro" v-if="actualPassword.error !== false" v-html="actualPassword.error"></div>
                    </div>
                </div>
                <div class="row divisor-inside" v-if="!user.google_user.value">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row" v-if="!user.google_user.value">
                    <div class="col-md-12">
                        <button :class="['salvar', loader ? 'disabled' : '']" v-on:click="save()">
                            <span v-if="loader === false">Salvar</span>
                            <span v-if="loader === true"><i class="bi bi-disc faster-spin"></i></span>
                        </button>
                    </div>
                </div>
            </section>
            <crystal-modal 
                titulo="Você será deslogado"
                :mostrarFechar="false"
                @onConfirm="confirmPasswordChange"
                confirmText="Ok" ref="modalConfirm">
                Devido a troca de senha nós teremos que realizar o logout da sua conta. Ao retornar lembre-se de utilizar sua senha nova.
            </crystal-modal>
        </div>
    `,
    data() {
        return {
            message:{
                text: '',
                type: 'info'
            },
            loader:false,
            password:{
                value:'',
                error:false
            },
            actualPassword:{
                value:'',
                error:false
            }
        }
    },
    methods: {
        confirmPasswordChange(modal){
            modal.fechar();
            window.location.href = site_url() + 'logout/';
        },
        validatePassword(){
            this.actualPassword.error = false;
            this.password.error = false;

            if(this.password.value.length == 0){
                this.password.error = 'Sua nova senha não pode ficar em branco.';
            }else if(this.password.value.length < 8){
                this.password.error = 'Sua nova senha precisa ter pelo menos 8 dígitos.';
            }else if(this.password.value.search(/\d/) == -1){
                this.password.error = 'Sua senha precisa de pelo menos 1 número.';
            }else if(this.password.value.search(/[a-zA-Z]/) == -1){
                this.password.error = 'Sua senha precisa de pelo menos uma letra.';
            }else if(this.actualPassword.value.length == 0){
                this.actualPassword.error = 'Você é obrigado a informar sua senha atual antes de alterá-la.';
            }
        },
        save(){
            if(!this.loader){
                this.validatePassword();
                var self = this;
                var data = new FormData();
                    data.append('password', this.password.value);
                    data.append('actualPassword', this.actualPassword.value);

                if(this.password.error == false && this.actualPassword.error == false){
                    self.loader = true;
                    axios.post(crystalApi() + 'crystal/user/access/', data)
                    .then(function (response) {
                        if(response.data.success !== undefined && response.data.success == true){
                            self.$refs.modalConfirm.abrir();
                        }else{
                            self[response.data.field].error = response.data.error;
                        }
                        self.loader = false;
                    })
                    .catch(function (error) {
                        console.log(error);
                        self.loader = false;
                    });
                }
            }
        },
        init() {
            var self = this;
        },
    },
    mounted() {
        // this.init();
        // this.screen = this.tela;

    }
});