<?php
namespace App\Controllers;

use App\Games;
use App\GamesCharacters;
use App\Files;
use App\controllers\GamesProfileController;
use App\GamesDynamicContent;
use App\GamesLicenses;
use App\GamesWeapons;
use App\GamesSkills;
use App\GamesSummons;

class GamesLicensesController extends GamesProfileController
{

  public function list($maq, $category = null, $class = null){
    parent::profile($maq);
    
    $files = new Files();
    $game  = $this->getGame();

    $this->setSite('titulo', $game['title'] . ' Licenças - Final Fantasy Crystal');
    $this->setSite('descricao', 'Lista de licenças de ' . $game['title'] . ', conheça todos os status, locais, estratégias além de muitas outras informações.');
    $this->setSite('keywords', 'final fantasy, licenças, licenses, ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
    $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
    $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
    $this->setBreadcrumbs(['title'=>'Licenças', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/licenças/']);
    if($game['main_art_url']){
        $this->setSite('share_img', $game['main_art_url']);
    }
    
    $_itens     = $this->buildList($maq, $game['id'], $category, $class);
    $itens      = $_itens['fullList'];
    $categoria  = '';

    $config['currency']                 = $this->getConfig('currency');
    $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
    $config['json_list']                = $this->getConfig('json_licenses_list');
    $config['armors_name']              = $this->getConfig('armors_name');
    $url_string = 'licencas';

    $dcList = new GamesDynamicContent();
    $dc     = $dcList->getContent($game['id'], 10);

    $model = new GamesLicenses();
    $_titulo_principal = 'Licenças';
    $categorias = $categorias = $model->getCategories($game['id']);

    if($category !== null){
      foreach($categorias as $categoria){
        if($category == $categoria['id']){
          $_titulo_principal = $categoria['title'];
          $this->setBreadcrumbs(['title'=>$categoria['title'], 'url'=>$this->url_slug($categoria['title'])]);
        }
      }
    }

    $_breadcrumbs = $this->getBreadcrumbs();
    $corpo_game = $this->view('games/damnTable-list', compact('itens', 'url_string', 'category', 'categorias', '_titulo_principal', 'config', 'game', 'dc'));

    $body['site']  = $this->getSite(true);
    $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game', '_breadcrumbs'));
    $body['breadcrumbs'] = $_breadcrumbs;
    return $body;
  }

  public function buildList($maq, $game, $category = null, $class = null, $where = null, $whereTable = null, $query = null, $pageSize = 20, $id = null)
  {
    $model = new GamesLicenses();
    $lista = $model->getLicensesByGame($game, $category, $query, 21);
    
    foreach ($lista['list'] as $key => $item){
      $lista['list'][$key]['link']               = $this->getSite('url') . 'games/' . $maq . '/licencas/' . $this->url_slug($item['title']) . '/' . $item['id'];
    }

    $retorno['fullList']   = $lista;
    
    return $retorno;
  }

    public function licenseProfile($maq, $charName, $localId)
    {
        parent::profile($maq);
        $game       = $this->getGame();
        $redirectTo = $this->getSite('url') . 'games/' . $game['url'] . '/itens/';

        if(!is_numeric($localId)){
            $this->redirect($redirectTo);
        }else{
            $licensesM   = new GamesLicenses();
            $local        = $licensesM->getLicensesById($localId); 
        }

        if(empty($local)){
            $this->redirect($redirectTo);
        }else{
            $buy         = [];
            $licenses     = [];
            
            $_w = $licensesM->getWeaponsBuyByLicenses($localId);
            $_i = $licensesM->getItensBuyByLicenses($localId);
            $_a = $licensesM->getArmorsBuyByLicenses($localId);
            $_m = $licensesM->getMagicsBuyByLicenses($localId);

            $weaponsFind = $licensesM->getWeaponsFindByLicenses($localId);
            $armorsFind  = $licensesM->getArmorsFindByLicenses($localId);
            $itensFind   = $licensesM->getItensFindByLicenses($localId);
            $magicsFind  = $licensesM->getMagicsFindByLicenses($localId);

            if(count($_w) > 0){
                $buy['weapons'] = $_w;
            }
            if(count($_i) > 0){
                $buy['items'] = $_i;
            }
            if(count($_a) > 0){
                $buy['armors'] = $_a;
            }
            if(count($_m) > 0){
                $buy['magics'] = $_m;
            }

            if(count($weaponsFind) > 0){
                $buy['treasures']['weapons'] = $weaponsFind;
            }

            if(count($itensFind) > 0){
                $buy['treasures']['items']   = $itensFind;
            }

            if(count($armorsFind) > 0){
                $buy['treasures']['armors']  = $armorsFind;
            }

            if(count($magicsFind) > 0){
                $buy['treasures']['magics']  = $magicsFind;
            }

            // print_r($buy); die();

            $this->setSite('titulo', $game['title'] . ' ' . $local['title'] . ' - Final Fantasy Crystal');
            $this->setSite('descricao', 'Conheça mais sobre ' . $local['title'] . ' em ' . $game['title'] . ', tenha acesso a armas, habilidades dentre várias outras informações.');
            $this->setSite('keywords', 'final fantasy, personagem, perfil, ' . $local['title'] . ', ' . $game['title'] . ', ' . $game['alternative_titles'] . ', guides, análises, reviews, square enix, final fantasy series');
            if($game['main_art_url']){
                $this->setSite('share_img', $game['main_art_url']);
            }

            $this->setBreadcrumbs(['title'=>'Games', 'url'=>$this->getSite('url') . 'games/']);
            $this->setBreadcrumbs(['title'=>$game['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/']);
            $this->setBreadcrumbs(['title'=>'Licenças', 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/licencas/']);
            $this->setBreadcrumbs(['title'=>$local['title'], 'url'=>$this->getSite('url') . 'games/' . $game['url'] . '/licencas/' . $this->url_slug($local['title']) . '/' . $local['id'] . '/']);

            $config['currency']                 = $this->getConfig('currency');
            $config['currency_symbol_position'] = $this->getConfig('currency_symbol_position');
            $config['json_list']                = $this->getConfig('json_licenses_list');
            $config['skills_name']              = $this->getConfig('skills_name');
            $config['magics_name']              = $this->getConfig('magics_name');
            $config['icon_max_width']           = $this->getConfig('icon_max_width');

            $licenças   = new GamesLicensesController();
            $_itens     = $licenças->buildList($maq, $game['id'], ['licenses', $localId]);
            $itens      = $_itens['fullList'];

            $dcList = new GamesDynamicContent();
            $dc     = $dcList->getContent($game['id'], 1, $localId);

            $corpo_game = $this->view('games/local-profile', compact('dc', 'buy', 'itens', 'config', 'local', 'game'));

            $_breadcrumbs = $this->getBreadcrumbs();
            $body['site']  = $this->getSite(true);
            $body['html']  = $this->view('games/corpo-perfil', compact('game', 'corpo_game'));
            $body['breadcrumbs'] = $_breadcrumbs;

            return $body;
        }
    }
}