<?php
namespace App\Controllers;

use App\Init\Init;
use App\Games;
use App\News;
use App\Commentaries;
use App\Users;

class NewsController extends Init
{
    private $news = [];

    public function setGame($game)
    {
        $this->game = $game;
    }

    public function index(){
        $lindo       = 'BEM LINDO! IIII';
        $description = 'ULTRA LINDAUM MEIXO!';
        $titulo_noticias_principal = 'Notícias Legais bagaraio';
        $destaqueImg = 'http://localhost/gamerscafe/resources/noticias/materia/131/gamesdif_21936_1900x600.jpg';
        $destaqueImg = 'http://localhost/gamerscafe/resources/games/topo/8vkq0zb_8562.jpg';
        // $lista_noticia = $app->view('noticias/lista', compact('titulo_noticias_principal'));

        $games = new Games();
        $lista = $games->getList();
        $body  = $this->view('games/corpo-lista', compact('lista'));

        return $body;
    }

    public function newsBuildList($query = '', $pageSize = 20, $filter=[], $newsPerLine = 3)
    {
        $news            = new News();
        $lista           = $news->getList($query, $pageSize, $filter);
        $corpoLista      = $this->view('noticias/news-block-list', compact('lista', 'news', 'newsPerLine'));
        $retorno['html'] = $corpoLista;
        $retorno['count']['total'] = $lista['total'];
        return $retorno;
    }

    public function list()
    {
        $this->setBreadcrumbs(['title'=>'noticias', 'url'=>'noticias']);
        $_breadcrumbs = $this->getBreadcrumbs();

        $news          = new News();
        $titulo_dinamico  = '';
        $_short        = '';
        $categorias   = $news->getCategorias();

        if(defined('CATEGORIA')){
            $titulo_dinamico = $news->getCategoryById(CATEGORIA)['title'];
        }

        $corpoListaBlock  = $this->newsBuildList();
        $corpoLista       = $this->view('noticias/news-lista', compact('corpoListaBlock', 'categorias', 'news', 'titulo_dinamico', '_short'));
        $this->setSite('titulo', 'Save Crystal - Artigos & Notícias');
        $this->setSite('descricao', 'Esteja por dentro de todas as novidades e rumores do universo de Final Fantasy.');
        $this->setSite('keywords', 'final fantasy, artigos, notícias, matérias, notícias Square Enix, notícias Final Fantasy, square enix, final fantasy series');

        $this->setBreadcrumbs(['title'=>'Notícias & Artigos', 'url'=>$this->getSite('url') . 'noticias/']);
        $body['site']  = $this->getSite(true);
        $body['html'] = $this->view('noticias/corpo-lista-noticias', compact('corpoLista'));
        $body['breadcrumbs'] = $_breadcrumbs;

        return $body;
    }

    public function article($id){
        $noticias  = new News();
        $noticias->updateViews($id);
        $artigo    = $noticias->getArticle($id)[0];
        $ultArtigo = $this->newsBuildList('', 3, [['where' => ' AND n.id != ' . $id]]);
        if(!empty($artigo['iconUrl'])){
            $artigo['avatar'] = $artigo['iconUrl'];
        }else{
            $artigo['avatar'] = $artigo['file_url'];
        }

        $games  = new Games();
        $gr     = $games->getGamesByNews($id);
        
        $comments = new Commentaries();
        $comments_list = $comments->getComments('news', $id);

        $users = new Users();
        $reactions_list = $users->getReactions('news', $id);

        $this->setBreadcrumbs(['title'=>'Notícias & Artigos', 'url'=>$this->getSite('url') . 'noticias/']);
        $this->setBreadcrumbs(['title'=>$artigo['title'], 'url'=>$this->getSite('url') . 'noticias/' . $this->url_slug($artigo['title']) . '/' . $artigo['id']]);
        $this->setSite('titulo', $artigo['title'] . ' - Artigos & Notícias - Save Crystal');
        $this->setSite('descricao', $artigo['description']);
        $this->setSite('keywords', $artigo['tags'] . ', artigos final fantasy, notícias, matérias, notícias Square Enix, notícias Final Fantasy, square enix, final fantasy series');
        $this->setSite('share_img', ($artigo['img_feature'] > 0) ? $this->miniatura($artigo['img_feature'], 1920, 600) : $this->miniatura($artigo['img_small'], 230, 120));
        
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('noticias/article', compact('artigo', 'gr', 'comments_list', 'reactions_list', 'ultArtigo'));
        $body['breadcrumbs'] = $this->getBreadcrumbs();
        return $body;
    }

}