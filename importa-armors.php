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
<td width="25%" class="subheading">Clothes&nbsp;<span class="text"><a href="#top">top</a></span></td>
<td width="75%" align="right">
<table border="0" cellpadding="2" cellspacing="1">
<tbody><tr>
<td class="equipja1">Sq</td>
<td class="equipj1">Ch</td>
<td class="equipj">Kn</td>
<td class="equipj1">Ar</td>
<td class="equipj1">Mk</td>
<td class="equipj1">Pr</td>
<td class="equipj1">Wi</td>
<td class="equipj1">TM</td>
<td class="equipj1">Su</td>
<td class="equipj1">Th</td>
</tr>
<tr>
<td class="equipj2a1">Me</td>
<td class="equipj21">Or</td>
<td class="equipj21">Ge</td>
<td class="equipj2">Ln</td>
<td class="equipj2">Sm</td>
<td class="equipj21">Nj</td>
<td class="equipj21">Cl</td>
<td class="equipj21">Bd</td>
<td class="equipj21">Dc</td>
<td class="equipj2">&nbsp;&nbsp;</td>
</tr>
</tbody></table></td>
</tr>
</tbody></table>
<table class="tborder" width="100%" border="0" cellpadding="2" cellspacing="1">
<tbody><tr>
<td width="5%" class="thentry">&nbsp;</td>
<td width="21%" class="thentry">Name</td>
<td width="6%" class="thentry">HP</td>
<td width="6%" class="thentry">MP</td>
<td width="10%" class="thentry">Cost</td>
<td width="52%" class="thentry">Bonus</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/ba.gif" width="15" height="14" alt="Battle clothes.  Sturdier than normal clothing."></td>
<td width="21%" class="tentry">Clothes</td>
<td width="6%" class="tentry">5</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">150</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/bb.gif" width="15" height="15" alt="Leather battle clothes."></td>
<td width="21%" class="tentry">Leather Outfit</td>
<td width="6%" class="tentry">10</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">300</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/bc.gif" width="14" height="15" alt="Layered leather battle clothes."></td>
<td width="21%" class="tentry">Leather Vest</td>
<td width="6%" class="tentry">18</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">500</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/bd.gif" width="15" height="15" alt="Chain-link shirt."></td>
<td width="21%" class="tentry">Chain Vest</td>
<td width="6%" class="tentry">24</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">900</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/be.gif" width="14" height="14" alt="Mythril vest.  Small mythril plates sewn on the chest area."></td>
<td width="21%" class="tentry">Mythril Vest</td>
<td width="6%" class="tentry">30</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">1500</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/bf.gif" width="14" height="14" alt="Heavy metal vest."></td>
<td width="21%" class="tentry">Adamant Vest</td>
<td width="6%" class="tentry">36</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">1600</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/c0.gif" width="15" height="15" alt="Sorcerer's hooded garment."></td>
<td width="21%" class="tentry">Wizard Outfit</td>
<td width="6%" class="tentry">42</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">1900</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/c1.gif" width="15" height="15" alt="Mythril garment.  Reinforced with platinum plates."></td>
<td width="21%" class="tentry">Brigandine</td>
<td width="6%" class="tentry">50</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">2500</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/c2.gif" width="15" height="15" alt="Martial art uniform from another culture."></td>
<td width="21%" class="tentry">Judo Outfit</td>
<td width="6%" class="tentry">60</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">4000</td>
<td width="52%" class="tentry">AT Physical +1; Cancel: Dead</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/c3.gif" width="15" height="15" alt="Has string to tie up excess parts of garment for agility."></td>
<td width="21%" class="tentry">Power Sleeve</td>
<td width="6%" class="tentry">70</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">7000</td>
<td width="52%" class="tentry">AT Physical +2</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/c4.gif" width="14" height="15" alt="Garment made from beautifully designed fabric."></td>
<td width="21%" class="tentry">Earth Clothes</td>
<td width="6%" class="tentry">85</td>
<td width="6%" class="tentry">10</td>
<td width="10%" class="tentry">10000</td>
<td width="52%" class="tentry">Absorb: Earth; Strengthen: Earth</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/c5.gif" width="15" height="15" alt="Ninja uniform.  Good for covert acts."></td>
<td width="21%" class="tentry">Secret Clothes</td>
<td width="6%" class="tentry">20</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">--</td>
<td width="52%" class="tentry">Speed +2; Always: Transparent</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/c6.gif" width="15" height="15" alt="Black battle clothes."></td>
<td width="21%" class="tentry">Black Costume</td>
<td width="6%" class="tentry">100</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">12000</td>
<td width="52%" class="tentry">Cancel: Stop</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/c7.gif" width="15" height="15" alt="Close-fitting rosin garment."></td>
<td width="21%" class="tentry">Rubber Costume</td>
<td width="6%" class="tentry">150</td>
<td width="6%" class="tentry">30</td>
<td width="10%" class="tentry">48000</td>
<td width="52%" class="tentry">Cancel: Lightning</td>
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
            $_ataque = intval(explode('</td>', explode('td width="6%" class="tentry">', $item)[1])[0]);
            $_evade = intval(explode('</td>', explode('td width="6%" class="tentry">', $item)[2])[0]);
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
    $games_armors_categories_id = 2;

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
        $sql_in = "INSERT INTO `games_armors`(`games_id`, `games_armors_categories_id`, `name`, `description`, `description_eng`, `price`, `hp`, `mp`, `effect`, `purchase_note`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $games_armors_categories_id, $data['name'], $data['desc'], $data['desc'], $data['custo'], $data['ataque'], $data['evade'], $data['status'], $data['info']]);

        $lastEnemyQuery   = $app->Db()->query("SELECT id FROM games_armors ORDER BY id DESC LIMIT 0,1");
        $lastEnemyID = $lastEnemyQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastEnemy = $lastEnemyID[0]['id'];
        //commentToBeDeleted

        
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