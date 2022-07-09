<?php

namespace App;

use App\Init\Init;

class SearchConsole extends Init{

    private $table = 'search_console';

    public function search($query, $page)
    {
        $sql = "INSERT INTO search_console(users_id, query, page, created_at) VALUES('0', '" . $query . "', '" . $page . "', NOW()) ";
        $in  = $this->Db()->prepare($sql);
        $in->execute();
    }
}
