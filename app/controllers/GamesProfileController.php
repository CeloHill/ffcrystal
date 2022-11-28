<?php
namespace App\Controllers;

use App\Init\Init;
use App\Games;
use App\Files;
use App\GamesCharacters;
use App\GamesSummons;
use App\GamesAccessories;
use App\GamesArmors;
use App\GamesItens;
use App\GamesSkills;
use App\GamesEnemies;
use App\GamesLocations;
// use App\GamesSoundtracks;
use App\GamesMagics;
use App\GamesGuidesPages;
use App\GamesGuidesChapters;
use App\GamesCharactersJobs;
use App\GamesLibraries;
use App\GamesConfigs;
use App\GamesWeapons;
use App\News;
use App\Trophies;
use App\controllers\GamesController;
use App\GamesLicenses;

class GamesProfileController extends Init
{
    private $game    = [];
    private $menu    = [];
    private $configs = [];

    public function setGame($game)
    {
        $this->game = $game;
    }

    public function getGame()
    {
        return $this->game;
    }

    public function setMenu($menu)
    {
        $this->menu = $menu;
    }

    public function getMenu()
    {
        return $this->menu;
    }

    public function setConfigs($config)
    {
        $this->configs = $config;
    }

    public function getConfig($config)
    {       
        return (isset($this->configs[$config])) ? $this->configs[$config] : false;
    }

    private function updateMenu($menu){
        $total = 0;
        $game = $this->getGame();
        $configs = new GamesConfigs();
        // echo $configs->countByGame($game['id']); die();
        if($configs->countByGame($game['id']) >= 1){
            $config = $configs->getConfigsByGame($game['id']);
            $this->setConfigs($config);
        }elseif($game['games_types_id'] == 5 && $game['games_parent_id'] > 0){
            $config = $configs->getConfigsByGame($game['games_parent_id']);
            $this->setConfigs($config);
        }else{
            $config = null;
        }
        
        $licencas = new GamesLicenses();
        // echo print_r($personagem->countByGame($game['id'])); die();
        if ($licencas->countByGame($game['id']) > 0){
            $menu['Licencas']['show'] = true;  
            $total++;  
        }

        $personagem = new GamesCharacters();
        // echo print_r($personagem->countByGame($game['id'])); die();
        if ($personagem->countByGame($game['id']) > 0){
            $menu['Personagens']['show'] = true;  
            $total++;  
        }

        $jobs = new GamesCharactersJobs();
        // echo print_r($personagem->countByGame($game['id'])); die();
        if ($jobs->countByGame($game['id']) > 0){
            $menu['Jobs']['show'] = true;    
            $total++;
        }

        $GameModel = new Games();
        if (count($GameModel->getExpansions($game['id'])['lista']) > 0){
            $menu['Expansoes']['show'] = true;    
            $menu['Expansoes']['lista'] = $GameModel->getExpansions($game['id'])['lista'];    
            $total++;
        }

        $GameModel = new Games();
        if (count($GameModel->getDLCs($game['id'])['lista']) > 0){
            $menu['DLCs']['show'] = true;    
            $menu['DLCs']['lista'] = $GameModel->getDLCs($game['id'])['lista'];    
            $total++;
        }

        $summons = new GamesSummons();
        if ($summons->countByGame($game['id']) > 0){
            $menu['Summons']['show'] = true;    
            if(!empty($config)){
                $menu['Summons']['name'] = $config['summons_name'];
            }
            $total++;
        }

        $accessories = new GamesAccessories();
        $armors      = new GamesArmors();
        $weapons     = new GamesWeapons();
        if ($accessories->countByGame($game['id']) > 0 || $armors->countByGame($game['id']) > 0 || $weapons->countByGame($game['id']) > 0){
            $menu['Equipamentos']['show'] = true;
            if(!empty($config) && !empty($config['armors_name'])){
                $menu['Equipamentos']['name'] = $config['armors_name'];
            }
            if($accessories->countByGame($game['id']) == 0 && $armors->countByGame($game['id']) == 0){
                $menu['Equipamentos']['url'] = 'armas';
            }else{
                $menu['Equipamentos']['url'] = 'equipamentos';
            }
            $menu['Equipamentos']['accessories'] = $accessories->countByGame($game['id']);
            $menu['Equipamentos']['armors']      = $armors->countByGame($game['id']);
            $menu['Equipamentos']['weapons']     = $weapons->countByGame($game['id']);
            $total++;
        }

        $skills = new GamesSkills();
        if ($skills->countByGameMenu($game['id']) > 0 && !empty($config) && $config['place_list_skills'] != 4){
            $menu['Habilidades']['show'] = true;   
            if(!empty($config)){
                $menu['Habilidades']['name'] = $config['skills_name'];
            } 
            $total++;
        }else{
            if(!empty($config)){
                $menu['Habilidades']['name'] = $config['skills_name'];
            } 
        }
        if(isset($_SESSION)){
            var_dump($config['skills_name']);
            echo $game['id'] . ': ' . $config['skills_name']; die();
        }
        $itens = new GamesItens();
        if ($itens->countByGame($game['id']) > 0){
            $menu['Itens']['show'] = true;    
            $total++;
        }

        $inimigos = new GamesEnemies();
        if ($inimigos->countByGame($game['id']) > 0){
            $menu['Inimigos']['show'] = true;    
            $total++;
        }

        // $soundtracks = new GamesSoundtracks();
        // if ($soundtracks->countByGame($game['id']) > 0){
        //     $menu['Soundtracks']['show'] = true;    
        // }

        $detonado = new GamesGuidesPages();
        if ($detonado->countByGame($game['id']) > 0){
            $menu['Detonado']['show'] = true;    
            $total++;
        }

        $trophies = new Trophies();
        if ($trophies->countByGame($game['id']) > 0){
            $menu['Trofeus']['show'] = true;    
            $total++;
        }

        $magics = new GamesMagics();
        if ($magics->countByGame($game['id']) > 0){
            $menu['Magias']['show'] = true;
            if(!empty($config)){
                $menu['Magias']['name'] = $config['magics_name'];
            }                
            $total++;
        }

        $locations = new GamesLocations();
        if ($locations->countByGame($game['id']) > 0){
            $menu['Locais']['show'] = true;    
            $total++;
        }
        if ($locations->countByGame($game['id']) > 0 && $this->getConfig('map') > 0){
            $menu['Mapa']['show'] = true; 
            $total++;   
        }

        $libraries = new GamesLibraries();
        if ($libraries->countByGame($game['id']) > 0){
            $menu['Galerias']['show'] = false;    
            $total++;
        }

        if ($libraries->countByGame($game['id'], 1) > 0){
            $menu['Imagens']['show'] = true;    
            $total++;
        }

        if ($libraries->countByGame($game['id'], 2) > 0){
            $menu['Artworks']['show'] = true;    
            $total++;
        }

        if ($libraries->countByGame($game['id'], 3) > 0){
            $menu['Logos']['show'] = true;    
            $total++;
        }

        $news = new News();
        if ($news->countByGame($game['id']) > 0){
            $menu['Artigos']['show'] = true;    
            $total++;
        }
        $menu['total'] = $total;
        // print_r($config);
        return $menu;
    }

