Vue.component('crystal-user-screen-edit', {
    props: ['user'],
    template: `
        <div class="corpo container">
            <header class="row">
                <h3>
                    Editar
                    <span class="subtitulo">Editar informações pessoais do usuário</span>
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
                        <label>Nome Completo</label>
                        <div class="campo"><input v-model="user.name.value" type="text"></div>
                    </div>
                    <div class="col-md-6">
                        <label>Data de Nascimento</label>
                        <div class="campo" id="formDatePicker">
                            <DatePicker 
                                :model="user.birthday"
                                field="value"
                                label="Selecione sua data de nascimento" 
                                format="YYYY-MM-DD"
                                maxDate="2008-12-31"
                                :noButtonNow="true">
                            </DatePicker>
                        </div>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label>Sexo</label>
                        <div class="campo">
                            <vue-multiselect 
                            ref="fieldSex"
                            v-model="user.sex.value" 
                            :options="options"
                            :placeholder="'Selecione uma opção'"
                            :tag-placeholder="''"
                            :multiple="false"
                            :close-on-select="true"
                            :taggable="false"
                            :label="'Name'"
                            :track-by="'Code'"
                            @onChange="onChange"
                            @remove="onRemove"
                            @select="onSelect"
                            :selectLabel="'Selecionar'"
                            :selectedLabel="'Selecionado'"
                            :deselectLabel="'Remover'"></vue-multiselect>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label>Cidade</label>
                        <div class="campo"><input v-model="user.city.value" type="text"></div>
                    </div>
                </div>
                <div class="row divisor-inside">
                    <div class="col-md-12">
                        <span class="divisor"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label>Minhas Plataformas</label>
                        <div class="campo">
                            <vue-multiselect 
                            ref="userConsoles"
                            v-model="userConsoles" 
                            :options="optionsConsoles"
                            :placeholder="'Selecione uma opção'"
                            :tag-placeholder="''"
                            :multiple="true"
                            :close-on-select="false"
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
                    <div class="col-md-12">
                        <label>Biografia</label>
                        <div class="campo"><textarea v-model="user.biografy.value"></textarea></div>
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
            options: [
                {
                    Code: 'M',
                    Name: 'Masculino'
                },
                {
                    Code: 'F',
                    Name: 'Feminino'
                },
                {
                    Code: 'I',
                    Name: 'Não me identifico em nenhum caso'
                }
            ],
            optionsConsoles:[],
            userConsoles:[]
        }
    },
    methods: {
        setValueModel(val){
            if(typeof val === 'string'){
                var retorno = {};
                if(val == 'M'){
                    retorno.Code = 'M';
                    retorno.Name = 'Masculino';
                }else if(val == 'F'){
                    retorno.Code = 'F';
                    retorno.Name = 'Feminino';
                }else if(val == 'M'){
                    retorno.Code = 'I';
                    retorno.Name = 'Não me identifico em nenhum caso';
                }
                console.log(typeof val, 'this.user.sex.value', this.user.sex.value);
                this.user.sex.value =  retorno;
            }else{
                console.log(typeof val, 'this.user.sex.value', this.user.sex.value);
                this.user.sex.value =  val;
            }
        },
        save(){
            if(!this.loader){
                var self = this;
                var data = new FormData();
                    data.append('name', this.user.name.value);
                    data.append('birthday', this.user.birthday.value);
                    data.append('sex', this.user.sex.value.Code);
                    data.append('biografy', this.user.biografy.value);
                    data.append('city', this.user.city.value);
                    data.append('consoles', JSON.stringify(this.userConsoles));
                    this.user.consoles = this.userConsoles
                self.loader = true;
                axios.post(crystalApi() + 'crystal/user/info/', data)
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
        textAreaAutoResize(){
            var self = this;
            this.$nextTick(() => {
                var autoResizeTextAreas = document.getElementsByTagName('textarea');
                for (var i = 0; i < autoResizeTextAreas.length; i++) {
                autoResizeTextAreas[i].setAttribute('style', 'height:' + (autoResizeTextAreas[i].scrollHeight) + 'px;overflow-y:hidden;');
                autoResizeTextAreas[i].addEventListener("input", self.OnInputAutoResize, false);
                }
            });
        },
        OnInputAutoResize(e) {
            e.target.style.height = 'auto';
            e.target.style.height = (e.target.scrollHeight) + 'px';
        },
        onChange(){

        },
        onRemove(){

        },
        onSelect(){

        },
        init() {
            var self = this;
            this.userConsoles = this.user.consoles
            axios.get(crystalApi() + 'crystal/consoles/')
            .then(function (response) {
                console.log(response.data);
                self.optionsConsoles = response.data;
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
        },
    },
    mounted() {
        this.init();
        this.setValueModel(this.user.sex.value);
        this.textAreaAutoResize();
    }
});