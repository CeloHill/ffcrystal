<?php

namespace App;

use App\Init\Init;

class Users extends Init{

    private $table = 'users';

    public function checkUser($email = null, $username = null)
    {
        if(!empty($email)){
            $sql     = "SELECT id, email, active, username, password, remember_token
                        FROM $this->table u
                        WHERE u.email = '$email'";
        }elseif(!empty($username)){
            $sql     = "SELECT id, email, active, username, password, remember_token
                        FROM $this->table u
                        WHERE u.username = '$username'";
        }
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno[0] : [];
    }

    public function newPassword($code, $password){
        $sql = "UPDATE users u SET password = '" . password_hash($password, PASSWORD_DEFAULT) . "', u.remember_token = '' WHERE u.remember_token = '$code'";
        $up  = $this->Db()->prepare($sql);
        if($up->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function gainExp($exp){
        
        $sql = "UPDATE users SET exp = (@cur_value := exp) + $exp WHERE id = " . $_SESSION['users_id'];
        $up  = $this->Db()->prepare($sql);
        if($up->execute()){
            return true;
        }else{
            return false;
        }

    }

    public function findUserByRememberToken($code){
        $sql     = "SELECT id, email, active, username, password, remember_token
        FROM $this->table u
        WHERE u.remember_token = '$code'";

        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno[0] : [];
    }

    public function createRememberToken($usuario, $email, $id)
    {
        $hash = md5($usuario . '|' . $email . '|' . $id . '|' . time());
        $sql = "UPDATE users SET remember_token = '$hash' WHERE id = $id";
        $up  = $this->Db()->prepare($sql);
        $up->execute();

        return $hash;
    }

    public function getActivationCode($username)
    {
        $sql     = "SELECT `hash`
                    FROM $this->table u
                    WHERE u.username = '$username'
                    AND active = 0
                    AND hash != ''";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno[0] : [];
    }

    public function generateUserToken(){
        $token  = bin2hex(random_bytes(20));
        $sql    = "INSERT INTO users_token(token, created_at) VALUES ('$token', NOW())";    
        // echo $sql;    
        $insert = $this->Db()->prepare($sql);
        
        if($insert->execute()){
            return $token;
        }else{
            return false;
        }

    }

    public function removeReaction($fk, $fk_table, $userToken){
        $sql = "DELETE FROM `reactions` WHERE fk = $fk AND fk_table = '$fk_table' AND user_token_id = '" . $userToken . "'";
        $delete  = $this->Db()->prepare($sql);
        if($delete->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function removeUsersGamesLists($post){
        $sql    = "DELETE FROM users_games_lists_games WHERE games_id = '" . $post['game'] . "' AND users_games_lists_id = '" . $post['list'] . "' AND users_id='" . $_SESSION['users_id'] . "'";    
        $insert = $this->Db()->prepare($sql);
        return $insert->execute();
    }

    public function addUsersGamesLists($post){
        $sql    = "INSERT INTO users_games_lists_games(`games_id`, `users_games_lists_id`, `users_id`, `created_at`) VALUES ('" . $post['game'] . "', '" . $post['list'] . "', '" . $_SESSION['users_id'] . "', NOW())";    
        $insert = $this->Db()->prepare($sql);
        return $insert->execute();
    }

    public function getUsersGamesLists($game = null, $user = null, $limit = null){
        $_LIMIT = (is_null($limit) ? '' : ' LIMIT 0, ' . $limit);
        if($game > 0){
            $sql     = "SELECT * 
                        FROM users_games_lists_games l
                        WHERE games_id = $game AND users_id = '" . (is_null($user) ? $_SESSION['users_id'] : $user) . "'" . $_LIMIT;
                        $rows    = $this->Db()->query($sql);
                        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
            return (isset($retorno)) ? $retorno : [];
        }elseif($game == '*'){
            $sql     = "SELECT l.*, g.* 
                        FROM users_games_lists_games l, games g
                        WHERE l.games_id = g.id AND l.users_id = '" . (is_null($user) ? $_SESSION['users_id'] : $user) . "'" . $_LIMIT;
                        $rows    = $this->Db()->query($sql);
                        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
            return (isset($retorno)) ? $retorno : [];
        }else{
            $sql     = "SELECT * 
                        FROM users_games_lists l
                        ORDER BY id ASC";
                        $rows    = $this->Db()->query($sql);
                        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
            return (isset($retorno)) ? $retorno : [];
        }
    }

    public function getReactions($fk_table, $fk){
        $sql     = "SELECT *,
                    sum(case when reaction = 1 then 1 else 0 end) AS reaction1,
                    sum(case when reaction = 2 then 1 else 0 end) AS reaction2,
                    sum(case when reaction = 3 then 1 else 0 end) AS reaction3,
                    sum(case when reaction = 4 then 1 else 0 end) AS reaction4,
                    sum(case when reaction = 5 then 1 else 0 end) AS reaction5,
                    sum(case when reaction = 6 then 1 else 0 end) AS reaction6
                    FROM reactions
                    WHERE fk=$fk AND fk_table='$fk_table'";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno[0] : [];

    }

    public function reaction($fk, $fk_table, $reaction, $userToken){
        if(isset($_SESSION['users_id'])){
            // $sql    = "INSERT INTO reactions(users_id, fk_table, fk, reaction, created_at) VALUES ('" . $_SESSION['users_id'] . "', '$fk_table', '$fk', '$reaction', NOW())";
            $sql    = "INSERT INTO reactions(users_id, user_token_id, fk_table, fk, reaction, created_at) VALUES ('" . $_SESSION['users_id'] . "','" . $userToken . "', '$fk_table', '$fk', '$reaction', NOW()) ON DUPLICATE KEY UPDATE users_id='" . $_SESSION['users_id'] . "', reaction='$reaction';";
        }else{
            $sql    = "INSERT INTO reactions(user_token_id, fk_table, fk, reaction, created_at) VALUES ('" . $userToken . "', '$fk_table', '$fk', '$reaction', NOW()) ON DUPLICATE KEY UPDATE reaction='$reaction';";
        }
        $insert = $this->Db()->prepare($sql);
        
        if($insert->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function getLastUsers(){
        $sql     = "SELECT id, email, active, system_users_id, username, exp, name, google_avatar, city, biografy, sex, birthday, exp, (
                        SELECT IF(a.files_id > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), a.file_url) as avatar 
                        FROM users_avatars a, files f 
                        WHERE u.id = a.users_id AND IF(a.files_id > 0, a.files_id = f.id, 1=1) 
                        ORDER BY a.id DESC LIMIT 0, 1
                    ) as avatar
        FROM $this->table u
        WHERE u.active = 1
        AND username != ''
        ORDER BY id DESC LIMIT 0, 10";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno : [];        
    }

    public function getUser($id)
    {
        $sql     = "SELECT id, email, active, google_id, system_users_id, username, name, google_avatar, city, biografy, sex, birthday, exp, (
                        SELECT IF(a.files_id > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), a.file_url) as avatar 
                        FROM users_avatars a, files f 
                        WHERE u.id = a.users_id AND IF(a.files_id > 0, a.files_id = f.id, 1=1) 
                        ORDER BY a.id DESC LIMIT 0, 1
                    ) as avatar
                    FROM $this->table u
                    WHERE u.id = '$id' OR u.username = '$id'";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno[0] : [];
    }

    public function checkUserFollowing($user)
    {
        $sql     = "SELECT COUNT(id) as total
                    FROM users_following 
                    WHERE users_following_id = $user
                    AND users_id = {$_SESSION['users_id']}";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno[0] : [];
    }

    public function followUser($user)
    {
        $sql     = "INSERT INTO users_following(users_id, users_following_id, created_at) VALUES (?, ?, NOW())";
        $up  = $this->Db()->prepare($sql);
        if($up->execute([$_SESSION['users_id'], $user])){
            return true;
        }else{
            return false;
        }
    }

    public function unfollowUser($user)
    {
        $sql     = "DELETE FROM users_following WHERE users_id = ? AND users_following_id = ?";
        $up  = $this->Db()->prepare($sql);
        if($up->execute([$_SESSION['users_id'], $user])){
            return true;
        }else{
            return false;
        }
    }

    public function totalFollowers($user)
    {
        $sql     = "SELECT COUNT(id) as total
                    FROM users_following
                    WHERE users_following_id = '$user'";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno[0] : [];
    }

    public function totalFollowing($user)
    {
        $sql     = "SELECT COUNT(id) as total
                    FROM users_following
                    WHERE users_id = '$user'";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno[0] : [];
    }

    public function getUserSocial($id)
    {
        $sql     = "SELECT *
                    FROM users_social s
                    WHERE s.users_id = '$id'";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno[0] : [];
        
    }

    public function updateUserSocial($id, $dados)
    {
        $sql = "INSERT INTO users_social VALUES( 
            $id,
            '" . ($dados['facebook'] !== null && $dados['facebook'] !== 'null' ? $dados['facebook'] : '') . "', 
            '" . ($dados['twitter'] !== null && $dados['twitter'] !== 'null' ? $dados['twitter'] : '') . "', 
            '" . ($dados['instagram'] !== null && $dados['instagram'] !== 'null' ? $dados['instagram'] : '') . "',  
            '" . ($dados['youtube'] !== null && $dados['youtube'] !== 'null' ? $dados['youtube'] : '') . "',  
            '" . ($dados['twitch'] !== null && $dados['twitch'] !== 'null' ? $dados['twitch'] : '') . "',  
            '" . ($dados['site'] !== null && $dados['site'] !== 'null' ? $dados['site'] : '') . "',  
            '" . ($dados['playstation'] !== null && $dados['playstation'] !== 'null' ? $dados['playstation'] : '') . "',  
            '" . ($dados['xbox'] !== null && $dados['xbox'] !== 'null' ? $dados['xbox'] : '') . "',  
            '" . ($dados['nintendo'] !== null && $dados['nintendo'] !== 'null' ? $dados['nintendo'] : '') . "',  
            '" . ($dados['steam'] !== null && $dados['steam'] !== 'null' ? $dados['steam'] : '') . "') ON DUPLICATE KEY UPDATE 
            facebook = '" . $dados['facebook'] . "',
            twitter = '" . $dados['twitter'] . "',
            instagram = '" . $dados['instagram'] . "',  
            youtube = '" . $dados['youtube'] . "',  
            twitch = '" . $dados['twitch'] . "',  
            site = '" . $dados['site'] . "',  
            playstation = '" . $dados['playstation'] . "',  
            xbox = '" . $dados['xbox'] . "',  
            nintendo = '" . $dados['nintendo'] . "',  
            steam = '" . $dados['steam'] . "'
            ";
        $up  = $this->Db()->prepare($sql);

        if($up->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function deleteUserConsoles($id){
        $sql = "DELETE FROM users_consoles WHERE users_id = $id";
        $up  = $this->Db()->prepare($sql);
        return $up->execute();
    }

    public function updateUserConsoles($id, $dados)
    {
        $this->deleteUserConsoles($id);
        $_json = json_decode($dados);
        foreach($_json as $console){
            $sql = "INSERT INTO users_consoles VALUES (" . $id . ", " . $console->id . ")";
            $up  = $this->Db()->prepare($sql);
            $up->execute();
        }
    }

    public function getUserConsoles($usuario)
    {
        $sql = "SELECT *, c.title
        FROM users_consoles u, games_consoles c
        WHERE u.users_id = '$usuario'
        AND c.id = u.games_consoles_id";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function updateUser($id, $dados)
    {
        $sql = "UPDATE users SET name='" . $dados['name'] . "', sex='" . (($dados['sex'] !== 'undefined') ? $dados['sex'] : '') . "', city='" . $dados['city'] . "',  " . (empty($dados['birthday']) || $dados['birthday'] == 'null' ? 'birthday=null' : 'birthday=\'' . $dados['birthday'] . '\''). ", biografy = '" . $dados['biografy'] . "' WHERE id = $id";
        $up  = $this->Db()->prepare($sql);
        if($up->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function updateUsername($data, $email)
    {
        $usuario = (!empty($data['username'])) ? $data['username'] : '';
        $sql = "UPDATE users SET username = '$usuario' WHERE email = '$email'";
        $up  = $this->Db()->prepare($sql);
        $up->execute();

        $sql = "SELECT id
                FROM users u 
                WHERE email = '$email'";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);

        return $retorno[0];
    }

    public function updateAvatar($tipo, $avatar, $usuario)
    {
        if($tipo == 'library'){
            $sql = "INSERT INTO users_avatars(users_id, files_id, file_url) VALUES ($usuario, 0, '$avatar')";
        }else{
            $sql = "INSERT INTO users_avatars(users_id, files_id, files_id) VALUES ($usuario, 0, '$avatar')";
        }
        $insert  = $this->Db()->prepare($sql);
        if($insert->execute()){
            return true;
        }else{
            return false;
        }
    }
    
    public function updatePassword($novaSenha, $usuario)
    {
        if(!empty($novaSenha)){
            $sql = "UPDATE users SET password = '" . password_hash($novaSenha, PASSWORD_DEFAULT) . "' WHERE id = $usuario";
            $up  = $this->Db()->prepare($sql);
            if($up->execute()){
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function activate($code, $username)
    {
        $sql = "SELECT id
                FROM users u 
                WHERE username = '$username' AND `hash` = '$code' AND active = 0";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);

        if(isset($retorno[0])){
            $sql = "UPDATE users SET active = 1,  `hash` = '' WHERE username = '$username' AND `hash` = '$code'";
            $up  = $this->Db()->prepare($sql);
            $up->execute();    

            return $retorno[0];
        }else{
            return [];
        }

    }

    public function checkUserMention($users){
        $sql = "SELECT * 
                    FROM users 
                    WHERE username IN ('" .implode("','", $users). "')
                    ORDER BY LENGTH(username) DESC";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function deleteUsersGamesRates ($usuario, $game) 
    {
        $sql = "DELETE FROM users_games_rates WHERE users_id = $usuario AND games_id = $game";
        $up  = $this->Db()->prepare($sql);
        return $up->execute();
    }

    public function getUsersGamesRates ($game) 
    {
        $sql = "SELECT rate, review FROM users_games_rates WHERE users_id = " . $_SESSION['users_id'] . " AND games_id = $game";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        // echo $sql; die
        return (isset($retorno[0])) ? $retorno[0] : [];
    }

    public function getUsers ($query = [], $pageSize = 20) 
    {
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }

        $sql = "SELECT id, email, active, system_users_id, username, name, google_avatar, city, biografy, sex, birthday, exp, (
                        SELECT IF(a.files_id > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), a.file_url) as avatar 
                        FROM users_avatars a, files f 
                        WHERE u.id = a.users_id AND IF(a.files_id > 0, a.files_id = f.id, 1=1) 
                        ORDER BY a.id DESC LIMIT 0, 1
                    ) as avatar
                FROM $this->table u
                WHERE active = 1
                AND username != ''
                ORDER BY u.username ASC
                LIMIT $inicio, $pageSize";
        $registros  = $this->Db()->query($sql);

        $total      = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM users r
                                        WHERE r.active = 1");

        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['total'] = $total->fetchAll(\PDO::FETCH_ASSOC)[0]['total'];
        return $retorno;
    }

    public function setUsersGamesRates ($usuario, $game, $rate) 
    {
        $this->deleteUsersGamesRates($usuario, $game);
        $sql = "INSERT INTO users_games_rates (users_id, games_id, rate) VALUES ( '" . $usuario . "', '" . $game . "', '" . $rate . "')";
        $up  = $this->Db()->prepare($sql);
        $up->execute();

    }

    public function getUsersConfigs () 
    {
        $sql = "SELECT * FROM users_configs WHERE users_id = " . $_SESSION['users_id'];
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0])) ? $retorno[0] : [];
    }

    public function updateUsersConfigs ($dados) 
    {
        $sql = "INSERT INTO users_configs (users_id, `private_messages`,`newsletter`,`games_updates_by_email`,`be_added_by_users`,`be_found_by_search`,`show_online`,`auto_play_videos`,`disable_account`,`updated_at`) 
                VALUES ( '" . $_SESSION['users_id'] . "', " . $dados['privateMessages'] . ", " . $dados['newsletter'] . ", " . $dados['gamesUpdatesByEmail'] . ", " . $dados['beAddedByUsers'] . ", " . $dados['beFoundBySearch'] . ", " . $dados['showOnline'] . ", " . $dados['autoPlayVideos'] . ", " . $dados['disableAccount'] . ", NOW())  
                ON DUPLICATE KEY UPDATE private_messages=" . $dados['privateMessages'] . ", newsletter=" . $dados['newsletter'] . ", games_updates_by_email=" . $dados['gamesUpdatesByEmail'] . ", be_added_by_users=" . $dados['beAddedByUsers'] . ", be_found_by_search=" . $dados['beFoundBySearch'] . ", show_online=" . $dados['showOnline'] . ", auto_play_videos=" . $dados['autoPlayVideos'] . ", disable_account=" . $dados['disableAccount'] . ", updated_at = NOW()";
        $up  = $this->Db()->prepare($sql);
        return $up->execute();
    }

    public function insert($data)
    {
        $usuario   = (!empty($data['username'])) ? $data['username'] : '';
        $email     = (!empty($data['email'])) ? $data['email'] : '';
        $senha     = (!empty($data['password'])) ? password_hash($data['password'], PASSWORD_DEFAULT) : '';
        $name      = (!empty($data['name'])) ? $data['name'] : '';
        $avatar    = (!empty($data['avatar'])) ? $data['avatar'] : '';
        $gId       = (!empty($data['id'])) ? $data['id'] : '';
        $active    = (!empty($data['id'])) ? 1 : 0;
        $hash      = mt_rand(100000,999999);
        // $veryfied  = (!empty($data['id'])) ? 'NOW()' : 'NOW()';

        $sql = "INSERT INTO users(`users_status_id`, `system_users_id`, `username`, `name`, `password`, `active`, `email`, `created_at`, `google_avatar`, `google_id`, `hash`) 
                       VALUES (1, 0, '$usuario', '$name', '$senha', '$active', '$email',  NOW(), '$avatar', '$gId', '$hash')";
        $up  = $this->Db()->prepare($sql);
        $up->execute();

        $sql = "SELECT id, hash, username, email
                FROM users u
                ORDER BY id DESC";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];

    }
}
