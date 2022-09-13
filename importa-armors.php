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
<th style="width:18%">Armor
</th>
<th style="width:5%"><a href="/wiki/Final_Fantasy_XII_stats#Defense" title="Final Fantasy XII stats">Defense</a>
</th>
<th style="width:5%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Resist" title="Final Fantasy XII stats">Mag. Resist</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#HP" title="Final Fantasy XII stats">HP</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#MP" title="Final Fantasy XII stats">MP</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Strength" title="Final Fantasy XII stats">Str.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Power" title="Final Fantasy XII stats">Mag. Pwr.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Vitality" title="Final Fantasy XII stats">Vit.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Speed" title="Final Fantasy XII stats">Spd.</a>
</th>
<th style="width:17%"><a href="/wiki/Final_Fantasy_XII_elements" title="Final Fantasy XII elements">Element</a>
</th>
<th style="width:5%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th style="width:18%">License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Leather_Clothing_(Final_Fantasy_XII)" title="Leather Clothing (Final Fantasy XII)"><span id="Leather_Clothing" class="attach">Leather Clothing</span></a>
</th>
<td>4
</td>
<td>0
</td>
<td>+10
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>100
</td>
<td><a href="/wiki/License_Board#Light_Armor_1-int" title="License Board">Light Armor 1</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a><br><b>Initial:</b> <a href="/wiki/Vaan_(Final_Fantasy_XII_party_member)" title="Vaan (Final Fantasy XII party member)">Vaan</a> and <a href="/wiki/Reks_(Final_Fantasy_XII_party_member)" title="Reks (Final Fantasy XII party member)">Reks</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Chromed_Leathers" title="Chromed Leathers"><span id="Chromed_Leathers" class="attach">Chromed Leathers</span></a>
</th>
<td>5
</td>
<td>0
</td>
<td>+20
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>200
</td>
<td><a href="/wiki/License_Board#Light_Armor_2-int" title="License Board">Light Armor 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 11 Channel (Flooded))<br><b>Poach:</b> <a href="/wiki/Cockatrice_(Final_Fantasy_XII)" title="Cockatrice (Final Fantasy XII)">Cockatrice</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Unassuming Surcoat</a><br><b>Initial:</b> <a href="/wiki/Balthier_(Final_Fantasy_XII_party_member)" title="Balthier (Final Fantasy XII party member)">Balthier</a> and <a href="/wiki/Fran_(Final_Fantasy_XII_party_member)" title="Fran (Final Fantasy XII party member)">Fran</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Leather_Breastplate_(Final_Fantasy_XII)" title="Leather Breastplate (Final Fantasy XII)"><span id="Leather_Breastplate" class="attach">Leather Breastplate</span></a>
</th>
<td>6
</td>
<td>0
</td>
<td>+30
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>300
</td>
<td><a href="/wiki/License_Board#Light_Armor_2-int" title="License Board">Light Armor 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Barheim Passage) / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> (After Barheim Passage) / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (East Waterway Control), Trial Mode <a href="/wiki/Trial_Mode#3" title="Trial Mode">Stage 3</a> with Diamond Armlet<br><b>Steal:</b> <a href="/wiki/Wildsnake" title="Wildsnake">Wildsnake</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Assorted Leathers</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bronze_Chestplate_(Final_Fantasy_XII)" title="Bronze Chestplate (Final Fantasy XII)"><span id="Bronze_Chestplate" class="attach">Bronze Chestplate</span></a>
</th>
<td>8
</td>
<td>0
</td>
<td>+40
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>500
</td>
<td><a href="/wiki/License_Board#Light_Armor_3-int" title="License Board">Light Armor 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Steal:</b> <a href="/wiki/Skeleton_(Final_Fantasy_XII)" title="Skeleton (Final Fantasy XII)">Skeleton</a> (Lhusu Mines Lv. 8-9 - 3%) / <a href="/wiki/Skull_Defender" title="Skull Defender">Skull Defender</a> (Barheim Passage - 3%)<br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#12" title="Trial Mode">Stage 12</a> (with Diamond Armlet)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Ringmail_(Final_Fantasy_XII)" title="Ringmail (Final Fantasy XII)"><span id="Ringmail" class="attach">Ringmail</span></a>
</th>
<td>10
</td>
<td>0
</td>
<td>+50
</td>
<td>—
</td>
<td>+1
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>700
</td>
<td><a href="/wiki/License_Board#Light_Armor_3-int" title="License Board">Light Armor 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> (Large Freight Stores) / Trial Mode <a href="/wiki/Trial_Mode#22" title="Trial Mode">Stage 22</a> (with Diamond Armlet)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Windbreaker_(Final_Fantasy_XII)" title="Windbreaker (Final Fantasy XII)"><span id="Windbreaker" class="attach">Windbreaker</span></a>
</th>
<td>12
</td>
<td>0
</td>
<td>+100
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>Half: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a>
</td>
<td>0
</td>
<td>1,000
</td>
<td><a href="/wiki/License_Board#Light_Armor_4-int" title="License Board">Light Armor 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ondore's Estate) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ondore's Estate) / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Platform 1 - Refinery) / Trial Mode <a href="/wiki/Trial_Mode#32" title="Trial Mode">Stage 32</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Werewolf_(Final_Fantasy_XII)" title="Werewolf (Final Fantasy XII)">Werewolf</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#5" title="Trial Mode">Stage 5</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Heavy_Coat_(Final_Fantasy_XII)" title="Heavy Coat (Final Fantasy XII)"><span id="Heavy_Coat" class="attach">Heavy Coat</span></a>
</th>
<td>14
</td>
<td>0
</td>
<td>+120
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>1,400
</td>
<td><a href="/wiki/License_Board#Light_Armor_4-int" title="License Board">Light Armor 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After defeating Belias) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Simoon Bluff) / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> (Southfall Passage) / Trial Mode <a href="/wiki/Trial_Mode#42" title="Trial Mode">Stage 42</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Zaghnal_(Final_Fantasy_XII)" title="Zaghnal (Final Fantasy XII)">Zaghnal</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Survival_Vest_(Final_Fantasy_XII)" title="Survival Vest (Final Fantasy XII)"><span id="Survival_Vest" class="attach">Survival Vest</span></a>
</th>
<td>17
</td>
<td>0
</td>
<td>+140
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>1,900
</td>
<td><a href="/wiki/License_Board#Light_Armor_5-int" title="License Board">Light Armor 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains</a> (Tracks of the Beast) / Trial Mode <a href="/wiki/Trial_Mode#52" title="Trial Mode">Stage 52</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Iguion_(Final_Fantasy_XII)" title="Iguion (Final Fantasy XII)">Iguion</a> (3%)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#The_Cry_of_Its_Power" title="Hunt (Final Fantasy XII)">The Cry of Its Power</a> (<a href="/wiki/Rocktoise" title="Rocktoise">Rocktoise</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Brigandine_(Final_Fantasy_XII)" title="Brigandine (Final Fantasy XII)"><span id="Brigandine" class="attach">Brigandine</span></a>
</th>
<td>20
</td>
<td>0
</td>
<td>+160
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>2,500
</td>
<td><a href="/wiki/License_Board#Light_Armor_5-int" title="License Board">Light Armor 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Phase 1 Dig) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Freezing Gorge) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Oliphzak Rise) / Trial Mode <a href="/wiki/Trial_Mode#62" title="Trial Mode">Stage 62</a> (with Diamond Armlet)<br><b>Poach:</b> <a href="/wiki/Diresaur_(Final_Fantasy_XII)" title="Diresaur (Final Fantasy XII)">Diresaur</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Matching Reds</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Jujitsu_Gi" title="Jujitsu Gi"><span id="Jujitsu_Gi" class="attach">Jujitsu Gi</span></a>
</th>
<td>23
</td>
<td>0
</td>
<td>+180
</td>
<td>—
</td>
<td>+2
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>3,200
</td>
<td><a href="/wiki/License_Board#Light_Armor_6-int" title="License Board">Light Armor 6</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (East-West Bypass) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Icebound Flow) / Trial Mode <a href="/wiki/Trial_Mode#72" title="Trial Mode">Stage 72</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Skull_Knight_(Final_Fantasy_XII)" title="Skull Knight (Final Fantasy XII)">Skull Knight</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Monk's Garb</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Viking_Coat_(Final_Fantasy_XII)" title="Viking Coat (Final Fantasy XII)"><span id="Viking_Coat" class="attach">Viking Coat</span></a>
</th>
<td>27
</td>
<td>0
</td>
<td>+240
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>Immune: <a href="/wiki/Water_(Final_Fantasy_XII_element)" class="mw-redirect" title="Water (Final Fantasy XII element)">Water</a>
</td>
<td>0
</td>
<td>4,000
</td>
<td><a href="/wiki/License_Board#Light_Armor_6-int" title="License Board">Light Armor 6</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> (After defeating Vinuskar) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan)<br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Broken Sands) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Cape Tialan) / Trial Mode <a href="/wiki/Trial_Mode#82" title="Trial Mode">Stage 82</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Bagoly_(Final_Fantasy_XII)" title="Bagoly (Final Fantasy XII)">Bagoly</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#8" title="Trial Mode">Stage 8</a><br><b>Poach:</b> <a href="/wiki/Blood_Gigas" title="Blood Gigas">Blood Gigas</a> (Stilshrine of Miriam - 5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Metal_Jerkin_(Final_Fantasy_XII)" title="Metal Jerkin (Final Fantasy XII)"><span id="Metal_Jerkin" class="attach">Metal Jerkin</span></a>
</th>
<td>31
</td>
<td>0
</td>
<td>+280
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>4,900
</td>
<td><a href="/wiki/License_Board#Light_Armor_7-int" title="License Board">Light Armor 7</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Northern Skirts) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Lost Way) / Trial Mode <a href="/wiki/Trial_Mode#92" title="Trial Mode">Stage 92</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Antares_(Final_Fantasy_XII_enemy)" title="Antares (Final Fantasy XII enemy)">Antares</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Adamant_Vest_(Final_Fantasy_XII)" title="Adamant Vest (Final Fantasy XII)"><span id="Adamant_Vest" class="attach">Adamant Vest</span></a>
</th>
<td>35
</td>
<td>0
</td>
<td>+320
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>Half: <a href="/wiki/Fire_(Final_Fantasy_XII_element)" class="mw-redirect" title="Fire (Final Fantasy XII element)">Fire</a><br>Weak: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a>
</td>
<td>0
</td>
<td>5,900
</td>
<td><a href="/wiki/License_Board#Light_Armor_7-int" title="License Board">Light Armor 7</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Limatra Hills) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Skytrail)<br><b>Steal:</b> <a href="/wiki/White_Chocobo_(Final_Fantasy_XII)" title="White Chocobo (Final Fantasy XII)">White Chocobo</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Light &amp; Sturdy Garb</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Barrel_Coat_(Final_Fantasy_XII)" title="Barrel Coat (Final Fantasy XII)"><span id="Barrel_Coat" class="attach">Barrel Coat</span></a>
</th>
<td>38
</td>
<td>0
</td>
<td>+360
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>7,000
</td>
<td><a href="/wiki/License_Board#Light_Armor_8-int" title="License Board">Light Armor 8</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Highlands) / <a href="/wiki/Nabreus_Deadlands" title="Nabreus Deadlands">Nabreus Deadlands</a> (Field of the Fallen Lord)<br><b>Steal:</b> <a href="/wiki/Bellwyvern" title="Bellwyvern">Bellwyvern</a> (Tchita Uplands - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Power_Vest_(Final_Fantasy_XII)" title="Power Vest (Final Fantasy XII)"><span id="Power_Vest" class="attach">Power Vest</span></a>
</th>
<td>41
</td>
<td>0
</td>
<td>+400
</td>
<td>—
</td>
<td>+2
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>8,100
</td>
<td><a href="/wiki/License_Board#Light_Armor_8-int" title="License Board">Light Armor 8</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (Ice Field of Clearsight) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Hall of Slumbering Might)<br><b>Steal:</b> <a href="/wiki/Tartarus" title="Tartarus">Tartarus</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Emboldening Arms</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Ninja_Gear_(Final_Fantasy_XII)" title="Ninja Gear (Final Fantasy XII)"><span id="Ninja_Gear" class="attach">Ninja Gear</span></a>
</th>
<td>44
</td>
<td>0
</td>
<td>+470
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+4
</td>
<td>—
</td>
<td>0
</td>
<td>(9,300)
</td>
<td><a href="/wiki/License_Board#Light_Armor_9-int" title="License Board">Light Armor 9</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Trahk Jilaam Praa'dii)<br><b>Steal:</b> <a href="/wiki/Gespenst_(Final_Fantasy_XII)" title="Gespenst (Final Fantasy XII)">Gespenst</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Gigas_Chestplate_(Final_Fantasy_XII)" title="Gigas Chestplate (Final Fantasy XII)"><span id="Gigas_Chestplate" class="attach">Gigas Chestplate</span></a>
</th>
<td>47
</td>
<td>0
</td>
<td>+540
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
<td>—
</td>
<td>0
</td>
<td>10,700
</td>
<td><a href="/wiki/License_Board#Light_Armor_9-int" title="License Board">Light Armor 9</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> (After obtaining the Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (Echoes from Time's Garden)<br><b>Drop:</b> <a href="/wiki/Molen" title="Molen">Molen</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Gigas Gear</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Minerva_Bustier_(Final_Fantasy_XII)" title="Minerva Bustier (Final Fantasy XII)"><span id="Minerva_Bustier" class="attach">Minerva Bustier</span></a>
</th>
<td>50
</td>
<td>0
</td>
<td>+610
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>(12,400)
</td>
<td><a href="/wiki/License_Board#Light_Armor_10-int" title="License Board">Light Armor 10</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Banishment)<br><b>Drop:</b> <a href="/wiki/Foobar_(Final_Fantasy_XII)" title="Foobar (Final Fantasy XII)">Foobar</a> (Nabreus Deadlands - 1%)<br><b>Steal:</b> <a href="/wiki/Foobar_(Final_Fantasy_XII)" title="Foobar (Final Fantasy XII)">Foobar</a> (Garamsythe Waterway - 3%) / <a href="/wiki/Pallicant" title="Pallicant">Pallicant</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#43" title="Trial Mode">Stage 43</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Old_Legends,_Decaying_Bonds" title="Hunt (Final Fantasy XII)">Old Legends, Decaying Bonds</a> (<a href="/wiki/Lindwyrm" title="Lindwyrm">Lindwyrm</a>)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Rubber_Suit_(Final_Fantasy_XII)" title="Rubber Suit (Final Fantasy XII)"><span id="Rubber_Suit" class="attach">Rubber Suit</span></a>
</th>
<td>53
</td>
<td>0
</td>
<td>+700
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>Immune: <a href="/wiki/Lightning_(Final_Fantasy_XII)" class="mw-redirect" title="Lightning (Final Fantasy XII)">Lightning</a>
</td>
<td>0
</td>
<td>(14,500)
</td>
<td><a href="/wiki/License_Board#Light_Armor_11-int" title="License Board">Light Armor 11</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Sirhru Jilaam Praa'vaa)<br><b>Poach:</b> <a href="/wiki/Abaddon_(Final_Fantasy_XII)" title="Abaddon (Final Fantasy XII)">Abaddon</a> (5%) / <a href="/wiki/Bull_Abaddon" title="Bull Abaddon">Bull Abaddon</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Nature's Armory</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Mirage_Vest_(Final_Fantasy_XII)" title="Mirage Vest (Final Fantasy XII)"><span id="Mirage_Vest" class="attach">Mirage Vest</span></a>
</th>
<td>55
</td>
<td>0
</td>
<td>+800
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+10
</td>
<td>+10
</td>
<td>—
</td>
<td>0
</td>
<td>(16,000)
</td>
<td><a href="/wiki/License_Board#Light_Armor_12-int" title="License Board">Light Armor 12</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River)<br><b>Steal:</b> <a href="/wiki/Dheed" title="Dheed">Dheed</a> (3%) / <a href="/wiki/Disma" title="Disma">Disma</a> (3%)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Brave_Suit_(Final_Fantasy_XII)" title="Brave Suit (Final Fantasy XII)"><span id="Brave_Suit" class="attach">Brave Suit</span></a>
</th>
<td>57
</td>
<td>0
</td>
<td>+500
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>(0)
</td>
<td><a href="/wiki/License_Board#Light_Armor_13-int" title="License Board">Light Armor 13</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Bravery_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Bravery (Final Fantasy XII status effect)">Bravery</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Special Charter Shaft) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River)<br><b>Steal:</b> <a href="/wiki/Monid" title="Monid">Monid</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#60" title="Trial Mode">Stage 60</a> / <a href="/wiki/Pylraster_(Final_Fantasy_XII)" title="Pylraster (Final Fantasy XII)">Pylraster</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#85" title="Trial Mode">Stage 85</a>
</td></tr></tbody></table>
<table class="full-width FFXII article-table" style="text-align:center">

