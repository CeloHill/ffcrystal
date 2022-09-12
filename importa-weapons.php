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
<table class="full-width FFXII article-table" style="text-align:center">

<tbody><tr>
<th style="width:18%">Weapon
</th>
<th style="width:5%">Attack
</th>
<th style="width:5%">Evade
</th>
<th style="width:11%">Element
</th>
<th style="width:13%">On-Hit
</th>
<th style="width:4%">MP
</th>
<th style="width:5%">Magick Power
</th>
<th style="width:5%">CT
</th>
<th style="width:6%">Combo rate
</th>
<th style="width:6%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th>License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Rod_(Final_Fantasy_XII)" title="Rod (Final Fantasy XII)"><span id="Rod" class="attach">Rod</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/0e/Rod-ffxii.png/revision/latest?cb=20130704175318" class="image"><img alt="Rod-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/0e/Rod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704175318" decoding="async" width="75" height="75" data-image-name="Rod-ffxii.png" data-image-key="Rod-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/0e/Rod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704175318" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Rod" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>16
</td>
<td>6
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+2
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>510
</td>
<td><a href="/wiki/License_Board#Rods_1-int" title="License Board">Rods 1</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Op Sector 36)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Serpent_Rod_(Final_Fantasy_XII)" title="Serpent Rod (Final Fantasy XII)"><span id="Serpent_Rod" class="attach">Serpent Rod</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b2/SerpentRod-ffxii.png/revision/latest?cb=20130704222247" class="image"><img alt="SerpentRod-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b2/SerpentRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704222247" decoding="async" width="75" height="75" data-image-name="SerpentRod-ffxii.png" data-image-key="SerpentRod-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b2/SerpentRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704222247" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Serpent_Rod" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>25
</td>
<td>6
</td>
<td>Effect: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a>
</td>
<td>—
</td>
<td>—
</td>
<td>+2
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>1,250
</td>
<td><a href="/wiki/License_Board#Rods_1-int" title="License Board">Rods 1</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 2)<br><b>Drop:</b> <a href="/wiki/Viper" title="Viper">Viper</a> (1%)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#A_Ring_in_the_Rain" title="Hunt (Final Fantasy XII)">A Ring in the Rain</a> (<a href="/wiki/Croakadile_(Final_Fantasy_XII)" title="Croakadile (Final Fantasy XII)">Croakadile</a>)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Healing_Rod_(Final_Fantasy_XII)" title="Healing Rod (Final Fantasy XII)"><span id="Healing_Rod" class="attach">Healing Rod</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/df/HealingRod-ffxii.png/revision/latest?cb=20130704055951" class="image"><img alt="HealingRod-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/d/df/HealingRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704055951" decoding="async" width="75" height="75" data-image-name="HealingRod-ffxii.png" data-image-key="HealingRod-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/df/HealingRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704055951" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Healing_Rod" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>7
</td>
<td>6
</td>
<td>—
</td>
<td><a href="/wiki/Regen_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Regen (Final Fantasy XII status effect)">Regen</a> (100%)
</td>
<td>—
</td>
<td>+2
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>2,590
</td>
<td><a href="/wiki/License_Board#Rods_2-int" title="License Board">Rods 2</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (East Junction)<br><b>Poach:</b> <a href="/wiki/Wild_Onion_(Final_Fantasy_XII)" title="Wild Onion (Final Fantasy XII)">Wild Onion</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Gaia_Rod_(Final_Fantasy_XII)" title="Gaia Rod (Final Fantasy XII)"><span id="Gaia_Rod" class="attach">Gaia Rod</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/8f/GaiaRod-ffxii.png/revision/latest?cb=20130704045116" class="image"><img alt="GaiaRod-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/8f/GaiaRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704045116" decoding="async" width="75" height="75" data-image-name="GaiaRod-ffxii.png" data-image-key="GaiaRod-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/8f/GaiaRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704045116" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Gaia_Rod" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>43
</td>
<td>6
</td>
<td>Effect: <a href="/wiki/Earth_(Final_Fantasy_XII)" class="mw-redirect" title="Earth (Final Fantasy XII)">Earth</a>
</td>
<td>—
</td>
<td>—
</td>
<td>+2
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>3,700
</td>
<td><a href="/wiki/License_Board#Rods_2-int" title="License Board">Rods 2</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Karydine Glacier)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Trouble_in_the_Hills" title="Hunt (Final Fantasy XII)">Trouble in the Hills</a> (<a href="/wiki/Atomos_(Final_Fantasy_XII)" title="Atomos (Final Fantasy XII)">Atomos</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Power_Rod_(Final_Fantasy_XII)" title="Power Rod (Final Fantasy XII)"><span id="Power_Rod" class="attach">Power Rod</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/18/PowerRod-ffxii.png/revision/latest?cb=20130704174035" class="image"><img alt="PowerRod-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/18/PowerRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704174035" decoding="async" width="75" height="74" data-image-name="PowerRod-ffxii.png" data-image-key="PowerRod-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/18/PowerRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704174035" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Power_Rod" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>56
</td>
<td>6
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+3
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>4,950
</td>
<td><a href="/wiki/License_Board#Rods_3-int" title="License Board">Rods 3</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a><br><b>Treasure:</b> <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Karydine Glacier) / <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Reason)<br><b>Drop:</b> <a href="/wiki/Focalor_(Final_Fantasy_XII)" title="Focalor (Final Fantasy XII)">Focalor</a> (3%)<br><b>Steal:</b> <a href="/wiki/Apsara" title="Apsara">Apsara</a> (uncommon) in Trial Mode <a href="/wiki/Trial_Mode#31" title="Trial Mode">Stage 31</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Empyrean_Rod_(Final_Fantasy_XII)" title="Empyrean Rod (Final Fantasy XII)"><span id="Empyrean_Rod" class="attach">Empyrean Rod</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/5e/EmpyreanRod-ffxii.png/revision/latest?cb=20130704000604" class="image"><img alt="EmpyreanRod-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/5e/EmpyreanRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000604" decoding="async" width="75" height="75" data-image-name="EmpyreanRod-ffxii.png" data-image-key="EmpyreanRod-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/5e/EmpyreanRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000604" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Empyrean_Rod" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>60
</td>
<td>6
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+2
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>6,000
</td>
<td><a href="/wiki/License_Board#Rods_3-int" title="License Board">Rods 3</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Pora-Pora Sands) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Realm of the Elder Dream)<br><b>Steal:</b> <a href="/wiki/Apsara" title="Apsara">Apsara</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Holy_Rod_(Final_Fantasy_XII)" title="Holy Rod (Final Fantasy XII)"><span id="Holy_Rod" class="attach">Holy Rod</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/1b/HolyRod-ffxii.png/revision/latest?cb=20130704060841" class="image"><img alt="HolyRod-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/1b/HolyRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704060841" decoding="async" width="75" height="75" data-image-name="HolyRod-ffxii.png" data-image-key="HolyRod-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/1b/HolyRod-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704060841" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Holy_Rod" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>63
</td>
<td>6
</td>
<td>Effect: <a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Holy</a><br>Potency: <a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Holy</a> (+50%)
</td>
<td>—
</td>
<td>—
</td>
<td>+4
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>(7,300)
</td>
<td><a href="/wiki/License_Board#Rods_4-int" title="License Board">Rods 4</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Bhrum Pis Avaa)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Rod_of_Faith_(Final_Fantasy_XII)" title="Rod of Faith (Final Fantasy XII)"><span id="Rod_of_Faith" class="attach">Rod of Faith</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/32/RodofFaith-ffxii.png/revision/latest?cb=20130705013242" class="image"><img alt="RodofFaith-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/32/RodofFaith-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705013242" decoding="async" width="75" height="75" data-image-name="RodofFaith-ffxii.png" data-image-key="RodofFaith-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/32/RodofFaith-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705013242" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Rod_of_Faith" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>21
</td>
<td>6
</td>
<td>—
</td>
<td><a href="/wiki/Faith_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Faith (Final Fantasy XII status effect)">Faith</a> (60%)
</td>
<td>—
</td>
<td>+6
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>(8,800)
</td>
<td><a href="/wiki/License_Board#Rod_of_Faith-int" title="License Board">Rod of Faith</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Terraced Bank)<br><b>Other:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> (after <a href="/wiki/Behemoth_King_(Final_Fantasy_XII)" title="Behemoth King (Final Fantasy XII)">Behemoth King</a> hunt)
</td></tr></tbody></table>
EOD;
    function processStatus($status){
        if(strpos($status, '(') !== false){
            $retorno = [];
            $_e_titulo = explode('(', $status);
            $titulo = trim($_e_titulo[0]);
            $percent = trim(explode('%)', explode('(', $status)[1])[0]);
            
            $_e_titulo_2 = explode('%)', $status);
            $retorno[] = ['status' => $titulo, 'percent' => $percent];
            if(count($_e_titulo_2) > 2){
                $titulo = trim(explode('(', $_e_titulo_2[1])[0]);
                $percent = trim(explode('(', $_e_titulo_2[1])[1]);
                $retorno[] = ['status' => $titulo, 'percent' => $percent];
            }
            return $retorno;
        }else{
            return null;
        }
    }
    $getTable = explode('<table class="full-width FFXII article-table" style="text-align:center">', $str);
    foreach($getTable as $k => $group){
      $html = explode('<tr>', $group);
        // print_r($html);
        // die();
        $c = 0;
      foreach($html as $key => $item){
          if($key > 1 && $key % 2 == 0){

            $_img_ex = explode('</span></a><br><a href="', $item);

            if(isset($_img_ex[1])){
                $_img = explode('"', $_img_ex[1])[0];
            }else{
                $_img = '';
            }

            if(strpos($item, 'class="attach"') !== false){
                $_title_ex = explode('</span>', explode('class="attach">', $item)[1])[0];
                $_title = trim(strip_tags($_title_ex));

                $infos = explode('<td>', $item);
                // print_r($infos); die();
                preg_match_all('!\d+!', trim(strip_tags($infos[10])), $custo);
                $infos[11] = trim(strip_tags($infos[11]));
                $infos[3] = trim(strip_tags($infos[3]));
                $infos[5] = trim(strip_tags($infos[5]));
                $resultado[$k][$c] = [
                    'img'=> explode('/revision', $_img)[0], 
                    'name' => $_title, 
                    'custo' => implode('', $custo[0]), 
                    'ataque' => trim(strip_tags($infos[1])), 
                    'evade' => trim(strip_tags($infos[2])), 
                    'onHit' =>  processStatus(trim(strip_tags($infos[4]))),
                    'mp' => ($infos[5] == '—' ? 0 : $infos[5]),
                    'magickPower' => substr(trim(strip_tags($infos[6])), 1),
                    'element' =>  (strpos($infos[3], 'Effect') !== false ? explode('Effect: ', $infos[3])[1] : null),
                    'ct' =>  trim(strip_tags($infos[7])),
                    'comboRate' =>  trim(strip_tags($infos[8])),
                    'metal' =>  trim(strip_tags($infos[9])),
                    'license' => (strpos($infos[11], '(') !== false ? explode('(', $infos[11])[0] : $infos[11])
                ];
            }
          }elseif($key > 1){
            if(strpos($item, '<td colspan="11" style="text-align:left">') !== false){
                // $_buy = trim(strip_tags(explode('</td>', explode('<td colspan="9" style="text-align:left">', $item)[1])[0]));
                $_buy = explode('</td>', explode('<td colspan="11" style="text-align:left">', $item)[1])[0];
                if(strpos($_buy, '<br>')){
                    $__buy = explode('<br>', $_buy);
                    $_buy = [];
                    foreach($__buy as $kBuy => $buy){
                        $_buy[explode(':', trim(strip_tags($buy)))[0]] = explode(':', trim(strip_tags($buy)))[1];
                    }
                }else{
                    $__buy = explode(':', trim(strip_tags($_buy)));
                    $_buy = [];
                    $_buy[$__buy[0]] = $__buy[1];
                }
                if(isset($resultado[$k][$c]['name'])){
                    $resultado[$k][$c]['buy'] = $_buy;
                }else{
                    $resultado[$k][($c-1)]['obs'] = $_buy;
                }
            }
            if(isset($resultado[$k][$c]['name'])){
                $c++;
            }
          }
      }
    }
    foreach($resultado as $kCat => $cat){
        foreach($cat as $kWeapon => $weapon){
            if(isset($weapon['obs'])){
                $_aux = $weapon['buy'];
                $weapon['buy'] = $weapon['obs'];
                $weapon['obs'] = 'Propriedades Especiais: ' . $_aux[array_keys($_aux)[0]];
            }
            if(isset($weapon['buy'])){
                foreach($weapon['buy'] as $kb => $b){
                    // echo $b;
                    $weapon['buy'][$kb] = explode('/', preg_replace("/\([^)]+\)/","",$b));
                }
            }
            $weapon['category'] = categoria($kCat);
            $resultado[$kCat][$kWeapon] = $weapon;
        }
    }
    $_retorno = [];
    foreach($resultado as $kCat => $cat){
        foreach($cat as $kWeapon => $weapon){
            $_retorno[] = $weapon;
        }
    }
    // print_r($_retorno);
    // die();

    require 'app/init/init.php';
    header('Content-Type: text/html; charset=utf-8');
    ini_set('default_charset', 'UTF-8');
    // print_r($new_new_trophies); die();


    $game = 1; //get correct gameId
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
    $lastCount = 151;
    function categoria($pos){
        return 27;
    }
    function elemento($elemento){
        $retorno = 0;
        if($elemento === 'Water'){
            $retorno = 7;
        }elseif($elemento === 'Wind'){
            $retorno = 8;
        }elseif($elemento === 'Earth'){
            $retorno = 11;
        }elseif($elemento === 'Fire'){
            $retorno = 4;
        }elseif($elemento === 'Lightning'){
            $retorno = 1;
        }elseif($elemento === 'Ice'){
            $retorno = 2;
        }elseif($elemento === 'Dark'){
            $retorno = 3;
        }elseif($elemento === 'Holy'){
            $retorno = 5;
        }

        return $retorno;
    }
    foreach($_retorno as $k => $data){
        $lastLicenseQuery = $app->Db()->query("SELECT id FROM games_licenses WHERE title LIKE '" . $data['license'] . "' ORDER BY id DESC LIMIT 0,1");
        $lastLicenseID = $lastLicenseQuery->fetchAll(\PDO::FETCH_ASSOC);
        if(isset($lastLicenseID[0]['id'])){
            $lastLicense = $lastLicenseID[0]['id'];
        }else{
            $lastLicense = 0;
        }
        // if($data['license'] !== 'Smallswords'){
        //     echo $lastLicense; die();
        // }
        // print_r($data);
        $sql_in = "INSERT INTO `games_weapons`(`games_id`, `games_weapons_categories_id`, `title`, `description`, `description_eng`, `price`, `attack`, `evade_percent`, `games_elements_id`, `charge_time`, `combo_rate`, `metal`, `games_licenses_id`, `mp`, `magic`, `order`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $data['category'], $data['name'], (isset($data['obs']) ? $data['obs'] : ''), (isset($data['obs']) ? $data['obs'] : ''), $data['custo'], $data['ataque'], $data['evade'], elemento($data['element']), $data['ct'], $data['comboRate'], $data['metal'], $lastLicense, $data['mp'], $data['magickPower'], ($k+$lastCount)]);

        $lastEnemyQuery   = $app->Db()->query("SELECT id FROM games_weapons ORDER BY id DESC LIMIT 0,1");
        $lastEnemyID = $lastEnemyQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastEnemy = $lastEnemyID[0]['id'];
        
        $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastFile = $lastFileID[0]['id'];

        $url = $data['img'];
        if(!empty($url)){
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
            
            $sql_update = "UPDATE `games_weapons` SET img = $lastFile WHERE id = $lastEnemy";
            $up_enemies  = $app->Db()->prepare($sql_update);
            $up_enemies->execute();
        }

        $_locations = [];
        if(isset($data['buy']['Shop'])){
            foreach($data['buy']['Shop'] as $local){
                $lastLocalQuery = $app->Db()->query("SELECT id FROM games_locations WHERE title LIKE '" . $local . "' AND games_id = $game ORDER BY id DESC LIMIT 0,1");
                $lastLocalID = $lastLocalQuery->fetchAll(\PDO::FETCH_ASSOC);
                if(isset($lastLocalID[0]['id'])){
                    $lastLocal = $lastLocalID[0]['id'];
                }else{
                    $sql_in = "INSERT INTO `games_locations`(`games_id`, `games_locations_types_id`, `title`) 
                                    VALUES ($game, 1, ?)";
                    $up  = $app->Db()->prepare($sql_in);
                    $up->execute([$local]);

                    $lastLocationIDQuery   = $app->Db()->query("SELECT id FROM games_locations ORDER BY id DESC LIMIT 0,1");
                    $lastLocationID     = $lastLocationIDQuery->fetchAll(\PDO::FETCH_ASSOC);
                    $lastLocation = $lastLocationID[0]['id'];

                    $lastLocal = $lastLocation;
                }
                if($lastLocal > 0){
                    $sql_in = "INSERT INTO `games_weapons_buy`(`games_weapons_id`, `games_locations_id`) 
                                    VALUES ($lastEnemy, $lastLocal)";
                    $up  = $app->Db()->prepare($sql_in);
                    $up->execute();
                }
            }
        }
        if(isset($data['buy']['Treasure'])){
            foreach($data['buy']['Treasure'] as $local){
                $lastLocalQuery = $app->Db()->query("SELECT id FROM games_locations WHERE title LIKE '" . $local . "' AND games_id = $game ORDER BY id DESC LIMIT 0,1");
                $lastLocalID = $lastLocalQuery->fetchAll(\PDO::FETCH_ASSOC);
                if(isset($lastLocalID[0]['id'])){
                    $lastLocal = $lastLocalID[0]['id'];
                }else{
                    $sql_in = "INSERT INTO `games_locations`(`games_id`, `games_locations_types_id`, `title`) 
                                    VALUES ($game, 1, ?)";
                    $up  = $app->Db()->prepare($sql_in);
                    $up->execute([$local]);

                    $lastLocationIDQuery   = $app->Db()->query("SELECT id FROM games_locations ORDER BY id DESC LIMIT 0,1");
                    $lastLocationID     = $lastLocationIDQuery->fetchAll(\PDO::FETCH_ASSOC);
                    $lastLocation = $lastLocationID[0]['id'];

                    $lastLocal = $lastLocation;
                }
                if($lastLocal > 0){
                    $sql_in = "INSERT INTO `games_weapons_find`(`games_weapons_id`, `games_locations_id`) 
                                    VALUES ($lastEnemy, $lastLocal)";
                    $up  = $app->Db()->prepare($sql_in);
                    $up->execute();
                }
            }
        }
        if(!empty($data['onHit'])){
            $fields = '';
            $values = '';
            foreach($data['onHit'] as $status){
                $fields .= strtolower($status['status']) . ', '; 
                $values .= $status['percent'] . ', '; 
            }
            $fields = substr($fields, 0, -2);
            $values = substr($values, 0, -2);
            $sql_in = "INSERT INTO `games_weapons_status`(`games_id`, `games_weapons_id`, $fields) 
                            VALUES ($game, $lastEnemy, $values)";
            $up  = $app->Db()->prepare($sql_in);
            $up->execute();
        }
        // }
        // $in->execute(); 
    }
    echo 'executado para game ' . $game . ' - ' . date("Y/m/d H:i:s");