Vue.component('crystal-comment-form', {
    props: ['site_url', 'user_id', 'user_avatar', 'table', 'fk', 'answers', 'mode', 'parent', 'area', 'placeholder'],
    template: `
    <section class="crystal-form">
        <div :class="['alerta', message.type]" v-if="message.text.length > 0">
            {{message.text}}
            <i class="bi bi-check-circle alerta-icone" v-if="message.type == 'success'"></i>
            <i class="bi bi-exclamation-triangle alerta-icone" v-if="message.type == 'error'"></i>
            <i class="bi bi-info-circle alerta-icone" v-if="message.type == 'info'"></i>
        </div>
        <div class="content-login" v-if="user_id == ''">
            <div class="button">
                <i class="bi bi-shield-lock log-icone"></i>
                <span class="texto-login">
                    Por favor, faça <br>login para comentar
                </span>
            </div>
        </div>
        <div class="content-login com-link" v-if="user_id == ''">
            <a :href="site_url + 'login'" class="button">
                <i class="bi bi-shield-lock log-icone"></i>
                <span class="texto-login">
                    Por favor, faça <br>login para comentar
                </span>
            </a>
        </div>
        <div class="textarerow" v-else>
            <div class="row" v-if="showTextarea">
                <div class="col-md-12">
                    <div class="campo"><textarea :placeholder="this.placeholder == undefined ? 'O que você pensa sobre isso?' : this.placeholder" v-model="comentario.value" @input="detectURLs($event.target.value)"></textarea></div>
                    <div class="post-link" v-if="linkReference !== null && (linkReference.title !== '' && linkReference.title !== undefined)">
                        <div class="link-box">
                            <span class="removeImage" @click="removeLink()"><i class="bi bi-x-lg"></i></span>
                            <div class="img" v-if="linkReference.image_url" :style="'background-image:url(' + linkReference.image_url + ')'"></div>
                            <div class="title">{{linkReference.title}}</div>
                            <div class="description">{{linkReference.description}}</div>
                            <div class="link">{{linkReference.link}}</div>
                        </div>
                    </div>
                    <div v-show="media.urlFinal.url !== null" class="showPostImage">
                        <span class="removeImage" @click="cleanUpFiles()"><i class="bi bi-x-lg"></i></span>
                        <img :src="media.urlFinal.url">
                    </div>
                    <div>
                        <button :class="['salvar', loaderBtSalvar ? 'disabled' : '']" v-on:click="save()">
                            <span v-if="loaderBtSalvar === false">Salvar</span>
                            <crystal-loader v-else></crystal-loader>
                        </button>
                        <i v-if="this.area !== undefined && !media.loader" :class="['bi', 'bi-card-image', 'bt-send-image', media.urlFinal.url !== null ? 'disabled' : '']" data-bs-toggle="tooltip" data-bs-placement="top" v-on:click.stop="(media.bloqueia_envio === false) ? $refs.file.click() : ''" :title="media.urlFinal.url !== null ? '' : 'Adicionar uma imagem'"></i>
                        <i v-if="this.area !== undefined && media.loader" :class="['bi', 'bi-cloud-arrow-up-fill', 'bt-send-image', 'blocked']" data-bs-toggle="tooltip" data-bs-placement="top" v-on:click.stop="(media.bloqueia_envio === false) ? $refs.file.click() : ''" title="Carregando Imagem... Por favor, aguarde."></i>
                        <input type="file" name="arquivos" v-on:change="submitFiles()" style="display:none" ref="file" :id="media.model.id" :multiple="(media.model.max !== null && media.model.max > 1) ? 'multiple' : false">
                    </div>
                </div>
            </div>
        </div>
        <div style="width: 100%; float:left; text-align:center" v-if="loader">
            <crystal-loader></crystal-loader>
        </div>
        <div style="margin-top:30px" class="row" v-if="lista.length > 0 || parseInt(answers) > 0">
            <div class="col-md-12">
                <div class="comentario comentario-fake" v-if="addingNewComment">
                    <div class="comentario-avatar"></div>
                    <div class="comentario-info">
                        <div class="comentario-usuario">
                            <span class="fake-info"></span>
                        </div>
                        <div class="comentario-data"><span class="fake-info"style="height: 10px; margin-top: 10px;"></span></div>
                        <div class="comentario-mensagem"><span class="fake-info" style="width: 100%;"></span></div>
                    </div>
                </div>
                <div v-for="(comentario, index) in lista" class="comentario" :data-comentario="comentario.id" :ref="'comentario-' + comentario.id">
                    <div class="comentario-avatar"><a :href="site_url + 'membros/' + comentario.username + '/'"><img :src="comentario.avatar"></a></div>
                    <div class="comentario-info">
                        <div class="comentario-usuario">
                            <div class="comentario-usuario-block">
                                <a :href="site_url + 'membros/' + comentario.username + '/'">
                                    <span v-if="comentario.name !== ''"> {{ comentario.name }}</span>
                                    <span v-else class="no-name">Usuário sem nome</span>
                                    <i v-if="comentario.system_users_id > 0" class="bi bi-patch-check-fill icon-verified"  data-bs-toggle="tooltip" data-bs-placement="top" alt="Usuário verificado" title="Usuário verificado"></i>
                                    <span class="username">@{{ comentario.username }}</span>
                                </a>
                            </div>
                            <i class="bi bi-three-dots-vertical menu-flutuante-icone" @click="openMenuLateral(index)"  v-if="user_id !== ''"></i>
                            <crystal-floating-menu :key="index" :options="user_id == comentario.users_id ? menuSide : menuSide2" :originalObject="comentario" @deleteComment="openModal" @reportComment="report" :index="index" :showMenu="comentario.showMenuLateral"></crystal-floating-menu>
                            <i class="bi bi-disc faster-spin bt-apagar-comentario-await" v-if="user_id == comentario.users_id"></i>
                        </div>
                        <div class="comentario-data">{{ comentario.created_at }} ({{ comentario.timeElapsed }})</div>
                        <div class="comentario-mensagem" v-html="comentario.commentary"></div>
                        <div class="comentario-imagem" v-if="comentario.image !== null"><img :src="comentario.image"></div>
                        <div class="post-link" v-if="comentario.link_title !== '' && comentario.link_title !== null && comentario.image == null">
                            <div class="link-box" v-if="comentario.link_tipo == 'Site' || (comentario.link_tipo == 'Youtube' && comentario.link_external_key == null)">
                                <a :href="site_url + 'link/' + comentario.access_key" target="_blank"><a :href="site_url + 'link/' + post.access_key" target="_blank"><div class="img" v-if="comentario.link_image_url" :style="'background-image:url(' + comentario.link_image_url + ')'"></div></a>
                                <div class="title"><a :href="site_url + 'link/' + comentario.access_key" target="_blank">{{comentario.link_title}}</a></div>
                                <div class="description">{{comentario.link_description}}</div>
                                <div class="link">{{comentario.link_link}}</div>
                            </div>
                            <div class="youtube-box embed-responsive embed-responsive-16by9" v-if="comentario.link_tipo == 'Youtube' && comentario.link_external_key !== null">
                                <iframe width="560" height="315" :src="post.link_external_key" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        </div>
                        <div class="comentario-opcoes" v-if="user_id !== ''">
                            <span class="bt-opts" v-on:click="answer(comentario.id, comentario.username)">Responder</span>
                            <span :class="['bt-opts', comentario.liked == 1 ? 'liked' : '']" @click="like(comentario)" data-bs-toggle="tooltip" data-bs-placement="top" :alt="comentario.liked == 1 ? 'Remover curtida' : 'Curtir'" :title="comentario.liked == 1 ? 'Remover curtida' : 'Curtir'"><i class="bi bi-heart-fill liked" v-if="comentario.liked == 1"></i>  <i v-else :class="['bi bi-heart']"></i> <span :class="['total', parseInt(comentario.likes) == 0 ? 'no-likes' : '']"> {{ comentario.likes }}</span></span>
                        </div>
                        <div class="comentario-opcoes" v-else>
                            <span class="bt-opts" data-bs-toggle="tooltip" data-bs-placement="top" title="Faça login para curtir"><i class="bi bi-heart"></i> <span :class="['total', parseInt(comentario.likes) == 0 ? 'no-likes' : '']"> {{ comentario.likes }}</span></span>
                        </div>
                        <div class="comentario-respostas" v-if="(mode !== 'answers')">
                            <crystal-comment-form @openTextParent="openTextFromChild" :ref="'commentsIn' + comentario.id" :parent="comentario.id" mode="answers" :answers="comentario.answers" :site_url="site_url" :user_id="user_id" :user_avatar="user_avatar" :table="table" :fk="fk"></crystal-comment-form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <crystal-floating-modal-report :author="user_id" :originalObject="reportObject" @close="closeReportModal" :showReport="showModalReport"></crystal-floating-modal-report>

        <crystal-floating-modal :show="showModal" v-if="user_id !== ''">
            <div class="slot-inside">
                <h3>Deletar este comentário?</h3>
                <p>Esta ação não poderá ser desfeita. Você apagará o seu comentário, com todos os dados e respostas contidos nele.</p>
                <div class="line-buttons">
                    <span class="bt confirm" @click="deletar(deleteCommentObj)">Deletar</span>
                    <span class="bt" @click="closeModal">Cancelar</span>
                </div>
            </div>
        </crystal-floating-modal>
    </section>
    `,
    data() {
        return {
            loader:true,
            loaderBtSalvar: true,
            addingNewComment: true,
            showTextarea: false,
            lista: [],
            mostrar:false,
            linkReference: null,
            showModal:false,
            showModalReport: false,
            reportObject: {},
            deleteCommentObj: {}, 
            comentario:{
                value:''
            },
            message:{
                text: '',
                type: 'info'
            },
            menuSide:[
                {
                    title: 'Remover comentário',
                    icon: 'bi bi-trash2',
                    emit: 'deleteComment'
                },
                {
                    title: 'Denunciar comentário',
                    icon: 'bi bi-flag',
                    emit: 'reportComment'
                }
            ],
            menuSide2:[
                {
                    title: 'Denunciar comentário',
                    icon: 'bi bi-flag',
                    emit: 'reportComment'
                }
            ],
            media: {
                loader:false,
                arquivos:[{
                    id: 0,
                    name: null,
                    size: null,
                    class: null,
                    file: null,
                    showMenu: null
                }],
                urlFinal: {
                    url: null,
                    id: null
                },
                lastUploads:[],
                lastUploadsShow:false,
                total: 0,
                upload_max_filesize: 419430400, //4MB
                limite: null,
                bloqueia_envio:false,
                bloqueio_mensagem:'',
                carregamento: true,
                timer:null,
                showVideo:false,
                model: {
                    max: 1,
                    id: 'filesToUpload',
                    error:false,
                    errorMessage: null
                }
            }
        }
    },
    methods: {
        removeLink () {
            this.linkReference = null
        },
        submitFiles() {
            var self       = this;
            // var total_size = this.validaTamanhoTotal();
            // var limite     = this.limite;
            
            let formData = new FormData();
            self.media.loader = true;

            this.message.text = '';
            this.message.type = 'info';
            
            for( var i = 0; i < this.$refs.file.files.length; i++ ){

                var classe_css = 'carregando-arquivo';
                let file = this.$refs.file.files[i];
                self.validaTamanhoTotal(file.size);

                if(self.media.bloqueia_envio == true){

                    classe_css = 'anexo-erro';
                    self.media.model.error = true;
                            
                }

                // self.media.arquivos.push({
                //     id: 0,
                //     name:file.name,
                //     size: file.size,
                //     class: classe_css,
                //     file: file,
                //     showMenu: false
                // });
                self.media.arquivos[0] = {
                    id: 0,
                    name:file.name,
                    size: file.size,
                    class: classe_css,
                    file: file,
                    showMenu: false
                };

                formData.append('files[' + i + ']', file);
                self.validaTamanhoTotal();
                
            }

            if(this.media.model.max > 0){
                if(this.$refs.file.files.length > this.media.model.max || self.media.arquivos.length > this.media.model.max){
                    
                    this.media.bloqueia_envio = true;
                    this.setErro('Você está enviando imagens demais. Somente é permitido ' + this.media.model.max + ' imagen(s).');
                }
            }

            if(self.media.bloqueia_envio == false){

                axios.post(crystalApi() + 'crystal/upload/', formData, {
                    headers: {
                        'content-type': 'multipart/form-data'
                    },
                }).then(function(response){
                    
                    if (!response.data.success) {
                        self.message.type = 'error';
                        self.message.text = response.data.error;
                    }else{
                        var arquivos = self.media.arquivos;
                        
                        for( var i = 0; i < response.data.file.length; i++ ){

                            for( var j = 0; j < arquivos.length; j++ ){

                                var name     = arquivos[j].name.split('.');
                                var count    = 1;
                                var rename   = '';
                                var extensao = name[name.length - 1];
                                name.forEach(element => {
                                    if(count < name.length){
                                        rename += element + '_';
                                    }
                                    count++;
                                });
                                // rename = rename + response.data.file[i].id + '.' + extensao;
                                rename = response.data.file[i].id + '.' + extensao;
                                // console.log('names', response.data.file[i].title, name, rename);
                                if( arquivos[j].class == 'carregando-arquivo' && response.data.file[i].title == rename ){
                                    
                                    self.media.arquivos[j].id       = response.data.file[i].id;
                                    self.media.arquivos[j].name     = rename;
                                    self.media.arquivos[j].fullUrl  = site_url() + response.data.file[i].folder + response.data.file[i].title;
                                    self.media.arquivos[j].class    = '';
                                    self.media.arquivos[j].file     = '';
                                    self.media.arquivos[j].showMenu = false;
                                    self.media.urlFinal.url = site_url() + response.data.file[i].folder + response.data.file[i].title;
                                    self.media.urlFinal.id = response.data.file[i].id;
                                }

                            }

                        }

                        // self.updateValue();
                        console.log(self.media.arquivos)
                        self.media.loader = false;
                        self.$refs.file.value = "";
                        self.media.bloqueia_envio = true;
                    }

                }).catch(function(error){

                    var arquivos = self.media.arquivos;

                    for( var j = 0; j < arquivos.length; j++ ){

                        if( arquivos[j].class == 'carregando-arquivo' ){
                            
                            self.media.arquivos[j].class = 'anexo-erro';

                        }

                    }

                    console.log(error);

                    self.media.loader = false;
                    self.setErro('Não possível enviar sua imagem. Envie imagens com no máximo 4MB.');
                    self.media.bloqueia_envio = false;
                    self.$refs.file.value = "";

                });

            }else{

                var arquivos = self.media.arquivos;
                
                for( var i2 = 0; i2 < arquivos.length; i2++ ){

                    if( arquivos[i2].class == 'carregando-arquivo' ){
                        
                        self.media.arquivos[i2].class = 'anexo-erro';

                    }

                }

                self.media.model.error = true;
                self.$refs.file.value = "";
                self.media.loader = false;
            }        

            this.$nextTick(function () {

                // this.scrollDown();
                // this.checkMaxQuantity();
            });
            self.$refs.file.value = "";
        },
        setErro(erro){
            
            if(erro !== '' && erro !== undefined){
                this.media.model.error = true;
                this.media.model.errorMessage = erro;
                this.message.text = erro;
                this.message.type = 'error';
            }else{
                this.media.model.error = false;
                this.media.model.errorMessage = '';
                this.message.text = '';
                this.message.type = 'info';
            }
        },
        validaTamanhoTotal ( size ) {

            var total    = 0;
            var arquivos = this.media.arquivos;
            var limite   = this.media.limite;
            if(limite !== null){    
                for( var i = 0; i < arquivos.length; i++ ){

                    total = parseInt(total + arquivos[i].size);

                }

                this.total = total;

                if(size > 0){

                    if(parseInt(total + size) >= limite){

                        this.setErro('Você atingiu o limite de ' + this.bytesToSize(this.media.limite) + '.<br> Remova alguns arquivos para continuar com o upload.');

                    }else{

                        this.setErro();

                    }

                }else{

                    if(total >= limite){

                        this.setErro('Você atingiu o limite de ' + this.bytesToSize(this.media.limite) + '.<br> Remova alguns arquivos para continuar com o upload.');

                    }else{

                        this.setErro();

                    }

                }

            }else{

                if(size > 0){
                    console.log(parseInt(size), this.media.upload_max_filesize);
                    if(parseInt(size) > this.media.upload_max_filesize){

                        this.setErro('Seu arquivo é grande demais para ser enviado. O limite atual é de ' + this.bytesToSize(this.media.upload_max_filesize) + '.');
                        this.media.bloqueia_envio = true;
                        
                    }else{

                        this.setErro();

                    }

                }

            }

        },     
        addFileToList(file){
            this.media.arquivos.push(
                {
                    id       : file.id,
                    name     : file.name,
                    size     : file.size,
                    fullUrl  : file.fullUrl,
                    class    : '',
                    file     : ''
                }
            );
            // this.updateValue();
        },
        cleanUpFiles(){
            this.media.arquivos = [];
            this.media.bloqueia_envio = false;
            this.media.urlFinal.url = null;
            this.media.urlFinal.id = null;
        },
        openMenuLateral(index){
            this.lista[index].showMenuLateral = true
        },
        closeModal () {
            this.showModal = false
        },
        openModal (comentario) {
            this.deleteCommentObj = comentario;
            this.showModal = true
        },
        closeReportModal (comentario) {
            console.log('closeReportModal', comentario)
            this.showModalReport = false
        },
        report (comentario, index) {
            this.showModalReport = true
            this.reportObject = comentario
        },
        like (comentario) {
            axios.post(crystalApi() + 'crystal/comment/' + comentario.id + '/like/')
            .then(function (response) {
                if (comentario.liked == 1) {
                    comentario.liked = 0
                    comentario.likes--
                }else{
                    comentario.liked = 1
                    comentario.likes++
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        answer(comment, autor){
            if(this.mode !== 'answers'){
                this.$refs['commentsIn' + comment][0].openTextarea(autor)
            }else{
                this.$emit('openTextParent', this.parent, autor)
            }
        },
        openTextFromChild(parent,autor){
            this.$refs['commentsIn' + parent][0].openTextarea(autor)
        },
        openTextarea(autor){
            if(this.showTextarea){
                this.showTextarea = false;
            }else{
                this.showTextarea = true;
                this.comentario.value = '@' + autor + ' ';
                this.textAreaAutoResize();
            }
        },
        deletar(comentario){
            var self = this;
            this.loader = true;
            axios.delete(crystalApi() + 'crystal/comment/' + comentario.id + '/')
            .then(function (response) {
                self.loader = false;
                self.$refs['comentario-' + comentario.id][0].remove();
                self.closeModal();
            })
            .catch(function (error) {
                console.log(error);
                self.loader = false;
            });
        },
        save(){
            var self = this;
            var comentario  = this.comentario.value;
            if(this.area === undefined){
                if(comentario !== '' && comentario != null){
                    this.loaderBtSalvar = true;
                    this.addingNewComment = true;
                    var data    = new FormData();
                    data.append('table', this.table);
                    data.append('fk', this.fk);
                    data.append('user_id', this.user_id);
                    data.append('link_id', (this.linkReference !== null) ? this.linkReference.id : null);
                    data.append('comment', this.comentario.value);
                    data.append('postImage', this.media.urlFinal.id);

                    axios.post((this.mode == 'answers') ? crystalApi() + 'crystal/comment/' + this.parent + '/' : crystalApi() + 'crystal/comment/', data)
                    .then(function (response) {
                        self.init();
                        self.message.text = "Muito obrigado por seu comentário!";
                        self.message.type = "success";
                        setTimeout(() => { self.message.text = '' }, 5000)
                        self.comentario.value = '';
                        self.loaderBtSalvar = false;
                        self.cleanUpFiles()
                        self.removeLink()
                    })
                    .catch(function (error) {
                        console.log(error);
                        self.loaderBtSalvar = false;
                        self.addingNewComment = true;
                    });
                }else{

                }
            } else {
               this.boardPost() 
            }
        },
        boardPost(){
            var self = this;
            this.loaderBtSalvar = true;
            this.addingNewComment = true;
            var data    = new FormData();
            data.append('user_id', this.user_id);
            data.append('conteudo', this.comentario.value);
            data.append('area', this.area);
            data.append('link_id', (this.linkReference !== null) ? this.linkReference.id : null);
            data.append('postImage', this.media.urlFinal.id);

            axios.post(crystalApi() + 'crystal/boards/', data)
            .then(function (response) {
                if(response.data.success !== undefined && response.data.success == true){
                    self.comentario.value = '';
                    self.$emit('reload', self.area);
                }
                self.loaderBtSalvar = false;
                self.cleanUpFiles()
                self.removeLink()
            })
            .catch(function (error) {
                console.log(error);
                self.loaderBtSalvar = false;
                self.addingNewComment = true;
            });
        },
        init(){
            console.log('init')
            let self = this
            if(this.fk !== undefined){
                this.loaderBtSalvar = false;
                if(this.user_id == ''){
                    this.showTextarea = false;
                }
                // if(this.mode !== 'answers' || (this.mode == 'answers' && this.answers !== undefined && this.answers > 0))
                axios.get((this.mode == 'answers') ? crystalApi() + 'crystal/comments/' + this.table + '/' + this.fk + '/' + this.parent + '/' : crystalApi() + 'crystal/comments/' + this.table + '/' + this.fk + '/')
                .then(function (response) {
                    self.lista  = response.data;
                    self.loader = false;
                    self.addingNewComment = false;
                    self.$nextTick(() => {
                        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                            return new bootstrap.Tooltip(tooltipTriggerEl)
                        });
                    });
                    console.log('self.lista', self.lista)
                })
                .catch(function (error) {
                    console.log(error);
                    self.loader = false;
                });
            }else{
                this.loader = false;
                this.loaderBtSalvar = false;
                if(this.user_id == ''){
                    this.showTextarea = false;
                }
            }
        },
        confirm(){
            this.$emit('onConfirm', this);
        },
        OnInputAutoResize(e) {
            e.target.style.height = 'auto';
            e.target.style.height = (e.target.scrollHeight) + 'px';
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
        detectURLs(message) {
            var self = this;
            var urlRegex = /(?:(?:https?|ftp|file):\/\/|www\.|ftp\.)(?:\([-A-Z0-9+&@#\/%=~_|$?!:,.]*\)|[-A-Z0-9+&@#\/%=~_|$?!:,.])*(?:\([-A-Z0-9+&@#\/%=~_|$?!:,.]*\)|[A-Z0-9+&@#\/%=~_|$])/igm;
            // console.log('links', comentario.value)
            console.log('links', message.match(urlRegex), this.linkReference)
            let urls = message.match(urlRegex);
            if (urls !== null && urls.length > 0 && this.linkReference == null) {
                var data    = new FormData();
                data.append('urls', JSON.stringify(urls));

                axios.post(crystalApi() + 'crystal/registerUrl/', data)
                .then(function (response) {
                    self.linkReference = response.data
                })
                .catch(function (error) {
                    console.log(error);
                    self.loaderBtSalvar = false;
                    self.addingNewComment = true;
                });
            }
        }
    },
    mounted() {
        var self = this;

        if(this.mode == undefined){
            this.showTextarea = true;
            this.init();
        }else{
            this.loader = false;
            this.addingNewComment = false;
            this.loaderBtSalvar = false;
            this.init();
        }

        this.textAreaAutoResize();

        this.$nextTick(() => {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    }
});