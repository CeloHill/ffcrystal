<?php     

    require 'app/init/init.php';
    header('Content-Type: text/html; charset=utf-8');
    ini_set('default_charset', 'UTF-8');

    $sql_games = "SELECT id FROM games WHERE active = 1";
    $registros   = $app->Db()->query($sql_games);
    $games = $registros->fetchAll(\PDO::FETCH_ASSOC);

    // $lang = 'ptbr';
    $type = '0';
    foreach($games as $k => $game){
      $limit = random_int(3, 16);
      $sql = "SELECT id FROM users WHERE active = 1 AND username != '' ORDER BY RAND() LIMIT 0, $limit";
      $users_r   = $app->Db()->query($sql);
      $users = $users_r->fetchAll(\PDO::FETCH_ASSOC);
      foreach($users as $k => $user){
        $sql_score = "SELECT id FROM users_games_rates WHERE users_id = " . $user['id'] . " AND games_id = " . $game['id'];
        $user_score_r   = $app->Db()->query($sql_score);
        $user_s = $user_score_r->fetchAll(\PDO::FETCH_ASSOC);
        if(empty($user_s)){
          $sql_in = "INSERT INTO `users_games_rates`(`users_id`, `games_id`, `rate`) 
                    VALUES (" . $user['id'] . ", " . $game['id'] . ", " . random_int(7, 10) . ")";
          $up  = $app->Db()->prepare($sql_in);
          $up->execute();
        }
      }
          // $rarity = rtrim((!empty($data[2]) ? $data[2] : 0), "%");
        // // echo $rarity . '|';
        // if($lang == 'en'){
        //     $sql_in = "INSERT INTO `trophies`(`games_id`, `name_$lang`, `requirement_$lang`, `trophies_types_id`, `rarity`, `order`) 
        //                     VALUES ($game, '" . addslashes($data[0]) ."', '" . addslashes($data[1]) ."', '" . $type ."', '" . $rarity ."', " . ($k+1) .")";
        // }else{
        //     $sql_in = "UPDATE `trophies` SET `name_$lang` = '" . addslashes(utf8_decode($data[0])) ."', `requirement_$lang` = '" . addslashes(utf8_decode($data[1])) ."' WHERE games_id = $game AND `order` = " . ($k+1);
        // }
        // $up  = $app->Db()->prepare($sql_in);
        // $up->execute();
            
    
        // }
        // $in->execute(); 
    }
    echo 'executado para game ' . $game . ' - ' . date("Y/m/d H:i:s");