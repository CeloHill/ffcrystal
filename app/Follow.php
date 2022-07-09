<?php

namespace App;

use App\Init\Init;

class Follow extends Init{

    private $table = 'follow';

    public function getFollowStats($users_id)
    {
        $sql       = "SELECT users_id, followed_users_id FROM follow WHERE (users_id = " . $_SESSION['users_id'] . " AND followed_users_id = " . $users_id . ") OR (followed_users_id = " . $_SESSION['users_id'] . " AND users_id = " . $users_id . ")";
        $registros = $this->Db()->query($sql);
        $retorno   = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function add($users_id)
    {
        $sql = "INSERT INTO follow(users_id, followed_users_id, created_at) VALUES (" . $_SESSION['users_id'] . ", $users_id, NOW())";
        $insert  = $this->Db()->prepare($sql);
        return $insert->execute();
    }

    public function remove($users_id)
    {
        $sql = "DELETE FROM follow WHERE users_id = " . $_SESSION['users_id'] . " AND followed_users_id = " . $users_id;
        $insert  = $this->Db()->prepare($sql);
        return $insert->execute();
    }
}
