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
use App\Commentaries;
use App\controllers\UsersController;
use App\controllers\EmailController;
use App\NowPlaying;

class BannersController extends Init
{

    public function link($id)
    {
        $_link = new Banners();
        $link  = $_link->getBannerLink($id)['link'];
        $this->redirect($link);
        
    }

}