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
<th style="width:14%">On-Hit
</th>
<th style="width:5%">Speed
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
<th rowspan="2"><a href="/wiki/Dagger_(Final_Fantasy_XII)" title="Dagger (Final Fantasy XII)"><span id="Dagger" class="attach">Dagger</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/dc/Dagger-ffxii.png/revision/latest?cb=20130703232225" class="image"><img alt="Dagger-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/d/dc/Dagger-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703232225" decoding="async" width="75" height="75" data-image-name="Dagger-ffxii.png" data-image-key="Dagger-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/dc/Dagger-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703232225" class=" ls-is-cached lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Dagger" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>14
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>21
</td>
<td>12%
</td>
<td>1
</td>
<td>390
</td>
<td><a href="/wiki/License_Board#Daggers_1-int" title="License Board">Daggers 1</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> (Gizas South Bank)<br><b>Drop:</b> <a href="/wiki/Seeq_Thief" title="Seeq Thief">Seeq Thief</a> (25%)<br><b>Initial:</b> <a href="/wiki/Vaan_(Final_Fantasy_XII_party_member)" title="Vaan (Final Fantasy XII party member)">Vaan</a> and <a href="/wiki/Penelo_(Final_Fantasy_XII_party_member)" title="Penelo (Final Fantasy XII party member)">Penelo</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Mage_Masher_(Final_Fantasy_XII)" title="Mage Masher (Final Fantasy XII)"><span id="Mage_Masher" class="attach">Mage Masher</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/ba/MageMasher-ffxii.png/revision/latest?cb=20130704140141" class="image"><img alt="MageMasher-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/ba/MageMasher-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140141" decoding="async" width="75" height="84" data-image-name="MageMasher-ffxii.png" data-image-key="MageMasher-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/ba/MageMasher-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140141" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Mage_Masher" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>18
</td>
<td>5
</td>
<td>—
</td>
<td><a href="/wiki/Silence_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Silence (Final Fantasy XII status effect)">Silence</a> (15%)
</td>
<td>—
</td>
<td>21
</td>
<td>12%
</td>
<td>1
</td>
<td>640
</td>
<td><a href="/wiki/License_Board#Daggers_2-int" title="License Board">Daggers 2</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Op Sector 37)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Assassin%27s_Dagger_(Final_Fantasy_XII)" title="Assassin's Dagger (Final Fantasy XII)"><span id="Assassin's_Dagger" class="attach">Assassin's Dagger</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/12/Assassin%27sDagger-ffxii.png/revision/latest?cb=20130703142830" class="image"><img alt="Assassin'sDagger-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/12/Assassin%27sDagger-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703142830" decoding="async" width="75" height="81" data-image-name="Assassin'sDagger-ffxii.png" data-image-key="Assassin%27sDagger-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/12/Assassin%27sDagger-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703142830" class=" lazyloaded"></a>
</th>
<td>31
</td>
<td>5
</td>
<td>—
</td>
<td><a href="/wiki/K.O._(Final_Fantasy_XII)" class="mw-redirect" title="K.O. (Final Fantasy XII)">KO</a> (5%)
</td>
<td>—
</td>
<td>21
</td>
<td>12%
</td>
<td>1
</td>
<td>1,920
</td>
<td><a href="/wiki/License_Board#Daggers_2-int" title="License Board">Daggers 2</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 2)<br><b>Steal:</b> <a href="/wiki/Tiamat_(Final_Fantasy_XII)" title="Tiamat (Final Fantasy XII)">Tiamat</a> (Trial Mode <a href="/wiki/Trial_Mode#13" title="Trial Mode">Stage 13</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Chopper_(Final_Fantasy_XII)" title="Chopper (Final Fantasy XII)"><span id="Chopper" class="attach">Chopper</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/e/ee/Chopper-ffxii.png/revision/latest?cb=20130703190604" class="image"><img alt="Chopper-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/e/ee/Chopper-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703190604" decoding="async" width="75" height="90" data-image-name="Chopper-ffxii.png" data-image-key="Chopper-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/e/ee/Chopper-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703190604" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Chopper" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>40
</td>
<td>5
</td>
<td>—
</td>
<td><a href="/wiki/Sap_(Final_Fantasy_XII)" class="mw-redirect" title="Sap (Final Fantasy XII)">Sap</a> (10%)
</td>
<td>—
</td>
<td>21
</td>
<td>12%
</td>
<td>1
</td>
<td>3,200
</td>
<td><a href="/wiki/License_Board#Daggers_3-int" title="License Board">Daggers 3</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Simoon Bluff) / <a href="/wiki/Ozmone_Plain" title="Ozmone Plain">Ozmone Plain</a> (The Switchback)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Main_Gauche_(Final_Fantasy_XII)" title="Main Gauche (Final Fantasy XII)"><span id="Main_Gauche" class="attach">Main Gauche</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/00/MainGauche-ffxii.png/revision/latest?cb=20130704140712" class="image"><img alt="MainGauche-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/00/MainGauche-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140712" decoding="async" width="75" height="82" data-image-name="MainGauche-ffxii.png" data-image-key="MainGauche-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/00/MainGauche-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140712" class=" ls-is-cached lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Main_Gauche" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>46
</td>
<td>50
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>21
</td>
<td>5%
</td>
<td>1
</td>
<td>4,230
</td>
<td><a href="/wiki/License_Board#Daggers_3-int" title="License Board">Daggers 3</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains</a> (Tracks of the Beast) / <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (Halls of Ardent Darkness) / Trial Mode <a href="/wiki/Trial_Mode#39" title="Trial Mode">Stage 39</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Earth_Tyrant" title="Earth Tyrant">Earth Tyrant</a> (Trial Mode <a href="/wiki/Trial_Mode#19" title="Trial Mode">Stage 19</a>; rare)<br><b>Poach:</b> <a href="/wiki/Lesser_Chimera" title="Lesser Chimera">Lesser Chimera</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Gladius_(Final_Fantasy_XII)" title="Gladius (Final Fantasy XII)"><span id="Gladius" class="attach">Gladius</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/97/Gladius-ffxii.png/revision/latest?cb=20130704054058" class="image"><img alt="Gladius-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/97/Gladius-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704054058" decoding="async" width="75" height="75" data-image-name="Gladius-ffxii.png" data-image-key="Gladius-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/97/Gladius-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704054058" class=" ls-is-cached lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Gladius" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>56
</td>
<td>5
</td>
<td>Effect: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a>
</td>
<td>—
</td>
<td>+1
</td>
<td>21
</td>
<td>12%
</td>
<td>1
</td>
<td>6,270
</td>
<td><a href="/wiki/License_Board#Daggers_4-int" title="License Board">Daggers 4</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (The Yoma) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Silverflow's End)<br><b>Steal:</b> <a href="/wiki/Lindbur_Wolf" title="Lindbur Wolf">Lindbur Wolf</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Avenger_(Final_Fantasy_XII_weapon)" title="Avenger (Final Fantasy XII weapon)"><span id="Avenger" class="attach">Avenger</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/a3/Avenger-ffxii.png/revision/latest?cb=20130703143113" class="image"><img alt="Avenger-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/a3/Avenger-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703143113" decoding="async" width="75" height="75" data-image-name="Avenger-ffxii.png" data-image-key="Avenger-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/a3/Avenger-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703143113" class=" ls-is-cached lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Avenger" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>66
</td>
<td>5
</td>
<td>—
</td>
<td><a href="/wiki/Berserk_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Berserk (Final Fantasy XII status effect)">Berserk</a> (10%)
</td>
<td>—
</td>
<td>21
</td>
<td>12%
</td>
<td>1
</td>
<td>8,700
</td>
<td><a href="/wiki/License_Board#Daggers_4-int" title="License Board">Daggers 4</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Rays of Ashen Light) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Realm of the Elder Dream)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Orichalcum_Dirk_(Final_Fantasy_XII)" title="Orichalcum Dirk (Final Fantasy XII)"><span id="Orichalcum_Dirk" class="attach">Orichalcum Dirk</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/c2/OrichalchumDirk-ffxii.png/revision/latest?cb=20130704162048" class="image"><img alt="OrichalchumDirk-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/c2/OrichalchumDirk-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704162048" decoding="async" width="75" height="75" data-image-name="OrichalchumDirk-ffxii.png" data-image-key="OrichalchumDirk-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/c2/OrichalchumDirk-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704162048" class=" ls-is-cached lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Orichalcum_Dirk" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>79
</td>
<td>5
</td>
<td>—
</td>
<td><a href="/wiki/Slow_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Slow (Final Fantasy XII status effect)">Slow</a> (10%)
</td>
<td>—
</td>
<td>21
</td>
<td>12%
</td>
<td>2
</td>
<td>11,700
</td>
<td><a href="/wiki/License_Board#Daggers_5-int" title="License Board">Daggers 5</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Highlands) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Hall of the Ivory Covenant)<br><b>Steal:</b> <a href="/wiki/Feral_Croc_(Final_Fantasy_XII)" title="Feral Croc (Final Fantasy XII)">Feral Croc</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Platinum_Dagger_(Final_Fantasy_XII)" title="Platinum Dagger (Final Fantasy XII)"><span id="Platinum_Dagger" class="attach">Platinum Dagger</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/0a/PlatinumDagger-ffxii.png/revision/latest?cb=20130704170803" class="image"><img alt="PlatinumDagger-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/0a/PlatinumDagger-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704170803" decoding="async" width="75" height="87" data-image-name="PlatinumDagger-ffxii.png" data-image-key="PlatinumDagger-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/0a/PlatinumDagger-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704170803" class=" ls-is-cached lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Platinum_Dagger" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>83
</td>
<td>5
</td>
<td>—
</td>
<td><a href="/wiki/Immobilize_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Immobilize (Final Fantasy XII status effect)">Immobilize</a> (10%)
</td>
<td>—
</td>
<td>21
</td>
<td>12%
</td>
<td>0
</td>
<td>13,700
</td>
<td><a href="/wiki/License_Board#Daggers_5-int" title="License Board">Daggers 5</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (The Edge of Reason)<br><b>Drop:</b> <a href="/wiki/Shambling_Corpse_(Final_Fantasy_XII)" title="Shambling Corpse (Final Fantasy XII)">Shambling Corpse</a> (1%)<br><b>Sidequest:</b> <a href="/wiki/Great_cockatrice_escape" title="Great cockatrice escape">Great cockatrice escape</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Zwill_Crossblade_(Final_Fantasy_XII)" title="Zwill Crossblade (Final Fantasy XII)"><span id="Zwill_Crossblade" class="attach">Zwill Crossblade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/da/ZwillCrossblade-ffxii.png/revision/latest?cb=20130705012928" class="image"><img alt="ZwillCrossblade-ffxii.png" src="data:image/gif;base64,R0lGODlhAQABAIABAAAAAP///yH5BAEAAAEALAAAAAABAAEAQAICTAEAOw%3D%3D" decoding="async" width="75" height="75" data-image-name="ZwillCrossblade-ffxii.png" data-image-key="ZwillCrossblade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/da/ZwillCrossblade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705012928" class="lazyload"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Zwill_Crossblade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>87
</td>
<td>10
</td>
<td>Effect: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a>
</td>
<td>—
</td>
<td>—
</td>
<td>21
</td>
<td>12%
</td>
<td>2
</td>
<td>(15,200)
</td>
<td><a href="/wiki/License_Board#Daggers_6-int" title="License Board">Daggers 6</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 11) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills)<br><b>Drop:</b> <a href="/wiki/Vampyr_(Final_Fantasy_XII)" title="Vampyr (Final Fantasy XII)">Vampyr</a> (1%)<br><b>Steal:</b> <a href="/wiki/Deathclaw_(Final_Fantasy_XII)" title="Deathclaw (Final Fantasy XII)">Deathclaw</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Double-bladed Knife</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Shikari_Nagasa" title="Shikari Nagasa"><span id="Shikari_Nagasa" class="attach">Shikari Nagasa</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/62/Danjuro-ffxii.png/revision/latest?cb=20130703233023" class="image"><img alt="Danjuro-ffxii.png" src="data:image/gif;base64,R0lGODlhAQABAIABAAAAAP///yH5BAEAAAEALAAAAAABAAEAQAICTAEAOw%3D%3D" decoding="async" width="75" height="75" data-image-name="Danjuro-ffxii.png" data-image-key="Danjuro-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/62/Danjuro-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703233023" class="lazyload"></a>
</th>
<td>90
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>21
</td>
<td>12%
</td>
<td>2
</td>
<td>(18,000)
</td>
<td><a href="/wiki/License_Board#Nagasa-int" title="License Board">Shikari Nagasa &amp; Mina</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Steal:</b> <a href="/wiki/Vagrant_Soul_(Final_Fantasy_XII)" title="Vagrant Soul (Final Fantasy XII)">Vagrant Soul</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Mina" class="mw-disambig" title="Mina"><span id="Mina" class="attach">Mina</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/62/Danjuro-ffxii.png/revision/latest?cb=20130703233023" class="image"><img alt="Danjuro-ffxii.png" src="data:image/gif;base64,R0lGODlhAQABAIABAAAAAP///yH5BAEAAAEALAAAAAABAAEAQAICTAEAOw%3D%3D" decoding="async" width="75" height="75" data-image-name="Danjuro-ffxii.png" data-image-key="Danjuro-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/62/Danjuro-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703233023" class="lazyload"></a>
</th>
<td>104
</td>
<td>25
</td>
<td>—
</td>
<td><a href="/wiki/K.O._(Final_Fantasy_XII)" class="mw-redirect" title="K.O. (Final Fantasy XII)">KO</a> (70%)
</td>
<td>—
</td>
<td>21
</td>
<td>15%
</td>
<td>2
</td>
<td>(25,500)
</td>
<td><a href="/wiki/License_Board#Nagasa-int" title="License Board">Shikari Nagasa &amp; Mina</a>
</td></tr>
<tr>
<td colspan="10" style="text-align:left"><b>Poach:</b> <a href="/wiki/Overlord_(Final_Fantasy_XII)" title="Overlord (Final Fantasy XII)">Overlord</a> (Trial Mode Stage 72; 5%)<br><b>Drop:</b> <a href="/wiki/Larva_Eater" title="Larva Eater">Larva Eater</a> (3%)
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
        //   print_r($html);
        //    die();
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
                preg_match_all('!\d+!', trim(strip_tags($infos[8])), $custo);
                $infos[10] = trim(strip_tags($infos[10]));
                $infos[3] = trim(strip_tags($infos[3]));
                $resultado[$k][$c] = [
                    'img'=> explode('/revision', $_img)[0], 
                    'name' => $_title, 
                    'custo' => implode('', $custo[0]), 
                    'ataque' => trim(strip_tags($infos[1])), 
                    'evade' => trim(strip_tags($infos[2])), 
                    'onHit' =>  processStatus(trim(strip_tags($infos[4]))),
                    'speed' => trim(strip_tags($infos[5])),
                    'element' =>  (strpos($infos[3], 'Effect') !== false ? explode('Effect: ', $infos[3])[1] : null),
                    'ct' =>  trim(strip_tags($infos[6])),
                    'comboRate' =>  trim(strip_tags($infos[7])),
                    'metal' =>  trim(strip_tags($infos[8])),
                    'license' => (strpos($infos[10], '(') !== false ? explode('(', $infos[10])[0] : $infos[10])
                ];
            }
          }elseif($key > 1){
            if(strpos($item, '<td colspan="9" style="text-align:left">') !== false){
                // $_buy = trim(strip_tags(explode('</td>', explode('<td colspan="9" style="text-align:left">', $item)[1])[0]));
                $_buy = explode('</td>', explode('<td colspan="9" style="text-align:left">', $item)[1])[0];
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
        return 1;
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
        $sql_in = "INSERT INTO `games_weapons`(`games_id`, `games_weapons_categories_id`, `title`, `description`, `description_eng`, `price`, `attack`, `evade_percent`, `games_elements_id`, `charge_time`, `combo_rate`, `metal`, `games_licenses_id`, `order`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $data['category'], $data['name'], (isset($data['obs']) ? $data['obs'] : ''), (isset($data['obs']) ? $data['obs'] : ''), $data['custo'], $data['ataque'], $data['evade'], elemento($data['element']), $data['ct'], $data['comboRate'], $data['metal'], $lastLicense, ($k+$lastCount)]);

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