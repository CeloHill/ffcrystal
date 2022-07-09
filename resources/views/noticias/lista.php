<script>
    $( document ).ready(function() {
        $('#pesquisa_termo').on('focus', function(e){
            var _this =  $(this);
            $(this).keypress(function(e){
                if(e.which == 13) {
                    window.location.href = '{URL_TERMO}' + _this.val();
                }            
            });
            return false; 
        });
        $('#lista_categorias').on('change', function(e){
            if($(this).val() != ''){
                window.location.href = '{URL_SELECT_CATEGORIA}' + $(this).val(); 
            }else{
                window.location.href = '{URL_NOTICIA}'; 
            }
        });
    });
</script>
    <header class="container-fluid topo-interno" style="background-image:url('{FUNDO_TOPO_LISTA_NOTICIAS}')">
        <div class="row inner-shadow perfil">
            <div class="container">
                <div class="col-md-12">
                    <div class="info">
                        <h1 class="titulo"><?=$titulo_noticias_principal?></h1>
                    </div>
                </div>
            </div>
        </div>
        <section class="menu-corpo">
            <div class="inner-menu">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <nav class="boxmenu">
                                <span class="opt-menu-mobile"><i class="bi bi-list"></i>Menu Notícias</span>
                                <a title="Notícias" href="{SITE_URL_NOTICIAS}" <!-- BEGIN MENU_PRINCIPAL_LISTA_NOTICIAS --> class="selecionado" <!-- END MENU_PRINCIPAL_LISTA_NOTICIAS -->>Notícias</a>
                                <a title="Artigos Especiais" href="{SITE_URL_NOTICIAS}categoria/4/" <!-- BEGIN MENU_PRINCIPAL_LISTA_ESPECIAIS --> class="selecionado" <!-- END MENU_PRINCIPAL_LISTA_ESPECIAIS -->>Artigos Especiais</a>
                                <a title="PlayStation" href="{SITE_URL_NOTICIAS}categoria/1/" <!-- BEGIN MENU_PRINCIPAL_LISTA_PS --> class="selecionado" <!-- END MENU_PRINCIPAL_LISTA_PS -->>PlayStation</a>
                                <a title="Xbox" href="{SITE_URL_NOTICIAS}categoria/2/" <!-- BEGIN MENU_PRINCIPAL_LISTA_XBOX --> class="selecionado" <!-- END MENU_PRINCIPAL_LISTA_XBOX -->>Xbox</a>
                                <a title="Nintendo" href="{SITE_URL_NOTICIAS}categoria/3/" <!-- BEGIN MENU_PRINCIPAL_LISTA_NINTENDO --> class="selecionado" <!-- END MENU_PRINCIPAL_LISTA_NINTENDO -->>Nintendo</a>
                                <a title="PC" href="{SITE_URL_NOTICIAS}categoria/15/" <!-- BEGIN MENU_PRINCIPAL_LISTA_PC --> class="selecionado" <!-- END MENU_PRINCIPAL_LISTA_PC -->>PC</a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </header>
    <section class="sec-principal corpo-conteudo">
        <div class="container">
            <div class="row">
                <section class="col-md-8 col-principal">
                    {LISTA_NOTICIAS}
                    <div class="lista-filtros">
                        <div class="input-procurar-filtro {CSS_TERMO_INPUT}">
                            <b class="fa fa-search"></b>
                            <input type="text" id="pesquisa_termo" name="termo" value="{PESQUISA_TERMO}" placeholder="O que você procura?">
                        </div>
                    </div>
                    <div class="lista-filtros-abc">
                        {LISTA_FILTROS_ABC}
                    </div>
                    <div class="lista-noticias">
                        {BLOCO_LISTA_NOTICIAS}
                    </div>
                    <div class="BlocoPaginacao">{PAGINACAO}</div>                    
                </section>
                <aside class="col-lg-4 col-12">
                    <section class="bloco-lateral">
                        {TITULO_FILTROS}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="bloco-filtros">
                                    <div class="filtro-bt">
                                        Categorias <i class="bi bi-chevron-down"></i>
                                        <span>{FILTRO_CATEGORIA_SELECIONADA}</span>
                                    </div>
                                    <div class="lista-elementos-filtros">
                                        <!-- BEGIN LISTA_CATEGORIA_BLOCO -->
                                        <a title="{LISTA_CATEGORIA_NOME}" href="{SITE_URL}noticias/categoria/{LISTA_CATEGORIA_VALOR}/"  class="{CLASS_CATEGORIA_SELECIONADO}">{LISTA_CATEGORIA_NOME}</a>
                                        <!-- END LISTA_CATEGORIA_BLOCO -->                                
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="bloco-lateral">
                        {LISTA_LATERAL_VIDEOS}
                        <div class="row">
                            <div class="lista-videos">
                                {CORPO_VIDEOS_LATERAL}        
                            </div>
                        </div>
                    </section>                        
                </aside>
            </div>
        </div>
    </section>