    public function internetScore($id){
        $games   = new Games();
        $scores  = $games->getInternetScore($id);
        $_scores = 0;
        if(count($scores) > 0){
            foreach($scores as $score){
                $_scores = $score['score'] + $_scores;
            }
            return $_scores/count($scores);
        }else{
            return false;
        }
    }

    public function getParents($id)
    {
        $games   = new Games();
        $parents = $games->getParentGames($id);
        return $parents;
    }

    public function formatGameUpdate($updates)
    {
        foreach($updates['lista'] as $k => $update){
            if($update['type'] !== 'game'){
                $updates['lista'][$k]['text'] = 'Adicionado ' . $update['type'] . ' <a href="' . $update['url'] . '"><b>' . $update['title'] . '</b></a>';
            }else{
                $updates['lista'][$k]['text'] = 'Informações sobre <b>' . $update['title'] . '</b> foram atualizadas.';
            }
            $updates['lista'][$k]['date'] = (!empty($update['updated_at']) ? $this->dateFormat($update['updated_at'], 'd/m/Y', false) : $this->dateFormat($update['created_at'], 'd/m/Y', false));
        }
        return $updates;
    }

    public function checkGameUpdates($game, $page, $limit)
    {
        $games   = new Games();
        $Updates = $this->formatGameUpdate($games->getUpdates($game, $page, $limit));
        return json_encode($Updates);
    }

