<?php

namespace App;

use App\Init\Init;

class SendList extends Init{


    public function queue()
    {
        $_sql    = "SELECT l.*, u.username, l.email
                    FROM send_list l, users u
                    WHERE l.send_list_status_id = 1
                    AND u.id = l.users_id
                    LIMIT 0, 100";

        $sql     = $this->Db()->query($_sql);
        $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }
    public function updateStatus($id, $status) {
        $_sql    = "UPDATE send_list 
                       SET send_list_status_id = $status
                     WHERE id = $id";

        $sql     = $this->Db()->query($_sql);
        return $sql;
    }
}
