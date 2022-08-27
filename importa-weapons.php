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
<table border="0" cellpadding="2" cellspacing="1">
<tbody><tr>
<td class="equipja1">Sq</td>
<td class="equipj1">Ch</td>
<td class="equipj">Kn</td>
<td class="equipj">Ar</td>
<td class="equipj">Mk</td>
<td class="equipj">Pr</td>
<td class="equipj">Wi</td>
<td class="equipj">TM</td>
<td class="equipj">Su</td>
<td class="equipj1">Th</td>
</tr>
<tr>
<td class="equipj2a1">Me</td>
<td class="equipj2">Or</td>
<td class="equipj2">Ge</td>
<td class="equipj2">Ln</td>
<td class="equipj2">Sm</td>
<td class="equipj21">Nj</td>
<td class="equipj2">Cl</td>
<td class="equipj2">Bd</td>
<td class="equipj21">Dc</td>
<td class="equipj2">&nbsp;&nbsp;</td>
</tr>
<tr>
<td colspan="10" class="equipj3">2-swords</td>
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
<td width="5%" class="item"><img src="../icons/item/01.gif" width="11" height="7" alt="For self-defense.  Although blade is longer than a knife, attack power isn't very high."></td>
<td width="21%" class="tentry">Dagger</td>
<td width="6%" class="tentry">3</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">100</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/02.gif" width="11" height="8" alt="Knife made with mythril, a high-quality metal suitable for weapons and protective equipment.  Sturdy and easy to handle."></td>
<td width="21%" class="tentry">Mythril Knife</td>
<td width="6%" class="tentry">4</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">500</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/03.gif" width="11" height="7" alt="Knife covered with a chemical.  The chemical has a blinding effect."></td>
<td width="21%" class="tentry">Blind Knife</td>
<td width="6%" class="tentry">4</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">800</td>
<td width="52%" class="tentry">Add: Darkness</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/04.gif" width="10" height="8" alt="Knife used to battle sorcerers.  Mutes target."></td>
<td width="21%" class="tentry">Mage Masher</td>
<td width="6%" class="tentry">4</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">1500</td>
<td width="52%" class="tentry">Add: Silence</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/05.gif" width="11" height="7" alt="Knife of mythril and platinum.  Has a white, shiny blade."></td>
<td width="21%" class="tentry">Platinum Dagger</td>
<td width="6%" class="tentry">5</td>
<td width="6%" class="tentry">10</td>
<td width="10%" class="tentry">1800</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/06.gif" width="11" height="8" alt="Dagger for attacking and defending.  High percentage of evading attacks."></td>
<td width="21%" class="tentry">Main Gauche</td>
<td width="6%" class="tentry">6</td>
<td width="6%" class="tentry">40</td>
<td width="10%" class="tentry">3000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/07.gif" width="11" height="7" alt="Knife made with a hard, special metal.  Lightweight and sharp."></td>
<td width="21%" class="tentry">Orichalcum</td>
<td width="6%" class="tentry">7</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">4000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/08.gif" width="10" height="8" alt="Dagger used to assassinate."></td>
<td width="21%" class="tentry">Assassin Dagger</td>
<td width="6%" class="tentry">7</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">5000</td>
<td width="52%" class="tentry">Add: Death Sentence</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/09.gif" width="11" height="8" alt="Knife with a curvy edge.  Vacuum made by shape of blade increases power."></td>
<td width="21%" class="tentry">Air Knife</td>
<td width="6%" class="tentry">10</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">8000</td>
<td width="52%" class="tentry">Wind elemental</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/0a.gif" width="11" height="7" alt="Knife made in cutlery capital."></td>
<td width="21%" class="tentry">Zorlin Shape</td>
<td width="6%" class="tentry">12</td>
<td width="6%" class="tentry">10</td>
<td width="10%" class="tentry">12000</td>
<td width="52%" class="tentry">Add: Sleep</td>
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
    $games_weapons_categories = 60;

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
        $sql_in = "INSERT INTO `games_weapons`(`games_id`, `games_weapons_categories_id`, `title`, `description`, `description_eng`, `price`, `attack`, `evade_percent`,`add_status`, `info_extra`, `order`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $games_weapons_categories, $data['name'], $data['desc'], $data['desc'], $data['custo'], $data['ataque'], $data['evade'], $data['status'], $data['info'], ($k+$lastCount)]);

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