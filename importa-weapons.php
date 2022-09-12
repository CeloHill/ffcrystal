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
<th style="width:14%">Element
</th>
<th style="width:13%">On-Hit
</th>
<th style="width:5%">Magick Power
</th>
<th style="width:5%">Vitality
</th>
<th style="width:5%">Speed
</th>
<th style="width:4%">CT
</th>
<th style="width:4%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th>License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Oak_Staff_(Final_Fantasy_XII)" title="Oak Staff (Final Fantasy XII)"><span id="Oak_Staff" class="attach">Oak Staff</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/7b/OakStaff-ffxii.png/revision/latest?cb=20130704160159" class="image"><img alt="OakStaff-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/7b/OakStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704160159" decoding="async" width="75" height="73" data-image-name="OakStaff-ffxii.png" data-image-key="OakStaff-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/7b/OakStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704160159" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Oak_Staff" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>15
</td>
<td>8
</td>
<td>—
</td>
<td>—
</td>
<td>+2
</td>
<td>—
</td>
<td>—
</td>
<td>34
</td>
<td>0
</td>
<td>450
</td>
<td><a href="/wiki/License_Board#Staves_1-int" title="License Board">Staves 1</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Op Sector 37)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Cherry_Staff_(Final_Fantasy_XII)" title="Cherry Staff (Final Fantasy XII)"><span id="Cherry_Staff" class="attach">Cherry Staff</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/17/CherryStaff-ffxii.png/revision/latest?cb=20130703190525" class="image"><img alt="CherryStaff-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/17/CherryStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703190525" decoding="async" width="75" height="73" data-image-name="CherryStaff-ffxii.png" data-image-key="CherryStaff-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/17/CherryStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703190525" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Cherry_Staff" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>20
</td>
<td>8
</td>
<td>Potency: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a> (+50%)
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>34
</td>
<td>0
</td>
<td>800
</td>
<td><a href="/wiki/License_Board#Staves_2-int" title="License Board">Staves 2</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (The Zeviah Subterrane)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Wizard%27s_Staff_(Final_Fantasy_XII)" title="Wizard's Staff (Final Fantasy XII)"><span id="Wizard's_Staff" class="attach">Wizard's Staff</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/55/Wizard%27sStaff-ffxii.png/revision/latest?cb=20130705010259" class="image"><img alt="Wizard'sStaff-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/55/Wizard%27sStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010259" decoding="async" width="75" height="70" data-image-name="Wizard'sStaff-ffxii.png" data-image-key="Wizard%27sStaff-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/55/Wizard%27sStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010259" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Wizard's_Staff" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>26
</td>
<td>8
</td>
<td>—
</td>
<td>—
</td>
<td>+4
</td>
<td>—
</td>
<td>—
</td>
<td>34
</td>
<td>0
</td>
<td>1,350
</td>
<td><a href="/wiki/License_Board#Staves_2-int" title="License Board">Staves 2</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Platform 1 - East Tanks)<br><b>Drop:</b> <a href="/wiki/Zu_(Final_Fantasy_XII)" title="Zu (Final Fantasy XII)">Zu</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Flame_Staff_(Final_Fantasy_XII)" title="Flame Staff (Final Fantasy XII)"><span id="Flame_Staff" class="attach">Flame Staff</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/92/FlameStaff-ffxii.png/revision/latest?cb=20130704001721" class="image"><img alt="FlameStaff-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/92/FlameStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704001721" decoding="async" width="75" height="75" data-image-name="FlameStaff-ffxii.png" data-image-key="FlameStaff-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/92/FlameStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704001721" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Flame_Staff" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>34
</td>
<td>8
</td>
<td>Potency: <a href="/wiki/Fire_(Final_Fantasy_XII_element)" class="mw-redirect" title="Fire (Final Fantasy XII element)">Fire</a> (+50%)
</td>
<td>—
</td>
<td>+4
</td>
<td>—
</td>
<td>—
</td>
<td>34
</td>
<td>0
</td>
<td>2,250
</td>
<td><a href="/wiki/License_Board#Staves_3-int" title="License Board">Staves 3</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> (Northfall Passage)<br><b>Drop:</b> <a href="/wiki/Dustia" title="Dustia">Dustia</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Storm_Staff_(Final_Fantasy_XII)" title="Storm Staff (Final Fantasy XII)"><span id="Storm_Staff" class="attach">Storm Staff</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/ca/StormStaff-ffxii.png/revision/latest?cb=20130704225309" class="image"><img alt="StormStaff-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/ca/StormStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704225309" decoding="async" width="75" height="75" data-image-name="StormStaff-ffxii.png" data-image-key="StormStaff-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/ca/StormStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704225309" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Storm_Staff" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>36
</td>
<td>8
</td>
<td>Potency: <a href="/wiki/Lightning_(Final_Fantasy_XII)" class="mw-redirect" title="Lightning (Final Fantasy XII)">Lightning</a> (+50%)
</td>
<td>—
</td>
<td>+4
</td>
<td>—
</td>
<td>—
</td>
<td>34
</td>
<td>0
</td>
<td>2,590
</td>
<td><a href="/wiki/License_Board#Staves_3-int" title="License Board">Staves 3</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Drop:</b> <a href="/wiki/Pineapple_(Final_Fantasy_XII)" title="Pineapple (Final Fantasy XII)">Pineapple</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Glacial_Staff_(Final_Fantasy_XII)" title="Glacial Staff (Final Fantasy XII)"><span id="Glacial_Staff" class="attach">Glacial Staff</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/85/GlacialStaff-ffxii.png/revision/latest?cb=20130704050117" class="image"><img alt="GlacialStaff-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/85/GlacialStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704050117" decoding="async" width="75" height="75" data-image-name="GlacialStaff-ffxii.png" data-image-key="GlacialStaff-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/85/GlacialStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704050117" class=" lazyloaded"></a>
</th>
<td>38
</td>
<td>8
</td>
<td>Potency: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a> (+50%)
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>34
</td>
<td>0
</td>
<td>3,000
</td>
<td><a href="/wiki/License_Board#Staves_4-int" title="License Board">Staves 4</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Special Op Sector 5) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Silverflow's End)<br><b>Drop:</b> <a href="/wiki/Baritine_Croc_(Final_Fantasy_XII)" title="Baritine Croc (Final Fantasy XII)">Baritine Croc</a> (Paramina Rift - 1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Golden_Staff_(Final_Fantasy_XII)" title="Golden Staff (Final Fantasy XII)"><span id="Golden_Staff" class="attach">Golden Staff</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/96/GoldenStaff-ffxii.png/revision/latest?cb=20130704054318" class="image"><img alt="GoldenStaff-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/96/GoldenStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704054318" decoding="async" width="75" height="75" data-image-name="GoldenStaff-ffxii.png" data-image-key="GoldenStaff-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/96/GoldenStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704054318" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Golden_Staff" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>42
</td>
<td>8
</td>
<td>—
</td>
<td>—
</td>
<td>+6
</td>
<td>—
</td>
<td>—
</td>
<td>34
</td>
<td>0
</td>
<td>4,200
</td>
<td><a href="/wiki/License_Board#Staves_4-int" title="License Board">Staves 4</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Reason) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Summit Path)<br><b>Drop:</b> <a href="/wiki/Oiling" title="Oiling">Oiling</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Judicer%27s_Staff_(Final_Fantasy_XII)" title="Judicer's Staff (Final Fantasy XII)"><span id="Judicer's_Staff" class="attach">Judicer's Staff</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/c7/Judicer%27sStaff-ffxii.png/revision/latest?cb=20130704114556" class="image"><img alt="Judicer'sStaff-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/c7/Judicer%27sStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704114556" decoding="async" width="75" height="75" data-image-name="Judicer'sStaff-ffxii.png" data-image-key="Judicer%27sStaff-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/c7/Judicer%27sStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704114556" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Judicer's_Staff" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>48
</td>
<td>8
</td>
<td>—
</td>
<td><a href="/wiki/Stop_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Stop (Final Fantasy XII status effect)">Stop</a> (15%)
</td>
<td>+7
</td>
<td>—
</td>
<td>—
</td>
<td>34
</td>
<td>0
</td>
<td>5,300
</td>
<td><a href="/wiki/License_Board#Staves_5-int" title="License Board">Staves 5</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Limatra Hills) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Garden of Life's Circle)<br><b>Steal:</b> <a href="/wiki/Golem_(Final_Fantasy_XII)" title="Golem (Final Fantasy XII)">Golem</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Cloud_Staff_(Final_Fantasy_XII)" title="Cloud Staff (Final Fantasy XII)"><span id="Cloud_Staff" class="attach">Cloud Staff</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/d9/CloudStaff-ffxii.png/revision/latest?cb=20130703191255" class="image"><img alt="CloudStaff-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/d/d9/CloudStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703191255" decoding="async" width="75" height="75" data-image-name="CloudStaff-ffxii.png" data-image-key="CloudStaff-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/d9/CloudStaff-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703191255" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Cloud_Staff" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>49
</td>
<td>8
</td>
<td>Potency: <a href="/wiki/Lightning_(Final_Fantasy_XII)" class="mw-redirect" title="Lightning (Final Fantasy XII)">Lightning</a> (+50%)<br>Potency: <a href="/wiki/Water_(Final_Fantasy_XII_element)" class="mw-redirect" title="Water (Final Fantasy XII element)">Water</a> (+50%)<br>Potency: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a> (+50%)
</td>
<td>—
</td>
<td>+7
</td>
<td>—
</td>
<td>+3
</td>
<td>34
</td>
<td>0
</td>
<td>(6,700)
</td>
<td><a href="/wiki/License_Board#Staves_5-int" title="License Board">Staves 5</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Kabonii Jilaam Pratii'vaa)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Mystic Staff</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Staff_of_the_Magi_(Final_Fantasy_XII)" title="Staff of the Magi (Final Fantasy XII)"><span id="Staff_of_the_Magi" class="attach">Staff of the Magi</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/5f/StaffoftheMagi-ffxii.png/revision/latest?cb=20130704224235" class="image"><img alt="StaffoftheMagi-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/5f/StaffoftheMagi-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704224235" decoding="async" width="75" height="75" data-image-name="StaffoftheMagi-ffxii.png" data-image-key="StaffoftheMagi-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/5f/StaffoftheMagi-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704224235" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Staff_of_the_Magi" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>53
</td>
<td>8
</td>
<td>Potency: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a> (+50%)<br>Potency: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a> (+50%)<br>Potency: <a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Holy</a> (+50%)
</td>
<td>—
</td>
<td>+8
</td>
<td>+5
</td>
<td>—
</td>
<td>34
</td>
<td>0
</td>
<td>(9,500)
</td>
<td><a href="/wiki/License_Board#Staff_of_the_Magi-int" title="License Board">Staff of the Magi</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Sirhru Phullam Praa'vaa)<br><b>Drop:</b> <a href="/wiki/Oversoul_(Final_Fantasy_XII)" title="Oversoul (Final Fantasy XII)">Oversoul</a> (1%)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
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
                $infos[6] = trim(strip_tags($infos[6]));
                $infos[7] = trim(strip_tags($infos[7]));
                $resultado[$k][$c] = [
                    'img'=> explode('/revision', $_img)[0], 
                    'name' => $_title, 
                    'custo' => implode('', $custo[0]), 
                    'ataque' => trim(strip_tags($infos[1])), 
                    'evade' => trim(strip_tags($infos[2])), 
                    'onHit' =>  processStatus(trim(strip_tags($infos[4]))),
                    'magickPower' => substr(trim(strip_tags($infos[5])), 1),
                    'vitality' => ($infos[6] == '—' ? 0 : $infos[6]),
                    'speed' => ($infos[7] == '—' ? 0 : $infos[7]),
                    'element' =>  (strpos($infos[3], 'Effect') !== false ? explode('Effect: ', $infos[3])[1] : null),
                    'ct' =>  trim(strip_tags($infos[8])),
                    'comboRate' =>  0,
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
        return 5;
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
        $sql_in = "INSERT INTO `games_weapons`(`games_id`, `games_weapons_categories_id`, `title`, `description`, `description_eng`, `price`, `attack`, `evade_percent`, `games_elements_id`, `charge_time`, `combo_rate`, `metal`, `games_licenses_id`, `mp`, `magic`, `vit`, `order`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $data['category'], $data['name'], (isset($data['obs']) ? $data['obs'] : ''), (isset($data['obs']) ? $data['obs'] : ''), $data['custo'], $data['ataque'], $data['evade'], elemento($data['element']), $data['ct'], $data['comboRate'], $data['metal'], $lastLicense, 0, $data['magickPower'], $data['vitality'], ($k+$lastCount)]);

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