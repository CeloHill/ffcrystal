<?php

namespace App;

use App\Init\Init;

class Search extends Init{


    public function search($filter)
    {
        $_sql    = "SELECT id, title, url, 'game' as type 
                    FROM games 
                    WHERE (title LIKE '%" . $filter . "%' 
                    OR alternative_titles LIKE '%" . $filter . "%' 
                    OR url LIKE '%" . $filter . "%')
                    AND active = 1 LIMIT 0, 10";

// SELECT *, MATCH (`Badge`,`First Name`,`Last Name`,`Service Tag`,`Asset Tag`) as relevance
// WHERE MATCH AGAINST ('".$query."*' IN BOOLEAN MODE) and `deleted` = '0'
// ORDER BY relevance DESC

        $sql     = $this->Db()->query($_sql);
        $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }
}
