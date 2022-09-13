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
<th style="width:18%">Shield
</th>
<th style="width:10%"><a href="/wiki/Final_Fantasy_XII_stats#Evade" title="Final Fantasy XII stats">Evade</a>
</th>
<th style="width:10%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Evade" title="Final Fantasy XII stats">Mag. Evade.</a>
</th>
<th style="width:16%"><a href="/wiki/Final_Fantasy_XII_elements" title="Final Fantasy XII elements">Element</a>
</th>
<th style="width:10%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:18%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th style="width:18%">License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Leather_Shield_(Final_Fantasy_XII)" title="Leather Shield (Final Fantasy XII)"><span id="Leather_Shield" class="attach">Leather Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/55/LeatherShield-ffxii.png/revision/latest?cb=20130627031114" class="image"><img alt="LeatherShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/55/LeatherShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627031114" decoding="async" width="75" height="75" data-image-name="LeatherShield-ffxii.png" data-image-key="LeatherShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/55/LeatherShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627031114" class=" lazyloaded"></a><br>
</th>
<td>7
</td>
<td>0
</td>
<td>—
</td>
<td>0
</td>
<td>300
</td>
<td><a href="/wiki/License_Board#Shields_1-int" title="License Board">Shields 1</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (Shimmering Horizons)<br><b>Drop:</b> <a href="/wiki/Dire_Rat_(Final_Fantasy_XII)" title="Dire Rat (Final Fantasy XII)">Dire Rat</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Buckler_(Final_Fantasy_XII)" title="Buckler (Final Fantasy XII)"><span id="Buckler" class="attach">Buckler</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/97/Buckler-ffxii.png/revision/latest?cb=20130627032353" class="image"><img alt="Buckler-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/97/Buckler-ffxii.png/revision/latest/scale-to-width-down/67?cb=20130627032353" decoding="async" width="67" height="100" data-image-name="Buckler-ffxii.png" data-image-key="Buckler-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/97/Buckler-ffxii.png/revision/latest/scale-to-width-down/67?cb=20130627032353" class=" lazyloaded"></a><br>
</th>
<td>9
</td>
<td>0
</td>
<td>—
</td>
<td>1
</td>
<td>500
</td>
<td><a href="/wiki/License_Board#Shields_1-int" title="License Board">Shields 1</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Barheim Passage) / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> (After Barheim Passage) / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Op Sector 36, Op Sector 37)<br><b>Drop:</b> <a href="/wiki/Zombie_(Final_Fantasy_XII)" class="mw-redirect" title="Zombie (Final Fantasy XII)">Zombie</a> (Barheim Passage, Tomb of Raithwall - 1%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Gilt Shield</a><br><b>Initial:</b> <a href="/wiki/Ashe_(Final_Fantasy_XII_party_member)" title="Ashe (Final Fantasy XII party member)">Ashe</a>, and <a href="/wiki/Reks_(Final_Fantasy_XII_party_member)" title="Reks (Final Fantasy XII party member)">Reks</a> and <a href="/wiki/Basch_(Final_Fantasy_XII_party_member)" title="Basch (Final Fantasy XII party member)">Basch</a> in the prologue
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bronze_Shield_(Final_Fantasy_XII)" title="Bronze Shield (Final Fantasy XII)"><span id="Bronze_Shield" class="attach">Bronze Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/bf/BronzeShield-ffxii.png/revision/latest?cb=20130627032438" class="image"><img alt="BronzeShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/bf/BronzeShield-ffxii.png/revision/latest/scale-to-width-down/68?cb=20130627032438" decoding="async" width="68" height="100" data-image-name="BronzeShield-ffxii.png" data-image-key="BronzeShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/bf/BronzeShield-ffxii.png/revision/latest/scale-to-width-down/68?cb=20130627032438" class=" lazyloaded"></a><br>
</th>
<td>11
</td>
<td>0
</td>
<td>—
</td>
<td>1
</td>
<td>800
</td>
<td><a href="/wiki/License_Board#Shields_2-int" title="License Board">Shields 2</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ba'Gamnan in Lhusu Mines) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#17" title="Trial Mode">Stage 17</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Ripe_Rampager_(Final_Fantasy_XII)" title="Ripe Rampager (Final Fantasy XII)">Ripe Rampager</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#3" title="Trial Mode">Stage 3</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Round_Shield_(Final_Fantasy_XII)" title="Round Shield (Final Fantasy XII)"><span id="Round_Shield" class="attach">Round Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/e/e7/RoundShield-ffxii.png/revision/latest?cb=20130627030734" class="image"><img alt="RoundShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/e/e7/RoundShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627030734" decoding="async" width="75" height="75" data-image-name="RoundShield-ffxii.png" data-image-key="RoundShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/e/e7/RoundShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627030734" class=" lazyloaded"></a><br>
</th>
<td>13
</td>
<td>0
</td>
<td>—
</td>
<td>1
</td>
<td>1,100
</td>
<td><a href="/wiki/License_Board#Shields_2-int" title="License Board">Shields 2</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After Ondore's Estate) / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> (After Ondore's Estate) / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Platform 1 - Refinery, Central Junction) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Vaddu Strand) / Trial Mode <a href="/wiki/Trial_Mode#37" title="Trial Mode">Stage 37</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Ba%27Gamnan_(Final_Fantasy_XII_boss)" title="Ba'Gamnan (Final Fantasy XII boss)">Ba'Gamnan</a> (First encounter - 3%) / <a href="/wiki/Ripe_Rampager_(Final_Fantasy_XII)" title="Ripe Rampager (Final Fantasy XII)">Ripe Rampager</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#3" title="Trial Mode">Stage 3</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Shell_Shield_(Final_Fantasy_XII)" title="Shell Shield (Final Fantasy XII)"><span id="Shell_Shield" class="attach">Shell Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/44/ShellShield-ffxii.png/revision/latest?cb=20130627030831" class="image"><img alt="ShellShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/44/ShellShield-ffxii.png/revision/latest/scale-to-width-down/66?cb=20130627030831" decoding="async" width="66" height="100" data-image-name="ShellShield-ffxii.png" data-image-key="ShellShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/44/ShellShield-ffxii.png/revision/latest/scale-to-width-down/66?cb=20130627030831" class=" lazyloaded"></a><br>
</th>
<td>5
</td>
<td>0
</td>
<td>—
</td>
<td>2
</td>
<td>(10,000)
</td>
<td><a href="/wiki/License_Board#Shell_Shield-int" title="License Board">Shell Shield</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Shell_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Shell (Final Fantasy XII status effect)">Shell</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Cold Distance) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#A_Scream_from_the_Sky" title="Hunt (Final Fantasy XII)">A Scream from the Sky</a> (<a href="/wiki/Wyvern_Lord" title="Wyvern Lord">Wyvern Lord</a>)<br><b>Steal:</b> <a href="/wiki/Melt_(Final_Fantasy_XII)" title="Melt (Final Fantasy XII)">Melt</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#12" title="Trial Mode">Stage 12</a> / <a href="/wiki/Elder_Wyrm_(Final_Fantasy_XII)" title="Elder Wyrm (Final Fantasy XII)">Elder Wyrm</a> in Trial Mode <a href="/wiki/Trial_Mode#15" title="Trial Mode">Stage 15</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Golden_Shield_(Final_Fantasy_XII)" title="Golden Shield (Final Fantasy XII)"><span id="Golden_Shield" class="attach">Golden Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/99/GoldenShield-ffxii.png/revision/latest?cb=20130627031353" class="image"><img alt="GoldenShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/99/GoldenShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627031353" decoding="async" width="75" height="98" data-image-name="GoldenShield-ffxii.png" data-image-key="GoldenShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/99/GoldenShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627031353" class=" lazyloaded"></a><br>
</th>
<td>15
</td>
<td>0
</td>
<td>—
</td>
<td>0
</td>
<td>2,000
</td>
<td><a href="/wiki/License_Board#Shields_3-int" title="License Board">Shields 3</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> (After defeating Belias) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#47" title="Trial Mode">Stage 47</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Skull_Warrior_(Final_Fantasy_XII)" title="Skull Warrior (Final Fantasy XII)">Skull Warrior</a> (1%)<br><b>Steal:</b> <a href="/wiki/Cultsworn_Lich" title="Cultsworn Lich">Cultsworn Lich</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#9" title="Trial Mode">Stage 9</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Golden Garb</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Ice_Shield_(Final_Fantasy_XII)" title="Ice Shield (Final Fantasy XII)"><span id="Ice_Shield" class="attach">Ice Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/58/IceShield-ffxii.png/revision/latest?cb=20130627031250" class="image"><img alt="IceShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/58/IceShield-ffxii.png/revision/latest/scale-to-width-down/72?cb=20130627031250" decoding="async" width="72" height="100" data-image-name="IceShield-ffxii.png" data-image-key="IceShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/58/IceShield-ffxii.png/revision/latest/scale-to-width-down/72?cb=20130627031250" class=" lazyloaded"></a><br>
</th>
<td>15
</td>
<td>0
</td>
<td>Half: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a>
</td>
<td>0
</td>
<td>2,500
</td>
<td><a href="/wiki/License_Board#Shields_3-int" title="License Board">Shields 3</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> (Southfall Passage) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Karydine Glacier) / <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Mind) / Trial Mode <a href="/wiki/Trial_Mode#57" title="Trial Mode">Stage 57</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Redmaw_(Final_Fantasy_XII)" title="Redmaw (Final Fantasy XII)">Redmaw</a> (Henne Mines - 1%; Stilshrine of Miriam - 5%)<br><b>Steal:</b> <a href="/wiki/Mateus_(Final_Fantasy_XII_boss)" title="Mateus (Final Fantasy XII boss)">Mateus</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#16" title="Trial Mode">Stage 16</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Burnished Protectives</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Flame_Shield_(Final_Fantasy_XII)" title="Flame Shield (Final Fantasy XII)"><span id="Flame_Shield" class="attach">Flame Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/d1/FlameShield-ffxii.png/revision/latest?cb=20130627031726" class="image"><img alt="FlameShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/d/d1/FlameShield-ffxii.png/revision/latest/scale-to-width-down/52?cb=20130627031726" decoding="async" width="52" height="100" data-image-name="FlameShield-ffxii.png" data-image-key="FlameShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/d1/FlameShield-ffxii.png/revision/latest/scale-to-width-down/52?cb=20130627031726" class=" lazyloaded"></a><br>
</th>
<td>15
</td>
<td>0
</td>
<td>Half: <a href="/wiki/Fire_(Final_Fantasy_XII_element)" class="mw-redirect" title="Fire (Final Fantasy XII element)">Fire</a>
</td>
<td>0
</td>
<td>3,200
</td>
<td><a href="/wiki/License_Board#Shields_3-int" title="License Board">Shields 3</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Crossover A) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Head of the Silverflow) / Trial Mode <a href="/wiki/Trial_Mode#68" title="Trial Mode">Stage 68</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Ixtab_(Final_Fantasy_XII)" title="Ixtab (Final Fantasy XII)">Ixtab</a> (3%) / <a href="/wiki/Cultsworn_Lich" title="Cultsworn Lich">Cultsworn Lich</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#9" title="Trial Mode">Stage 9</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Diamond_Shield_(Final_Fantasy_XII)" title="Diamond Shield (Final Fantasy XII)"><span id="Diamond_Shield" class="attach">Diamond Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b6/DiamondShield-ffxii.png/revision/latest?cb=20130627032032" class="image"><img alt="DiamondShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b6/DiamondShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627032032" decoding="async" width="75" height="68" data-image-name="DiamondShield-ffxii.png" data-image-key="DiamondShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b6/DiamondShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627032032" class=" lazyloaded"></a><br>
</th>
<td>18
</td>
<td>0
</td>
<td>—
</td>
<td>0
</td>
<td>3,900
</td>
<td><a href="/wiki/License_Board#Shields_4-int" title="License Board">Shields 4</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Special Op Sector 5) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Icebound Flow) / Trial Mode <a href="/wiki/Trial_Mode#77" title="Trial Mode">Stage 77</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Ichthon_(Final_Fantasy_XII)" title="Ichthon (Final Fantasy XII)">Ichthon</a> (Dalmasca Estersand [The Yoma] - 5%) / <a href="/wiki/Apsara" title="Apsara">Apsara</a> (25%) in Trial Mode <a href="/wiki/Trial_Mode#31" title="Trial Mode">Stage 31</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Platinum_Shield_(Final_Fantasy_XII)" title="Platinum Shield (Final Fantasy XII)"><span id="Platinum_Shield" class="attach">Platinum Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/4f/PlatinumShield-ffxii.png/revision/latest?cb=20130627031012" class="image"><img alt="PlatinumShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/4f/PlatinumShield-ffxii.png/revision/latest/scale-to-width-down/68?cb=20130627031012" decoding="async" width="68" height="100" data-image-name="PlatinumShield-ffxii.png" data-image-key="PlatinumShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/4f/PlatinumShield-ffxii.png/revision/latest/scale-to-width-down/68?cb=20130627031012" class=" lazyloaded"></a><br>
</th>
<td>20
</td>
<td>0
</td>
<td>—
</td>
<td>0
</td>
<td>4,750
</td>
<td><a href="/wiki/License_Board#Shields_4-int" title="License Board">Shields 4</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> (After defeating Vinuskar) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan)<br><b>Treasure:</b> <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Silverflow's End) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Oliphzak Rise) / Trial Mode <a href="/wiki/Trial_Mode#87" title="Trial Mode">Stage 87</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Marilith_(Final_Fantasy_XII)" title="Marilith (Final Fantasy XII)">Marilith</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#34" title="Trial Mode">Stage 34</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Platinum Gear</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Trouble_in_the_Hills" title="Hunt (Final Fantasy XII)">Trouble in the Hills</a> (<a href="/wiki/Atomos_(Final_Fantasy_XII)" title="Atomos (Final Fantasy XII)">Atomos</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Dragon_Shield_(Final_Fantasy_XII)" title="Dragon Shield (Final Fantasy XII)"><span id="Dragon_Shield" class="attach">Dragon Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/c0/DragonShield-ffxii.png/revision/latest?cb=20130627031931" class="image"><img alt="DragonShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/c0/DragonShield-ffxii.png/revision/latest/scale-to-width-down/63?cb=20130627031931" decoding="async" width="63" height="100" data-image-name="DragonShield-ffxii.png" data-image-key="DragonShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/c0/DragonShield-ffxii.png/revision/latest/scale-to-width-down/63?cb=20130627031931" class=" lazyloaded"></a><br>
</th>
<td>23
</td>
<td>0
</td>
<td>Immune: <a href="/wiki/Earth_(Final_Fantasy_XII)" class="mw-redirect" title="Earth (Final Fantasy XII)">Earth</a>
</td>
<td>0
</td>
<td>5,600
</td>
<td><a href="/wiki/License_Board#Shields_4-int" title="License Board">Shields 4</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Broken Sands) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Northern Skirts) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Hakawea Shore) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Sundered Earth) / Trial Mode <a href="/wiki/Trial_Mode#97" title="Trial Mode">Stage 97</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Antlion_(Final_Fantasy_XII)" title="Antlion (Final Fantasy XII)">Antlion</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#44" title="Trial Mode">Stage 44</a><br><b>Poach:</b> <a href="/wiki/Vyraal_(Final_Fantasy_XII)" title="Vyraal (Final Fantasy XII)">Vyraal</a> (5%) in Trial Mode <a href="/wiki/Trial_Mode#65" title="Trial Mode">Stage 65</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Crystal_Shield_(Final_Fantasy_XII)" title="Crystal Shield (Final Fantasy XII)"><span id="Crystal_Shield" class="attach">Crystal Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/6e/CrystalShield-ffxii.png/revision/latest?cb=20130627032308" class="image"><img alt="CrystalShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/6e/CrystalShield-ffxii.png/revision/latest/scale-to-width-down/64?cb=20130627032308" decoding="async" width="64" height="100" data-image-name="CrystalShield-ffxii.png" data-image-key="CrystalShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/6e/CrystalShield-ffxii.png/revision/latest/scale-to-width-down/64?cb=20130627032308" class=" lazyloaded"></a><br>
</th>
<td>25
</td>
<td>10
</td>
<td>—
</td>
<td>0
</td>
<td>6,360
</td>
<td><a href="/wiki/License_Board#Shields_5-int" title="License Board">Shields 5</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Cape Tialan) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Sundered Earth)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Genji_Shield_(Final_Fantasy_XII)" title="Genji Shield (Final Fantasy XII)"><span id="Genji_Shield" class="attach">Genji Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b7/GenjiShield-ffxii.png/revision/latest?cb=20130627031608" class="image"><img alt="GenjiShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b7/GenjiShield-ffxii.png/revision/latest/scale-to-width-down/71?cb=20130627031608" decoding="async" width="71" height="100" data-image-name="GenjiShield-ffxii.png" data-image-key="GenjiShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b7/GenjiShield-ffxii.png/revision/latest/scale-to-width-down/71?cb=20130627031608" class=" lazyloaded"></a><br>
</th>
<td>30
</td>
<td>5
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
<td colspan="6" style="text-align:left"><b>Steal:</b> <a href="/wiki/Gilgamesh_(Final_Fantasy_XII_boss)" title="Gilgamesh (Final Fantasy XII boss)">Gilgamesh</a> (First encounter - after switching weapons twice - 10%) / <a href="/wiki/Deathgaze_(Final_Fantasy_XII)" title="Deathgaze (Final Fantasy XII)">Deathgaze</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#65" title="Trial Mode">Stage 65</a> / <a href="/wiki/Enkidu_(Final_Fantasy_XII)" title="Enkidu (Final Fantasy XII)">Enkidu</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#94" title="Trial Mode">Stage 94</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Kaiser_Shield_(Final_Fantasy_XII)" title="Kaiser Shield (Final Fantasy XII)"><span id="Kaiser_Shield" class="attach">Kaiser Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/c5/KaiserShield-ffxii.png/revision/latest?cb=20130627031206" class="image"><img alt="KaiserShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/c5/KaiserShield-ffxii.png/revision/latest/scale-to-width-down/45?cb=20130627031206" decoding="async" width="45" height="100" data-image-name="KaiserShield-ffxii.png" data-image-key="KaiserShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/c5/KaiserShield-ffxii.png/revision/latest/scale-to-width-down/45?cb=20130627031206" class=" lazyloaded"></a><br>
</th>
<td>27
</td>
<td>0
</td>
<td>—
</td>
<td>2
</td>
<td>7,000
</td>
<td><a href="/wiki/License_Board#Shields_5-int" title="License Board">Shields 5</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (Ice Field of Clearsight)<br><b>Drop:</b> <a href="/wiki/Pallicant" title="Pallicant">Pallicant</a> (5%) in <a href="/wiki/Trial_Mode" title="Trial Mode">Trial Mode</a> <a href="/wiki/Trial_Mode#43" title="Trial Mode">Stage 43</a><br><b>Steal:</b> <a href="/wiki/Forbidden_(Final_Fantasy_XII)" title="Forbidden (Final Fantasy XII)">Forbidden</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Aegis_Shield_(Final_Fantasy_XII)" title="Aegis Shield (Final Fantasy XII)"><span id="Aegis_Shield" class="attach">Aegis Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/03/AegisShield-ffxii.png/revision/latest?cb=20130627032513" class="image"><img alt="AegisShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/03/AegisShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627032513" decoding="async" width="75" height="81" data-image-name="AegisShield-ffxii.png" data-image-key="AegisShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/03/AegisShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627032513" class=" lazyloaded"></a><br>
</th>
<td>13
</td>
<td>50
</td>
<td>—
</td>
<td>2
</td>
<td>(9,600)
</td>
<td><a href="/wiki/License_Board#Shields_6-int" title="License Board">Shields 6</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><br><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield) / <a href="/wiki/Giruvegan" title="Giruvegan">Giruvegan</a> (The Aadha Water-Steps)<br><b>Drop:</b> <a href="/wiki/Pandora_(Final_Fantasy_XII)" title="Pandora (Final Fantasy XII)">Pandora</a> (Necrohol of Nabudis - 1%)<br><b>Steal:</b> <a href="/wiki/Pandora_(Final_Fantasy_XII)" title="Pandora (Final Fantasy XII)">Pandora</a> (Lhusu Mines - 3%) / <a href="/wiki/Deathgaze_(Final_Fantasy_XII)" title="Deathgaze (Final Fantasy XII)">Deathgaze</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#65" title="Trial Mode">Stage 65</a> / <a href="/wiki/Disma" title="Disma">Disma</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#88" title="Trial Mode">Stage 88</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Get_My_Stuff_Back!" title="Hunt (Final Fantasy XII)">Get My Stuff Back!</a> (<a href="/wiki/Vyraal_(Final_Fantasy_XII)" title="Vyraal (Final Fantasy XII)">Vyraal</a>)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Demon_Shield_(Final_Fantasy_XII)" title="Demon Shield (Final Fantasy XII)"><span id="Demon_Shield" class="attach">Demon Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/73/DemonShield-ffxii.png/revision/latest?cb=20130627032143" class="image"><img alt="DemonShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/73/DemonShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627032143" decoding="async" width="75" height="87" data-image-name="DemonShield-ffxii.png" data-image-key="DemonShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/73/DemonShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627032143" class=" lazyloaded"></a><br>
</th>
<td>40
</td>
<td>0
</td>
<td>Absorb: <a href="/wiki/Dark_(Final_Fantasy_XII_element)" class="mw-redirect" title="Dark (Final Fantasy XII element)">Dark</a>
</td>
<td>2
</td>
<td>(10,100)
</td>
<td><a href="/wiki/License_Board#Shields_6-int" title="License Board">Shields 6</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Ravel - 1st Flight)<br><b>Drop:</b> <a href="/wiki/Abysteel_(Final_Fantasy_XII)" title="Abysteel (Final Fantasy XII)">Abysteel</a> (Henne Mines - 1%)<br><b>Steal:</b> <a href="/wiki/Abysteel_(Final_Fantasy_XII)" title="Abysteel (Final Fantasy XII)">Abysteel</a> (Lhusu Mines, Sochen Cave Palace - 3%) / <a href="/wiki/Vyraal_(Final_Fantasy_XII)" title="Vyraal (Final Fantasy XII)">Vyraal</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#65" title="Trial Mode">Stage 65</a> / <a href="/wiki/Disma" title="Disma">Disma</a> and <a href="/wiki/Evil_Spirit_(Final_Fantasy_XII)" title="Evil Spirit (Final Fantasy XII)">Evil Spirit</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#88" title="Trial Mode">Stage 88</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Forbidding Shield</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#The_Child_Snatcher" title="Hunt (Final Fantasy XII)">The Child Snatcher</a> (<a href="/wiki/Diabolos_(Final_Fantasy_XII)" title="Diabolos (Final Fantasy XII)">Diabolos</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Venetian_Shield_(Final_Fantasy_XII)" title="Venetian Shield (Final Fantasy XII)"><span id="Venetian_Shield" class="attach">Venetian Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/6b/VenetianShield-ffxii.png/revision/latest?cb=20130627030614" class="image"><img alt="VenetianShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/6b/VenetianShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627030614" decoding="async" width="75" height="84" data-image-name="VenetianShield-ffxii.png" data-image-key="VenetianShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/6b/VenetianShield-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627030614" class=" ls-is-cached lazyloaded"></a><br>
</th>
<td>25
</td>
<td>25
</td>
<td>Weak: <a href="/wiki/Lightning_(Final_Fantasy_XII)" class="mw-redirect" title="Lightning (Final Fantasy XII)">Lightning</a>
</td>
<td>0
</td>
<td>(13,800)
</td>
<td><a href="/wiki/License_Board#Shields_7-int" title="License Board">Shields 7</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Brilliant Shield</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Zodiac_Escutcheon_(Final_Fantasy_XII)" title="Zodiac Escutcheon (Final Fantasy XII)"><span id="Zodiac_Escutcheon" class="attach">Zodiac Escutcheon</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/42/ZodiacEscutcheon-ffxii.png/revision/latest?cb=20130627030526" class="image"><img alt="ZodiacEscutcheon-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/42/ZodiacEscutcheon-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627030526" decoding="async" width="75" height="93" data-image-name="ZodiacEscutcheon-ffxii.png" data-image-key="ZodiacEscutcheon-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/42/ZodiacEscutcheon-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130627030526" class=" ls-is-cached lazyloaded"></a><br>
</th>
<td>75
</td>
<td>45
</td>
<td>Immune: <a href="/wiki/Lightning_(Final_Fantasy_XII)" class="mw-redirect" title="Lightning (Final Fantasy XII)">Lightning</a>
</td>
<td>2
</td>
<td>(40,000)
</td>
<td><a href="/wiki/License_Board#Zodiac_Escutcheon" title="License Board">Zodiac Escutcheon</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Sochen_Cave_Palace" title="Sochen Cave Palace">Sochen Cave Palace</a> (Hall of the Wroth God)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Ensanguined_Shield_(Final_Fantasy_XII)" title="Ensanguined Shield (Final Fantasy XII)"><span id="Ensanguined_Shield" class="attach">Ensanguined Shield</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b2/EnsanguinedShield-ffxii.png/revision/latest?cb=20130627031845" class="image"><img alt="EnsanguinedShield-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b2/EnsanguinedShield-ffxii.png/revision/latest/scale-to-width-down/65?cb=20130627031845" decoding="async" width="65" height="100" data-image-name="EnsanguinedShield-ffxii.png" data-image-key="EnsanguinedShield-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b2/EnsanguinedShield-ffxii.png/revision/latest/scale-to-width-down/65?cb=20130627031845" class=" ls-is-cached lazyloaded"></a><br>
</th>
<td>90
</td>
<td>0
</td>
<td>—
</td>
<td>0
</td>
<td>(0)
</td>
<td><a href="/wiki/License_Board#Ensanguined_Shield-int" title="License Board">Ensanguined Shield</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Poison_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Poison (Final Fantasy XII status effect)">Poison</a>, <a href="/wiki/Sap_(Final_Fantasy_XII)" class="mw-redirect" title="Sap (Final Fantasy XII)">Sap</a>, and <a href="/wiki/Slow_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Slow (Final Fantasy XII status effect)">Slow</a>
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Cloister of the Highborn)<br><b>Steal:</b> <a href="/wiki/Disma" title="Disma">Disma</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#88" title="Trial Mode">Stage 88</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Gendarme_(Final_Fantasy_XII)" title="Gendarme (Final Fantasy XII)"><span id="Gendarme" class="attach">Gendarme</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/cd/Gendarme_FFXII_screenshot.png/revision/latest?cb=20190120212634" class="image"><img alt="Gendarme FFXII screenshot.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/cd/Gendarme_FFXII_screenshot.png/revision/latest/scale-to-width-down/75?cb=20190120212634" decoding="async" width="75" height="89" data-image-name="Gendarme FFXII screenshot.png" data-image-key="Gendarme_FFXII_screenshot.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/cd/Gendarme_FFXII_screenshot.png/revision/latest/scale-to-width-down/75?cb=20190120212634" class=" ls-is-cached lazyloaded"></a>
</th>
<td>90
</td>
<td>90
</td>
<td>Absorb: All
</td>
<td>1
</td>
<td>(0)
</td>
<td>—
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Special Properties:</b> Invisible
</td></tr>
<tr>
<td colspan="6" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Crystal Peak)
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
            $_img_ex = explode('</span></a><br><a href="', $tr);

            if(isset($_img_ex[1])){
                $_img = explode('"', $_img_ex[1])[0];
            }else{
                $_img = '';
            }            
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
          if(isset($info[5]) && !empty($info[5])){
            preg_match_all('!\d+!', trim(strip_tags($info[5])), $custo);
            $custo = implode('', $custo[0]);
          }else{
            $custo = '';
          }
          $resultado[$k][$c] = [
            'img' => '',
            'img2' => explode('/revision', $_img)[0],
            'Armor' => trim(strip_tags($_title)),
            // 'Defense' => $info['1'],
            'MagResist' => 0,
            'HP' => 0,
            'MP' => 0,
            'Str' => 0,
            'MagPwr' => 0,
            'Vit' => 0,
            'Spd' => 0,
            'Evade' => $info['1'],
            'Mag.Evade' => $info['2'],
            'Element' => $info['3'],
            'Metal' => $info['4'],
            'Value' => $custo,
            'License' => $info['6']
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
          return 7;
          // return 16;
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
          return 'https://jegged.com/img/Games/Final-Fantasy-XII/Layout/Icon/Shield.png';
          // return 'https://jegged.com/img/Games/Final-Fantasy-XII/Layout/Icon/Light-Helm.png';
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

        $sql_in = "INSERT INTO `games_armors`(`games_id`, `games_armors_categories_id`, `name`, `evade`, `magic_evade`, `defense`, `magic_defense`, `hp`, `mp`, `strength`, `magic`, `vit`, `speed`, `metal`, `price`, `games_licenses_id`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $data['category'], $data['Armor'],$data['Evade'],$data['Mag.Evade'], 0, $data['MagResist'], $data['HP'], $data['MP'], $data['Str'], $data['MagPwr'], $data['Vit'], $data['Spd'], $data['Metal'], $data['Value'], $lastLicense]);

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
        $url = $data['img2'];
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

          $sql_update = "UPDATE `games_armors` SET image = $lastFile WHERE id = $lastEnemy";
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