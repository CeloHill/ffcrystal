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
<table border="0" width="100%" cellpadding="2" cellspacing="1">
<tbody><tr>
<td width="5%" class="thentry">&nbsp;</td>
<td width="25%" class="thentry">Name</td>
<td width="10%" class="thentry">Cost</td>
<td width="60%" class="thentry">Effect</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/f0.gif" width="9" height="14" alt="Medicine that restores HP.  Causes damage if used on undead."></td>
<td width="25%" class="tentry">Potion</td>
<td width="10%" class="tentry">50</td>
<td width="60%" class="tentry">HP +30</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/f1.gif" width="11" height="14" alt="Medicine that restores HP.  Stronger than Potion."></td>
<td width="25%" class="tentry">Hi-Potion</td>
<td width="10%" class="tentry">200</td>
<td width="60%" class="tentry">HP +70</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/f2.gif" width="12" height="14" alt="Medicine that restores HP.  Stronger than Hi-Potion."></td>
<td width="25%" class="tentry">X-Potion</td>
<td width="10%" class="tentry">700</td>
<td width="60%" class="tentry">HP +150</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/f3.gif" width="10" height="15" alt="Medicine that restores MP."></td>
<td width="25%" class="tentry">Ether</td>
<td width="10%" class="tentry">200</td>
<td width="60%" class="tentry">MP +20</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/f4.gif" width="11" height="15" alt="Medicine that restores MP.  Stronger than Ether."></td>
<td width="25%" class="tentry">Hi-Ether</td>
<td width="10%" class="tentry">600</td>
<td width="60%" class="tentry">MP +50</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/f5.gif" width="9" height="15" alt="Precious medicine that completely restores HP and MP."></td>
<td width="25%" class="tentry">Elixir</td>
<td width="10%" class="tentry">5</td>
<td width="60%" class="tentry">Restores all HP and MP.  (Cannot be bought; obtainable in battle as a hidden treasure or war good.)</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/f6.gif" width="9" height="14" alt="Medicine that neutralizes poison from enemy attacks."></td>
<td width="25%" class="tentry">Antidote</td>
<td width="10%" class="tentry">50</td>
<td width="60%" class="tentry">Cancel: Poison</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/f7.gif" width="9" height="15" alt="Medicine used when one's sight is lost in magic attacks."></td>
<td width="25%" class="tentry">Eye Drop</td>
<td width="10%" class="tentry">50</td>
<td width="60%" class="tentry">Cancel: Darkness</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/f8.gif" width="14" height="12" alt="Herb used to restore units who have lost their voices so they can cast spells."></td>
<td width="25%" class="tentry">Echo Grass</td>
<td width="10%" class="tentry">50</td>
<td width="60%" class="tentry">Cancel: Silence</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/f9.gif" width="12" height="15" alt="Medicine used to restore units who have become frogs."></td>
<td width="25%" class="tentry">Maiden's Kiss</td>
<td width="10%" class="tentry">50</td>
<td width="60%" class="tentry">Cancel: Frog</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/fa.gif" width="14" height="8" alt="Tool to cure petrified units.  Needle breaks after one use."></td>
<td width="25%" class="tentry">Soft</td>
<td width="10%" class="tentry">100</td>
<td width="60%" class="tentry">Cancel: Petrify</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/fb.gif" width="11" height="15" alt="Holy Water that revives the undead."></td>
<td width="25%" class="tentry">Holy Water</td>
<td width="10%" class="tentry">2000</td>
<td width="60%" class="tentry">Cancel: Undead, Blood Suck</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/fc.gif" width="12" height="12" alt="Remedy that cures various status ailments."></td>
<td width="25%" class="tentry">Remedy</td>
<td width="10%" class="tentry">350</td>
<td width="60%" class="tentry">Cancel: Petrify, Darkness, Confusion, Silence, Oil, Frog, Poison, Sleep</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/fd.gif" width="15" height="12" alt="Mysterious feather that revives dead units.  Disappears after one use."></td>
<td width="25%" class="tentry">Phoenix Down</td>
<td width="10%" class="tentry">300</td>
<td width="60%" class="tentry">Cancel: Dead; restores nominal amount of HP</td>
</tr>
</tbody></table>
EOD;
    
    function processNone($string){
        $retorno = '';
        if(substr($string, 0, 4) !== 'None'){
            $retorno = strip_tags($string, ['img']);
        }
        return $retorno;
    }
    $html = explode('<tr>', $str);
    $resultado = [];
    
    foreach($html as $key => $item){
        if($key > 1){
            // print_r(explode('<div class="tabletitletext">', $monster));
            $_img_ex = explode('<td width="5%" class="item">', $item);
            $_img = explode('"', explode('<img src="', $_img_ex[1])[1])[0];
            $_img = implode('https://squarehaven.com/games/PlayStation/Final-Fantasy-Tactics/guide/', explode('../', $_img));

            $_title_ex = explode('</td>', explode('<td width="25%" class="tentry">', $item)[1]);
            $_title = strip_tags($_title_ex[0]);
            $resultado[] = ['img'=> $_img, 'name' => $_title_ex[0], 'custo' =>trim(strip_tags($_title_ex[1])), 'power' => 0, 'desc' => trim(strip_tags($_title_ex[2]))];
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
    $type = '1';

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
    foreach($resultado as $k => $data){
        $sql_in = "INSERT INTO `games_itens`(`games_id`, `games_itens_categories_id`, `title`, `description`, `description_eng`, `price_buy`, `power`, `order`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $type, $data['name'], $data['desc'], $data['desc'], $data['custo'], $data['power'], $k]);

        $lastEnemyQuery   = $app->Db()->query("SELECT id FROM games_itens ORDER BY id DESC LIMIT 0,1");
        $lastEnemyID = $lastEnemyQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastEnemy = $lastEnemyID[0]['id'];

        
        $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastFile = $lastFileID[0]['id'];

        $url = $data['img'];
        $file = explode('/', $url);
        if (!file_exists($server_api_path . '/guias/itens/' . $lastEnemy . '/')) {
            mkdir($server_api_path . '/guias/itens/' . $lastEnemy . '/', 0777, true);
        }
        $img = $server_api_path . '/guias/itens/' . $lastEnemy . '/' . fileNameEdit(end($file), $lastFile);
        file_put_contents($img, file_get_contents($url));

        // print_r(end($file)); die();
        $sql_in = "INSERT INTO `files`(`users_id`, `files_types_id`, `title`, `original_title`, `folder`, `extension`, `active`, `size`) 
                        VALUES (1, 1, ?, ?, '" . '/guias/itens/' . $lastEnemy . '/' . "', '" . explode('.', end($file))[1] . "', 1, 0)";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([fileNameEdit(end($file), $lastFile), end($file)]);

        $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastFile = $lastFileID[0]['id'];

        $sql_update = "UPDATE `games_itens` SET icon = $lastFile WHERE id = $lastEnemy";
        $up_enemies  = $app->Db()->prepare($sql_update);
        $up_enemies->execute();


        // }
        // $in->execute(); 
    }
    echo 'executado para game ' . $game . ' - ' . date("Y/m/d H:i:s");