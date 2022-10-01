var commentForm = new Vue({
  el: '#crystalCommentForm'
});
Vue.component('crystal-board', {
    props: ['game', 'site_url', 'user_id', 'user_avatar', 'area', 'board', 'layout', 'filter_user'],
    template: `
    <div>
      <header class="container-fluid new-top" v-if="layout == undefined || layout !== 'userProfile'">
        <div class="container">
          <div class="col-md-12">
            <div class="info">
              <div class="icon-mognet"><img :src="crystalApi() + 'resources/images/Mognet-icon.gif'"></div>
              <h1 class="titulo" id="titulo-game">
                Mognet Central
                <div class="subtitle">Uma Experiência Experimental <span class="openBeta">Open Beta V. 1.2</span></div>
              </h1>
            </div>
            <div class="menu">
              <span :class="['opt', opt.selected ? 'selected' : '']" @click="menuSelection(opt)" v-for="opt in topics">{{ opt.title }}</span>
            </div>
          </div>
        </div>
      </header>
      <section class="sec-principal corpo-conteudo">
        <div class="container">
            <div class="row">
                <section :class="[layout == undefined || layout !== 'userProfile' ? 'col-md-8' : 'col-md-12', 'col-principal']"> 
                  <div id="crystalPostForm" v-if="this.board === undefined && layout == undefined || this.board == 0 && layout == undefined">
                    <crystal-comment-form area="creator" placeholder="O que está acontecendo?" :site_url="site_url" @reload="init" :area="area" :user_id="user_id" :user_avatar="user_avatar" table="board"></crystal-comment-form>
                  </div>
                  <div class="comentario comentario-fake" v-if="addingNewPost" style="margin-top:20px">
                    <div class="comentario-avatar"></div>
                    <div class="comentario-info">
                      <div class="comentario-usuario">
                          <span class="fake-info"></span>
                      </div>
                      <div class="comentario-data"><span class="fake-info"style="height: 10px; margin-top: 10px;"></span></div>
                      <div class="comentario-mensagem"><span class="fake-info" style="width: 100%;"></span></div>
                    </div>
                  </div>

                  <div v-for="(post, index) in lista" :class="['board', 'post', board > 0 ? 'in-board' : 'clickable']" :ref="'post-' + post.id" @click="board > 0 ? null : loadBoard(post)">
                    <div v-if="board > 0">
                      <div>
                        <div class="comentario-avatar"><a :href="site_url + 'membros/' + post.username + '/'"><img :src="(post.avatar) ? post.avatar : crystalApi() + 'resources/images/no-image.png'"></a></div>
                        <div class="comentario-info">
                          <div class="comentario-usuario">
                            <div class="comentario-usuario-block">
                              <a :href="site_url + 'membros/' + post.username + '/'">
                                <span v-if="post.name !== ''"> {{ post.name }}</span>
                                <span v-else class="no-name">{{ post.username }}</span>
                                <i v-if="post.system_users_id > 0" class="bi bi-patch-check-fill icon-verified"  data-bs-toggle="tooltip" data-bs-placement="top" alt="Usuário verificado" title="Usuário verificado"></i>
                                <span class="username">@{{ post.username }} </span>
                                <span class="username">Postado em {{ post.created_at }} ({{ post.timeElapsed }}) </span>
                              </a>
                            </div>
                            <i class="bi bi-three-dots-vertical menu-flutuante-icone" @click.stop="openMenuLateral(index)"  v-if="user_id !== ''"></i>
                            <crystal-floating-menu :key="index" :options="user_id == post.users_id ? menuSide : menuSide2" :originalObject="post" @deletePost="openModal" @reportComment="report" :index="index" :showMenu="post.showMenuLateral"></crystal-floating-menu>
                            <i class="bi bi-disc faster-spin bt-apagar-comentario-await" v-if="user_id == post.users_id"></i>
                          </div>
                        </div>
                      </div>
                      <div class="comentario-info post-in-board">
                        <div class="comentario-mensagem" v-html="post.content"></div>
                        <div class="comentario-imagem" v-if="post.image !== null"><img :src="post.image"></div>
                        <div class="post-link" v-if="post.link_title !== '' && post.link_title !== null && post.image == null">
                          <div class="link-box" v-if="post.link_tipo == 'Site' || (post.link_tipo == 'Youtube' && post.link_external_key == null)">
                            <a :href="site_url + 'link/' + post.access_key" target="_blank"><div class="img" v-if="post.link_image_url" :style="'background-image:url(' + post.link_image_url + ')'"></div></a>
                            <div class="title"><a :href="site_url + 'link/' + post.access_key">{{post.link_title}}</a></div>
                            <div class="description">{{post.link_description}}</div>
                            <div class="link">{{post.link_link}}</div>
                          </div>
                          <div class="youtube-box embed-responsive embed-responsive-16by9" v-if="post.link_tipo == 'Youtube' && post.link_external_key !== null">
                            <iframe width="560" height="315" :src="post.link_external_key" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                          </div>
                        </div>
                        <div class="comentario-opcoes" v-if="user_id !== ''">
                            <span class="bt-opts" v-if="board === undefined || board == 0"><i class="bi bi-chat-left"></i><span :class="['total', parseInt(post.likes) == 0 ? 'no-likes' : '']"> {{ post.comments }}</span></span>
                            <span :class="['bt-opts', post.liked == 1 ? 'liked' : '']" @click.stop="like(post)" data-bs-toggle="tooltip" data-bs-placement="top" :alt="post.liked == 1 ? 'Remover curtida' : 'Curtir'" :title="post.liked == 1 ? 'Remover curtida' : 'Curtir'"><i class="bi bi-heart-fill liked" v-if="post.liked == 1"></i>  <i v-else :class="['bi bi-heart']"></i> <span :class="['total', parseInt(post.likes) == 0 ? 'no-likes' : '']"> {{ post.likes }}</span></span>
                        </div>
                        <div class="comentario-opcoes" v-else>
                          <span class="bt-opts" v-if="board === undefined || board == 0"><i class="bi bi-chat-left"></i><span :class="['total', parseInt(post.likes) == 0 ? 'no-likes' : '']"> {{ post.comments }}</span></span>
                          <span class="bt-opts" data-bs-toggle="tooltip" data-bs-placement="top" title="Faça login para curtir"><i class="bi bi-heart"></i> <span :class="['total', parseInt(post.likes) == 0 ? 'no-likes' : '']"> {{ post.likes }}</span></span>
                        </div>
                      </div>
                    </div>
                    <div v-else>
                      <div class="comentario-avatar"><a :href="site_url + 'membros/' + post.username + '/'"><img :src="(post.avatar) ? post.avatar : crystalApi() + 'resources/images/no-image.png'"></a></div>
                      <div class="comentario-info">
                        <div class="comentario-usuario">
                          <div class="comentario-usuario-block">
                            <a :href="site_url + 'membros/' + post.username + '/'">
                              <span v-if="post.name !== ''"> {{ post.name }}</span>
                              <span v-else class="no-name">{{ post.username }}</span>
                              <i v-if="post.system_users_id > 0" class="bi bi-patch-check-fill icon-verified"  data-bs-toggle="tooltip" data-bs-placement="top" alt="Usuário verificado" title="Usuário verificado"></i>
                              <span class="username">@{{ post.username }} postado {{ post.timeElapsed }} </span>
                            </a>
                          </div>
                          <i class="bi bi-three-dots-vertical menu-flutuante-icone" @click.stop="openMenuLateral(index)"  v-if="user_id !== ''"></i>
                          <crystal-floating-menu :key="index" :options="user_id == post.users_id ? menuSide : menuSide2" :originalObject="post" @deletePost="openModal" @reportComment="report" :index="index" :showMenu="post.showMenuLateral"></crystal-floating-menu>
                          <i class="bi bi-disc faster-spin bt-apagar-comentario-await" v-if="user_id == post.users_id"></i>
                        </div>
                        <div v-if="area === 0"><span class="category">{{ post.category }}</span></div>
                        <div class="comentario-mensagem" v-html="post.content"></div>
                        <div class="comentario-imagem" v-if="post.image !== null"><img :src="post.image"></div>
                        <div class="post-link" v-if="post.link_title !== '' && post.link_title !== null && post.image == null">
                          <div class="link-box" v-if="post.link_tipo == 'Site' || (post.link_tipo == 'Youtube' && post.link_external_key == null)">
                            <a :href="site_url + 'link/' + post.access_key" target="_blank"><div class="img" v-if="post.link_image_url" :style="'background-image:url(' + post.link_image_url + ')'"></div></a>
                            <div class="title"><a :href="site_url + 'link/' + post.access_key" target="_blank">{{post.link_title}}</a></div>
                            <div class="description">{{post.link_description}}</div>
                            <div class="link">{{post.link_link}}</div>
                          </div>
                          <div class="youtube-box embed-responsive embed-responsive-16by9" v-if="post.link_tipo == 'Youtube' && post.link_external_key !== null">
                            <iframe width="560" height="315" :src="post.link_external_key" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                          </div>
                        </div>
                        <div class="comentario-opcoes" v-if="user_id !== ''">
                            <span class="bt-opts" v-if="board === undefined || board == 0"><i class="bi bi-chat-left"></i><span :class="['total', parseInt(post.likes) == 0 ? 'no-likes' : '']"> {{ post.comments }}</span></span>
                            <span :class="['bt-opts', post.liked == 1 ? 'liked' : '']" @click.stop="like(post)" data-bs-toggle="tooltip" data-bs-placement="top" :alt="post.liked == 1 ? 'Remover curtida' : 'Curtir'" :title="post.liked == 1 ? 'Remover curtida' : 'Curtir'"><i class="bi bi-heart-fill liked" v-if="post.liked == 1"></i>  <i v-else :class="['bi bi-heart']"></i> <span :class="['total', parseInt(post.likes) == 0 ? 'no-likes' : '']"> {{ post.likes }}</span></span>
                        </div>
                        <div class="comentario-opcoes" v-else>
                          <span class="bt-opts" v-if="board === undefined || board == 0"><i class="bi bi-chat-left"></i><span :class="['total', parseInt(post.likes) == 0 ? 'no-likes' : '']"> {{ post.comments }}</span></span>
                          <span class="bt-opts" data-bs-toggle="tooltip" data-bs-placement="top" title="Faça login para curtir"><i class="bi bi-heart"></i> <span :class="['total', parseInt(post.likes) == 0 ? 'no-likes' : '']"> {{ post.likes }}</span></span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div id="crystalCommentForm" v-if="board !== undefined && board > 0">
                    <crystal-comment-form ref="commentsFromBoard" placeholder="Escreva uma resposta" site_url="site_url" @reload="init" :user_id="user_id" :user_avatar="user_avatar" table="boards" :fk="this.board"></crystal-comment-form>
                  </div>

                </section>
                <aside v-if="layout == undefined || layout !== 'userProfile'" class="col-lg-4 col-12">
                    <section class="bloco-lateral">
                        <h3>
                            O que é o Mognet Central?
                            <span class="subtitulo">Uma Experiência Experimental.</span>
                        </h3>
                        <div class="row">
                            <div class="col-md-12">
                              <p>O Mognet Central é uma área para a comunidade da Save Crystal trocarem ideias sobre todas as áreas.</p>
                              <p>Para facilitar e organizar um pouco as conversas, nós criamos algumas categorias para que você possa escolher sobre o que conversar e ter posts somente relacionados sobre aqueles determinados assuntos.</p>
                              <p>Você pode postar um novo conteúdo em uma área e conversar através dos comentários, ou simplesmente dar continuidade em posts já existentes.</p>

                            </div>
                        </div>
                    </section>
                </aside>
            </div>
        </div>
      </section>
      <crystal-floating-modal-report :author="user_id" :originalObject="reportObject" @close="closeReportModal" :showReport="showModalReport"></crystal-floating-modal-report>

      <crystal-floating-modal :show="showModal" v-if="user_id !== ''">
          <div class="slot-inside">
              <h3>Deletar esta postagem?</h3>
              <p>Esta ação não poderá ser desfeita. Você apagará o seu comentário, com todos os dados e respostas contidos nele.</p>
              <div class="line-buttons">
                  <span class="bt confirm" @click="deletar(deletePostObj)">Deletar</span>
                  <span class="bt" @click="closeModal">Cancelar</span>
              </div>
          </div>
      </crystal-floating-modal>      
    </div>
    `,
    data() {
      return {
        lista: [],
        memoryState: null,
        loader:false,
        addingNewPost:true,
        reportObject: {},
        deletePostObj: {},  
        showModal:false,
        showModalReport: false,       
        topics:[
          {
            id: 0,
            title: 'Principal',
            selected: false
          },
          {
            id: 1,
            title: 'Assuntos Gerais',
            selected: false
          },
          {
            id: 2,
            title: 'Final Fantasy',
            selected: false
          },
          {
            id: 3,
            title: 'JRPGs',
            selected: false
          },
          {
            id: 4,
            title: 'Outros Games',
            selected: false
          },
          {
            id: 5,
            title: 'Filmes e Séries',
            selected: false
          },
          {
            id: 6,
            title: 'Animes',
            selected: false
          }
        ],
        mostrar:false,
        menuSide:[
          {
              title: 'Remover postagem',
              icon: 'bi bi-trash2',
              emit: 'deletePost'
          },
          {
              title: 'Denunciar comentário',
              icon: 'bi bi-flag',
              emit: 'reportComment'
          }
        ],
        menuSide2:[
            {
                title: 'Denunciar postagem',
                icon: 'bi bi-flag',
                emit: 'reportComment'
            }
        ]
      }
    },
    methods: {
      stateControl () {
        var pathname = new URL(window.location.href).pathname.split('/mognet/');
        if (window.location.href != this.memoryState) {
          this.memoryState = window.location.href;
          var boards = pathname[1].split('/');
          if (boards.length == 3) {
            this.board = Number(boards[1])
            this.area = Number(boards[0])
            this.init();
          }
          if (boards.length == 2) {
            this.board = 0
            this.area = Number(boards[0])
            this.topics.map((element) => {
              if(element.id === this.area){
                element.selected = true
              }else{
                element.selected = false
              }
            });
            this.init()
          }
          if (boards.length == 1) {
            this.board = 0
            this.area = 0
          }
          console.log(pathname, this.memoryState)
          // console.log(pathname, 'boards', boards, boards[0]);
        }
      },
      loadBoard (post) {
        if(this.layout !== undefined  || this.layout === ''){
          window.location.href = crystalApi() + 'mognet/' + post.boards_categories_id + '/' + post.id + '/';
        }else{
          window.addEventListener('popstate', e => this.stateControl() );
          window.history.pushState("", "", crystalApi() + 'mognet/' + post.boards_categories_id + '/' + post.id + '/');
          this.changeMenuSelectionVisual(post.boards_categories_id)
          this.board = post.id;
          this.init()
        }
      },
      changeMenuSelectionVisual (newMenu) {
        this.topics.forEach((opt) => {
          if(newMenu == opt.id){
            opt.selected = true
          } else {
            opt.selected = false
          }
        })
      },
      like (post) {
        axios.post(crystalApi() + 'crystal/boards/' + this.area + '/' + post.id + '/like/')
        .then(function (response) {
            if (post.liked == 1) {
              post.liked = 0
              post.likes--
            }else{
              post.liked = 1
              post.likes++
            }
        })
        .catch(function (error) {
            console.log(error);
        });
      },
      openMenuLateral(index){
        this.lista[index].showMenuLateral = true
      },
      menuSelection (menu) {
        this.topics.forEach((opt) => {
          opt.selected = false
        })
        menu.selected = true
        this.board = 0
        this.area = menu.id
        this.lista = []
        this.init()
        window.addEventListener('popstate', e => this.stateControl() );
        window.history.pushState("", "", crystalApi() + 'mognet/' + this.area + '/')
      },
      deletar(post){
        var self = this;
        this.loader = true;
        var data    = new FormData();
        data.append('id', post.id);

        axios.delete(crystalApi() + 'crystal/boards/' + this.area + '/' + post.id + '/')
        .then(function (response) {
            self.loader = false;
            self.$refs['post-' + post.id][0].remove();
            self.closeModal();
        })
        .catch(function (error) {
            console.log(error);
            self.loader = false;
        });
      },      
      closeModal () {
        this.showModal = false
      },
      openModal (post) {
          this.deletePostObj = post;
          this.showModal = true
      },
      closeReportModal (post) {
          console.log('closeReportModal', post)
          this.showModalReport = false
      },
      report (post, index) {
          this.showModalReport = true
          this.reportObject = post
      },
      init(){
        var self = this;
        console.log('this.filter_user', this.filter_user)
        const param = (this.filter_user !== undefined && this.filter_user > 0) ? 'user=' + this.filter_user : null;
        self.addingNewPost = true;
        axios.get(crystalApi() + 'crystal/boards/' + (this.area !== undefined ? this.area : topics[0].id) + '/' + (this.board !== undefined ? this.board : 0) + '/' + (param !== null ? '?' + param : ''))
        .then(function (response) {
            self.lista = response.data.lista;
            self.loader = false;
            self.addingNewPost = false;
            if(self.board !== undefined && self.board > 0){
              self.$refs['commentsFromBoard'].init();
            }
            // self.activateTooltip();
        })
        .catch(function (error) {
            console.log(error);
            self.loader = false;
        });
      },
      // activateTooltip(){
      //   this.hideTooltips();
      //   this.$nextTick(() => {
      //       var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
      //       var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      //           return new window.bootstrap.Tooltip(tooltipTriggerEl)
      //       });
      //   });
      // },
      // hideTooltips(){
      //   var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
      //   var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      //       var tooltip = new bootstrap.Tooltip(tooltipTriggerEl, {
      //           sanitizeFn: function (content) {
      //             return DOMPurify.sanitize(content)
      //           }
      //       });
      //       tooltip.hide();
      //   });
      // },
    },
    mounted() {
        // this.setTooltip();
        if (this.area == undefined) {
          this.topics[0].selected = true
        } else {
          this.topics.forEach((topic) => {
            if(topic.id == this.area) {
              topic.selected = true
            }
          })
        }
        this.init();
        // this.activateTooltip();
    }
});