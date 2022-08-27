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
<td width="25%" class="subheading">Hats&nbsp;<span class="text"><a href="#top">top</a></span></td>
<td width="75%" align="right">
<table border="0" cellpadding="2" cellspacing="1">
<tbody><tr>
<td class="equipja1">Sq</td>
<td class="equipj1">Ch</td>
<td class="equipj">Kn</td>
<td class="equipj1">Ar</td>
<td class="equipj">Mk</td>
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
<td width="5%" class="item"><img src="../icons/item/9d.gif" width="13" height="12" alt="Sturdy leather hat."></td>
<td width="21%" class="tentry">Leather Hat</td>
<td width="6%" class="tentry">8</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">150</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/9e.gif" width="15" height="14" alt="Sturdy white feathered hat."></td>
<td width="21%" class="tentry">Feather Hat</td>
<td width="6%" class="tentry">16</td>
<td width="6%" class="tentry">5</td>
<td width="10%" class="tentry">350</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/9f.gif" width="14" height="15" alt="Red cloth hood."></td>
<td width="21%" class="tentry">Red Hood</td>
<td width="6%" class="tentry">24</td>
<td width="6%" class="tentry">8</td>
<td width="10%" class="tentry">800</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/a0.gif" width="14" height="14" alt="Leather headgear.  Sturdy leather hat."></td>
<td width="21%" class="tentry">Headgear</td>
<td width="6%" class="tentry">32</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">1200</td>
<td width="52%" class="tentry">AT Physical +1</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/a1.gif" width="12" height="15" alt="3-cornered hat with magic pattern on top."></td>
<td width="21%" class="tentry">Triangle Hat</td>
<td width="6%" class="tentry">40</td>
<td width="6%" class="tentry">12</td>
<td width="10%" class="tentry">1800</td>
<td width="52%" class="tentry">AT Magic +1</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/a2.gif" width="15" height="12" alt="Beret worn by a special unit."></td>
<td width="21%" class="tentry">Green Beret</td>
<td width="6%" class="tentry">48</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">3000</td>
<td width="52%" class="tentry">Speed +1</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/a3.gif" width="14" height="12" alt="Twisted towel wrapped around one's head.  Strengthens one."></td>
<td width="21%" class="tentry">Twist Headband</td>
<td width="6%" class="tentry">56</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">5000</td>
<td width="52%" class="tentry">AT Physical +2</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/a4.gif" width="14" height="15" alt="Nobles' hat for holy workers who conduct ceremonies."></td>
<td width="21%" class="tentry">Holy Miter</td>
<td width="6%" class="tentry">64</td>
<td width="6%" class="tentry">20</td>
<td width="10%" class="tentry">6000</td>
<td width="52%" class="tentry">AT Magic +1</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/a5.gif" width="14" height="15" alt="Black cloth hood."></td>
<td width="21%" class="tentry">Black Hood</td>
<td width="6%" class="tentry">72</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">7000</td>
<td width="52%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/a6.gif" width="15" height="11" alt="Beautiful golden hairpin."></td>
<td width="21%" class="tentry">Golden Hairpin</td>
<td width="6%" class="tentry">80</td>
<td width="6%" class="tentry">50</td>
<td width="10%" class="tentry">12000</td>
<td width="52%" class="tentry">Cancel: Silence</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/a7.gif" width="15" height="13" alt="Crystal hat whose spiritual power increases agility and magic attack power."></td>
<td width="21%" class="tentry">Flash Hat</td>
<td width="6%" class="tentry">88</td>
<td width="6%" class="tentry">15</td>
<td width="10%" class="tentry">16000</td>
<td width="52%" class="tentry">AT Magic +1; Speed +1</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/a8.gif" width="15" height="12" alt="Hat increases agility and prevents abnormal status."></td>
<td width="21%" class="tentry">Thief Hat</td>
<td width="6%" class="tentry">100</td>
<td width="6%" class="tentry">--</td>
<td width="10%" class="tentry">35000</td>
<td width="52%" class="tentry">Speed +2; Cancel: Don't Move, Don't Act</td>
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
    $games_armors_categories_id = 8;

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