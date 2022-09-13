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
<th rowspan="2"><a href="/wiki/Leather_Cap_(Final_Fantasy_XII)" title="Leather Cap (Final Fantasy XII)"><span id="Leather_Cap" class="attach">Leather Cap</span></a>
</th>
<td>4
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a><br><b>Initial:</b> <a href="/wiki/Vaan" title="Vaan">Vaan</a> and <a href="/wiki/Reks_(Final_Fantasy_XII_party_member)" title="Reks (Final Fantasy XII party member)">Reks</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Headgear_(Final_Fantasy_XII)" title="Headgear (Final Fantasy XII)"><span id="Headgear" class="attach">Headgear</span></a>
</th>
<td>5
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> (After Barheim Passage) / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Nalbina_Dungeons" title="Nalbina Dungeons">Nalbina Dungeons</a> (The Black Watch)<br><b>Poach:</b> <a href="/wiki/Giza_Rabbit" title="Giza Rabbit">Giza Rabbit</a> (5%)<br><b>Initial:</b> <a href="/wiki/Balthier_(Final_Fantasy_XII_party_member)" title="Balthier (Final Fantasy XII party member)">Balthier</a> and <a href="/wiki/Fran_(Final_Fantasy_XII_party_member)" title="Fran (Final Fantasy XII party member)">Fran</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Headguard_(Final_Fantasy_XII)" title="Headguard (Final Fantasy XII)"><span id="Headguard" class="attach">Headguard</span></a>
</th>
<td>6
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Barheim Passage) / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Special Op Sector 3)<br><b>Drop:</b> <a href="/wiki/Urstrix_(Final_Fantasy_XII)" title="Urstrix (Final Fantasy XII)">Urstrix</a> (1%)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Wolf_in_the_Waste" title="Hunt (Final Fantasy XII)">Wolf in the Waste</a> (<a href="/wiki/Thextera_(Final_Fantasy_XII)" title="Thextera (Final Fantasy XII)">Thextera</a>)<br><b>Trial Mode:</b> <a href="/wiki/Trial_Mode#1" title="Trial Mode">Stage 1</a> &amp; <a href="/wiki/Trial_Mode#2" title="Trial Mode">2</a> treasure with Diamond Armlet
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Leather_Headgear_(Final_Fantasy_XII)" title="Leather Headgear (Final Fantasy XII)"><span id="Leather_Headgear" class="attach">Leather Headgear</span></a>
</th>
<td>8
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Transitway 1) / Trial Mode <a href="/wiki/Trial_Mode#11" title="Trial Mode">Stage 11</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Tiny_Mimic" title="Tiny Mimic">Tiny Mimic</a> (5%) / <a href="/wiki/Tiny_Bug" title="Tiny Bug">Tiny Bug</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Assorted Leathers</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Horned_Hat_(Final_Fantasy_XII)" title="Horned Hat (Final Fantasy XII)"><span id="Horned_Hat" class="attach">Horned Hat</span></a>
</th>
<td>10
</td>
<td>+50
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
<td>700
</td>
<td><a href="/wiki/License_Board#Light_Armor_3-int" title="License Board">Light Armor 3</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#21" title="Trial Mode">Stage 21</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Suriander_(Final_Fantasy_XII)" title="Suriander (Final Fantasy XII)">LV.8–9 Suriander</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Balaclava_(Final_Fantasy_XII)" title="Balaclava (Final Fantasy XII)"><span id="Balaclava" class="attach">Balaclava</span></a>
</th>
<td>12
</td>
<td>+90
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
<td>1,000
</td>
<td><a href="/wiki/License_Board#Light_Armor_4-int" title="License Board">Light Armor 4</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ondore's Estate) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ondore's Estate) / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Demesne of the Sandqueen) / Trial Mode <a href="/wiki/Trial_Mode#31" title="Trial Mode">Stage 31</a> (with Diamond Armlet)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Marauder_in_the_Mines" title="Hunt (Final Fantasy XII)">Marauder in the Mines</a> (<a href="/wiki/Nidhogg_(Final_Fantasy_XII)" title="Nidhogg (Final Fantasy XII)">Nidhogg</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Soldier%27s_Cap" title="Soldier's Cap"><span id="Soldier's_Cap" class="attach">Soldier's Cap</span></a>
</th>
<td>14
</td>
<td>+110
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After defeating Belias) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Central Junction) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Simoon Bluff) / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> (Northfall Passage) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Vaddu Strand) / Trial Mode <a href="/wiki/Trial_Mode#41" title="Trial Mode">Stage 41</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Great_Tortoise_(Final_Fantasy_XII)" title="Great Tortoise (Final Fantasy XII)">Great Tortoise</a> (3%) / <a href="/wiki/Adamantitan_(Final_Fantasy_XII)" title="Adamantitan (Final Fantasy XII)">Adamantitan</a> (Barheim Passage - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Green_Beret_(Final_Fantasy_XII)" title="Green Beret (Final Fantasy XII)"><span id="Green_Beret" class="attach">Green Beret</span></a>
</th>
<td>16
</td>
<td>+130
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+3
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Rains</a> (Warrior's Wash) / <a href="/wiki/Ozmone_Plain" title="Ozmone Plain">Ozmone Plain</a> (The Shred) / Trial Mode <a href="/wiki/Trial_Mode#51" title="Trial Mode">Stage 51</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Hyena_(Final_Fantasy_XII)" title="Hyena (Final Fantasy XII)">Hyena</a> (Giza Plains - The Rains - 5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Red_Cap_(Final_Fantasy_XII)" title="Red Cap (Final Fantasy XII)"><span id="Red_Cap" class="attach">Red Cap</span></a><br>
</th>
<td>19
</td>
<td>+150
</td>
<td>—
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
<td>0
</td>
<td>2,500
</td>
<td><a href="/wiki/License_Board#Light_Armor_5-int" title="License Board">Light Armor 5</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Golmore_Jungle_(Final_Fantasy_XII)" title="Golmore Jungle (Final Fantasy XII)">Golmore Jungle</a> (The Needlebrake) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Head of the Silverflow) / Trial Mode <a href="/wiki/Trial_Mode#60" title="Trial Mode">Stage 60</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Hellhound_(Final_Fantasy_XII)" title="Hellhound (Final Fantasy XII)">Hellhound</a> (1%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Matching Reds</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Headband_(Final_Fantasy_XII)" title="Headband (Final Fantasy XII)"><span id="Headband" class="attach">Headband</span></a><br>
</th>
<td>22
</td>
<td>+170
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Special Op Sector 5) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Icebound Flow) / Trial Mode <a href="/wiki/Trial_Mode#71" title="Trial Mode">Stage 71</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Slaven_Warder" title="Slaven Warder">Slaven Warder</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Monk's Garb</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Pirate_Hat_(Final_Fantasy_XII)" title="Pirate Hat (Final Fantasy XII)"><span id="Pirate_Hat" class="attach">Pirate Hat</span></a>
</th>
<td>25
</td>
<td>+230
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
<td>4,000
</td>
<td><a href="/wiki/License_Board#Light_Armor_6-int" title="License Board">Light Armor 6</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> (After defeating Vinuskar) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan)<br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#81" title="Trial Mode">Stage 81</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Facer_(Final_Fantasy_XII)" title="Facer (Final Fantasy XII)">Facer</a> (3%) / <a href="/wiki/Ring_Wyrm" title="Ring Wyrm">Ring Wyrm</a> (10%) Trial Mode <a href="/wiki/Trial_Mode#18" title="Trial Mode">Stage 18</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Goggle_Mask_(Final_Fantasy_XII)" title="Goggle Mask (Final Fantasy XII)"><span id="Goggle_Mask" class="attach">Goggle Mask</span></a>
</th>
<td>28
</td>
<td>+270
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
<td colspan="11" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Blind_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Blind (Final Fantasy XII status effect)">Blind</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Uazcuff Hills) / Trial Mode <a href="/wiki/Trial_Mode#91" title="Trial Mode">Stage 91</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Dragon_Aevis_(Final_Fantasy_XII)" title="Dragon Aevis (Final Fantasy XII)">Dragon Aevis</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Adamant_Hat_(Final_Fantasy_XII)" title="Adamant Hat (Final Fantasy XII)"><span id="Adamant_Hat" class="attach">Adamant Hat</span></a>
</th>
<td>31
</td>
<td>+310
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Salikawood_(Final_Fantasy_XII)" title="Salikawood (Final Fantasy XII)">Salikawood</a> (Piebald Path) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Mauleia Strand) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Realm of the Elder Dream)<br><b>Steal:</b> <a href="/wiki/Malboro_Overking" title="Malboro Overking">Malboro Overking</a> (Tchita Uplands - 3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Light &amp; Sturdy Garb</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Officer%27s_Hat_(Final_Fantasy_XII)" title="Officer's Hat (Final Fantasy XII)"><span id="Officer's_Hat" class="attach">Officer's Hat</span></a>
</th>
<td>34
</td>
<td>+350
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+3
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Realm of the Elder Dream)<br><b>Drop:</b> <a href="/wiki/Silicon_Tortoise" title="Silicon Tortoise">Silicon Tortoise</a> (Zertinan Caverns - 1%)<br><b>Steal:</b> <a href="/wiki/Silicon_Tortoise" title="Silicon Tortoise">Silicon Tortoise</a> (Giza Plains - The Rains - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Chakra_Band_(Final_Fantasy_XII)" title="Chakra Band (Final Fantasy XII)"><span id="Chakra_Band" class="attach">Chakra Band</span></a>
</th>
<td>37
</td>
<td>+390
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (Ice Field of Clearsight) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Hall of Effulgent Light)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Emboldening Arms</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Thief%27s_Cap_(Final_Fantasy_XII)" title="Thief's Cap (Final Fantasy XII)"><span id="Thief's_Cap" class="attach">Thief's Cap</span></a>
</th>
<td>40
</td>
<td>+460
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
<td colspan="11" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Kabonii Jilaam Avaa)<br><b>Steal:</b> <a href="/wiki/Ahriman_(Final_Fantasy_XII)" title="Ahriman (Final Fantasy XII)">Ahriman</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#29" title="Trial Mode">Stage 29</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Gigas_Hat_(Final_Fantasy_XII)" title="Gigas Hat (Final Fantasy XII)"><span id="Gigas_Hat" class="attach">Gigas Hat</span></a>
</th>
<td>43
</td>
<td>+530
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
<td colspan="11" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> (After obtaining the Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (Echoes from Time's Garden)<br><b>Steal:</b> <a href="/wiki/Dead_Bones" title="Dead Bones">Dead Bones</a> (Barheim Passage - 3%) / <a href="/wiki/Killer_Mantis_(Final_Fantasy_XII)" title="Killer Mantis (Final Fantasy XII)">Killer Mantis</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Gigas Gear</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Chaperon_(Final_Fantasy_XII)" title="Chaperon (Final Fantasy XII)"><span id="Chaperon" class="attach">Chaperon</span></a>
</th>
<td>46
</td>
<td>+600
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
<td colspan="11" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Ravel - 2nd Flight)<br><b>Steal:</b> <a href="/wiki/Cassie_(Final_Fantasy_XII)" title="Cassie (Final Fantasy XII)">Cassie</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Crown_of_Laurels_(Final_Fantasy_XII)" title="Crown of Laurels (Final Fantasy XII)"><span id="Crown_of_Laurels" class="attach">Crown of Laurels</span></a>
</th>
<td>49
</td>
<td>+680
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
<td>(14,500)
</td>
<td><a href="/wiki/License_Board#Light_Armor_11-int" title="License Board">Light Armor 11</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Sirhru Phullam Udiipratii)<br><b>Drop:</b> <a href="/wiki/Crusader_(Final_Fantasy_XII)" title="Crusader (Final Fantasy XII)">Crusader</a> (5%)<br><b>Steal:</b> <a href="/wiki/Reaper_(Final_Fantasy_XII)" title="Reaper (Final Fantasy XII)">Reaper</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#54" title="Trial Mode">Stage 54</a><br><b>Poach:</b> <a href="/wiki/Apsara" title="Apsara">Apsara</a> (5%) in Trial Mode <a href="/wiki/Trial_Mode#31" title="Trial Mode">Stage 31</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Nature's Armory</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Renewing_Morion" class="mw-disambig" title="Renewing Morion"><span id="Renewing_Morion" class="attach">Renewing Morion</span></a>
</th>
<td>52
</td>
<td>+370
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
<td>—
</td>
<td>0
</td>
<td>(16,000)
</td>
<td><a href="/wiki/License_Board#Light_Armor_12-int" title="License Board">Light Armor 12</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Regen_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Regen (Final Fantasy XII status effect)">Regen</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 11) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield)<br><b>Drop:</b> <a href="/wiki/Nightwalker_(Final_Fantasy_XII)" title="Nightwalker (Final Fantasy XII)">Nightwalker</a> (5%)<br><b>Steal:</b> <a href="/wiki/Pylraster_(Final_Fantasy_XII)" title="Pylraster (Final Fantasy XII)">Pylraster</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#85" title="Trial Mode">Stage 85</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Dueling_Mask_(Final_Fantasy_XII)" title="Dueling Mask (Final Fantasy XII)"><span id="Dueling_Mask" class="attach">Dueling Mask</span></a>
</th>
<td>55
</td>
<td>+800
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
<td>(20,000)
</td>
<td><a href="/wiki/License_Board#Light_Armor_13-int" title="License Board">Light Armor 13</a>
</td></tr>
<tr>
<td colspan="11" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Phase 2 Dig) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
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
          if(isset($info[10]) && !empty($info[10])){
            preg_match_all('!\d+!', trim(strip_tags($info[10])), $custo);
            $custo = implode('', $custo[0]);
          }else{
            $custo = '';
          }
          $resultado[$k][$c] = [
            'img' => '',
            'Armor' => trim(strip_tags($_title)),
            // 'Defense' => $info['1'],
            'MagResist' => $info['1'],
            'HP' => ($info['2'] !==  '—' ? substr($info['2'], 1) : 0),
            'MP' => ($info['3'] !==  '—' ? substr($info['3'], 1) : 0),
            'Str' => ($info['4'] !==  '—' ? substr($info['4'], 1) : 0),
            'MagPwr' => ($info['5'] !==  '—' ? substr($info['5'], 1) : 0),
            'Vit' => ($info['6'] !==  '—' ? substr($info['6'], 1) : 0),
            'Spd' => ($info['7'] !==  '—' ? substr($info['7'], 1) : 0),
            'Element' => $info['8'],
            'Metal' => $info['9'],
            'Value' => $custo,
            'License' => $info['11']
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
          return 16;
          // return 17;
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
          return 'https://jegged.com/img/Games/Final-Fantasy-XII/Layout/Icon/Light-Helm.png';
          // return 'https://jegged.com/img/Games/Final-Fantasy-XII/Layout/Icon/Light-Armor.png';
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
        $up->execute([$game, $data['category'], $data['Armor'], 0, $data['MagResist'], $data['HP'], $data['MP'], $data['Str'], $data['MagPwr'], $data['Vit'], $data['Spd'], $data['Metal'], $data['Value'], $lastLicense]);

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