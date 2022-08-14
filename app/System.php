<?php

namespace App;

use App\Init\Init;

class System extends Init{

    public function allViews()
    {
        $_sql = "SELECT count(id) as total FROM `system_access`";
        $sql     = $this->Db()->query($_sql);
        $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0]['total'];
    }
}