    public function profile($maq){
        $files = new Files();
        $games = new Games();
        $gamesCon = new GamesController();

        $game    = $games->getDataByUrl($maq);
        if(empty($game)){
            $this->redirect($this->getSite('url') . 'games/');
        }else{
            $parents = $this->getParents($game['id']);
            $is      = $this->internetScore($game['id']);
            $report  = $games->reportScores($game['id']);
            $game['rank'] = $gamesCon->getRankByViews($game['id']);
            $game['report'] = $report['lista'][0];
            $game['percent'] = $gamesCon->percentageDevelopment($game['id']);
            $game['guide'] = $gamesCon->guideNumbersDone($game['id']);
            $game['lists'] = $gamesCon->getTotalUsersListsByGame($game['id']);    
            $game['usersReviews'] = $games->getGamersReviews($game['id']);

            if(!empty($game['subtitle_lang'])){
                $lang = explode(',', $game['subtitle_lang']);
                if(count($lang) > 0){
                    foreach($lang as $language){
                        $language = trim($language);
                        $game['languages'][$language] = ['subtitle' => true, 'voice' => str_contains($game['voice_lang'], $language)];
                    }
                }
            }
            // $game['usersReviews']

            // print_r($game['report']);
            // die();

            // $game['updates'] = $this->checkGameUpdates($game['id']);
            // print_r($game['updates']);
            // die();
            foreach($game['report'] as $k => $report){
                if($k !== 'total'){
                    if($report == 0) {
                        $game['report'][$k] = '0%';
                    } else {
                        $game['report'][$k] = (($report*100)/$game['report']['total']) . '%';
                    }
                }
            }

            $games->updateViews($game['id']);
            $us = $games->getGamesMediaByUsers($game['id']);
            $game['users_score'] = isset($us[0]) ? $us[0]['media'] : null;
            // print_r($parents); die();
            if(count($parents) > 0){
                // $parent  = $games->getDataById($parents[0]['id'], 'title');
                $game['parents'] = $parents;
            }
        
            if($game['main_art'] > 0){
                $main_art = $files->getDataById($game['main_art']);
                $game['main_art_url'] =  $this->getSite('url_api') . $main_art['folder'] . $main_art['title'];
            }
            if($game['img_top'] > 0){
                // $img_top  = $files->getDataById($game['img_top']);
                $game['img_top_url'] =  $this->miniatura($game['img_top'], 1920, 600);
                // echo $game['img_top_url'];
                // die();
            }

            $game['internet_score'] = $is;

            $releaseDates = $games->getReleaseDates($game['id']);
            $date_now     = new \DateTime();
            $launch       = false;
            // print_r($releaseDates); die();
            foreach($releaseDates as $date){
                $date2    = new \DateTime($date['release_date']);
                if ($date_now < $date2 && !$launch) {
                    $launch = $date['release_date'];
                }
            }

            // echo $launch; die();

            $game['launch'] = $launch;

            $this->setGame($game);

            $menu  = [
                'Analise'       => ['show' => false], 
                'Personagens'   => ['show' => false], 
                'Jobs'          => ['show' => false], 
                'Trofeus'       => ['show' => false], 
                'Expansoes'     => ['show' => false], 
                'DLCs'          => ['show' => false], 
                'Summons'       => ['show' => false, 'name' => 'Summons'], 
                'Habilidades'   => ['show' => false, 'name' => 'Habilidades'], 
                'Itens'         => ['show' => false, 'name' => 'Itens'], 
                'Equipamentos'  => ['show' => false, 'name' => 'Equipamentos'], 
                'Inimigos'      => ['show' => false], 
                'Soundtracks'   => ['show' => false], 
                'Magias'        => ['show' => false, 'name' => 'Magias'], 
                'Locais'        => ['show' => false], 
                'Mapa'          => ['show' => false], 
                'Guias'         => ['show' => false], 
                'Licencas'      => ['show' => false], 
                'Videos'        => ['show' => false], 
                'Galerias'      => ['show' => false], 
                'Imagens'       => ['show' => false], 
                'Artworks'      => ['show' => false], 
                'Logos'         => ['show' => false], 
                'Detonado'      => ['show' => false], 
                'Artigos'       => ['show' => false]];
            
            $game['menu'] = $this->updateMenu($menu);
            $this->setGame($game);
            $this->setMenu($menu);
        }
    }


}