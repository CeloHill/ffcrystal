<?php
namespace App\Controllers;

use App\Banners;
use App\Init\Init;
use App\GamesLocations;
use App\Users;
use App\Games;
use App\News;
use App\Updates;
use App\Follow;
use App\Links;
use App\Boards;
use App\Commentaries;
use App\controllers\UsersController;
use App\controllers\EmailController;
use App\Files;
use App\NowPlaying;

class CrystalController extends Init
{

    public function location($id)
    {
        $locais = new GamesLocations();
        $local  = $locais->crystalLocation($id);
        // print_r($local);
        return json_encode($local);

    }

    public function removeReaction()
    {
        $retorno['success'] = false;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post    = json_decode(file_get_contents('php://input'), true);
            $uMod    = new Users();
            $info    = $uMod->removeReaction($post['params']['id'], $post['params']['area'], $post['params']['userToken']);
            $retorno['success'] = true;
        }
        return json_encode($retorno);
    }

    public function upload() 
    {
        $retorno['success'] = false;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $image = new Files();
            $post    = $_FILES;
            $usersStore = $this->getServer('path') . 'resources/users/posts/' . $_SESSION['users_id'] . '/';            
            $extension = explode('.', $post['files']['name'][0]);
            $name = ($image->getLastId()['id']+1) . '.' . end($extension);
            $allowed = array("image/jpeg", "image/jpg", "image/gif", "image/png");

            if(!empty($_FILES['files']['type'][0]) && !in_array($_FILES['files']['type'][0], $allowed)) {
                $retorno['success'] = false;
                $retorno['error'] = 'Apenas é permitido o envio de imagens jpeg/jpg, gif ou png.';
            }else{
                $image->saveImage($name, $_FILES['files']['name'][0], 'resources/users/posts/' . $_SESSION['users_id'] . '/', end($extension), (filesize($post['files']['tmp_name'][0]) > 0 ? filesize($post['files']['tmp_name'][0]) : 0));

                if (!file_exists($usersStore)) {
                    // echo public_path() . $file['new_path'];
                    mkdir($usersStore, 0775);
                }
                move_uploaded_file($post['files']['tmp_name'][0], $usersStore . $name);
                $retorno['file'] =  [$image->getLastId()];
                $retorno['success'] = true;
            }

        }
        return json_encode($retorno);
    }

    public function reaction()
    {
        $retorno['success'] = false;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post    = json_decode(file_get_contents('php://input'), true);
            $uMod    = new Users();
            $info    = $uMod->reaction($post['params']['id'], $post['params']['area'], $post['params']['reaction'], $post['params']['userToken']);
            $retorno['success'] = true;
        }
        return json_encode($retorno);
    }

    public function boards($area = null, $board = null, $action = null)
    {
        $retorno['success'] = false;
        $uMod    = new Boards();
        $filter  = $_GET;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action == null) {
                $post    = $_POST;
                $info    = $uMod->addPost($post);
                $getId   = $uMod->getLastId();
                $uModel   = new Updates();
                $uModel->add(21, [$_SESSION['users_id']], $this->getSite('url') . 'mognet/' . $post['area'] . '/' . $getId['id'] . '/', '', 'bi bi-heart-fill', 0, 'boards', $board);
                $retorno['success'] = $info;
            }elseif($action == 'like'){
                $retorno = [];
                $model    = new Boards();
                $uModel   = new Updates();
                $postagem = $model->getBoard($board);
                if ($model->checkLike($board)['liked'] == 0) {
                    $retorno['success'] = $model->like($board);
                    if(isset($postagem['users_id'])){
                        $uModel->add(14, [$_SESSION['users_id']], '', '', 'bi bi-heart-fill', $postagem['users_id'], 'boards', $board);
                    }
                }else{
                    if(isset($postagem['users_id'])){
                        $uModel->remove(14, 'commentaries', $board, $postagem['users_id']);
                    }
                    $retorno['success'] = $model->unlike($board);
                }
                return json_encode($retorno);
            }
        } else if ($_SERVER['REQUEST_METHOD'] === 'DELETE'){
            $retorno['success'] = $uMod->remove($board);
            return json_encode($retorno);
        } else if ($_SERVER['REQUEST_METHOD'] === 'GET'){
            $post    = $_POST;
            if ($board) {
                $info    = $uMod->getBoard($board);
            } else {
                $info    = $uMod->getBoardsPosts($area, $filter);
            }
            foreach($info as $key => $post){
                $info[$key]['created_at'] = $this->dateFormat($post['created_at']); 
                $info[$key]['timeElapsed'] = $this->timeElapsed($post['created_at']);
            }
            $retorno['lista'] = $info;
        }
        return json_encode($retorno);
    }

    public function getUrlType($url)
    {
        $retorno = 'Site';
        if (strpos($url, 'youtube.com')) {
            $retorno = 'Youtube';
        } elseif (strpos($url, 'spotify.com')) {
            $retorno = 'Spotify';
        }

        return $retorno;
    }

    public function registerUrl($urls)
    {
        $retorno = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $regex = "((https?|ftp)\:\/\/)?";
            $regex .= "([a-z0-9+!*(),;?&=\$_.-]+(\:[a-z0-9+!*(),;?&=\$_.-]+)?@)?";
            $regex .= "([a-z0-9-.]*)\.([a-z]{2,3})";
            $regex .= "(\:[0-9]{2,5})?";
            $regex .= "(\/([a-z0-9+\$_-]\.?)+)*\/?";
            $regex .= "(\?[a-z+&\$_.-][a-z0-9;:@&%=+\/\$_.-]*)?";
            $regex .= "(#[a-z_.-][a-z0-9+\$_.-]*)?";

            $post    = $_POST;
            $_urls = json_decode($post['urls']);
            if(is_array($_urls)) {
                foreach($_urls as $_url){
                    if (preg_match("/^$regex$/i", $_url)) {
                        $links = new Links();
                        $retorno = $links->get($_url);
                        if (empty($retorno)) {
                            $tags = @get_meta_tags($_url);
                            // print_r($tags);
                            $title = (isset($tags['twitter:title']) ? $tags['twitter:title'] : '');
                            $description = (isset($tags['description']) ? $tags['description'] : $_url);
                            $urlPreParse = parse_url($_url);
                            $tipo = $this->getUrlType($urlPreParse['host']);
                            $external_key = ($tipo == 'Youtube' ? $tags['twitter:player'] : null);
                            $file = null;
                            $getLastId = $links->getLastLink();
                            $accessKey = md5((isset($getLastId['id']) ? $getLastId['id'] : 1));
                            $image = new Files();
                            if(isset($tags['twitter:image'])){
                                $imgExtension = explode('.', $tags['twitter:image']);
                                $_extension = end($imgExtension);
                                $imgOriginalName = explode('/', $tags['twitter:image']);
                                $_originalName = end($imgOriginalName);
                                $image->saveImage($accessKey . '.' . end($imgExtension), $_originalName, 'resources/links/', $_extension, 0);
                                @file_put_contents($this->getServer('path') . 'resources/links/' . $accessKey . '.' . end($imgExtension), file_get_contents($tags['twitter:image']));
                                $file = $image->getLastId();
                            }
                            $links->add($_url, $file['id'], $accessKey, $title, $description, $tipo, $external_key, json_encode($tags));
                            $retorno = $links->get($_url);
                        }
                        $urlParsed = parse_url($retorno['link']);
                        $retorno['link'] = $urlParsed['host'];
                    }
                }
            }
        // } else {

        }
        return json_encode($retorno);
    }

    public function updateMessageBuilder($mensagem, $vars)
    {
        global $db;
        $_aVars = [];
        preg_match_all('/{(.*?)}/', $mensagem, $_m);
        $eVars = json_decode($vars);
        
        $mensagem_retorno = $mensagem;
        foreach ($_m[1] as $key => $var){
            $eDb   = explode(':', $var);
            if(count($eDb)>1){
                if(is_array($eVars)){
                    $_sql = 'SELECT ' . $eDb[2] . ' FROM ' . $eDb[0] . ' WHERE id = '. $eVars[$key];
                }else{
                    $_sql = 'SELECT ' . $eDb[2] . ' FROM ' . $eDb[0] . ' WHERE id = '. $eVars;
                }
                // echo $_sql;
                $registros = $this->Db()->query($_sql);
                $row   = $registros->fetchAll(\PDO::FETCH_ASSOC);
                if(isset($row[0])){
                    $row = $row[0];
                }
                // echo $_sql;
                $_aVars[$key][$_m[0][$key]] = $row[$eDb[2]];
            }else{
                if(is_array($eVars)){
                    $_aVars[$key][$_m[0][$key]] = $eVars[$key];
                }else{
                    $_aVars[$key][$_m[0][$key]] = $eVars;
                }
            }
            $_mensagem        = explode($_m[0][$key], $mensagem_retorno);
            $mensagem_retorno = implode($_aVars[$key][$_m[0][$key]], $_mensagem);
        }
        
        return $mensagem_retorno;
    }

    public function readUpdates()
    {
        if(isset($_SESSION['users_id'])){
            $retorno['success'] = false;
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $uMod = new Updates();
                $uMod->read();
                $retorno['success'] = true;
            }
            return json_encode($retorno);
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }

    public function updates()
    {
        if(isset($_SESSION['users_id'])){
            $retorno['success'] = false;
            $uMod = new Updates();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $retorno['success'] = true;
            }elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $retorno['success'] = true;
            }elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $retorno['total'] = $uMod->totalNotRead();
                $retorno['lista'] = $uMod->get();
                foreach($retorno['lista'] as $k => $lista){
                    $retorno['lista'][$k]['mensagem'] = $this->updateMessageBuilder($lista['message'], $lista['vars']);
                    $retorno['lista'][$k]['data']     = $this->dateFormat($lista['created_at']) . ' (' . $this->timeElapsed($lista['created_at']) .')';
                }
                $retorno['success'] = true;
            }
            return json_encode($retorno);
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }

    public function rate()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post    = json_decode(file_get_contents('php://input'), true);
            $usuario = new Users();
            $usuario->setUsersGamesRates($_SESSION['users_id'], $post['game'], $post['rate']);
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }

    public function nowPlaying($game)
    {
        if(isset($_SESSION['users_id'])){
            $retorno['success'] = false;
            $nMod = new NowPlaying();
            $uMod = new Updates();
            $gMod = new Games();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nMod->add($game);
                $_game = $gMod->getDataById($game);
                $uMod->add(19, [$_SESSION['users_id'], $game], $this->getSite('url') . 'games/' . $_game['url'] . '/', '', 'bi bi-controller');
                $retorno['success'] = true;
            }elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $nMod->remove();          
                $retorno['success'] = true;  
            }elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {           
                $retorno['success'] = true;
                $_getGame = $nMod->get();
                $retorno['game'] = (isset($_getGame[0]) ? $_getGame[0] : '');
            }
            return json_encode($retorno);
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }

    public function loadBanner($local)
    {
        $post   = json_decode(file_get_contents('php://input'), true);
        $banner = new Banners();
        if($post['local'] == 'crystal-banner-rodape'){
            $minWidth = 728;
            $maxWidth = 970;
            $minHeight = 90;
            $maxHeight = 250;

            $resultado = $banner->getBanner($minWidth, $minHeight, $maxWidth, $maxHeight);

            $retorno['html'] =  '<a href="' . $this->getSite('url') . 's/' . $resultado['id'] . '/"><img width="' . $resultado['width'] . '" height="' . $resultado['height'] . '" src="' . $resultado['url_media'] . '"></a>';
            $retorno['dimensoes'] = '728-90';
        }else{
            $minWidth = 300;
            $maxWidth = 300;
            $minHeight = 250;
            $maxHeight = 250;

            $resultado = $banner->getBanner($minWidth, $minHeight, $maxWidth, $maxHeight);
            if(empty($resultado['ad_code'])){
                $retorno['html'] =  '<a href="' . $this->getSite('url') . 's/' . $resultado['id'] . '/"><img width="' . $resultado['width'] . '" height="' . $resultado['height'] . '" src="' . $resultado['url_media'] . '"></a>';
            }else{
                $retorno['html'] = $resultado['code'];
            }
            $retorno['dimensoes'] = '300-250';
        }
        return json_encode($retorno);

    }

    public function getUsersGamesLists()
    {
        $post      = $_POST;
        $uMod      = new Users();
        $gamesMod  = new Games();
        $released  = false;
        $lista         = $uMod->getUsersGamesLists();
        $lista_pessoal = $uMod->getUsersGamesLists($post['game']);
        $releaseDates  = $gamesMod->getReleaseDates($post['game']);
        if($releaseDates){
            foreach($releaseDates as $date){
                if(strtotime($date['release_date']) <= strtotime(date('Y-m-d'))){
                    $released = true;
                }
            }
        }

        foreach($lista as $k => $list){
            $lista[$k]['selected'] = false; 
            if(!$released && $list['name'] !== 'Desejo'){
                $lista[$k]['disabled'] = true; 
            }else{
                $lista[$k]['disabled'] = false; 
            }
        }

        foreach($lista as $k => $list){
            foreach($lista_pessoal as $pessoal){
                if($list['id'] == $pessoal['users_games_lists_id']){
                    $lista[$k]['selected'] = true; 
                }
            }
        }

        return json_encode($lista);
    }

    public function follow($user_id)
    {
        if(isset($_SESSION['users_id'])){
            $retorno = [];
            $retorno['success'] = false;
            $follow = new Follow();
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $_check = $follow->getFollowStats($user_id);
                $retorno['following'] = false;
                $retorno['followed']  = false;
                foreach($_check as $check){
                    if($check['user_id'] == $_SESSION['users_id']){
                        $retorno['following'] = true;
                    }elseif($check['followed_users_id'] == $_SESSION['users_id']){
                        $retorno['followed'] = true;
                    }
                }
                $retorno['success'] = true;

            }elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if($user_id !== $_SESSION['users_id']){
                    $retorno['success'] = $follow->add($user_id);
                }
            }elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                if($user_id !== $_SESSION['users_id']){
                    $retorno['success'] = $follow->remove($user_id);
                }
            }
            return json_encode($retorno);
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }

    public function consoles()
    {
        $retorno = [];
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $games = new Games();
            $retorno = $games->getConsolesList();
            return json_encode($retorno);
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }

    public function followUser ($user_id)
    {
        $success = false;
        $user = new Users();
        $uModel = new Updates();
        $mail = new EmailController();
        if($user->checkUserFollowing($user_id)['total'] == 0){
            $success = $user->followUser($user_id);
            $user_info = $user->getUser($user_id);
            $uModel->add(22, [$_SESSION['users_id']], $this->getSite('url') . 'membros/' . $_SESSION['username'] . '/', $_SESSION['avatar'], 'bi bi-tropical-storm', $user_id);
            $mail->followingUser($user_id, $user_info['username'], $user_info['email'], (empty($_SESSION['name']) ? $_SESSION['username'] : $_SESSION['name']), $_SESSION['username']);
            $mail->executeEmailList();
        }

        return json_encode(['success' => $success]);
    }

    public function unfollowUser ($user_id)
    {
        $success = false;
        $user = new Users();
        if($user->checkUserFollowing($user_id)['total'] > 0){
            $success = $user->unfollowUser($user_id);
        }
        return json_encode(['success' => $success]);
    }

    public function user($action)
    {
        if(isset($_SESSION['users_id'])){
            $uMod    = new Users();
            $uCtr    = new UsersController();
            // $_logado = 

            $retorno = [];
            if($action == 'info'){
                if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    $info    = $uMod->getUser($_SESSION['users_id']);
                    $retorno['consoles'] = $uMod->getUserConsoles($_SESSION['users_id']);

                    foreach($info as $key => $_info){
                        $retorno[$key]['value'] = $_info;
                        $retorno[$key]['type']  = 'text';
                        $retorno[$key]['error'] = false;
                    }
                    // echo print_r($info); die();
                    if(!empty($info['google_id'])){
                        $retorno['google_user']['value'] = true;
                    }else{
                        $retorno['google_user']['value'] = false;
                    }

                    $retorno['google_user']['type']  = 'connection';
                    $retorno['google_user']['error'] = false;

                    $level = $uCtr->level($info['exp']);
                    $retorno['level']['value'] = $level['level'];
                    $retorno['level']['type']  = '';
                    $retorno['level']['error'] = false;

                    $retorno['level_perc']['value'] = intval(((($level['next'] - $level['prev']) > 0) ? (100 - ((($level['next'] - $info['exp']) * 100)/$level['next'] - $level['prev'])) : 0));
                    $retorno['level_perc']['type']  = '';
                    $retorno['level_perc']['error'] = false;

                    $retorno['avatar']['value'] = (!empty($info['avatar'])) ? $info['avatar'] : (!empty($info['google_avatar']) ? $info['google_avatar'] : $this->getSite('url') . 'resources/images/no-image.png');
                }elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $post    = $_POST;
                    $uMod->updateUserConsoles($_SESSION['users_id'], $post['consoles']);
                    $retorno['success'] = $uMod->updateUser($_SESSION['users_id'], $post);

                }
                return json_encode($retorno);
            }elseif($action == 'configs'){
                if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    $retorno = $uMod->getUsersConfigs();
                }elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $post    = $_POST;
                    $retorno['success'] = $uMod->updateUsersConfigs($post);
                }
                return json_encode($retorno);                
            }elseif($action == 'social'){
                if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    $info    = $uMod->getUserSocial($_SESSION['users_id']);
                    // print_r($info);
                    if(count($info) > 0){
                            $info['facebook'] = ($info['facebook'] == 'null' || $info['facebook'] == null ? '' : $info['facebook']);
                            $info['twitter'] = ($info['twitter'] == 'null' || $info['twitter'] == null ? '' : $info['twitter']);
                            $info['instagram'] = ($info['instagram'] == 'null' || $info['instagram'] == null ? '' : $info['instagram']);
                            $info['youtube'] = ($info['youtube'] == 'null' || $info['youtube'] == null ? '' : $info['youtube']);
                            $info['twitch'] = ($info['twitch'] == 'null' || $info['twitch'] == null ? '' : $info['twitch']);
                            $info['site'] = ($info['site'] == 'null' || $info['site'] == null ? '' : $info['site']);
                            $info['playstation'] = ($info['playstation'] == 'null' || $info['playstation'] == null ? '' : $info['playstation']);
                            $info['xbox'] = ($info['xbox'] == 'null' || $info['xbox'] == null ? '' : $info['xbox']);
                            $info['nintendo'] = ($info['nintendo'] == 'null' || $info['nintendo'] == null ? '' : $info['nintendo']);
                            $info['steam'] = ($info['steam'] == 'null' || $info['steam'] == null ? '' : $info['steam']);
                    }
                    $retorno = $info;
                }elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $post    = $_POST;
                    $retorno['success'] = $uMod->updateUserSocial($_SESSION['users_id'], $post);
                }
                return json_encode($retorno);
            }elseif($action == 'games'){
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $post  = $_POST;
                    if ($post['type'] === 'add') {
                        $uMod  = new Users();
                        $retorno['success'] = $uMod->addUsersGamesLists($post);
                    }elseif($post['type'] === 'delete'){
                        $uMod  = new Users();
                        $retorno['success'] = $uMod->removeUsersGamesLists($post);
                    }
                }elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    $uMod  = new Users();
                    $retorno['listas'] = $uMod->getUsersGamesLists('*');
                    foreach($retorno['listas'] as $key => $lista){
                        $retorno['games'][$lista['games_id']]['title']    = $lista['title'];
                        $retorno['games'][$lista['games_id']]['url']      = $lista['url'];
                        $retorno['games'][$lista['games_id']]['id']       = $lista['games_id'];
                        $retorno['games'][$lista['games_id']]['listas'][] = $lista['users_games_lists_id'];
                        $retorno['games'][$lista['games_id']]['capa']     = ($lista['main_art'] > 0) ? $this->miniatura($lista['main_art'], 200) : '';
                    }
                    $retorno['success'] = true;
                }
                return json_encode($retorno);
            }elseif($action == 'access'){
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $post    = $_POST;
                    $uMod = new Users();
                    $user = $uMod->checkUser(null, $_SESSION['username']);
                    $len = strlen($post['password']);
                    if($len < 8){
                        $retorno['success'] = false;
                        $retorno['error']   = 'Nova senha é muito curta.';
                        $retorno['field']   = 'password';
                    }elseif($len > 191){
                        $retorno['success'] = false;
                        $retorno['error']   = 'Really? Óò... Nova senha é Muito longa...';
                        $retorno['field']   = 'password';
                    }elseif(password_verify($post['actualPassword'], $user['password']) === false){
                        $retorno['success'] = false;
                        $retorno['error']   = 'Password atual está incorreto.';
                        $retorno['field']   = 'actualPassword';
                    }else{
                        $retorno['success'] = $uMod->updatePassword($post['password'], $_SESSION['users_id']);    
                    }
                }
                return json_encode($retorno);
            }elseif($action == 'avatar'){
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $post    = $_POST;
                    $uMod = new Users();
                    if($post['tipo'] == 'library'){
                        $retorno['success'] = $uMod->updateAvatar('library', $post['avatar'], $_SESSION['users_id']);
                        $_SESSION['avatar'] = $post['avatar'];
                    }else{

                    }
                }
                return json_encode($retorno);
            }
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }

    public function avatars()
    {
        if(isset($_SESSION['users_id'])){
            // $galerias['ffi'] = 'Final Fantasy I';
            // $galerias['ffii'] = 'Final Fantasy II';
            // $galerias['ffiii'] = 'Final Fantasy III';
            $galerias['ffiv'] = 'Final Fantasy IV';
            $galerias['ffivaf'] = 'Final Fantasy IV: After Years';
            $galerias['ffv'] = 'Final Fantasy V';
            $galerias['ffvi'] = 'Final Fantasy VI';
            $galerias['ccffvii'] = 'Crisis Core: Final Fantasy VII';
            $galerias['ffvii'] = 'Final Fantasy VII';
            $galerias['ffviir'] = 'Final Fantasy VII Remake';
            $galerias['ffviii'] = 'Final Fantasy VIII';
            $galerias['ffix'] = 'Final Fantasy IX';
            $galerias['ffx'] = 'Final Fantasy X';
            $galerias['ffxi'] = 'Final Fantasy XI';
            $galerias['ffxii'] = 'Final Fantasy XII';
            $galerias['ffxiii'] = 'Final Fantasy XIII';
            $galerias['ffxiii2'] = 'Final Fantasy XIII-2';
            $galerias['lrffxiii'] = 'Lightning Returns: Final Fantasy XIII';
            $galerias['ffxiv'] = 'Final Fantasy XIV';
            $galerias['ffxv'] = 'Final Fantasy XV';
            $galerias['ffxvi'] = 'Final Fantasy XVI';
            $galerias['fft'] = 'Final Fantasy Tactics';
            $galerias['ffta'] = 'Final Fantasy Tactics Advance';
            $galerias['ffta2'] = 'Final Fantasy Tactics Advance 2';
            $galerias['ffcc'] = 'Final Fantasy Chronicles';
            $galerias['dff'] = 'Dissidia: Final Fantasy';
            // $galerias['dff2'] = 'Dissidia: Final Fantasy Duodecim';
            // $galerias['dffnt'] = 'Dissidia: Final Fantasy';
            $retorno = [];
            foreach($galerias as $key => $galeria){
                if ($handle = opendir($this->getServer('path') . 'resources/users/avatars/library/' . $key . '/')) {
                    while (false !== ($entry = readdir($handle))) {
                        if ($entry != "." && $entry != "..") {
                            $retorno['list'][$galeria][] = [
                                'url' => $this->getSite('url') . 'resources/users/avatars/library/' . $key . '/' . $entry,
                                'name' => implode(' ', explode('_', explode('.', $entry)[0])),
                                'group' => $galeria,
                                'show' => true,
                                'selected' => ($this->getSite('url') . 'resources/users/avatars/library/' . $key . '/' . $entry == $_SESSION['avatar']) ? true : false
                            ];
                        }
                    }
                    closedir($handle);
                }
            }
            return json_encode($retorno);
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }
    
    public function generateUserToken()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if(!isset($_SESSION['users_id'])){
                $uMod = new Users();
                $userToken = $uMod->generateUserToken();
                $retorno = ['userToken' => $userToken];
                return json_encode($retorno);
            }
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }

    public function comments($tabela, $fk, $parent = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $retorno = [];
            $model    = new Commentaries();
            $retorno = $model->getComments($tabela, $fk, $parent);
            
            foreach($retorno as $k => $comment){
                foreach($comment as $key => $comentario){
                    if($key == 'commentary'){
                        $retorno[$k]['commentary'] = $this->commentaries($comentario);
                    }
                    if($key == 'created_at'){
                        $retorno[$k]['created_at'] = $this->dateFormat($comentario);
                    }
                }
                $retorno[$k]['timeElapsed'] = $this->timeElapsed($comment['created_at']);
            }
            return json_encode($retorno);
        }else{
            header("HTTP/1.1 405 Method Not Allowed");
            exit;
        }
    }

    public function comment($comentario = null, $action = null)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(isset($_SESSION['users_id'])){
                if($action == null){
                    $__post = $_POST;
                    $retorno = [];
                    $model    = new Commentaries();
                    $uModel   = new Updates();
                    $mail = new EmailController();
                    $model->comment($__post['table'], $__post['fk'], $__post['comment'], $comentario);
                    if($__post['table'] == 'news' || $__post['table'] == 'games_reviews' || $__post['table'] == 'games_guides_pages'){
                        if($__post['table'] == 'news'){
                            $nModel = new News();
                            $_news  = $nModel->getArticle($__post['fk'])[0]; 
                            $_news['url'] = $this->getSite('url') . 'noticias/' . $this->url_slug($_news['title']) . '/' . $_news['id'] . '/';
                            $retorno['success'] = $uModel->add(11, [$_SESSION['users_id'], $__post['fk']], $this->getSite('url') . 'noticias/' . $this->url_slug($_news['title']) . '/' . $_news['id'] . '/', '', 'bi bi-chat-right-dots-fill', $_SESSION['users_id']);
                            $sendEmail = $mail->newCommentInWritersArticle($_news['uId'], $_news['username'], $_news['email'], $_news);        
                        }elseif($__post['table'] == 'games_reviews'){
                            $nModel = new Games();
                            $_game  = $nModel->getGameByReview($__post['fk']); 
                            $retorno['success'] = $uModel->add(17, [$_SESSION['users_id'], $_game['id']], $this->getSite('url') . 'games/' . $_game['url'] . '/analise/', '', 'bi bi-chat-right-dots-fill', $_SESSION['users_id']);
                            $sendEmail = $mail->newCommentInWritersReview($_game['users_id'], $_game['username'], $_game['email'], $_game);
                        }elseif($__post['table'] == 'games_guides_pages'){
                            $nModel = new Games();
                            $_game  = $nModel->getGameByGuide($__post['fk']); 
                            $retorno['success'] = $uModel->add(20, [$_SESSION['users_id'], $__post['fk'], $_game['id']], $this->getSite('url') . 'games/' . $_game['url'] . '/analise/', '', 'bi bi-chat-right-dots-fill', $_SESSION['users_id']);
                            $sendEmail = $mail->newCommentInWritersGuidePage(1, 'celohill', 'celohill@gmail.com', $_game);
                        }
                    }
                    $mail->executeEmailList();
                    return json_encode($retorno);
                }elseif($action == 'like'){
                    $retorno = [];
                    $model    = new Commentaries();
                    $uModel   = new Updates();
                    $comment = $model->getComment($comentario);
                    if ($model->checkLike($comentario)['liked'] == 0) {
                        $retorno['success'] = $model->like($comentario);
                        $uModel->add(14, [$_SESSION['users_id']], '', '', 'bi bi-heart-fill', $comment['users_id'], 'commentaries', $comentario);
                    }else{
                        $uModel->remove(14, 'commentaries', $comentario, $comment['users_id']);
                        $retorno['success'] = $model->unlike($comentario);
                    }
                    return json_encode($retorno);
                }
            }else{
                header("HTTP/1.1 401 Unauthorized");
                exit;
            }
        }elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
            if(isset($_SESSION['users_id']) && $comentario > 0){
                $__post = json_decode(file_get_contents('php://input'), true);
                $retorno = [];
                $model    = new Commentaries();
                $retorno['success'] = $model->remove($comentario);
                return json_encode($retorno);
            }else{
                header("HTTP/1.1 401 Unauthorized");
                exit;
            }
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }

    private function loginUser($id)
    {
        $uCtr    = new UsersController();
        $_logado = $uCtr->login($id);
        if($_logado){
            $retorno['status'] = true;
        }else{
            $retorno['status'] = 'Erro no login';
        }
        return $retorno['status'];
    }

    public function ativar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $retorno['status'] = '';
            $__post = json_decode(file_get_contents('php://input'), true);
            $uMod = new Users();
            $activate = $uMod->activate($__post['code'], $__post['username']);
            if(count($activate) > 0){
                $retorno['status'] = true;
            }else{
                $retorno['status'] = 'invalidCode';
            }
            return json_encode($retorno);
        }
    }

    public function sendActivationCode($username){
        $uMod = new Users();
        $retorno['status'] = '';
        $activationCode = $uMod->getActivationCode($username);
        if(count($activationCode) > 0){
            //enviar email
            $retorno['status'] = 'sent';
        }
        return $retorno;
    }

    public function registro()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $retorno['status'] = '';
            $__post = json_decode(file_get_contents('php://input'), true);

            $uMod = new Users();
            $checkUsername = $uMod->checkUser(null, $__post['username']);
            $checkEmail    = $uMod->checkUser($__post['email']);

            $len = strlen($__post['username']);
            
            if($len < 3){
                $retorno['status'] = 'usernameTooShort';
            }elseif($len > 20){
                $retorno['status'] = 'usernameTooLong';
            }elseif(!preg_match('/^[A-Za-z0-9_]+$/', $__post['username'])){
                $retorno['status'] = 'badUsername';
            }elseif(count($checkUsername) > 0){
                $retorno['status'] = 'usernameInUse';
            }elseif(count($checkEmail) > 0){
                $retorno['status'] = 'emailInUse';
            }else{
                $_user = $uMod->insert($__post);
                $mail = new EmailController();
                $sendEmail = $mail->cadastro($_user['hash'], $_user['id'], $_user['username'], $_user['email']);
                $mail->executeEmailList();
                $retorno['status'] = 'insertedNoActivation';
            }    
            return json_encode($retorno);
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }        
        
    }

    public function login($type = '', $dado = '')
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $retorno['status'] = '';
            $__post = json_decode(file_get_contents('php://input'), true);
            if($type == 'redefinir'){
                if(!empty($__post['code']) || !empty($__post['password'])){
                    $uMod = new Users();
                    $redefinir = $uMod->newPassword($__post['code'], $__post['password']);
                    if($redefinir){
                        $retorno['status'] = true;
                    }else{
                        $retorno['status'] = 'error';
                    }
                }
            }elseif($type == 'recuperar'){
                if(!empty($__post['user'])){
                    $uMod = new Users();
                    $mail = new EmailController();

                    $username = $uMod->checkUser(null, $__post['user']);
                    if(count($username) > 0){
                        $getHash = $uMod->createRememberToken($username['username'], $username['email'], $username['id']);
                        $mail->recuperarSenha($getHash, $username['id'], $username['username'], $username['email']);
                        $mail->executeEmailList();
                    }else{
                        $email    = $uMod->checkUser($__post['user']);
                        if(count($email) > 0){
                            $getHash = $uMod->createRememberToken($email['username'], $email['email'], $email['id']);
                            $mail->recuperarSenha($getHash, $email['id'], $email['username'], $email['email']);
                            $retorno['status'] = json_encode($email);
                            $mail->executeEmailList();
                        }
                    }
                }
            }elseif($type == 'site'){
                if(empty($__post['username'])){
                    $retorno['status'] = 'emptyUsername';
                }elseif(empty($__post['password'])){
                    $retorno['status'] = 'emptyPassword';
                }else{
                    $uMod = new Users();
                    $user = $uMod->checkUser(null, $__post['username']);
                    if(count($user) > 0){
                        if(password_verify($__post['password'], $user['password'])){
                            if($user['active'] == 1){
                                $retorno['status'] = $this->loginUser($user['id']);
                            }else{
                                $retorno['status'] = 'insertedNoActivation';
                            }
                        }else{
                            $retorno['status'] = 'invalidLoginInfo';    
                        }

                    }else{
                        $retorno['status'] = 'invalidLoginInfo';
                    }
                }
            }else{
                if($dado == ''){
                    if(!empty($__post['email'])){
                        $uMod = new Users();
                        $user = $uMod->checkUser($__post['email']);
                        if(count($user) > 0){
                            if(empty($user['username'])){
                                // $_user = $uMod->insert($__post);
                                $retorno['status'] = 'noUsername';
                                $retorno['data']   = $__post;
                            }else{
                                $retorno['status'] = $this->loginUser($user['id']);
                            }
                        }else{
                            $_user = $uMod->insert($__post);
                            $retorno['status'] = 'noUsername';
                            $retorno['data']   = $__post;
                        }
                    }
                }elseif($dado == 'username'){
                    $len = strlen($__post['username']);
                    if($len < 3){
                        $retorno['status'] = 'usernameTooShort';
                    }elseif($len > 20){
                        $retorno['status'] = 'usernameTooLong';
                    }elseif(!preg_match('/^[A-Za-z0-9_]+$/', $__post['username'])){
                        $retorno['status'] = 'badUsername';
                    }else{
                        $uMod = new Users();
                        $user = $uMod->checkUser(null, $__post['username']);
                        if($user){
                            $retorno['status'] = 'usernameInUse';
                        }else{
                            $u = $uMod->updateUsername($__post, $__post['email']);
                            $retorno['status'] = $this->loginUser($u['id']);
                        }
                    }
                }
            }
            return json_encode($retorno);
        }else{
            header("HTTP/1.1 401 Unauthorized");
            exit;
        }
    }
}