<tbody><tr>
<th style="width:18%">Armor
</th>
<th style="width:5%"><a href="/wiki/Final_Fantasy_XII_stats#Defense" title="Final Fantasy XII stats">Defense</a>
</th>
<th style="width:5%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Resist" title="Final Fantasy XII stats">Mag. Resist</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#HP" title="Final Fantasy XII stats">HP</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#MP" title="Final Fantasy XII stats">MP</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Strength" title="Final Fantasy XII stats">Str.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Power" title="Final Fantasy XII stats">Mag. Pwr.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Vitality" title="Final Fantasy XII stats">Vit.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Speed" title="Final Fantasy XII stats">Spd.</a>
</th>
<th style="width:17%"><a href="/wiki/Final_Fantasy_XII_elements" title="Final Fantasy XII elements">Element</a>
</th>
<th style="width:5%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th style="width:18%">License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Leather_Helm_(Final_Fantasy_XII)" title="Leather Helm (Final Fantasy XII)"><span id="Leather_Helm" class="attach">Leather Helm</span></a>
</th>
<td>0
</td>
<td>5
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
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>250
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_1-int" title="License Board">Heavy Armor 1</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Steal:</b> <a href="/wiki/Gigantoad_(Final_Fantasy_XII)" title="Gigantoad (Final Fantasy XII)">Gigantoad</a> (Garamsythe Waterway - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bronze_Helm_(Final_Fantasy_XII)" title="Bronze Helm (Final Fantasy XII)"><span id="Bronze_Helm" class="attach">Bronze Helm</span></a>
</th>
<td>0
</td>
<td>6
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
<td>—
</td>
<td>—
</td>
<td>1
</td>
<td>450
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_1-int" title="License Board">Heavy Armor 1</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Barheim Passage) / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> (After Barheim Passage) / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Nalbina_Dungeons" title="Nalbina Dungeons">Nalbina Dungeons</a> (The Black Watch) / Trial Mode <a href="/wiki/Trial_Mode#6" title="Trial Mode">Stage 6</a> (with Diamond Armlet)<br><b>Initial:</b> <a href="/wiki/Basch_(Final_Fantasy_XII_party_member)" title="Basch (Final Fantasy XII party member)">Basch</a> and <a href="/wiki/Ashelia_B%27nargin_Dalmasca" title="Ashelia B'nargin Dalmasca">Ashe</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Sallet_(Final_Fantasy_XII)" title="Sallet (Final Fantasy XII)"><span id="Sallet" class="attach">Sallet</span></a>
</th>
<td>0
</td>
<td>7
</td>
<td>—
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>1
</td>
<td>750
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_2-int" title="License Board">Heavy Armor 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#15" title="Trial Mode">Stage 15</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Mastiff" title="Mastiff">Mastiff</a> (Dreadnought <i>Leviathan</i> - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Iron_Helm_(Final_Fantasy_XII)" title="Iron Helm (Final Fantasy XII)"><span id="Iron_Helm" class="attach">Iron Helm</span></a>
</th>
<td>0
</td>
<td>9
</td>
<td>—
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>1,250
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_2-int" title="License Board">Heavy Armor 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> (Starboard Section) / Trial Mode <a href="/wiki/Trial_Mode#25" title="Trial Mode">Stage 25</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Skeleton_(Final_Fantasy_XII)" title="Skeleton (Final Fantasy XII)">Skeleton</a> (1%), <a href="/wiki/Skull_Defender" title="Skull Defender">Skull Defender</a> (Lhusu Mines - 1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Barbut_(Final_Fantasy_XII)" title="Barbut (Final Fantasy XII)"><span id="Barbut" class="attach">Barbut</span></a>
</th>
<td>0
</td>
<td>11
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
<td>—
</td>
<td>—
</td>
<td>1
</td>
<td>1,800
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_3-int" title="License Board">Heavy Armor 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ondore's Estate) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ondore's Estate) / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (East Junction) / Trial Mode <a href="/wiki/Trial_Mode#35" title="Trial Mode">Stage 35</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Yensa" title="Yensa">Yensa</a> (3%), <a href="/wiki/Bull_Yensa" title="Bull Yensa">Bull Yensa</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Winged_Helm_(Final_Fantasy_XII)" title="Winged Helm (Final Fantasy XII)"><span id="Winged_Helm" class="attach">Winged Helm</span></a>
</th>
<td>0
</td>
<td>14
</td>
<td>—
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>1
</td>
<td>2,400
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_3-int" title="License Board">Heavy Armor 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After defeating Belias) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Withering Shores) / Trial Mode <a href="/wiki/Trial_Mode#45" title="Trial Mode">Stage 45</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Ragoh" title="Ragoh">Ragoh</a> (1%), <a href="/wiki/Slime_(Final_Fantasy_XII)" title="Slime (Final Fantasy XII)">Slime</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Golden_Helm_(Final_Fantasy_XII)" title="Golden Helm (Final Fantasy XII)"><span id="Golden_Helm" class="attach">Golden Helm</span></a>
</th>
<td>0
</td>
<td>17
</td>
<td>—
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>1
</td>
<td>3,100
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_4-int" title="License Board">Heavy Armor 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Rains</a> (Gizas South Bank) / Trial Mode <a href="/wiki/Trial_Mode#55" title="Trial Mode">Stage 55</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Ozmone_Hare" title="Ozmone Hare">Ozmone Hare</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Golden Garb</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Burgonet_(Final_Fantasy_XII)" title="Burgonet (Final Fantasy XII)"><span id="Burgonet" class="attach">Burgonet</span></a>
</th>
<td>0
</td>
<td>20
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
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>3,800
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_4-int" title="License Board">Heavy Armor 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Golmore_Jungle_(Final_Fantasy_XII)" title="Golmore Jungle (Final Fantasy XII)">Golmore Jungle</a> (Paths of Chained Light) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Head of the Silverflow) / Trial Mode <a href="/wiki/Trial_Mode#66" title="Trial Mode">Stage 66</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Dark_Skeleton_(Final_Fantasy_XII)" title="Dark Skeleton (Final Fantasy XII)">Dark Skeleton</a> (1%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Burnished Protectives</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Close_Helmet_(Final_Fantasy_XII)" title="Close Helmet (Final Fantasy XII)"><span id="Close_Helmet" class="attach">Close Helmet</span></a>
</th>
<td>0
</td>
<td>23
</td>
<td>—
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>4,900
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_5-int" title="License Board">Heavy Armor 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (The Zeviah Span) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Icebound Flow) / Trial Mode <a href="/wiki/Trial_Mode#75" title="Trial Mode">Stage 75</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Zombie_Lord" title="Zombie Lord">Zombie Lord</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bone_Helm_(Final_Fantasy_XII)" title="Bone Helm (Final Fantasy XII)"><span id="Bone_Helm" class="attach">Bone Helm</span></a>
</th>
<td>0
</td>
<td>26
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
<td>—
</td>
<td>Half: <a href="/wiki/Dark_(Final_Fantasy_XII_element)" class="mw-redirect" title="Dark (Final Fantasy XII element)">Dark</a><br>Weak:<a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Holy</a>
</td>
<td>0
</td>
<td>5,900
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_5-int" title="License Board">Heavy Armor 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> (After defeating Vinuskar) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan)<br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (The Yoma) / Trial Mode <a href="/wiki/Trial_Mode#85" title="Trial Mode">Stage 85</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Wild_Saurian_(Final_Fantasy_XII)" title="Wild Saurian (Final Fantasy XII)">Wild Saurian</a> (The Stepping - 1%)<br><b>Steal:</b> <a href="/wiki/Python_(Final_Fantasy_XII)" title="Python (Final Fantasy XII)">Python</a> (3%) / <a href="/wiki/Ring_Wyrm" title="Ring Wyrm">Ring Wyrm</a> (55%) Trial Mode <a href="/wiki/Trial_Mode#18" title="Trial Mode">Stage 18</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Diamond_Helm_(Final_Fantasy_XII)" title="Diamond Helm (Final Fantasy XII)"><span id="Diamond_Helm" class="attach">Diamond Helm</span></a>
</th>
<td>0
</td>
<td>29
</td>
<td>—
</td>
<td>—
</td>
<td>+7
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>7,000
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_6-int" title="License Board">Heavy Armor 6</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Broken Sands) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Sundered Earth) / Trial Mode <a href="/wiki/Trial_Mode#96" title="Trial Mode">Stage 96</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Grave_Lord" title="Grave Lord">Grave Lord</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Steel_Mask_(Final_Fantasy_XII)" title="Steel Mask (Final Fantasy XII)"><span id="Steel_Mask" class="attach">Steel Mask</span></a>
</th>
<td>0
</td>
<td>32
</td>
<td>—
</td>
<td>—
</td>
<td>+7
</td>
<td>—
</td>
<td>—
</td>
<td>+4
</td>
<td>—
</td>
<td>3
</td>
<td>8,100
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_7-int" title="License Board">Heavy Armor 7</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Caima Hills) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Highlands)<br><b>Steal:</b> <a href="/wiki/Piranha_(Final_Fantasy_XII)" title="Piranha (Final Fantasy XII)">Piranha</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Platinum_Helm_(Final_Fantasy_XII)" title="Platinum Helm (Final Fantasy XII)"><span id="Platinum_Helm" class="attach">Platinum Helm</span></a>
</th>
<td>0
</td>
<td>35
</td>
<td>—
</td>
<td>—
</td>
<td>+8
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>9,300
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_8-int" title="License Board">Heavy Armor 8</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Uazcuff Hills)<br><b>Drop:</b> <a href="/wiki/Wood_Toad" title="Wood Toad">Wood Toad</a> (5%)<br><b>Steal:</b> <a href="/wiki/Marilith_(Final_Fantasy_XII)" title="Marilith (Final Fantasy XII)">Marilith</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#34" title="Trial Mode">Stage 34</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Platinum Gear</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Giant%27s_Helmet_(Final_Fantasy_XII)" title="Giant's Helmet (Final Fantasy XII)"><span id="Giant's_Helmet" class="attach">Giant's Helmet</span></a>
</th>
<td>0
</td>
<td>38
</td>
<td>+150
</td>
<td>—
</td>
<td>+8
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>11,000
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_9-int" title="License Board">Heavy Armor 9</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (Ice Field of Clearsight) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Hall of the Ivory Covenant)<br><b>Steal:</b> <a href="/wiki/Behemoth_(Final_Fantasy_XII)" title="Behemoth (Final Fantasy XII)">Behemoth</a> (3%)<br><b>Poach:</b> <a href="/wiki/Blood_Gigas" title="Blood Gigas">Blood Gigas</a> (Draklor Laboratory - 5%)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Adding_Insult_to_Injury" title="Hunt (Final Fantasy XII)">Adding Insult to Injury</a> (<a href="/wiki/Roblon" title="Roblon">Roblon</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Dragon_Helm_(Final_Fantasy_XII)" title="Dragon Helm (Final Fantasy XII)"><span id="Dragon_Helm" class="attach">Dragon Helm</span></a>
</th>
<td>0
</td>
<td>41
</td>
<td>+70
</td>
<td>—
</td>
<td>+9
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>(12,500)
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_10-int" title="License Board">Heavy Armor 10</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Ravel - 1st Flight)<br><b>Drop:</b> <a href="/wiki/Aeronite_(Final_Fantasy_XII)" title="Aeronite (Final Fantasy XII)">Aeronite</a> (5%)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Genji_Helm_(Final_Fantasy_XII)" title="Genji Helm (Final Fantasy XII)"><span id="Genji_Helm" class="attach">Genji Helm</span></a>
</th>
<td>0
</td>
<td>46
</td>
<td>—
</td>
<td>—
</td>
<td>+9
</td>
<td>+4
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>(0)
</td>
<td><a href="/wiki/License_Board#Genji_Armor" title="License Board">Genji Armor</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Counter_(ability)" title="Counter (ability)">Counter</a> against normal attacks ([Speed/2]% activation rate)
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Steal:</b> <a href="/wiki/Gilgamesh_(Final_Fantasy_XII_boss)" title="Gilgamesh (Final Fantasy XII boss)">Gilgamesh</a> (Second encounter - after switching weapons twice - 10%) / <a href="/wiki/Enkidu_(Final_Fantasy_XII)" title="Enkidu (Final Fantasy XII)">Enkidu</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#94" title="Trial Mode">Stage 94</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Magepower_Shishak_(Final_Fantasy_XII)" title="Magepower Shishak (Final Fantasy XII)"><span id="Magepower_Shishak" class="attach">Magepower Shishak</span></a>
</th>
<td>0
</td>
<td>47
</td>
<td>—
</td>
<td>—
</td>
<td>+11
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>(15,000)
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_11-int" title="License Board">Heavy Armor 11</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 6 South) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Steal:</b> <a href="/wiki/Doctor_Cid_(boss)" title="Doctor Cid (boss)">Doctor Cid</a> (Second encounter - 3%) / <a href="/wiki/Pallicant" title="Pallicant">Pallicant</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#43" title="Trial Mode">Stage 43</a> / <a href="/wiki/Monid" title="Monid">Monid</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#60" title="Trial Mode">Stage 60</a> / <a href="/wiki/Terror_Tyrant" title="Terror Tyrant">Terror Tyrant</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#85" title="Trial Mode">Stage 85</a><br><b>Poach:</b> <a href="/wiki/Brainpan_(Final_Fantasy_XII)" title="Brainpan (Final Fantasy XII)">Brainpan</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Magepower Helm</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Grand_Helm_(Final_Fantasy_XII)" title="Grand Helm (Final Fantasy XII)"><span id="Grand_Helm" class="attach">Grand Helm</span></a>
</th>
<td>0
</td>
<td>50
</td>
<td>—
</td>
<td>—
</td>
<td>+12
</td>
<td>—
</td>
<td>+10
</td>
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>(20,000)
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_12-int" title="License Board">Heavy Armor 12</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Phase 2 Dig) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River)<br><b>Drop:</b> <a href="/wiki/Tower_(Final_Fantasy_XII)" title="Tower (Final Fantasy XII)">Tower</a> (1%)<br><b>Steal:</b> <a href="/wiki/Fafnir_(Final_Fantasy_XII)" title="Fafnir (Final Fantasy XII)">Fafnir</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#89" title="Trial Mode">Stage 89</a> / <a href="/wiki/Behemoth_King_(Final_Fantasy_XII)" title="Behemoth King (Final Fantasy XII)">Behemoth King</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#90" title="Trial Mode">Stage 90</a><br><b>Poach:</b> <a href="/wiki/Terror_Tyrant" title="Terror Tyrant">Terror Tyrant</a> (5%) in Trial Mode <a href="/wiki/Trial_Mode#85" title="Trial Mode">Stage 85</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr></tbody></table>
<table class="full-width FFXII article-table" style="text-align:center">

<tbody><tr>
<th style="width:18%">Armor
</th>
<th style="width:5%"><a href="/wiki/Final_Fantasy_XII_stats#Defense" title="Final Fantasy XII stats">Defense</a>
</th>
<th style="width:5%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Resist" title="Final Fantasy XII stats">Mag. Resist</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#HP" title="Final Fantasy XII stats">HP</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#MP" title="Final Fantasy XII stats">MP</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Strength" title="Final Fantasy XII stats">Str.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Power" title="Final Fantasy XII stats">Mag. Pwr.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Vitality" title="Final Fantasy XII stats">Vit.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Speed" title="Final Fantasy XII stats">Spd.</a>
</th>
<th style="width:17%"><a href="/wiki/Final_Fantasy_XII_elements" title="Final Fantasy XII elements">Element</a>
</th>
<th style="width:5%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th style="width:18%">License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Leather_Armor_(Final_Fantasy_XII)" title="Leather Armor (Final Fantasy XII)"><span id="Leather_Armor" class="attach">Leather Armor</span></a>
</th>
<td>6
</td>
<td>0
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
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>300
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_1-int" title="License Board">Heavy Armor 1</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (The Midfault)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bronze_Armor_(Final_Fantasy_XII)" title="Bronze Armor (Final Fantasy XII)"><span id="Bronze_Armor" class="attach">Bronze Armor</span></a>
</th>
<td>7
</td>
<td>0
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
<td>—
</td>
<td>—
</td>
<td>1
</td>
<td>500
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_1-int" title="License Board">Heavy Armor 1</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Barheim Passage) / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> (After Barheim Passage) / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Great Eastern Passage) / Trial Mode <a href="/wiki/Trial_Mode#7" title="Trial Mode">Stage 7</a> (with Diamond Armlet)<br><b>Drop:</b> Lv. 4–6 <a href="/wiki/Garchimacera_(Final_Fantasy_XII)" title="Garchimacera (Final Fantasy XII)">Garchimacera</a> (5%)<br><b>Initial:</b> <a href="/wiki/Basch_(Final_Fantasy_XII_party_member)" title="Basch (Final Fantasy XII party member)">Basch</a> and <a href="/wiki/Ashe_(Final_Fantasy_XII_party_member)" title="Ashe (Final Fantasy XII party member)">Ashe</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Scale_Armor_(Final_Fantasy_XII)" title="Scale Armor (Final Fantasy XII)"><span id="Scale_Armor" class="attach">Scale Armor</span></a>
</th>
<td>9
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>1
</td>
<td>800
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_2-int" title="License Board">Heavy Armor 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#16" title="Trial Mode">Stage 16</a> (with Diamond Armlet)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Iron_Armor_(Final_Fantasy_XII)" title="Iron Armor (Final Fantasy XII)"><span id="Iron_Armor" class="attach">Iron Armor</span></a>
</th>
<td>11
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>1,300
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_2-int" title="License Board">Heavy Armor 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> (Starboard Section) / Trial Mode <a href="/wiki/Trial_Mode#26" title="Trial Mode">Stage 26</a> (with Diamond Armlet)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Linen_Cuirass_(Final_Fantasy_XII)" title="Linen Cuirass (Final Fantasy XII)"><span id="Linen_Cuirass" class="attach">Linen Cuirass</span></a>
</th>
<td>14
</td>
<td>0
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
<td>—
</td>
<td>—
</td>
<td>1
</td>
<td>1,800
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_3-int" title="License Board">Heavy Armor 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ondore's Estate) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ondore's Estate) / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Primary Tank Complex) / Trial Mode <a href="/wiki/Trial_Mode#36" title="Trial Mode">Stage 36</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Wyvern_(Final_Fantasy_XII)" title="Wyvern (Final Fantasy XII)">Wyvern</a> (5%) / <a href="/wiki/Bellwyvern" title="Bellwyvern">Bellwyvern</a> (Cerobi Steppe - 5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Chainmail_(Final_Fantasy_XII)" title="Chainmail (Final Fantasy XII)"><span id="Chainmail" class="attach">Chainmail</span></a>
</th>
<td>17
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>1
</td>
<td>2,300
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_3-int" title="License Board">Heavy Armor 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After defeating Belias) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (East Junction) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Withering Shores) / <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (Hourglass Basin) / <a href="/wiki/Ozmone_Plain" title="Ozmone Plain">Ozmone Plain</a> (Field of Fallen Wings) / Trial Mode <a href="/wiki/Trial_Mode#46" title="Trial Mode">Stage 46</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Werewolf_(Final_Fantasy_XII)" title="Werewolf (Final Fantasy XII)">Werewolf</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#5" title="Trial Mode">Stage 5</a><br><b>Poach:</b> <a href="/wiki/Lich_(Final_Fantasy_XII)" title="Lich (Final Fantasy XII)">Lich</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Golden_Armor_(Final_Fantasy_XII)" title="Golden Armor (Final Fantasy XII)"><span id="Golden_Armor" class="attach">Golden Armor</span></a>
</th>
<td>21
</td>
<td>0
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
<td>—
</td>
<td>—
</td>
<td>1
</td>
<td>2,900
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_4-int" title="License Board">Heavy Armor 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains</a> (Tracks of the Beast) / Trial Mode <a href="/wiki/Trial_Mode#56" title="Trial Mode">Stage 56</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Aerieel" title="Aerieel">Aerieel</a> (5%)<br><b>Steal:</b> <a href="/wiki/Melt_(Final_Fantasy_XII)" title="Melt (Final Fantasy XII)">Melt</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#12" title="Trial Mode">Stage 12</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Golden Garb</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Shielded_Armor_(Final_Fantasy_XII)" title="Shielded Armor (Final Fantasy XII)"><span id="Shielded_Armor" class="attach">Shielded Armor</span></a>
</th>
<td>25
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>1
</td>
<td>3,800
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_4-int" title="License Board">Heavy Armor 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Protect_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Protect (Final Fantasy XII status effect)">Protect</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Starboard Section) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Freezing Gorge) / Trial Mode <a href="/wiki/Trial_Mode#67" title="Trial Mode">Stage 67</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Imdugud_(Final_Fantasy_XII)" title="Imdugud (Final Fantasy XII)">Imdugud</a> (3%) / <a href="/wiki/Melt_(Final_Fantasy_XII)" title="Melt (Final Fantasy XII)">Melt</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#12" title="Trial Mode">Stage 12</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Burnished Protectives</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Demon_Mail_(Final_Fantasy_XII)" title="Demon Mail (Final Fantasy XII)"><span id="Demon_Mail" class="attach">Demon Mail</span></a>
</th>
<td>30
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>1
</td>
<td>4,700
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_5-int" title="License Board">Heavy Armor 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (The Zeviah Span) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Cape Uahuk) / Trial Mode <a href="/wiki/Trial_Mode#76" title="Trial Mode">Stage 76</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Darkmare" title="Darkmare">Darkmare</a> (5%) / <a href="/wiki/Bull_Croc" title="Bull Croc">Bull Croc</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bone_Mail_(Final_Fantasy_XII)" title="Bone Mail (Final Fantasy XII)"><span id="Bone_Mail" class="attach">Bone Mail</span></a>
</th>
<td>35
</td>
<td>0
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
<td>—
</td>
<td>Half: <a href="/wiki/Dark_(Final_Fantasy_XII_element)" class="mw-redirect" title="Dark (Final Fantasy XII element)">Dark</a><br>Weak: <a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Holy</a>
</td>
<td>0
</td>
<td>5,700
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_5-int" title="License Board">Heavy Armor 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> (After defeating Vinuskar) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan)<br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (The Yoma) / Trial Mode <a href="/wiki/Trial_Mode#86" title="Trial Mode">Stage 86</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Wild_Saurian_(Final_Fantasy_XII)" title="Wild Saurian (Final Fantasy XII)">Wild Saurian</a> (The Yoma/Broken Sands - 1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Diamond_Armor_(Final_Fantasy_XII)" title="Diamond Armor (Final Fantasy XII)"><span id="Diamond_Armor" class="attach">Diamond Armor</span></a>
</th>
<td>40
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+7
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>6,600
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_6-int" title="License Board">Heavy Armor 6</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Trail of Sky-flung Stone) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Highlands) / Trial Mode <a href="/wiki/Trial_Mode#96" title="Trial Mode">Stage 96</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Baknamy_(Final_Fantasy_XII)" title="Baknamy (Final Fantasy XII)">Baknamy (Unarmed)</a> (<a href="/wiki/Salikawood_(Final_Fantasy_XII)" title="Salikawood (Final Fantasy XII)">Salikawood</a> - 3%)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Mirror_Mail_(Final_Fantasy_XII)" title="Mirror Mail (Final Fantasy XII)"><span id="Mirror_Mail" class="attach">Mirror Mail</span></a>
</th>
<td>44
</td>
<td>0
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
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>7,500
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_7-int" title="License Board">Heavy Armor 7</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Reflect_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Reflect (Final Fantasy XII status effect)">Reflect</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Caima Hills) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Sundered Earth)<br><b>Drop:</b> <a href="/wiki/Mirrorknight_(Final_Fantasy_XII)" title="Mirrorknight (Final Fantasy XII)">Mirrorknight</a> (3%)<br><b>Steal:</b> <a href="/wiki/Cubus" title="Cubus">Cubus</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#28" title="Trial Mode">Stage 28</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Platinum_Armor_(Final_Fantasy_XII)" title="Platinum Armor (Final Fantasy XII)"><span id="Platinum_Armor" class="attach">Platinum Armor</span></a>
</th>
<td>49
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+7
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>8,500
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_8-int" title="License Board">Heavy Armor 8</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Fields of Eternity)<br><b>Drop:</b> <a href="/wiki/Apsara" title="Apsara">Apsara</a> (5%) in Trial Mode <a href="/wiki/Trial_Mode#31" title="Trial Mode">Stage 31</a><br><b>Steal:</b> <a href="/wiki/Marilith_(Final_Fantasy_XII)" title="Marilith (Final Fantasy XII)">Marilith</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#34" title="Trial Mode">Stage 34</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Platinum Gear</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Carabineer_Mail_(Final_Fantasy_XII)" title="Carabineer Mail (Final Fantasy XII)"><span id="Carabineer_Mail" class="attach">Carabineer Mail</span></a>
</th>
<td>53
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+8
</td>
<td>+2
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>9,600
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_9-int" title="License Board">Heavy Armor 9</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (Ice Field of Clearsight) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Cloister of the Highborn)<br><b>Steal:</b> <a href="/wiki/Giruveganus" title="Giruveganus">Giruveganus</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Dragon_Mail_(Final_Fantasy_XII)" title="Dragon Mail (Final Fantasy XII)"><span id="Dragon_Mail" class="attach">Dragon Mail</span></a>
</th>
<td>57
</td>
<td>0
</td>
<td>+100
</td>
<td>—
</td>
<td>+8
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>(11,500)
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_10-int" title="License Board">Heavy Armor 10</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Ascension)<br><b>Steal:</b> <a href="/wiki/Dark_Lord_(Final_Fantasy_XII)" title="Dark Lord (Final Fantasy XII)">Dark Lord</a> (3%) /  <a href="/wiki/Pallicant" title="Pallicant">Pallicant</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#43" title="Trial Mode">Stage 43</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Genji_Armor_(Final_Fantasy_XII)" title="Genji Armor (Final Fantasy XII)"><span id="Genji_Armor" class="attach">Genji Armor</span></a>
</th>
<td>63
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+9
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>(0)
</td>
<td><a href="/wiki/License_Board#Genji_Armor-int" title="License Board">Genji Armor</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: Improves chance to <a href="/wiki/Counter_(ability)" title="Counter (ability)">Counter</a> (<a href="/wiki/Genji_Helm_(Final_Fantasy_XII)" title="Genji Helm (Final Fantasy XII)">Genji Helm</a> or <a href="/wiki/Battle_Harness" title="Battle Harness">Battle Harness</a> [Speed/2]% counter activation rate, becomes [Speed*2]%)
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Steal:</b> <a href="/wiki/Gilgamesh_(Final_Fantasy_XII_boss)" title="Gilgamesh (Final Fantasy XII boss)">Gilgamesh</a> (Second encounter - after switching weapons three times - 10%) / <a href="/wiki/Enkidu_(Final_Fantasy_XII)" title="Enkidu (Final Fantasy XII)">Enkidu</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#94" title="Trial Mode">Stage 94</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Maximillian_(Final_Fantasy_XII)" title="Maximillian (Final Fantasy XII)"><span id="Maximillian" class="attach">Maximillian</span></a>
</th>
<td>64
</td>
<td>1
</td>
<td>—
</td>
<td>—
</td>
<td>+9
</td>
<td>—
</td>
<td>—
</td>
<td>+6
</td>
<td>—
</td>
<td>2
</td>
<td>(16,000)
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_11-int" title="License Board">Heavy Armor 11</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 6 North) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River)<br><b>Drop:</b> <a href="/wiki/Elvoret_(Final_Fantasy_XII)" title="Elvoret (Final Fantasy XII)">Elvoret</a> (1%)<br><b>Steal:</b> <a href="/wiki/Vishno" title="Vishno">Vishno</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#45" title="Trial Mode">Stage 45</a> / <a href="/wiki/Abelisk_(Final_Fantasy_XII)" title="Abelisk (Final Fantasy XII)">Abelisk</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#85" title="Trial Mode">Stage 85</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Sturdy Battle Gear</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Grand_Armor_(Final_Fantasy_XII)" title="Grand Armor (Final Fantasy XII)"><span id="Grand_Armor" class="attach">Grand Armor</span></a>
</th>
<td>67
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+12
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>2
</td>
<td>(20,000)
</td>
<td><a href="/wiki/License_Board#Heavy_Armor_12-int" title="License Board">Heavy Armor 12</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Special Charter Shaft) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Drop:</b> <a href="/wiki/Helvinek" title="Helvinek">Helvinek</a> (1%)<br><b>Steal:</b><a href="/wiki/Behemoth_King_(Final_Fantasy_XII)" title="Behemoth King (Final Fantasy XII)">Behemoth King</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#90" title="Trial Mode">Stage 90</a> / <a href="/wiki/Judge_Zargabaath_(boss)" title="Judge Zargabaath (boss)">Judge Zargabaath</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#100" title="Trial Mode">Stage 100</a><br><b>Poach:</b> <a href="/wiki/Fafnir_(Final_Fantasy_XII)" title="Fafnir (Final Fantasy XII)">Fafnir</a> (5%) in Trial Mode <a href="/wiki/Trial_Mode#89" title="Trial Mode">Stage 89</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr></tbody></table>
<table class="full-width FFXII article-table" style="text-align:center">

