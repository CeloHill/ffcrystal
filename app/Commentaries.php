<?php

namespace App;

use App\Init\Init;

class Commentaries extends Init{

    private $table = 'commentaries';

    public function comment($table, $fk, $comment, $parent = 0){
        $sql = "INSERT INTO `commentaries`(`users_id`, `fk_table`, `fk`, `parent`, `commentary`, `created_at`) VALUES (" . $_SESSION['users_id'] . ", '$table', '$fk', '" . (empty($parent) ? 0 : $parent) . "', '$comment', NOW())";
        $insert  = $this->Db()->prepare($sql);
        if($insert->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function checkLike($comment)
    {
        $sql = "SELECT COUNT(id) as liked FROM commentaries_likes l WHERE l.commentaries_id = $comment AND l.users_id = " . $_SESSION['users_id'];
        $row = $this->Db()->query($sql);
        $retorno = $row->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function unlike($comment) 
    {
        $sql = "DELETE FROM `commentaries_likes` WHERE commentaries_id = $comment AND users_id = " . $_SESSION['users_id'];
        $delete  = $this->Db()->prepare($sql);
        if($delete->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function like($comment)
    {
        $sql = "INSERT INTO `commentaries_likes`(`commentaries_id`, `users_id`) VALUES ($comment, " . $_SESSION['users_id'] . ")";
        $insert  = $this->Db()->prepare($sql);
        if($insert->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function remove($comentario){
        $sql = "DELETE FROM `commentaries` WHERE (id = $comentario AND users_id = " . $_SESSION['users_id'] .")";
        $delete  = $this->Db()->prepare($sql);
        if($delete->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function getComment($id){
        $sql = "SELECT c.*
            FROM commentaries c
            WHERE id = $id";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return isset($retorno[0]) ? $retorno[0] : '';
    }

    public function getComments($table, $fk, $parent = 0){
        if(isset($_SESSION['users_id'])){
            $where   = "(SELECT COUNT(id) as likes FROM commentaries_likes lu WHERE lu.commentaries_id = c.id AND lu.users_id = " . $_SESSION['users_id'] . " ) as liked";
        }else{
            $where   = "0 as liked";
        }
        $sql     = "SELECT c.*, REPLACE(c.commentary, '\r\n', '<br />') as commentary, COUNT(c.id) AS total, u.username, u.name, u.system_users_id, (
                            SELECT IF(a.files_id > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), a.file_url) as avatar 
                            FROM users_avatars a, files f 
                            WHERE u.id = a.users_id AND IF(a.files_id > 0, a.files_id = f.id, 1=1) 
                            ORDER BY a.id DESC LIMIT 0, 1
                        ) as avatar,
                        (SELECT COUNT(id) as answers FROM commentaries a WHERE a.parent = c.id ) as answers,
                        false as showMenuLateral,
                        false as showModalReport,
                        (SELECT COUNT(id) as likes FROM commentaries_likes l WHERE l.commentaries_id = c.id ) as likes,
                        " . $where . "
                    FROM commentaries c, users u 
                    WHERE u.id = c.users_id
                    AND c.fk_table = '$table'
                    AND fk = $fk" . (!is_null($parent) && !empty($parent) ? "
                    AND c.parent = $parent " : " AND c.parent = 0") ." 
                    GROUP BY c.id
                    ORDER BY c.id " . (!is_null($parent) && !empty($parent) ? "DESC" : "ASC");
                    // echo $sql;
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

}
