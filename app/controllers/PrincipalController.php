<?php
namespace App\Controllers;

use App\Init\Init;
use App\News;
use App\Games;
use App\Users;
use App\System;
use App\Polls;
use App\controllers\GamesFolderController;
use App\controllers\GamesController;
use App\controllers\UsersController;

class PrincipalController extends Init
{
    public function index()
    {
        $_breadcrumbs = $this->getBreadcrumbs();
        //place this before any script you want to calculate time
        $time_start = microtime(true); 
        $noticias      = new News();
        $destaques     = $noticias->getDestaques();
        foreach($destaques['lista'] as $k => $destaque){
            if($destaque['type'] == 'news'){
                $destaques['lista'][$k]['link'] = $this->getSite('url') . 'noticias/' . $this->url_slug($destaque['title']) . '/' . $destaque['id'] . '/';
            }else{
                $destaques['lista'][$k]['link'] = $this->getSite('url') . 'games/' . $destaque['url'] . '/analise/';
            }
        }

        $subDestaques  = $noticias->getSubDestaques();
        $lista         = $noticias->getList('', 12);
        $games_c       = new GamesController();
        $games         = new Games();


        $lancamentos   = $games->getGamesNextReleases();
        $agendaGames = $games_c->todayInGames();
        // print_r($agendaGames);
        // die();
        $updates       = $games->getList([], 6, 'updated_at DESC');
        // $system        = new System();
        // $views         = $system->allViews();
        // print_r($agendaGames); die();
        $views         = 0;
        foreach($updates['lista'] as $k => $update){
            $updates['lista'][$k]['percent'] = $games_c->percentageDevelopment($update['id']);
        }        

        // print_r($updates['lista']); die();
        $topNowPlaying = $games->getGameMorePlayedByNowPlaying();
        $topWellRated  = $games->getGamesMoreWellRated();

        $reviews = $games->getReviews([], 5);
        $promotionsList = $games->getPricing([], 1000);
        
        $pricing = new GamesFolderController();
        $promotions = [];
        $time_end = microtime(true);

        //dividing with 60 will give the execution time in minutes otherwise seconds
        $execution_time = ($time_end - $time_start)/60;

        //execution time of the script
        echo '<b>Total Execution Time:</b> '. number_format((float)$execution_time, 2, '.', '').' Mins';
        // if you get weird results, use number_format((float) $execution_time, 10)

        foreach($promotionsList['lista'] as $k => $game){
            $promotionsList['lista'][$k]['price'] = $pricing->getPricing($game['id']);
            foreach($promotionsList['lista'][$k]['price'] as $key => $price){
                if($price['discount_percent'] > 0){
                    //unset($promotions['lista'][$k]);
                    $promotions[] = $promotionsList['lista'][$k];
                }
            }
        }
        
        $corpoListaBlock = $games_c->charactersBuildList(null, 8);
        $this->setBreadcrumbs(['title'=>'Principal', 'url'=>'/']);

        $user = new Users();
        $listaUsuarios       = $user->getLastUsers();
        $userProfile = new UsersController();

        $_polls = new Polls();
        $poll['question'] = $_polls->getLastPoll();
        if(isset($poll['question']['id'])){
            $poll['answers'] = $_polls->getAnswers($poll['question']['id']);
        }

        $principalNews       = $this->view('noticias/news-block-list', compact('lista'));
        $body['html']        = $this->view('geral/principal', compact('agendaGames', 'promotions', 'principalNews', 'views', 'poll', 'userProfile', 'topWellRated', 'topNowPlaying', 'listaUsuarios', 'corpoListaBlock', 'updates', 'destaques', 'subDestaques', 'lancamentos', 'games', 'reviews'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function terms()
    {
        $this->setBreadcrumbs(['title'=>'Termos de Uso', 'url'=>$this->getSite('url') . 'termos/']);
        
        $_breadcrumbs = $this->getBreadcrumbs();

        $this->setSite('titulo', 'Save Crystal - Termos de Uso');
        $this->setSite('descricao', 'Conheça nossos termos de uso antes de prosseguir com a utilização da Save Crystal e nossos serviços.');
        $this->setSite('keywords', '');
        $body['site']  = $this->getSite(true);
        $body['html']        = $this->view('geral/termos', []);
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function login($estado = null, $code = null)
    {
        $this->setBreadcrumbs(['title'=>'Login', 'url'=>$this->getSite('url') . 'login/']);
        $_breadcrumbs = $this->getBreadcrumbs();
        $username = null;
        if(!empty($code)){
            $user = new Users();
            $find = $user->findUserByRememberToken($code);
            if(count($find) > 0){
                $estado = 'redefinir';
            }
        }

        $this->setSite('titulo', 'Save Crystal - Login na Comunidade');
        $this->setSite('descricao', 'Entre para a melhor comunidade fã de Final Fantasy no Brasil.');
        $this->setSite('keywords', '');
        $body['site']  = $this->getSite(true);
        $body['html']        = $this->view('geral/login', compact('estado', 'code'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function ativar($usuario, $hash)
    {
        $this->setBreadcrumbs(['title'=>'Login', 'url'=>$this->getSite('url') . 'login/']);
        
        $_breadcrumbs = $this->getBreadcrumbs();

        $this->setSite('titulo', 'Save Crystal - Login na Comunidade');
        $this->setSite('descricao', 'Entre para a melhor comunidade fã de Final Fantasy no Brasil.');
        $this->setSite('keywords', '');
        $users = new Users();
        $act = $users->activate($hash, $usuario);
        $estado = '';
        if(count($act) > 0){
            $estado = 'ativo';
        }

        $body['site']  = $this->getSite(true);
        $body['html']        = $this->view('geral/login', compact('estado'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function signup()
    {
        $this->setBreadcrumbs(['title'=>'Registro', 'url'=>$this->getSite('url') . 'registro/']);
        
        $_breadcrumbs = $this->getBreadcrumbs();

        $this->setSite('titulo', 'Save Crystal - Registro na Comunidade');
        $this->setSite('descricao', 'Entre para a melhor comunidade fã de Final Fantasy no Brasil.');
        $this->setSite('keywords', '');
        $body['site']  = $this->getSite(true);
        $body['html']        = $this->view('geral/login', []);
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function privacy()
    {
        $this->setBreadcrumbs(['title'=>'Política de Privacidade', 'url'=>$this->getSite('url') . 'privacy/']);
        $this->setSite('titulo', 'Save Crystal - Política de Privacidade');
        $this->setSite('descricao', 'Conheça nossa política de privacidade.');
        $this->setSite('keywords', '');

        $_breadcrumbs = $this->getBreadcrumbs();
        $body['site']  = $this->getSite(true);
        $body['html']        = $this->view('geral/privacidade', []);
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }
}