Vue.component('crystal-board-post', {
  components: {
    floatingModal
  },
  props: ['lista', 'site_url', 'user_id', 'area', 'board'],
  template: `
    <div>
      <div v-for="(post, index) in lista" :class="['board', 'post', board > 0 ? 'in-board' : 'clickable']" :ref="'post-' + post.id" @click="board > 0 ? null : loadBoard(post)">
        <div v-if="board > 0">
          <div>
            <div class="comentario-avatar"><a :href="site_url + 'membros/' + post.username + '/'"><img :src="post.avatar"></a></div>
            <div class="comentario-info">
              <div class="comentario-usuario">
                <div class="comentario-usuario-block">
                  <a :href="site_url + 'membros/' + post.username + '/'">
                    <span v-if="post.name !== ''"> {{ post.name }}</span>
                    <span v-else class="no-name">Usuário sem nome</span>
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
          <div class="comentario-avatar"><a :href="site_url + 'membros/' + post.username + '/'"><img :src="post.avatar"></a></div>
          <div class="comentario-info">
            <div class="comentario-usuario">
              <div class="comentario-usuario-block">
                <a :href="site_url + 'membros/' + post.username + '/'">
                  <span v-if="post.name !== ''"> {{ post.name }}</span>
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
      <crystal-floating-modal-report :author="user_id" :originalObject="reportObject" @close="closeReportModal" :showReport="showModalReport"></crystal-floating-modal-report>
      <div id="floatingModal">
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

    </div>
    `,
    data() {
      return {
        memoryState: null,
        loader:false,
        reportObject: {},
        deletePostObj: {},  
        showModal:false,
        showModalReport: false,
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
      openMenuLateral(index){
        this.lista[index].showMenuLateral = true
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
    },
    mounted() {
    }
});