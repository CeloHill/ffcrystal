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
<h3><span class="mw-headline" id="Gallionne"><a href="/wiki/Gallionne" title="Gallionne">Gallionne</a></span><span class="mw-editsection"><span class="mw-editsection-bracket">[</span><span class="mw-editsection-bracket">]</span></span></h3>
<ul><li><a href="/wiki/Eagrose_Castle" title="Eagrose Castle">Eagrose Castle</a></li>
<li><a href="/wiki/Magick_City_of_Gariland" title="Magick City of Gariland">Magick City of Gariland</a></li>
<li><a href="/wiki/Merchant_City_of_Dorter" title="Merchant City of Dorter">Merchant City of Dorter</a></li>
<li><a href="/wiki/Ziekden_Fortress" title="Ziekden Fortress">Ziekden Fortress</a></li>
<li><a href="/wiki/Brigands%27_Den" title="Brigands' Den">Brigands' Den</a></li>
<li><a href="/wiki/Mandalia_Plains" title="Mandalia Plains">Mandalia Plains</a></li>
<li><a href="/wiki/Siedge_Weald" title="Siedge Weald">Siedge Weald</a></li>
<li><a href="/wiki/Lenalian_Plateau" title="Lenalian Plateau">Lenalian Plateau</a></li></ul>
<h3><span class="mw-headline" id="Lionel"><a href="/wiki/Lionel" title="Lionel">Lionel</a></span><span class="mw-editsection"><span class="mw-editsection-bracket">[</span><span class="mw-editsection-bracket">]</span></span></h3>
<ul><li><a href="/wiki/Lionel_Castle" title="Lionel Castle">Lionel Castle</a></li>
<li><a href="/wiki/Castled_City_of_Zaland" title="Castled City of Zaland">Castled City of Zaland</a></li>
<li><a href="/wiki/Port_City_of_Warjilis" title="Port City of Warjilis">Port City of Warjilis</a></li>
<li><a href="/wiki/Clockwork_City_of_Goug_(Tactics)" title="Clockwork City of Goug (Tactics)">Clockwork City of Goug</a></li>
<li><a href="/wiki/Golgollada_Gallows" title="Golgollada Gallows">Golgollada Gallows</a></li>
<li><a href="/wiki/Tchigolith_Fenlands" title="Tchigolith Fenlands">Tchigolith Fenlands</a></li>
<li><a href="/wiki/Balias_Swale" title="Balias Swale">Balias Swale</a></li>
<li><a href="/wiki/Balias_Tor" title="Balias Tor">Balias Tor</a></li></ul>
<h3><span class="mw-headline" id="Limberry"><a href="/wiki/Limberry" title="Limberry">Limberry</a></span><span class="mw-editsection"><span class="mw-editsection-bracket">[</span><span class="mw-editsection-bracket">]</span></span></h3>
<ul><li><a href="/wiki/Limberry_Castle" title="Limberry Castle">Limberry Castle</a></li>
<li><a href="/wiki/Dorvauldar_Marsh" title="Dorvauldar Marsh">Dorvauldar Marsh</a></li>
<li><a href="/wiki/Lake_Poescas" title="Lake Poescas">Lake Poescas</a></li>
<li><a href="/wiki/Beddha_Sandwaste_(location)" title="Beddha Sandwaste (location)">Beddha Sandwaste</a></li></ul>
<h3><span class="mw-headline" id="Zeltennia"><a href="/wiki/Zeltennia" title="Zeltennia">Zeltennia</a></span><span class="mw-editsection"><span class="mw-editsection-bracket">[</span><span class="mw-editsection-bracket">]</span></span></h3>
<ul><li><a href="/wiki/Zeltennia_Castle" title="Zeltennia Castle">Zeltennia Castle</a></li>
<li><a href="/wiki/Trade_City_of_Sal_Ghidos" title="Trade City of Sal Ghidos">Trade City of Sal Ghidos</a></li>
<li><a href="/wiki/Finnath_Creek" title="Finnath Creek">Finnath Creek</a></li>
<li><a href="/wiki/Mount_Germinas" title="Mount Germinas">Mount Germinas</a></li></ul>
<h3><span class="mw-headline" id="Fovoham"><a href="/wiki/Fovoham" title="Fovoham">Fovoham</a></span><span class="mw-editsection"><span class="mw-editsection-bracket">[</span><span class="mw-editsection-bracket">]</span></span></h3>
<ul><li><a href="/wiki/Riovanes_Castle" title="Riovanes Castle">Riovanes Castle</a></li>
<li><a href="/wiki/Walled_City_of_Yardrow" title="Walled City of Yardrow">Walled City of Yardrow</a></li>
<li><a href="/wiki/Yuguewood" title="Yuguewood">Yuguewood</a></li>
<li><a href="/wiki/Fovoham_Windflats" title="Fovoham Windflats">Fovoham Windflats</a></li></ul>
<h3><span class="mw-headline" id="Lesalia"><a href="/wiki/Lesalia" title="Lesalia">Lesalia</a></span><span class="mw-editsection"><span class="mw-editsection-bracket">[</span><span class="mw-editsection-bracket">]</span></span></h3>
<ul><li><a href="/wiki/Royal_City_of_Lesalia_(Tactics)" title="Royal City of Lesalia (Tactics)">Royal City of Lesalia</a></li>
<li><a href="/wiki/Mining_Town_of_Gollund" title="Mining Town of Gollund">Mining Town of Gollund</a></li>
<li><a href="/wiki/Free_City_of_Bervenia" title="Free City of Bervenia">Free City of Bervenia</a></li>
<li><a href="/wiki/Orbonne_Monastery_(Tactics)" title="Orbonne Monastery (Tactics)">Orbonne Monastery</a></li>
<li><a href="/wiki/Monastery_Vaults" title="Monastery Vaults">Monastery Vaults</a></li>
<li><a href="/wiki/Fort_Besselat" title="Fort Besselat">Fort Besselat</a></li>
<li><a href="/wiki/Zeklaus_Desert" title="Zeklaus Desert">Zeklaus Desert</a></li>
<li><a href="/wiki/Mount_Bervenia" title="Mount Bervenia">Mount Bervenia</a></li>
<li><a href="/wiki/Araguay_Woods" title="Araguay Woods">Araguay Woods</a></li>
<li><a href="/wiki/Grogh_Heights" title="Grogh Heights">Grogh Heights</a></li>
<li><a href="/wiki/Zeirchele_Falls" title="Zeirchele Falls">Zeirchele Falls</a></li>
<li><a href="/wiki/Dugeura_Pass" title="Dugeura Pass">Dugeura Pass</a></li></ul>
<h3><span class="mw-headline" id="Mullonde"><a href="/wiki/Mullonde" title="Mullonde">Mullonde</a></span><span class="mw-editsection"><span class="mw-editsection-bracket">[</span><span class="mw-editsection-bracket">]</span></span></h3>
<ul><li><a href="/wiki/Mullonde_Cathedral" title="Mullonde Cathedral">Mullonde Cathedral</a></li></ul>
<h3><span class="mw-headline" id="Others">Others</span><span class="mw-editsection"><span class="mw-editsection-bracket">[</span><span class="mw-editsection-bracket">]</span></span></h3>
<ul><li><a href="/wiki/Nelveska_Temple" title="Nelveska Temple">Nelveska Temple</a></li>
<li><a href="/wiki/Midlight%27s_Deep_(Tactics)" title="Midlight's Deep (Tactics)">Midlight's Deep</a></li>
<li><a href="/wiki/Necrohol_of_Mullonde" title="Necrohol of Mullonde">Necrohol of Mullonde</a></li>
<li><a href="/wiki/Lost_Halidom" title="Lost Halidom">Lost Halidom</a></li>
<li><a href="/wiki/Airship_Graveyard" title="Airship Graveyard">Airship Graveyard</a></li>
<li><a href="/wiki/Ordallia" title="Ordallia">The Kingdom of Ordallia</a></li></ul>
EOD;
    
    function processNone($string){
        $retorno = '';
        if(substr($string, 0, 4) !== 'None'){
            $retorno = strip_tags($string, ['img']);
        }
        return $retorno;
    }
    $html = explode('<h3>', $str);
    $resultado = [];
    
    foreach($html as $item){
      $local = explode('<li>', $item);
      foreach($local as $key => $subItem){
        if($key > 0){
          $resultado[strip_tags(explode('</a>',$item)[0])][] = strip_tags(explode('</li>',$subItem)[0]);
        }
      }
    }
    print_r($resultado);
    // echo $counter;
    die();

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