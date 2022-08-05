<?php
namespace App\Controllers;

use App\Init\Init;
use App\News;
use App\Games;
use App\Users;
use App\controllers\GamesController;
use App\controllers\UsersController;

class PrincipalController extends Init
{
    public function index()
    {
        $_breadcrumbs = $this->getBreadcrumbs();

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
        $lista         = $noticias->getList('', 17);
        
        $games         = new Games();
        $lancamentos   = $games->getGamesNextReleases();
        $updates       = $games->getList([], 6, 'updated_at DESC');
        foreach($updates['lista'] as $k => $update){
            $percent = $games->gamesConfig($update['id']);

            if(!empty($percent)){
                $total = $percent['characters'] + 
                     $percent['enemies'] +
                     $percent['armors'] +
                     $percent['skills'] +
                     $percent['weapons'] +
                     $percent['accessories'] +
                     $percent['magics'] +
                     $percent['summons'] +
                     $percent['items'] +
                     $percent['locations'] +
                     $percent['jobs'] +
                     $percent['pages'];

                $actualInfo = $games->getPercentTotalDone($update['id']); 
                $actual = $actualInfo['characters'] + 
                        $actualInfo['enemies'] +
                        $actualInfo['armors'] +
                        $actualInfo['skills'] +
                        $actualInfo['weapons'] +
                        $actualInfo['accessories'] +
                        $actualInfo['magics'] +
                        $actualInfo['summons'] +
                        $actualInfo['items'] +
                        $actualInfo['locations'] +
                        $actualInfo['jobs'] +
                        $actualInfo['pages'];
                // echo $actual . ' / ';
                // echo $total;
                $updates['lista'][$k]['percent'] = intval(($actual*100)/$total);
                if($updates['lista'][$k]['percent'] > 100){
                    $updates['lista'][$k]['percent'] = 100;
                }
            }
        }
        // print_r($updates['lista']); die();
        $topNowPlaying = $games->getGameMorePlayedByNowPlaying();
        $topWellRated  = $games->getGamesMoreWellRated();

        $reviews       = $games->getReviews([], 5);
        $games_c       = new GamesController();

        $corpoListaBlock = $games_c->charactersBuildList(null, 8);
        $this->setBreadcrumbs(['title'=>'Principal', 'url'=>'/']);

        $user = new Users();
        $listaUsuarios       = $user->getLastUsers();
        $userProfile = new UsersController();

        $principalNews       = $this->view('noticias/news-block-list', compact('lista'));
        $body['html']        = $this->view('geral/principal', compact('principalNews', 'userProfile', 'topWellRated', 'topNowPlaying', 'listaUsuarios', 'corpoListaBlock', 'updates', 'destaques', 'subDestaques', 'lancamentos', 'games', 'reviews'));
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }

    public function terms()
    {
        $this->setBreadcrumbs(['title'=>'Termos de Uso', 'url'=>$this->getSite('url') . 'termos/']);
        
        $_breadcrumbs = $this->getBreadcrumbs();

        $this->setSite('titulo', 'Final Fantasy Crystal - Termos de Uso');
        $this->setSite('descricao', 'Conheça nossos termos de uso antes de prosseguir com a utilização da Final Fantasy Crystal e nossos serviços.');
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

        $this->setSite('titulo', 'Final Fantasy Crystal - Login na Comunidade');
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

        $this->setSite('titulo', 'Final Fantasy Crystal - Login na Comunidade');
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

        $this->setSite('titulo', 'Final Fantasy Crystal - Registro na Comunidade');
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
        $this->setSite('titulo', 'Final Fantasy Crystal - Política de Privacidade');
        $this->setSite('descricao', 'Conheça nossa política de privacidade.');
        $this->setSite('keywords', '');

        $_breadcrumbs = $this->getBreadcrumbs();
        $body['site']  = $this->getSite(true);
        $body['html']        = $this->view('geral/privacidade', []);
        $body['breadcrumbs'] = $_breadcrumbs;
        return $body;
    }
}