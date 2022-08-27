<?php     
    function html_to_obj($html) {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        return element_to_obj($dom->documentElement);
    }

    function element_to_obj($element) {
        if(isset($element->tagName)){
            // $obj = array( "tag" => $element->tagName );
            $obj = [];
        
            // foreach ($element->attributes as $attribute) {
            //     $obj[$attribute->name] = $attribute->value;
            // }
            foreach ($element->childNodes as $subElement) {
                if ($subElement->nodeType == XML_TEXT_NODE && !empty(trim($subElement->wholeText))) {
                    $obj["html"] = $subElement->wholeText;
                }
                else {
                    $obj["children"][] = element_to_obj($subElement);
                }
            }
            if(count($obj) > 0){
                return $obj;
            }
        }
    }
    
$str = <<<EOD
<table border="0" width="100%" cellpadding="0" cellspacing="0">
<tbody><tr>
<td width="25%" class="subheading">Katana&nbsp;<span class="text"><a href="#top">top</a></span></td>
<td width="75%" align="right">
<table border="0" cellpadding="2" cellspacing="1">
<tbody><tr>
<td class="equipja">Sq</td>
<td class="equipj">Ch</td>
<td class="equipj">Kn</td>
<td class="equipj">Ar</td>
<td class="equipj">Mk</td>
<td class="equipj">Pr</td>
<td class="equipj">Wi</td>
<td class="equipj">TM</td>
<td class="equipj">Su</td>
<td class="equipj">Th</td>
</tr>
<tr>
<td class="equipj2a">Me</td>
<td class="equipj2">Or</td>
<td class="equipj2">Ge</td>
<td class="equipj2">Ln</td>
<td class="equipj21">Sm</td>
<td class="equipj2">Nj</td>
<td class="equipj2">Cl</td>
<td class="equipj2">Bd</td>
<td class="equipj2">Dc</td>
<td class="equipj2">&nbsp;&nbsp;</td>
</tr>
<tr>
<td colspan="10" class="equipj3">2 hands 2-swords</td>
</tr>
</tbody></table></td>
</tr>
</tbody></table>
<table class="tborder" width="100%" border="0" cellpadding="2" cellspacing="1">
<tbody><tr>
<td width="5%" class="thentry">&nbsp;</td>
<td width="21%" class="thentry">Name</td>
<td width="6%" class="thentry">Atk</td>
<td width="6%" class="thentry">Ev%</td>
<td width="10%" class="thentry">Cost</td>
<td width="52%" class="thentry">Bonus</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/26.gif" width="13" height="15" alt="Bright, white sword."></td>
<td width="21%" class="tentry">Asura Knife</td>
<td width="6%" class="tentry">7</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">1600</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/27.gif" width="14" height="16" alt="Sword with tiger engraved on blade."></td>
<td width="21%" class="tentry">Koutetsu Knife</td>
<td width="6%" class="tentry">8</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">3000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/28.gif" width="13" height="15" alt="High-quality iron sand sword.  Hand-made by Osafune."></td>
<td width="21%" class="tentry">Bizen Boat</td>
<td width="6%" class="tentry">9</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">5000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/29.gif" width="13" height="15" alt="A peculiar sword.  Causes much bloodshed in battle with its sharp edge."></td>
<td width="21%" class="tentry">Murasame</td>
<td width="6%" class="tentry">10</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">7000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/2a.gif" width="13" height="15" alt="Replica of sword from a dragon's tail that damaged a samurai kingdom."></td>
<td width="21%" class="tentry">Heaven's Cloud</td>
<td width="6%" class="tentry">11</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">8000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/2b.gif" width="13" height="15" alt="Well-made, famous sword.  Beautiful and cuts extremely well."></td>
<td width="21%" class="tentry">Kiyomori</td>
<td width="6%" class="tentry">12</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">10000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/2c.gif" width="13" height="15" alt="Peculiar sword that sucks large amounts of blood."></td>
<td width="21%" class="tentry">Muramasa</td>
<td width="6%" class="tentry">14</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">15000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/2d.gif" width="13" height="15" alt="Chrysanthemum crested sword."></td>
<td width="21%" class="tentry">Kikuichimoji</td>
<td width="6%" class="tentry">15</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">22000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/2e.gif" width="14" height="16" alt="Beautifully designed sword and case.  Masterpiece of a famous swordmaker."></td>
<td width="21%" class="tentry">Masamune</td>
<td width="6%" class="tentry">18</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">--</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/2f.gif" width="13" height="15" alt="Chirijiraden ornamental sword, made with delicate craftsmanship."></td>
<td width="21%" class="tentry">Chirijiraden</td>
<td width="6%" class="tentry">25</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">--</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
</tbody></table>
EOD;
    
    $info = trim(strip_tags(explode('<td colspan="10" class="equipj3">', explode('</table>', explode('<table border="0" cellpadding="2" cellspacing="1">', $str)[1])[0])[1]));
    $resultado = [];
    $_extra['info'] = '';
    $_extra['alcance'] = '';
    if($info == '2-swords'){
      $_extra['info'] = '2-espadas';
    }elseif($info == '2 hands 2-swords'){
      $_extra['info'] = '2 mãos 2-espadas';
    }elseif($info == '2 hands only'){
      $_extra['info'] = 'Apenas com as 2 mãos';
    }elseif($info == 'Range: 8'){
      $_extra['alcance'] = 8;
    }elseif($info == 'Range: 4'){
      $_extra['alcance'] = 4;
    }elseif($info == 'Range: 3'){
      $_extra['alcance'] = 3;
    }elseif($info == 'Range: 2'){
      $_extra['alcance'] = 2;
    }elseif($info == '2 hands only Range: 5'){
      $_extra['alcance'] = 5;
      $_extra['info'] = 'Apenas com as 2 mãos';
    }elseif($info == '2 hands Range: 2'){
      $_extra['alcance'] = 2;
      $_extra['info'] = '2 mãos';
    }elseif($info == 'Only female units may equip'){
      $_extra['info'] = 'Apenas o sexo feminino pode equipar';
    }
    $getTable = explode('<table class="tborder" width="100%" border="0" cellpadding="2" cellspacing="1">', $str)[1];
    $html = explode('<tr>', $getTable);
    // print_r($html);
    //  die();
    foreach($html as $key => $item){
        if($key > 1){
            // print_r(explode('<div class="tabletitletext">', $monster));
            $_img_ex = explode('<td width="5%" class="item">', $item);
            $_img = explode('"', explode('<img src="', $_img_ex[1])[1])[0];
            $_img = implode('https://squarehaven.com/games/PlayStation/Final-Fantasy-Tactics/guide/', explode('../', $_img));

            $_title_ex = explode('</td>', explode('<td width="21%" class="thentry">', $item)[0]);
            $_title = trim(strip_tags($_title_ex[1]));
            $_ataque = explode('</td>', explode('td width="6%" class="tentry">', $item)[1])[0];
            $_evade = explode('</td>', explode('td width="6%" class="tentry">', $item)[2])[0];
            $_custo = explode('</td>', explode('<td width="10%" class="tentry">', $item)[1])[0];
            $_status = trim(strip_tags(explode('</td>', explode('<td width="52%" class="tentry">', $item)[1])[0]));
            $_description = strip_tags(explode('">', explode('alt="', $_title_ex[0])[1])[0]);
            $resultado[] = [
              'img'=> $_img, 
              'name' => $_title, 
              'custo' =>trim(strip_tags($_custo)), 
              'ataque' => $_ataque, 
              'evade' => trim(strip_tags($_evade)), 
              'desc' => $_description,
              'status' => ($_status !== '&nbsp;') ? $_status : '',
              'info' => $_extra['info'],
              'alcance' => $_extra['alcance']
            ];
        }
    }
    // print_r($resultado);
    // echo $counter;
    // die();

    require 'app/init/init.php';
    header('Content-Type: text/html; charset=utf-8');
    ini_set('default_charset', 'UTF-8');
    // print_r($new_new_trophies); die();


    $game = 151; //get correct gameId
    $games_weapons_categories = 45;

    $_local = 'online';
    if($_SERVER['HTTP_HOST'] == 'localhost'){
        $_local = 'local';
    }
    $server_api_path = '/home/u861463653/domains/ffcrystal.com/public_html/nibel/public';
    if($_local == 'local'){
        $server_api_path = '/ifrit/www/ffcrystal/nibel/public';
    }

    function fileNameEdit($string, $id){
        $retorno = implode('_' . $id . '.', explode('.', $string));
        $retorno = str_replace("(", "", $retorno);
        $retorno = str_replace(")", "", $retorno);
        $retorno = str_replace("%", "", $retorno);
        $retorno = str_replace(" ", "_", $retorno);
        return $retorno;
    }
    $lastCount = 0;
    foreach($resultado as $k => $data){
        $sql_in = "INSERT INTO `games_weapons`(`games_id`, `games_weapons_categories_id`, `title`, `description`, `description_eng`, `price`, `attack`, `evade_percent`, `range`, `add_status`, `info_extra`, `order`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $games_weapons_categories, $data['name'], $data['desc'], $data['desc'], $data['custo'], $data['ataque'], $data['evade'], $data['alcance'], $data['status'], $data['info'], ($k+$lastCount)]);

        $lastEnemyQuery   = $app->Db()->query("SELECT id FROM games_weapons ORDER BY id DESC LIMIT 0,1");
        $lastEnemyID = $lastEnemyQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastEnemy = $lastEnemyID[0]['id'];

        
        $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastFile = $lastFileID[0]['id'];

        $url = $data['img'];
        $file = explode('/', $url);
        if (!file_exists($server_api_path . '/guias/armas/' . $lastEnemy . '/')) {
            mkdir($server_api_path . '/guias/armas/' . $lastEnemy . '/', 0777, true);
        }
        $img = $server_api_path . '/guias/armas/' . $lastEnemy . '/' . fileNameEdit(end($file), $lastFile);
        file_put_contents($img, file_get_contents($url));

        // print_r(end($file)); die();
        $sql_in = "INSERT INTO `files`(`users_id`, `files_types_id`, `title`, `original_title`, `folder`, `extension`, `active`, `size`) 
                        VALUES (1, 1, ?, ?, '" . '/guias/armas/' . $lastEnemy . '/' . "', '" . explode('.', end($file))[1] . "', 1, 0)";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([fileNameEdit(end($file), $lastFile), end($file)]);

        $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastFile = $lastFileID[0]['id'];

        $sql_update = "UPDATE `games_weapons` SET icon = $lastFile WHERE id = $lastEnemy";
        $up_enemies  = $app->Db()->prepare($sql_update);
        $up_enemies->execute();
        // }
        // $in->execute(); 
    }
    echo 'executado para game ' . $game . ' - ' . date("Y/m/d H:i:s");