<?php
namespace App\Controllers;

use App\Init\Init;
use App\Games;
use App\Files;
use App\SearchConsole;
use App\News;

class SearchController extends Init
{

    public function list($filter = null)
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

        $corpoListaBlock  = '';
        $corpoLista       = $this->view('noticias/news-lista', compact('corpoListaBlock', 'categorias', 'news', 'titulo_dinamico', '_short'));
        $this->setSite('titulo', 'Final Fantasy Crystal - Artigos & Notícias');
        $this->setSite('descricao', 'Esteja por dentro de todas as novidades e rumores do universo de Final Fantasy.');
        $this->setSite('keywords', 'final fantasy, artigos, notícias, matérias, notícias Square Enix, notícias Final Fantasy, square enix, final fantasy series');

        $this->setBreadcrumbs(['title'=>'Notícias & Artigos', 'url'=>$this->getSite('url') . 'noticias/']);
        $body['site']  = $this->getSite(true);
        $body['html'] = $this->view('search/corpo', compact('corpoLista'));
        $body['breadcrumbs'] = $_breadcrumbs;

        return $body;
    }

}