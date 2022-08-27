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
<td width="25%" class="subheading">Shields&nbsp;<span class="text"><a href="#top">top</a></span></td>
<td width="75%" align="right">
<table border="0" cellpadding="2" cellspacing="1">
<tbody><tr>
<td class="equipja">Sq</td>
<td class="equipj">Ch</td>
<td class="equipj1">Kn</td>
<td class="equipj1">Ar</td>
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
<td class="equipj21">Ln</td>
<td class="equipj2">Sm</td>
<td class="equipj2">Nj</td>
<td class="equipj2">Cl</td>
<td class="equipj2">Bd</td>
<td class="equipj2">Dc</td>
<td class="equipj2">&nbsp;&nbsp;</td>
</tr>
</tbody></table></td>
</tr>
</tbody></table>
<table class="tborder" width="100%" border="0" cellpadding="2" cellspacing="1">
<tbody><tr>
<td width="5%" class="thentry">&nbsp;</td>
<td width="21%" class="thentry">Name</td>
<td width="15%" class="thentry">S�EV Phys.</td>
<td width="15%" class="thentry">S�EV Mg.</td>
<td width="10%" class="thentry">Cost</td>
<td width="34%" class="thentry">Bonus</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/80.gif" width="15" height="15" alt="The cheapest shield.  S�EV (the shield's evade rate) is low."></td>
<td width="21%" class="tentry">Escutcheon</td>
<td width="15%" class="tentry">10 %</td>
<td width="15%" class="tentry">3 %</td>
<td width="10%" class="tentry">400</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/81.gif" width="15" height="15" alt="Small shield used in white soldier battles.  Evade rate is low, but it is easy to handle."></td>
<td width="21%" class="tentry">Buckler</td>
<td width="15%" class="tentry">13 %</td>
<td width="15%" class="tentry">3 %</td>
<td width="10%" class="tentry">700</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/82.gif" width="15" height="15" alt="Bronze shield.  Made small to evade attacks quickly."></td>
<td width="21%" class="tentry">Bronze Shield</td>
<td width="15%" class="tentry">16 %</td>
<td width="15%" class="tentry">--</td>
<td width="10%" class="tentry">1200</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/83.gif" width="15" height="15" alt="Small, sturdy shield.  The surface is ornamented with complex patterns."></td>
<td width="21%" class="tentry">Round Shield</td>
<td width="15%" class="tentry">19 %</td>
<td width="15%" class="tentry">--</td>
<td width="10%" class="tentry">1600</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/84.gif" width="15" height="15" alt="Mythril shield.  Lighter than it looks and easy to handle."></td>
<td width="21%" class="tentry">Mythril Shield</td>
<td width="15%" class="tentry">22 %</td>
<td width="15%" class="tentry">5 %</td>
<td width="10%" class="tentry">2500</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/85.gif" width="15" height="15" alt="Gold-rimmed mythril shield."></td>
<td width="21%" class="tentry">Gold Shield</td>
<td width="15%" class="tentry">25 %</td>
<td width="15%" class="tentry">--</td>
<td width="10%" class="tentry">3500</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/86.gif" width="15" height="15" alt="Gem-inlaid mythril shield.  The gems possess ice elemental."></td>
<td width="21%" class="tentry">Ice Shield</td>
<td width="15%" class="tentry">28 %</td>
<td width="15%" class="tentry">--</td>
<td width="10%" class="tentry">6000</td>
<td width="34%" class="tentry">Absorb: Ice; Half: Fire; Weakness: Lightning</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/87.gif" width="15" height="15" alt="Inlaid magenta mythril shield.  The gems possess fire elemental."></td>
<td width="21%" class="tentry">Flame Shield</td>
<td width="15%" class="tentry">31 %</td>
<td width="15%" class="tentry">--</td>
<td width="10%" class="tentry">6500</td>
<td width="34%" class="tentry">Absorb: Fire; Half: Ice; Weakness: Water</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/88.gif" width="15" height="15" alt="Replica of the Shield of God."></td>
<td width="21%" class="tentry">Aegis Shield</td>
<td width="15%" class="tentry">10 %</td>
<td width="15%" class="tentry">50 %</td>
<td width="10%" class="tentry">10000</td>
<td width="34%" class="tentry">AT Magic +1</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/89.gif" width="15" height="15" alt="Diamond shield.  High magic evade due to divine protection of the gems."></td>
<td width="21%" class="tentry">Diamond Shield</td>
<td width="15%" class="tentry">34 %</td>
<td width="15%" class="tentry">15 %</td>
<td width="10%" class="tentry">12000</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/8a.gif" width="15" height="15" alt="Mythril and platinum shield.  Has a white luster."></td>
<td width="21%" class="tentry">Platinum Shield</td>
<td width="15%" class="tentry">37 %</td>
<td width="15%" class="tentry">10 %</td>
<td width="10%" class="tentry">16000</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/8b.gif" width="15" height="15" alt="Crystal-inlaid shield.  Crystals look like mined gems."></td>
<td width="21%" class="tentry">Crystal Shield</td>
<td width="15%" class="tentry">40 %</td>
<td width="15%" class="tentry">15 %</td>
<td width="10%" class="tentry">21000</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/8c.gif" width="15" height="15" alt="Black foreign-made shield.  Made of steel with a unique shape."></td>
<td width="21%" class="tentry">Genji Shield</td>
<td width="15%" class="tentry">43 %</td>
<td width="15%" class="tentry">--</td>
<td width="10%" class="tentry">--</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/8d.gif" width="15" height="15" alt="Shield named after ancient king.  Raises weapon evade rate and weapon attack."></td>
<td width="21%" class="tentry">Kaiser Plate</td>
<td width="15%" class="tentry">46 %</td>
<td width="15%" class="tentry">20 %</td>
<td width="10%" class="tentry">--</td>
<td width="34%" class="tentry">Strengthen: Fire, Lightning, Ice</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/8e.gif" width="15" height="15" alt="Bright shield with special pigment.  Reduces elemental damage by half."></td>
<td width="21%" class="tentry">Venetian Shield</td>
<td width="15%" class="tentry">50 %</td>
<td width="15%" class="tentry">25 %</td>
<td width="10%" class="tentry">--</td>
<td width="34%" class="tentry">Half: Fire, Lightning, Ice</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/8f.gif" width="15" height="15" alt="Ultimate shield with matchless evade rate."></td>
<td width="21%" class="tentry">Escutcheon</td>
<td width="15%" class="tentry">75 %</td>
<td width="15%" class="tentry">50 %</td>
<td width="10%" class="tentry">--</td>
<td width="34%" class="tentry">&nbsp;</td>
</tr>
</tbody></table>
EOD;
    
    $info = (strpos($str, '<td colspan="10" class="equipj3">') !== false ? trim(strip_tags(explode('<td colspan="10" class="equipj3">', explode('</table>', explode('<table border="0" cellpadding="2" cellspacing="1">', $str)[1])[0])[1])) : '');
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
            $_ataque = intval(explode('</td>', explode('td width="15%" class="tentry">', $item)[1])[0]);
            $_evade = intval(explode('</td>', explode('td width="15%" class="tentry">', $item)[2])[0]);
            $_custo = explode('</td>', explode('<td width="10%" class="tentry">', $item)[1])[0];
            $_status = trim(strip_tags(explode('</td>', explode('<td width="34%" class="tentry">', $item)[1])[0]));
            $_description = strip_tags(explode('">', explode('alt="', $_title_ex[0])[1])[0]);
            $resultado[] = [
              'img'=> $_img, 
              'name' => $_title, 
              'custo' =>trim(strip_tags($_custo)), 
              'ataque' => $_ataque, 
              'evade' => trim(strip_tags($_evade)), 
              'desc' => $_description,
              'status' => ($_status !== '&nbsp;') ? $_status : '',
              'info' => $_extra['info']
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
    $games_armors_categories_id = 7;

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
        $sql_in = "INSERT INTO `games_armors`(`games_id`, `games_armors_categories_id`, `name`, `description`, `description_eng`, `price`, `evade`, `magic_evade`, `effect`, `purchase_note`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $games_armors_categories_id, $data['name'], $data['desc'], $data['desc'], $data['custo'], $data['ataque'], $data['evade'], $data['status'], $data['info']]);

<<<<<<< HEAD
        $lastEnemyQuery   = $app->Db()->query("SELECT id FROM games_armors ORDER BY id DESC LIMIT 0,1");
=======
        $lastEnemyQuery   = $app->Db()->query("SELECT id FROM games_weapons ORDER BY id DESC LIMIT 0,1");
>>>>>>> 65c1e3cca713bef03bd5875ec5792c7acc0cd280
        $lastEnemyID = $lastEnemyQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastEnemy = $lastEnemyID[0]['id'];

        
        $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastFile = $lastFileID[0]['id'];

        $url = $data['img'];
        $file = explode('/', $url);
        if (!file_exists($server_api_path . '/guias/armaduras/' . $lastEnemy . '/')) {
            mkdir($server_api_path . '/guias/armaduras/' . $lastEnemy . '/', 0777, true);
        }
        $img = $server_api_path . '/guias/armaduras/' . $lastEnemy . '/' . fileNameEdit(end($file), $lastFile);
        file_put_contents($img, file_get_contents($url));

        // print_r(end($file)); die();
        $sql_in = "INSERT INTO `files`(`users_id`, `files_types_id`, `title`, `original_title`, `folder`, `extension`, `active`, `size`) 
                        VALUES (1, 1, ?, ?, '" . '/guias/armaduras/' . $lastEnemy . '/' . "', '" . explode('.', end($file))[1] . "', 1, 0)";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([fileNameEdit(end($file), $lastFile), end($file)]);

        $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastFile = $lastFileID[0]['id'];

        $sql_update = "UPDATE `games_armors` SET icon = $lastFile WHERE id = $lastEnemy";
        $up_enemies  = $app->Db()->prepare($sql_update);
        $up_enemies->execute();
        // }
        // $in->execute(); 
    }
    echo 'executado para game ' . $game . ' - ' . date("Y/m/d H:i:s");