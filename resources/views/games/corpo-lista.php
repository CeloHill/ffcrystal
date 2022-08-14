<header class="container-fluid topo-interno conteudo-geral" style="background-image: url('<?=$this->getSite('url')?>/resources/images/topo-geral/topo-<?=(random_int(0,10))?>.jpg')">
    <div class="inner-shadow">
        <div class="container">
            <div class="col-md-12">
                <div class="info">
                    <h1 class="titulo" id="titulo-game">
                        Games
                    </h1>
                </div>       
            </div>
        </div>
    </div>
</header>
<section class="menu-corpo conteudo">
    <div class="inner-menu">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav class="boxmenu tabs">
                        <ul class="-primary box-shadow">
                            <li class="menu-principal-game-p <?=(AREA == 'Games') ? 'selecionado' : ''?>"><a title="Games" href="<?=$this->getSite('url')?>games/">Games</a></li>
                            <li class="menu-principal-game-p <?=(AREA == 'Analises') ? 'selecionado' : ''?>"><a title="Análise" href="<?=$this->getSite('url')?>games/analises/">Análises</a></li>
                            <li class="menu-principal-game-p <?=(AREA == 'Personagens') ? 'selecionado' : ''?>"><a title="Personagens" href="<?=$this->getSite('url')?>games/personagens/">Personagens</a></li>
                            <li class="menu-principal-game-p <?=(AREA == 'Preços') ? 'selecionado' : ''?>"><a title="Preços" href="<?=$this->getSite('url')?>games/precos/">Preços</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<?=$corpoLista?>