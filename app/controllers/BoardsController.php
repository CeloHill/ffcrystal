<?php
namespace App\Controllers;

use App\Init\Init;
use App\Games;
use App\Files;

class BoardsController extends Init
{

    public function index($area, $board)
    {
        $this->setSite('titulo', 'Final Fantasy Crystal - Mognet Central (Experiência Experimental)');
        $this->setSite('descricao', 'Nosso novo e inovador sistema de fóruns onde as pessoas podem conversar sobre vários assuntos');
        $this->setSite('keywords', 'final fantasy, JRPG, games, conversa, grupo');
        $this->setBreadcrumbs(['title'=>'Mognet Central (Experiência Experimental)', 'url'=>$this->getSite('url') . 'mognet/']);

        $_breadcrumbs = $this->getBreadcrumbs();

        $corpoLista    = $this->view('boards/index', compact('area', 'board'));
        $body['site']  = $this->getSite(true);
        $body['html']  = $this->view('boards/corpo-board', compact('corpoLista', 'area', 'board'));
        $body['breadcrumbs'] = $_breadcrumbs;

        return $body;
    }


}