<tbody><tr>
<th style="width:18%">Armor
</th>
<th style="width:5%"><a href="/wiki/Final_Fantasy_XII_stats#Defense" title="Final Fantasy XII stats">Defense</a>
</th>
<th style="width:5%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Resist" title="Final Fantasy XII stats">Mag. Resist</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#HP" title="Final Fantasy XII stats">HP</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#MP" title="Final Fantasy XII stats">MP</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Strength" title="Final Fantasy XII stats">Str.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Power" title="Final Fantasy XII stats">Mag. Pwr.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Vitality" title="Final Fantasy XII stats">Vit.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Speed" title="Final Fantasy XII stats">Spd.</a>
</th>
<th style="width:17%"><a href="/wiki/Final_Fantasy_XII_elements" title="Final Fantasy XII elements">Element</a>
</th>
<th style="width:5%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th style="width:18%">License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Cotton_Cap_(Final_Fantasy_XII)" title="Cotton Cap (Final Fantasy XII)"><span id="Cotton_Cap" class="attach">Cotton Cap</span></a>
</th>
<td>0
</td>
<td>4
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>+2
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>100
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_1-int" title="License Board">Mystic Armor 1</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (Galtea Downs)<br><b>Drop:</b> <a href="/wiki/Alpha_Hyena" title="Alpha Hyena">Alpha Hyena</a> (5%), <a href="/wiki/Hyena_(Final_Fantasy_XII)" title="Hyena (Final Fantasy XII)">Hyena</a> (The Dry - 3%)<br><b>Initial:</b> <a href="/wiki/Penelo_(Final_Fantasy_XII_party_member)" title="Penelo (Final Fantasy XII party member)">Penelo</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Magick_Curch" title="Magick Curch"><span id="Magick_Curch" class="attach">Magick Curch</span></a>
</th>
<td>0
</td>
<td>5
</td>
<td>—
</td>
<td>+11
</td>
<td>—
</td>
<td>+2
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>200
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_1-int" title="License Board">Mystic Armor 1</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Pointy_Hat_(Final_Fantasy_XII)" title="Pointy Hat (Final Fantasy XII)"><span id="Pointy_Hat" class="attach">Pointy Hat</span></a>
</th>
<td>0
</td>
<td>6
</td>
<td>—
</td>
<td>+16
</td>
<td>—
</td>
<td>+2
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>300
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_2-int" title="License Board">Mystic Armor 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Barheim Passage) / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> (After Barheim Passage) / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Op Sector 29, Op Sector 37) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Vaddu Strand) / Trial Mode <a href="/wiki/Trial_Mode#4" title="Trial Mode">Stage 4</a> (Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Wolf_(Final_Fantasy_XII)" title="Wolf (Final Fantasy XII)">Wolf</a> (3%) / <a href="/wiki/Alpha_Wolf_(Final_Fantasy_XII)" title="Alpha Wolf (Final Fantasy XII)">Alpha Wolf</a> (Dalmasca Estersand - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Topkapi_Hat" title="Topkapi Hat"><span id="Topkapi_Hat" class="attach">Topkapi Hat</span></a>
</th>
<td>0
</td>
<td>8
</td>
<td>—
</td>
<td>+20
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>500
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_2-int" title="License Board">Mystic Armor 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Oltam Span) / Trial Mode <a href="/wiki/Trial_Mode#13" title="Trial Mode">Stage 13</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Flan_(Final_Fantasy_XII)" title="Flan (Final Fantasy XII)">Flan</a> (Barheim Passage - 5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Calot_Hat" title="Calot Hat"><span id="Calot_Hat" class="attach">Calot Hat</span></a>
</th>
<td>0
</td>
<td>10
</td>
<td>—
</td>
<td>+25
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>700
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_3-int" title="License Board">Mystic Armor 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Vaddu Strand) / Trial Mode <a href="/wiki/Trial_Mode#23" title="Trial Mode">Stage 23</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Ripe_Rampager_(Final_Fantasy_XII)" title="Ripe Rampager (Final Fantasy XII)">Ripe Rampager</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Wizard%27s_Hat_(Final_Fantasy_XII)" title="Wizard's Hat (Final Fantasy XII)"><span id="Wizard's_Hat" class="attach">Wizard's Hat</span></a>
</th>
<td>0
</td>
<td>12
</td>
<td>—
</td>
<td>+47
</td>
<td>—
</td>
<td>+4
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>1,000
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_3-int" title="License Board">Mystic Armor 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ondore's Estate) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ondore's Estate) / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Platform 2 - Refinery) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Demesne of the Sandqueen) / Trial Mode <a href="/wiki/Trial_Mode#33" title="Trial Mode">Stage 33</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Nekhbet" title="Nekhbet">Nekhbet</a> (5%)<br><b>Steal:</b> <a href="/wiki/Alpha_Wolf_(Final_Fantasy_XII)" title="Alpha Wolf (Final Fantasy XII)">Alpha Wolf</a> (Dalmasca Westersand - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Lambent_Hat_(Final_Fantasy_XII)" title="Lambent Hat (Final Fantasy XII)"><span id="Lambent_Hat" class="attach">Lambent Hat</span></a>
</th>
<td>0
</td>
<td>15
</td>
<td>—
</td>
<td>+36
</td>
<td>—
</td>
<td>+4
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>0
</td>
<td>1,400
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_4-int" title="License Board">Mystic Armor 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After defeating Belias) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Central Junction) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Simoon Bluff) / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> (Southfall Passage) / Trial Mode <a href="/wiki/Trial_Mode#43" title="Trial Mode">Stage 43</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Gigantoad_(Final_Fantasy_XII)" title="Gigantoad (Final Fantasy XII)">Gigantoad</a> (Giza Plains - The Rains - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Feathered_Cap_(Final_Fantasy_XII)" title="Feathered Cap (Final Fantasy XII)"><span id="Feathered_Cap" class="attach">Feathered Cap</span></a>
</th>
<td>0
</td>
<td>18
</td>
<td>—
</td>
<td>+40
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>1,900
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_4-int" title="License Board">Mystic Armor 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Rains</a> (Warrior's Wash) / Trial Mode <a href="/wiki/Trial_Mode#53" title="Trial Mode">Stage 53</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Red_Chocobo_(Final_Fantasy_XII)" title="Red Chocobo (Final Fantasy XII)">Red Chocobo</a> (3%) / <a href="/wiki/Brown_Chocobo_(Final_Fantasy_XII)" title="Brown Chocobo (Final Fantasy XII)">Brown Chocobo</a> (Dalmasca Estersand - 3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Traveler's Garb</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Mage%27s_Hat_(Final_Fantasy_XII)" title="Mage's Hat (Final Fantasy XII)"><span id="Mage's_Hat" class="attach">Mage's Hat</span></a>
</th>
<td>0
</td>
<td>21
</td>
<td>—
</td>
<td>+50
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>2,500
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_5-int" title="License Board">Mystic Armor 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Golmore_Jungle_(Final_Fantasy_XII)" title="Golmore Jungle (Final Fantasy XII)">Golmore Jungle</a> (The Needlebrake) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Head of the Silverflow) / Trial Mode <a href="/wiki/Trial_Mode#63" title="Trial Mode">Stage 63</a> (with Diamond Armlet)<br><b>Poach:</b> <a href="/wiki/Wu" title="Wu">Wu</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Lamia%27s_Tiara_(Final_Fantasy_XII)" title="Lamia's Tiara (Final Fantasy XII)"><span id="Lamia's_Tiara" class="attach">Lamia's Tiara</span></a>
</th>
<td>0
</td>
<td>25
</td>
<td>—
</td>
<td>+48
</td>
<td>—
</td>
<td>+4
</td>
<td>+7
</td>
<td>—
</td>
<td>Half: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a>
</td>
<td>0
</td>
<td>3,200
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_5-int" title="License Board">Mystic Armor 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (The Zeviah Span) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Icebound Flow) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Mauleia Strand) / Trial Mode <a href="/wiki/Trial_Mode#73" title="Trial Mode">Stage 73</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Barmuu" title="Barmuu">Barmuu</a> (3%) / <a href="/wiki/Cultsworn_Lich" title="Cultsworn Lich">Cultsworn Lich</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#9" title="Trial Mode">Stage 9</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Alluring Finery</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Sorcerer%27s_Hat" title="Sorcerer's Hat"><span id="Sorcerer's_Hat" class="attach">Sorcerer's Hat</span></a>
</th>
<td>0
</td>
<td>29
</td>
<td>—
</td>
<td>+70
</td>
<td>—
</td>
<td>+6
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>4,000
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_6-int" title="License Board">Mystic Armor 6</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> (After defeating Vinuskar) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan)<br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#83" title="Trial Mode">Stage 83</a> (with Diamond Armlet)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Black_Cowl_(Final_Fantasy_XII)" title="Black Cowl (Final Fantasy XII)"><span id="Black_Cowl" class="attach">Black Cowl</span></a>
</th>
<td>0
</td>
<td>33
</td>
<td>—
</td>
<td>+60
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>+4
</td>
<td>—
</td>
<td>0
</td>
<td>4,900
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_6-int" title="License Board">Mystic Armor 6</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Broken Sands) / Trial Mode <a href="/wiki/Trial_Mode#93" title="Trial Mode">Stage 93</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Vulture_(Final_Fantasy_XII)" title="Vulture (Final Fantasy XII)">Vulture</a> (5%)<br><b>Steal:</b> <a href="/wiki/Ring_Wyrm" title="Ring Wyrm">Ring Wyrm</a> (3%) Trial Mode <a href="/wiki/Trial_Mode#18" title="Trial Mode">Stage 18</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Ninja Garb</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Astrakhan_Hat_(Final_Fantasy_XII)" title="Astrakhan Hat (Final Fantasy XII)"><span id="Astrakhan_Hat" class="attach">Astrakhan Hat</span></a>
</th>
<td>0
</td>
<td>37
</td>
<td>—
</td>
<td>+65
</td>
<td>—
</td>
<td>+6
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>5,900
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_7-int" title="License Board">Mystic Armor 7</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Cape Uahuk) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Skytrail)<br><b>Drop:</b> <a href="/wiki/Sprinter_(Final_Fantasy_XII)" title="Sprinter (Final Fantasy XII)">Sprinter</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Gaia_Hat_(Final_Fantasy_XII)" title="Gaia Hat (Final Fantasy XII)"><span id="Gaia_Hat" class="attach">Gaia Hat</span></a>
</th>
<td>0
</td>
<td>41
</td>
<td>+90
</td>
<td>+70
</td>
<td>—
</td>
<td>+7
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>7,000
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_7-int" title="License Board">Mystic Armor 7</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Sundered Earth)<br><b>Drop:</b> <a href="/wiki/Mallicant" title="Mallicant">Mallicant</a> (1%) / <a href="/wiki/Buer_(Final_Fantasy_XII)" title="Buer (Final Fantasy XII)">Buer</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Hypnocrown_(Final_Fantasy_XII)" title="Hypnocrown (Final Fantasy XII)"><span id="Hypnocrown" class="attach">Hypnocrown</span></a>
</th>
<td>0
</td>
<td>44
</td>
<td>—
</td>
<td>+75
</td>
<td>+2
</td>
<td>+7
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>8,100
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_8-int" title="License Board">Mystic Armor 8</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (Ice Field of Clearsight) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Cloister of Distant Song)<br><b>Drop:</b> <a href="/wiki/Zombie_Knight_(Final_Fantasy_XII)" title="Zombie Knight (Final Fantasy XII)">Zombie Knight</a> (5%)<br><b>Steal:</b> <a href="/wiki/Ahriman_(Final_Fantasy_XII)" title="Ahriman (Final Fantasy XII)">Ahriman</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#29" title="Trial Mode">Stage 29</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Gold_Hairpin_(Final_Fantasy_XII)" title="Gold Hairpin (Final Fantasy XII)"><span id="Gold_Hairpin" class="attach">Gold Hairpin</span></a>
</th>
<td>0
</td>
<td>47
</td>
<td>—
</td>
<td>+80
</td>
<td>—
</td>
<td>+7
</td>
<td>+8
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>(9,300)
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_8-int" title="License Board">Mystic Armor 8</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Bhrum Pis Pratii)<br><b>Steal:</b> <a href="/wiki/Mythril_Golem_(Final_Fantasy_XII)" title="Mythril Golem (Final Fantasy XII)">Mythril Golem</a> (Trial Mode <a href="/wiki/Trial_Mode#38" title="Trial Mode">Stage 38</a> - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Celebrant%27s_Miter_(Final_Fantasy_XII)" title="Celebrant's Miter (Final Fantasy XII)"><span id="Celebrant's_Miter" class="attach">Celebrant's Miter</span></a>
</th>
<td>0
</td>
<td>50
</td>
<td>—
</td>
<td>+90
</td>
<td>—
</td>
<td>+6
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>0
</td>
<td>10,700
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_9-int" title="License Board">Mystic Armor 9</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> (After obtaining the Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (Echoes from Time's Garden)<br><b>Steal:</b> <a href="/wiki/Chimera_Brain_(Final_Fantasy_XII)" title="Chimera Brain (Final Fantasy XII)">Chimera Brain</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Black_Mask_(Final_Fantasy_XII)" title="Black Mask (Final Fantasy XII)"><span id="Black_Mask" class="attach">Black Mask</span></a>
</th>
<td>0
</td>
<td>53
</td>
<td>—
</td>
<td>+81
</td>
<td>—
</td>
<td>+8
</td>
<td>—
</td>
<td>—
</td>
<td>Absorb: <a href="/wiki/Dark_(Final_Fantasy_XII_element)" class="mw-redirect" title="Dark (Final Fantasy XII element)">Dark</a>
</td>
<td>0
</td>
<td>(12,800)
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_10-int" title="License Board">Mystic Armor 10</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Terraced Bank) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Horizon's Cusp)<br><b>Drop:</b> <a href="/wiki/Banshee_(Final_Fantasy_XII)" title="Banshee (Final Fantasy XII)">Banshee</a> (1%)<br><b>Steal:</b> <a href="/wiki/Piscodaemon_(Final_Fantasy_XII)" title="Piscodaemon (Final Fantasy XII)">Piscodaemon</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#55" title="Trial Mode">Stage 55</a> / <a href="/wiki/Zodiark_(Final_Fantasy_XII_boss)" title="Zodiark (Final Fantasy XII boss)">Zodiark</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#97" title="Trial Mode">Stage 97</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Black Vestments</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/White_Mask_(Final_Fantasy_XII)" title="White Mask (Final Fantasy XII)"><span id="White_Mask" class="attach">White Mask</span></a>
</th>
<td>0
</td>
<td>56
</td>
<td>—
</td>
<td>+81
</td>
<td>—
</td>
<td>+8
</td>
<td>—
</td>
<td>—
</td>
<td>Absorb: <a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Light</a>
</td>
<td>0
</td>
<td>(14,500)
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_11-int" title="License Board">Mystic Armor 11</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Cloister of Distant Song)<br><b>Drop:</b> <a href="/wiki/Juggernaut_(Final_Fantasy_XII)" title="Juggernaut (Final Fantasy XII)">Juggernaut</a> (5%)<br><b>Steal:</b> <a href="/wiki/Ultima_(Final_Fantasy_XII_boss)" title="Ultima (Final Fantasy XII boss)">Ultima</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#95" title="Trial Mode">Stage 95</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">White Vestments</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Golden_Skullcap_(Final_Fantasy_XII)" title="Golden Skullcap (Final Fantasy XII)"><span id="Golden_Skullcap" class="attach">Golden Skullcap</span></a>
</th>
<td>0
</td>
<td>58
</td>
<td>—
</td>
<td>+107
</td>
<td>—
</td>
<td>+10
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>0
</td>
<td>(16,000)
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_12-int" title="License Board">Mystic Armor 12</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 11) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Drop:</b> <a href="/wiki/Dead_Bones" title="Dead Bones">Dead Bones</a> (Pharos - Third Ascent, Subterra - 1%)<br><b>Steal:</b> <a href="/wiki/Dead_Bones" title="Dead Bones">Dead Bones</a> (Nabreus Deadlands - 3%) / <a href="/wiki/Exodus_(Final_Fantasy_XII_boss)" title="Exodus (Final Fantasy XII boss)">Exodus</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#68" title="Trial Mode">Stage 68</a> / <a href="/wiki/Crystal_Knight" title="Crystal Knight">Crystal Knight</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#82" title="Trial Mode">Stage 82</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Circlet_(Final_Fantasy_XII)" title="Circlet (Final Fantasy XII)"><span id="Circlet" class="attach">Circlet</span></a>
</th>
<td>0
</td>
<td>60
</td>
<td>—
</td>
<td>+151
</td>
<td>+2
</td>
<td>+10
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>(20,000)
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_13-int" title="License Board">Mystic Armor 13</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Phase 2 Dig) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield)<br><b>Steal:</b> <a href="/wiki/Zeromus_(Final_Fantasy_XII_boss)" title="Zeromus (Final Fantasy XII boss)">Zeromus</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#81" title="Trial Mode">Stage 81</a> / <a href="/wiki/Judge_Ghis_(boss)" title="Judge Ghis (boss)">Judge Ghis</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#100" title="Trial Mode">Stage 100</a>
</td></tr></tbody></table>
<table class="full-width FFXII article-table" style="text-align:center">

