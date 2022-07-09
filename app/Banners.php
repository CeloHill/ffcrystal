<?php

namespace App;

use App\Init\Init;

class Banners extends Init{

    private $table = 'banners';

    public function getBanner($minWidth, $minHeight, $maxWidth, $maxHeight, $actualBanner = 0)
    {
        $sql     = "SELECT b.*
                    FROM $this->table b
                    WHERE b.active = 1
                    AND b.pause = 0
                    AND b.approved = 1
                    AND width BETWEEN $minWidth AND $maxWidth
                    AND height BETWEEN $minHeight AND $maxHeight
                    ORDER BY views ASC
                    LIMIT 0, 1";
        $registros   = $this->Db()->query($sql);

        $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC)[0];
        $this->updateViews($retorno['id']);

        return $retorno;
    }

    public function getBannerLink($id)
    {
        $sql     = "SELECT link, id
                    FROM $this->table b
                    WHERE id = $id";
        $registros   = $this->Db()->query($sql);

        $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC)[0];
        $this->updateClicks($retorno['id']);

        return $retorno;
    }

    public function updateViews($id)
    {
        $sql = "UPDATE $this->table SET views = (@cur_value := views) + 1 WHERE id = " . $id;
        $up  = $this->Db()->prepare($sql);
        $up->execute();
    }

    public function updateClicks($id)
    {
        $sql = "UPDATE $this->table SET clicks = (@cur_value := clicks) + 1 WHERE id = " . $id;
        $up  = $this->Db()->prepare($sql);
        $up->execute();
    }
}
