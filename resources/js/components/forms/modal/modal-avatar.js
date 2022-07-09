Vue.component('crystal-modal-avatar', {
    props: ['user'],
    template: `
    <div class="user-screen-block" v-if="mostrar">
        <div class="structure-modal" style="width:100%; max-width:770px">
            <h3>Avatar<i class="bi bi-x icone-fechar" v-on:click="fechar()"></i></h3>
            <div class="corpo_modal avatars">
                <div v-for="(group, index_g) in lista" :key="index_g" class="group">
                    <div class="group-name">{{index_g}}</div>
                    <div class="group-list">
                        <div v-for="(image, index) in group" :key="index" :class="['avatar-block', image.selected ? 'selected' : '']">
                            <img :src="image.url" v-on:click="selecionaAvatar(image)" data-bs-toggle="tooltip" data-bs-placement="top" :title="image.name">
                        </div>
                    </div>
                </div>
            </div>
            <div class="botoes_modal">
                <span :class="['bt-confirm', loader ? 'disabled' : '']" v-on:click="save">
                    <span v-if="loader === false">Selecionar</span>
                    <span v-if="loader === true"><i class="bi bi-disc faster-spin"></i></span>
                </span>
            </div>
        </div>
    </div>
    `,
    data() {
        return {
            loader:false,
            lista: [],
            mostrar:false
        }
    },
    methods: {
        abrir(){
            this.mostrar = true;
        },
        selecionaAvatar(obj){
            Object.keys(this.lista).forEach(key => {
                this.lista[key].forEach(avatar => {
                    avatar.selected = false;
                })
            });
            obj.selected = true;
        },
        getSelectedAvatar(){
            var retorno = {};
            var selected = false;
            Object.keys(this.lista).forEach(key => {
                this.lista[key].forEach(avatar => {
                    if(avatar.selected){
                        retorno = avatar;
                        selected = true;
                    }
                })
            });            
            
            if(selected){
                return retorno;
            }else{
                return false;
            }
        },
        fechar(){
            this.mostrar = false;
        },
        save(){
            this.loader = true;
            var self = this;
            var avatar  = this.getSelectedAvatar();
            if(avatar !== false){
                var data    = new FormData();
                data.append('avatar', avatar.url);
                data.append('tipo', 'library');

                axios.post(crystalApi() + 'crystal/user/avatar/', data)
                .then(function (response) {
                    console.log('response.data', response.data);
                    if(response.data.success){
                        self.loader = false;
                        self.user.avatar.value = avatar.url;
                        document.querySelector("#avatar-corpo").src=avatar.url;
                        document.querySelector(".topo_site .logado .user-box .top-info figure img").src=avatar.url;
                        self.fechar();
                    }
                })
                .catch(function (error) {
                    console.log(error);
                    self.loader = false;
                });
            }else{

            }
        },
        init(){
            var self = this;
            axios.get(crystalApi() + 'crystal/avatars/')
            .then(function (response) {
                console.log(response.data);
                self.lista = response.data.list;
                self.loader = false;
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
        },
        confirm(){
            this.$emit('onConfirm', this);
        }
    },
    mounted() {
        this.init();

        this.$nextTick(() => {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    }
});