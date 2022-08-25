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
<td width="10%" class="thentry">Atk Pwr</td>
<td width="10%" class="thentry">Cost</td>
<td width="50%" class="thentry">Effect</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/7a.gif" width="11" height="9" alt="Throwing weapon used by ninjas.  Hits enemy by spinning."></td>
<td width="25%" class="tentry">Shuriken</td>
<td width="10%" class="tentry">4</td>
<td width="10%" class="tentry">50</td>
<td width="50%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/7b.gif" width="11" height="9" alt="Windmill-shaped dirk.  Slashes enemy with its high-speed spinning."></td>
<td width="25%" class="tentry">Magic Shuriken</td>
<td width="10%" class="tentry">7</td>
<td width="10%" class="tentry">300</td>
<td width="50%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/7c.gif" width="11" height="9" alt="Cross shuriken used by famous ninja school.  Edge is hook-shaped to increase damage."></td>
<td width="25%" class="tentry">Yagyu Darkness</td>
<td width="10%" class="tentry">10</td>
<td width="10%" class="tentry">1000</td>
<td width="50%" class="tentry">&nbsp;</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/7d.gif" width="10" height="10" alt="Ball that causes fire damage."></td>
<td width="25%" class="tentry">Fire Ball</td>
<td width="10%" class="tentry">8</td>
<td width="10%" class="tentry">250</td>
<td width="50%" class="tentry">Fire elemental</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/7e.gif" width="10" height="10" alt="Ball that causes water damage."></td>
<td width="25%" class="tentry">Water Ball</td>
<td width="10%" class="tentry">8</td>
<td width="10%" class="tentry">250</td>
<td width="50%" class="tentry">Water elemental</td>
</tr>
<tr>
<td width="5%" class="item"><img src="../icons/item/7f.gif" width="10" height="10" alt="Ball that causes lightning damage."></td>
<td width="25%" class="tentry">Lightning Ball</td>
<td width="10%" class="tentry">8</td>
<td width="10%" class="tentry">250</td>
<td width="50%" class="tentry">Lightning elemental</td>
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
            $resultado[] = ['img'=> $_img, 'name' => $_title_ex[0], 'custo' =>trim(strip_tags($_title_ex[2])), 'power' => trim(strip_tags($_title_ex[1])), 'desc' => trim(strip_tags($_title_ex[3]))];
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
    $type = '4';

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
        $up->execute([$game, $type, $data['name'], $data['desc'], $data['desc'], $data['custo'], $data['power'], ($k+15)]);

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