<tbody><tr>
<th style="width:18%">Armor
</th>
<th style="width:5%"><a href="/wiki/Final_Fantasy_XII_stats#Defense" title="Final Fantasy XII stats">Defense</a>
</th>
<th style="width:5%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Resist" title="Final Fantasy XII stats">Mag. Resist</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#HP" title="Final Fantasy XII stats">HP</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#MP" title="Final Fantasy XII stats">MP</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Strength" title="Final Fantasy XII stats">Str.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Power" title="Final Fantasy XII stats">Mag. Pwr.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Vitality" title="Final Fantasy XII stats">Vit.</a>
</th>
<th style="width:4%"><a href="/wiki/Final_Fantasy_XII_stats#Speed" title="Final Fantasy XII stats">Spd.</a>
</th>
<th style="width:17%"><a href="/wiki/Final_Fantasy_XII_elements" title="Final Fantasy XII elements">Element</a>
</th>
<th style="width:5%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th style="width:18%">License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Cotton_Shirt_(Final_Fantasy_XII)" title="Cotton Shirt (Final Fantasy XII)"><span id="Cotton_Shirt" class="attach">Cotton Shirt</span></a>
</th>
<td>4
</td>
<td>0
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>+1
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>100
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_1-int" title="License Board">Mystic Armor 1</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (The Midfault)<br><b>Initial:</b> <a href="/wiki/Penelo_(Final_Fantasy_XII_party_member)" title="Penelo (Final Fantasy XII party member)">Penelo</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Light_Woven_Shirt_(Final_Fantasy_XII)" title="Light Woven Shirt (Final Fantasy XII)"><span id="Light_Woven_Shirt" class="attach">Light Woven Shirt</span></a>
</th>
<td>5
</td>
<td>0
</td>
<td>—
</td>
<td>+7
</td>
<td>—
</td>
<td>+2
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>200
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_1-int" title="License Board">Mystic Armor 1</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 11 Channel (Flooded))<br><b>Drop:</b> <a href="/wiki/Ichthon_(Final_Fantasy_XII)" title="Ichthon (Final Fantasy XII)">Ichthon</a> (Garamsythe Waterway, Dalmasca Estersand - 5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Silken_Shirt_(Final_Fantasy_XII)" title="Silken Shirt (Final Fantasy XII)"><span id="Silken_Shirt" class="attach">Silken Shirt</span></a>
</th>
<td>6
</td>
<td>0
</td>
<td>—
</td>
<td>+8
</td>
<td>—
</td>
<td>+2
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>300
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_2-int" title="License Board">Mystic Armor 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Barheim Passage) / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> (After Barheim Passage) / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 10 Channel (Flooded)) / <a href="/wiki/Nalbina_Dungeons" title="Nalbina Dungeons">Nalbina Dungeons</a> (The Black Watch) / Trial Mode <a href="/wiki/Trial_Mode#5" title="Trial Mode">Stage 5</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Ghost_(Final_Fantasy_XII)" title="Ghost (Final Fantasy XII)">Lv. 5–7 Ghost</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Kilimweave_Shirt_(Final_Fantasy_XII)" title="Kilimweave Shirt (Final Fantasy XII)"><span id="Kilimweave_Shirt" class="attach">Kilimweave Shirt</span></a>
</th>
<td>8
</td>
<td>0
</td>
<td>—
</td>
<td>+16
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>500
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_2-int" title="License Board">Mystic Armor 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#14" title="Trial Mode">Stage 14</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Zombie_(Female)_(Final_Fantasy_XII)" title="Zombie (Female) (Final Fantasy XII)">Zombie (female)</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Shepherd%27s_Bolero_(Final_Fantasy_XII)" title="Shepherd's Bolero (Final Fantasy XII)"><span id="Shepherd's_Bolero" class="attach">Shepherd's Bolero</span></a>
</th>
<td>10
</td>
<td>0
</td>
<td>—
</td>
<td>+20
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>700
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_3-int" title="License Board">Mystic Armor 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> (Large Freight Stores) / Trial Mode <a href="/wiki/Trial_Mode#24" title="Trial Mode">Stage 24</a> (with Diamond Armlet)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Wizard%27s_Robes_(Final_Fantasy_XII)" title="Wizard's Robes (Final Fantasy XII)"><span id="Wizard's_Robes" class="attach">Wizard's Robes</span></a>
</th>
<td>12
</td>
<td>0
</td>
<td>—
</td>
<td>+32
</td>
<td>—
</td>
<td>+4
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>1,000
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_3-int" title="License Board">Mystic Armor 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ondore's Estate) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ondore's Estate) / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Primary Tank Complex) / Trial Mode <a href="/wiki/Trial_Mode#34" title="Trial Mode">Stage 34</a> (with Diamond Armlet)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Chanter%27s_Djellaba_(Final_Fantasy_XII)" title="Chanter's Djellaba (Final Fantasy XII)"><span id="Chanter's_Djellaba" class="attach">Chanter's Djellaba</span></a>
</th>
<td>15
</td>
<td>0
</td>
<td>—
</td>
<td>+35
</td>
<td>—
</td>
<td>+4
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>1,400
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_4-int" title="License Board">Mystic Armor 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After defeating Belias) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Simoon Bluff) / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> (Northfall Passage) / <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (Sandfalls) / Trial Mode <a href="/wiki/Trial_Mode#44" title="Trial Mode">Stage 44</a> (with Diamond Armlet)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Traveler%27s_Vestment_(Final_Fantasy_XII)" title="Traveler's Vestment (Final Fantasy XII)"><span id="Traveler's_Vestment" class="attach">Traveler's Vestment</span></a>
</th>
<td>18
</td>
<td>0
</td>
<td>+50
</td>
<td>+30
</td>
<td>—
</td>
<td>+5
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>1,900
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_4-int" title="License Board">Mystic Armor 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains</a> (Tracks of the Beast) / Trial Mode <a href="/wiki/Trial_Mode#54" title="Trial Mode">Stage 54</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Ichthon_(Final_Fantasy_XII)" title="Ichthon (Final Fantasy XII)">Ichthon</a> (Giza Plains - The Rains - 5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Traveler's Garb</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Mage%27s_Habit_(Final_Fantasy_XII)" title="Mage's Habit (Final Fantasy XII)"><span id="Mage's_Habit" class="attach">Mage's Habit</span></a>
</th>
<td>21
</td>
<td>0
</td>
<td>—
</td>
<td>+50
</td>
<td>—
</td>
<td>+6
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>2,500
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_5-int" title="License Board">Mystic Armor 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Phase 1 Dig) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Freezing Gorge) / Trial Mode <a href="/wiki/Trial_Mode#65" title="Trial Mode">Stage 65</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Battery_Mimic" title="Battery Mimic">Battery Mimic</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Enchanter%27s_Habit" title="Enchanter's Habit"><span id="Enchanter's_Habit" class="attach">Enchanter's Habit</span></a>
</th>
<td>25
</td>
<td>0
</td>
<td>—
</td>
<td>+45
</td>
<td>—
</td>
<td>+7
</td>
<td>+10
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>3,200
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_5-int" title="License Board">Mystic Armor 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Special Op Sector 5) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Oliphzak Rise) / Trial Mode <a href="/wiki/Trial_Mode#74" title="Trial Mode">Stage 74</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Ghoul_(Final_Fantasy_XII)" title="Ghoul (Final Fantasy XII)">Ghoul</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Alluring Finery</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Sorcerer%27s_Habit_(Final_Fantasy_XII)" title="Sorcerer's Habit (Final Fantasy XII)"><span id="Sorcerer's_Habit" class="attach">Sorcerer's Habit</span></a>
</th>
<td>29
</td>
<td>0
</td>
<td>—
</td>
<td>+63
</td>
<td>—
</td>
<td>+8
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>4,000
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_6-int" title="License Board">Mystic Armor 6</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> (After defeating Vinuskar) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan)<br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Pora-Pora Sands) / Trial Mode <a href="/wiki/Trial_Mode#84" title="Trial Mode">Stage 84</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Silver_Lobo_(Final_Fantasy_XII)" title="Silver Lobo (Final Fantasy XII)">Silver Lobo</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Black_Garb_(Final_Fantasy_XII)" title="Black Garb (Final Fantasy XII)"><span id="Black_Garb" class="attach">Black Garb</span></a>
</th>
<td>33
</td>
<td>0
</td>
<td>—
</td>
<td>+38
</td>
<td>—
</td>
<td>+6
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>0
</td>
<td>4,900
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_6-int" title="License Board">Mystic Armor 6</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Trail of Sky-flung Stone, Northern Skirts) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Highlands) / Trial Mode <a href="/wiki/Trial_Mode#94" title="Trial Mode">Stage 94</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Pumpkin_Head_(Final_Fantasy_XII)" title="Pumpkin Head (Final Fantasy XII)">Pumpkin Head</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Ninja Garb</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Carmagnole_(Final_Fantasy_XII)" title="Carmagnole (Final Fantasy XII)"><span id="Carmagnole" class="attach">Carmagnole</span></a>
</th>
<td>37
</td>
<td>0
</td>
<td>—
</td>
<td>+40
</td>
<td>—
</td>
<td>+7
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>5,900
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_7-int" title="License Board">Mystic Armor 7</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Hakawea Shore) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Oliphzak Rise)<br><b>Poach:</b> <a href="/wiki/Serpent_(Final_Fantasy_XII)" title="Serpent (Final Fantasy XII)">Serpent</a> (5%)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#The_Mine_Flayer" title="Hunt (Final Fantasy XII)">The Mine Flayer</a> (<a href="/wiki/Mindflayer_(Final_Fantasy_XII)" title="Mindflayer (Final Fantasy XII)">Mindflayer</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Maduin_Gear_(Final_Fantasy_XII)" title="Maduin Gear (Final Fantasy XII)"><span id="Maduin_Gear" class="attach">Maduin Gear</span></a>
</th>
<td>41
</td>
<td>0
</td>
<td>—
</td>
<td>+46
</td>
<td>+1
</td>
<td>+8
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>7,000
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_7-int" title="License Board">Mystic Armor 7</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Lost Way) / <a href="/wiki/Nabreus_Deadlands" title="Nabreus Deadlands">Nabreus Deadlands</a> (The Slumbermead)<br><b>Steal:</b> <a href="/wiki/Ahriman_(Final_Fantasy_XII)" title="Ahriman (Final Fantasy XII)">Ahriman</a> (3%) / <a href="/wiki/Mindflayer_(Final_Fantasy_XII)" title="Mindflayer (Final Fantasy XII)">Mindflayer</a> (3%) <a href="/wiki/Trial_Mode#17" title="Trial Mode">Stage 17</a> of Trial Mode<br><b>Poach:</b> <a href="/wiki/Imp_(Final_Fantasy_XII)" title="Imp (Final Fantasy XII)">Imp</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Jade_Gown_(Final_Fantasy_XII)" title="Jade Gown (Final Fantasy XII)"><span id="Jade_Gown" class="attach">Jade Gown</span></a>
</th>
<td>44
</td>
<td>0
</td>
<td>—
</td>
<td>+53
</td>
<td>—
</td>
<td>+8
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>8,100
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_8-int" title="License Board">Mystic Armor 8</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (Ice Field of Clearsight) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Cloister of the Highborn)<br><b>Steal:</b> <a href="/wiki/Topstalk" title="Topstalk">Topstalk</a> (Feywood - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Gaia_Gear_(Final_Fantasy_XII)" title="Gaia Gear (Final Fantasy XII)"><span id="Gaia_Gear" class="attach">Gaia Gear</span></a>
</th>
<td>47
</td>
<td>0
</td>
<td>+150
</td>
<td>+10
</td>
<td>—
</td>
<td>+8
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>(9,300)
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_8-int" title="License Board">Mystic Armor 8</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Trahk Pis Praa)<br><b>Drop:</b> <a href="/wiki/Mythril_Golem_(Final_Fantasy_XII)" title="Mythril Golem (Final Fantasy XII)">Mythril Golem</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Cleric%27s_Robes_(Final_Fantasy_XII)" title="Cleric's Robes (Final Fantasy XII)"><span id="Cleric's_Robes" class="attach">Cleric's Robes</span></a>
</th>
<td>50
</td>
<td>0
</td>
<td>—
</td>
<td>+70
</td>
<td>—
</td>
<td>+9
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>10,700
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_9-int" title="License Board">Mystic Armor 9</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> (After obtaining the Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (Echoes from Time's Garden)<br><b>Poach:</b> <a href="/wiki/Vivian_(Final_Fantasy_XII)" title="Vivian (Final Fantasy XII)">Vivian</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/White_Robes_(Final_Fantasy_XII)" title="White Robes (Final Fantasy XII)"><span id="White_Robes" class="attach">White Robes</span></a>
</th>
<td>53
</td>
<td>0
</td>
<td>+100
</td>
<td>+66
</td>
<td>—
</td>
<td>+10
</td>
<td>—
</td>
<td>+4
</td>
<td><span class="advanced-tooltip tooltips-init-complete" style="">Potency</span>: <a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Holy</a>
</td>
<td>0
</td>
<td>(13,500)
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_11-int" title="License Board">Mystic Armor 11</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Third Ascent</a> (Spire Ravel - 2nd Flight)<br><b>Steal:</b> <a href="/wiki/Piscodaemon_(Final_Fantasy_XII)" title="Piscodaemon (Final Fantasy XII)">Piscodaemon</a> (3%) / <a href="/wiki/Ultima_(Final_Fantasy_XII_boss)" title="Ultima (Final Fantasy XII boss)">Ultima</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#95" title="Trial Mode">Stage 95</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">White Vestments</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Black_Robes_(Final_Fantasy_XII)" title="Black Robes (Final Fantasy XII)"><span id="Black_Robes" class="attach">Black Robes</span></a>
</th>
<td>56
</td>
<td>5
</td>
<td>—
</td>
<td>+66
</td>
<td>—
</td>
<td>+12
</td>
<td>—
</td>
<td>—
</td>
<td><span class="advanced-tooltip tooltips-init-complete" style="">Potency</span>:  <a href="/wiki/Final_Fantasy_XII_elements#Dark" title="Final Fantasy XII elements">Dark</a>
</td>
<td>0
</td>
<td>(13,500)
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_10-int" title="License Board">Mystic Armor 10</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Terraced Bank) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Cloister of the Highborn)<br><b>Steal:</b> <a href="/wiki/Ahriman_(Final_Fantasy_XII)" title="Ahriman (Final Fantasy XII)">Ahriman</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#29" title="Trial Mode">Stage 29</a> / <a href="/wiki/Deathscythe_(Final_Fantasy_XII)" title="Deathscythe (Final Fantasy XII)">Deathscythe</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#54" title="Trial Mode">Stage 54</a>/ <a href="/wiki/Zodiark_(Final_Fantasy_XII_boss)" title="Zodiark (Final Fantasy XII boss)">Zodiark</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#97" title="Trial Mode">Stage 97</a><br><b>Poach:</b> <a href="/wiki/Mistmare" title="Mistmare">Mistmare</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Black Vestments</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Glimmering_Robes_(Final_Fantasy_XII)" title="Glimmering Robes (Final Fantasy XII)"><span id="Glimmering_Robes" class="attach">Glimmering Robes</span></a>
</th>
<td>59
</td>
<td>0
</td>
<td>—
</td>
<td>+120
</td>
<td>—
</td>
<td>+12
</td>
<td>+10
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>(16,000)
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_12-int" title="License Board">Mystic Armor 12</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 5) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Steal:</b> <a href="/wiki/Crystal_Knight" title="Crystal Knight">Crystal Knight</a> (3%) / <a href="/wiki/Chaos_(Final_Fantasy_XII_boss)" title="Chaos (Final Fantasy XII boss)">Chaos</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#84" title="Trial Mode">Stage 84</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Lordly_Robes_(Final_Fantasy_XII)" title="Lordly Robes (Final Fantasy XII)"><span id="Lordly_Robes" class="attach">Lordly Robes</span></a>
</th>
<td>61
</td>
<td>0
</td>
<td>—
</td>
<td>+100
</td>
<td>+5
</td>
<td>+15
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>0
</td>
<td>(20,000)
</td>
<td><a href="/wiki/License_Board#Mystic_Armor_13" title="License Board">Mystic Armor 13</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Special Charter Shaft) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Steal:</b> <a href="/wiki/Ultima_(Final_Fantasy_XII_boss)" title="Ultima (Final Fantasy XII boss)">Ultima</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#95" title="Trial Mode">Stage 95</a> / <a href="/wiki/Zodiark_(Final_Fantasy_XII_boss)" title="Zodiark (Final Fantasy XII boss)">Zodiark</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#97" title="Trial Mode">Stage 97</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr></tbody></table>
EOD;
    
    $info = explode('<table class="full-width FFXII article-table" style="text-align:center">', $str);
    $resultado = [];

    foreach($info as $k => $_table){
      $trs = explode('<tr>', $_table);
      $c = 0;
      foreach($trs as $key => $tr){
        if(strpos($tr, 'class="attach"') !== false){
          // if($key > 1 && $key % 2 == 0){
            // print_r($trs);
            // die();

          $_title = explode('</th>', explode('class="attach">', $tr)[1])[0];
          $info = explode('<td>', $tr);
          foreach($info as $kIn => $_in){
            $info[$kIn] = trim(strip_tags($_in));
          }
          // // $_ataque = intval(explode('</td>', explode('td width="6%" class="tentry">', $item)[1])[0]);
          // // $_evade = intval(explode('</td>', explode('td width="6%" class="tentry">', $item)[2])[0]);
          // $_custo = explode('</td>', explode('<td width="10%" class="tentry">', $item)[1])[0];
          // $_status = trim(strip_tags(explode('</td>', explode('<td width="64%" class="tentry">', $item)[1])[0]));
          // $_description = strip_tags(explode('">', explode('alt="', $_title_ex[0])[1])[0]);
          if(isset($info[11]) && !empty($info[11])){
            preg_match_all('!\d+!', trim(strip_tags($info[11])), $custo);
            $custo = implode('', $custo[0]);
          }else{
            $custo = '';
          }
          $resultado[$k][$c] = [
            'img' => '',
            'Armor' => trim(strip_tags($_title)),
            'Defense' => $info['1'],
            'MagResist' => $info['2'],
            'HP' => ($info['3'] !==  '—' ? substr($info['3'], 1) : 0),
            'MP' => ($info['4'] !==  '—' ? substr($info['4'], 1) : 0),
            'Str' => ($info['5'] !==  '—' ? substr($info['5'], 1) : 0),
            'MagPwr' => ($info['6'] !==  '—' ? substr($info['6'], 1) : 0),
            'Vit' => ($info['7'] !==  '—' ? substr($info['7'], 1) : 0),
            'Spd' => ($info['8'] !==  '—' ? substr($info['8'], 1) : 0),
            'Element' => $info['9'],
            'Metal' => $info['10'],
            'Value' => $custo,
            'License' => $info['12']
          ];
          // $resultado[] = [
          //   'img'=> $_img, 
          //   'name' => $_title, 
          //   'custo' =>trim(strip_tags($_custo)), 
          //   // 'ataque' => $_ataque, 
          //   // 'evade' => trim(strip_tags($_evade)), 
          //   'desc' => $_description,
          //   'status' => ($_status !== '&nbsp;') ? $_status : '',
          //   'info' => $_extra['info']
          // ];
        }elseif($key > 1){
          if(strpos($tr, '<td colspan="12" style="text-align:left">') !== false){
              // $_buy = trim(strip_tags(explode('</td>', explode('<td colspan="9" style="text-align:left">', $item)[1])[0]));
              $_buy = explode('</td>', explode('<td colspan="12" style="text-align:left">', $tr)[1])[0];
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
              if(isset($resultado[$k][$c]['Armor'])){
                  $resultado[$k][$c]['buy'] = $_buy;
              }else{
                  $resultado[$k][($c-1)]['obs'] = $_buy;
              }
          }
          if(isset($resultado[$k][$c]['Armor'])){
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
            $weapon['img'] = img($kCat);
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
    function categoria($pos){
        if($pos ==  1){
          return 17;
        }elseif($pos ==  2){
          return 18;
        }elseif($pos ==  3){
          return 19;
        }elseif($pos ==  4){
          return 20;
        }elseif($pos ==  5){
          return 21;
        }
    }
    function img($pos){
        if($pos ==  1){
          return 'https://jegged.com/img/Games/Final-Fantasy-XII/Layout/Icon/Light-Armor.png';
        }elseif($pos ==  2){
          return 'https://jegged.com/img/Games/Final-Fantasy-XII/Layout/Icon/Heavy-Helm.png';
        }elseif($pos ==  3){
          return 'https://jegged.com/img/Games/Final-Fantasy-XII/Layout/Icon/Heavy-Armor.png';
        }elseif($pos ==  4){
          return 'https://jegged.com/img/Games/Final-Fantasy-XII/Layout/Icon/Mystic-Helm.png';
        }elseif($pos ==  5){
          return 'https://jegged.com/img/Games/Final-Fantasy-XII/Layout/Icon/Mystic-Armor.png';
        }
    }
    // print_r($_retorno);
    // die();

    require 'app/init/init.php';
    header('Content-Type: text/html; charset=utf-8');
    ini_set('default_charset', 'UTF-8');
    // print_r($new_new_trophies); die();


    $game = 151; //get correct gameId
    $games_armors_categories_id = 15;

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
    foreach($_retorno as $k => $data){
      // [img] => https://jegged.com/img/Games/Final-Fantasy-XII/Layout/Icon/Mystic-Armor.png
      // [Armor] => Lordly Robes
      // [Defense] => 61
      // [MagResist] => 0
      // [HP] => 0
      // [MP] => 100
      // [Str] => 5
      // [MagPwr] => 15
      // [Vit] => 0
      // [Spd] => 0
      // [Element] => —
      // [Metal] => 0
      // [Value] => 20000
      // [License] => Mystic Armor 13
      // [buy] => Array

      //     )

      // [category] => 21
      $lastLicenseQuery = $app->Db()->query("SELECT id FROM games_licenses WHERE title LIKE '" . $data['License'] . "' ORDER BY id DESC LIMIT 0,1");
      $lastLicenseID = $lastLicenseQuery->fetchAll(\PDO::FETCH_ASSOC);
      if(isset($lastLicenseID[0]['id'])){
          $lastLicense = $lastLicenseID[0]['id'];
      }else{
          $lastLicense = 0;
      }

        $sql_in = "INSERT INTO `games_armors`(`games_id`, `games_armors_categories_id`, `name`, `defense`, `magic_defense`, `hp`, `mp`, `strength`, `magic`, `vit`, `speed`, `metal`, `price`, `games_licenses_id`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $games_armors_categories_id, $data['Armor'], $data['Defense'], $data['MagResist'], $data['HP'], $data['MP'], $data['Str'], $data['MagPwr'], $data['Vit'], $data['Spd'], $data['Metal'], $data['Value'], $lastLicense]);

        $lastEnemyQuery   = $app->Db()->query("SELECT id FROM games_armors ORDER BY id DESC LIMIT 0,1");
        $lastEnemyID = $lastEnemyQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastEnemy = $lastEnemyID[0]['id'];
        //commentToBeDeleted

        
        $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastFile = $lastFileID[0]['id'];

        $url = $data['img'];
        if(!empty($url)){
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
                    $sql_in = "INSERT INTO `games_armors_buy`(`games_armors_id`, `games_locations_id`) 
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
                    $sql_in = "INSERT INTO `games_armors_find`(`games_armors_id`, `games_locations_id`) 
                                    VALUES ($lastEnemy, $lastLocal)";
                    $up  = $app->Db()->prepare($sql_in);
                    $up->execute();
                }
            }
        }
        // }
        // $in->execute(); 
    }
    echo 'executado para game ' . $game . ' - ' . date("Y/m/d H:i:s");