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
<td width="25%" class="subheading">Swords&nbsp;<span class="text"><a href="#top">top</a></span></td>
<td width="75%" align="right">
<table border="0" cellpadding="2" cellspacing="1">
<tbody><tr>
<td class="equipja1">Sq</td>
<td class="equipj">Ch</td>
<td class="equipj1">Kn</td>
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
<td class="equipj21">Ge</td>
<td class="equipj2">Ln</td>
<td class="equipj2">Sm</td>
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
<td width="5%" class="item"><img src="../icons/item/13.gif" width="14" height="9" alt="Wide blade used for slaying.  Cheap, ordinary sword, low attack power."></td>
<td width="21%" class="tentry">Broad Sword</td>
<td width="6%" class="tentry">4</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">200</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/14.gif" width="15" height="9" alt="Double-edged sword, sharp and straight.  Ordinary sword used for slaying and stabbing."></td>
<td width="21%" class="tentry">Long Sword</td>
<td width="6%" class="tentry">5</td>
<td width="6%" class="tentry">10</td>
<td width="10%" class="tentry">500</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/15.gif" width="15" height="10" alt="Iron sword.  Extremely heavy, but with a wide, sturdy blade."></td>
<td width="21%" class="tentry">Iron Sword</td>
<td width="6%" class="tentry">6</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">900</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/16.gif" width="15" height="10" alt="Sword of mythril, a special type of metal.  Extremely light and shiny."></td>
<td width="21%" class="tentry">Mythril Sword</td>
<td width="6%" class="tentry">7</td>
<td width="6%" class="tentry">8</td>
<td width="10%" class="tentry">1600</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/17.gif" width="15" height="10" alt="Sword with magenta blade.  Bloody-looking blade symbolizes its gruesome effects."></td>
<td width="21%" class="tentry">Blood Sword</td>
<td width="6%" class="tentry">8</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">2500</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/18.gif" width="15" height="13" alt="Single-edged sword with coral design."></td>
<td width="21%" class="tentry">Coral Sword</td>
<td width="6%" class="tentry">8</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">3300</td>
<td width="52%" class="tentry">Lightning elemental</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/19.gif" width="15" height="10" alt="Sword made by ancient methods."></td>
<td width="21%" class="tentry">Ancient Sword</td>
<td width="6%" class="tentry">9</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">5000</td>
<td width="52%" class="tentry">Add: Don't Move</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/1a.gif" width="14" height="9" alt="Wide-blade sword with jet-black design."></td>
<td width="21%" class="tentry">Sleep Sword</td>
<td width="6%" class="tentry">9</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">5000</td>
<td width="52%" class="tentry">Add: Sleep</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/1b.gif" width="15" height="10" alt="Shiny sword of platinum and mythril.  The wide edge cuts extremely well."></td>
<td width="21%" class="tentry">Platinum Sword</td>
<td width="6%" class="tentry">12</td>
<td width="6%" class="tentry">10</td>
<td width="10%" class="tentry">11000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/1c.gif" width="15" height="10" alt="Sword with small diamond in the blade.  Slices enemies up."></td>
<td width="21%" class="tentry">Diamond Sword</td>
<td width="6%" class="tentry">10</td>
<td width="6%" class="tentry">10</td>
<td width="10%" class="tentry">8000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/1d.gif" width="15" height="9" alt="Sword as clear as ice."></td>
<td width="21%" class="tentry">Ice Brand</td>
<td width="6%" class="tentry">13</td>
<td width="6%" class="tentry">10</td>
<td width="10%" class="tentry">14000</td>
<td width="52%" class="tentry">Ice elemental; Magic: Ice 2</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/1e.gif" width="15" height="10" alt="Sword with ancient engravings."></td>
<td width="21%" class="tentry">Rune Blade</td>
<td width="6%" class="tentry">14</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">20000</td>
<td width="52%" class="tentry">AT Magic +2</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/1f.gif" width="15" height="9" alt="Ebony sword from the Apocalypse."></td>
<td width="21%" class="tentry">Nagrarock</td>
<td width="6%" class="tentry">1</td>
<td width="6%" class="tentry">50</td>
<td width="10%" class="tentry">--</td>
<td width="52%" class="tentry">Add: Frog</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/20.gif" width="14" height="11" alt="Foreigner's sword."></td>
<td width="21%" class="tentry">Materia Blade</td>
<td width="6%" class="tentry">10</td>
<td width="6%" class="tentry">10</td>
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
    $games_weapons_categories = 7;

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