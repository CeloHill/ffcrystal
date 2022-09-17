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
<th width="18%">Accessory
</th>
<th width="5%"><a href="/wiki/Final_Fantasy_XII_stats#Defense" title="Final Fantasy XII stats">Defense</a>
</th>
<th width="5%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Resist" title="Final Fantasy XII stats">Mag. Resist</a>
</th>
<th width="4%"><a href="/wiki/Final_Fantasy_XII_stats#HP" title="Final Fantasy XII stats">HP</a>
</th>
<th width="4%"><a href="/wiki/Final_Fantasy_XII_stats#MP" title="Final Fantasy XII stats">MP</a>
</th>
<th width="4%"><a href="/wiki/Final_Fantasy_XII_stats#Strength" title="Final Fantasy XII stats">Str.</a>
</th>
<th width="4%"><a href="/wiki/Final_Fantasy_XII_stats#Magick_Power" title="Final Fantasy XII stats">Mag. Pwr.</a>
</th>
<th width="4%"><a href="/wiki/Final_Fantasy_XII_stats#Vitality" title="Final Fantasy XII stats">Vit.</a>
</th>
<th width="4%"><a href="/wiki/Final_Fantasy_XII_stats#Speed" title="Final Fantasy XII stats">Spd.</a>
</th>
<th width="17%"><a href="/wiki/Final_Fantasy_XII_elements" title="Final Fantasy XII elements">Element</a>
</th>
<th width="5%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th width="8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th width="18%">License
</th></tr>
<tr>
<th rowspan="3"><a href="/wiki/Bangle_(Final_Fantasy_XII)" title="Bangle (Final Fantasy XII)"><span id="Bangle" class="attach">Bangle</span></a>
</th>
<td>0
</td>
<td>0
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
<td>—
</td>
<td>0
</td>
<td>500
</td>
<td><a href="/wiki/License_Board#Accessories_2-int" title="License Board">Accessories 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Libra_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Libra (Final Fantasy XII status effect)">Libra</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Banks of the Nebra, Broken Sands) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Frozen Brook) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Sundered Earth) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Ravel - 3rd Flight) / Trial Mode <a href="/wiki/Trial_Mode#8" title="Trial Mode">Stage 8</a> &amp; <a href="/wiki/Trial_Mode#30" title="Trial Mode">30</a> (with Diamond Armlet)<br><b>Sidequest:</b> <a href="/wiki/Pilika" title="Pilika">Pilika's Diary</a><br><b>Initial:</b> <a href="/wiki/Ashe_(Final_Fantasy_XII_party_member)" title="Ashe (Final Fantasy XII party member)">Ashe</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Berserker_Bracers" title="Berserker Bracers"><span id="Berserker_Bracers" class="attach">Berserker Bracers</span></a>
</th>
<td>2
</td>
<td>0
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
<td>—
</td>
<td>0
</td>
<td>(800)
</td>
<td><a href="/wiki/License_Board#Accessories_13-int" title="License Board">Accessories 13</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Berserk_(status)" title="Berserk (status)">Berserk</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Broken Sands) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (They Who Thirst Not) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Umbra - South) / Trial Mode <a href="/wiki/Trial_Mode#64" title="Trial Mode">Stage 64</a> &amp; <a href="/wiki/Trial_Mode#75" title="Trial Mode">75</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Werewolf_(Final_Fantasy_XII)" title="Werewolf (Final Fantasy XII)">Werewolf</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#5" title="Trial Mode">Stage 5</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Ruby_Ring_(Final_Fantasy_XII)" title="Ruby Ring (Final Fantasy XII)"><span id="Ruby_Ring" class="attach">Ruby Ring</span></a>
</th>
<td>0
</td>
<td>0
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
<td>—
</td>
<td>0
</td>
<td>(8,000)
</td>
<td><a href="/wiki/License_Board#Accessories_15-int" title="License Board">Accessories 15</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Reflect_(status)" title="Reflect (status)">Reflect</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Prescience) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (They Who Thirst Not) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Abyssal - North) / Trial Mode <a href="/wiki/Trial_Mode#78" title="Trial Mode">Stage 78</a> &amp; <a href="/wiki/Trial_Mode#91" title="Trial Mode">91</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Judge_Bergan_(boss)" title="Judge Bergan (boss)">Judge Bergan</a> (10%)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Bubble_Belt" title="Bubble Belt"><span id="Bubble_Belt" class="attach">Bubble Belt</span></a>
</th>
<td>0
</td>
<td>0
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
<td>—
</td>
<td>0
</td>
<td>(18,000)
</td>
<td><a href="/wiki/License_Board#Accessories_17-int" title="License Board">Accessories 17</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Bubble_(status)" title="Bubble (status)">Bubble</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Crossover C) / <a href="/wiki/Feywood" title="Feywood">Feywood</a> (Ice Field of Clearsight) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Abyssal - North)<br><b>Steal:</b> <a href="/wiki/Trickster_(Final_Fantasy_XII)" title="Trickster (Final Fantasy XII)">Trickster</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#58" title="Trial Mode">Stage 58</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Chain-link Belt</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Marks_2" title="Hunt (Final Fantasy XII)">Antlion Infestation</a> (<a href="/wiki/Antlion_(Final_Fantasy_XII)" title="Antlion (Final Fantasy XII)">Antlion</a>)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Winged_Boots_(Final_Fantasy_XII)" title="Winged Boots (Final Fantasy XII)"><span id="Winged_Boots" class="attach">Winged Boots</span></a>
</th>
<td>0
</td>
<td>0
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
<td>+5
</td>
<td>—
</td>
<td>0
</td>
<td>500
</td>
<td><a href="/wiki/License_Board#Accessories_19-int" title="License Board">Accessories 19</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Float_(status)" title="Float (status)">Float</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> Clan Provisioner (High Guardian)<br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#69" title="Trial Mode">Stage 69</a> &amp; <a href="/wiki/Trial_Mode#88" title="Trial Mode">88</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Shield_Wyrm" title="Shield Wyrm">Shield Wyrm</a> (Cerobi Steppe - 3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Feathered Boots</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Hermes_Sandals_(Final_Fantasy_XII)" title="Hermes Sandals (Final Fantasy XII)"><span id="Hermes_Sandals" class="attach">Hermes Sandals</span></a>
</th>
<td>0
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
<td>0
</td>
<td>(20,000)
</td>
<td><a href="/wiki/License_Board#Accessories_20-int" title="License Board">Accessories 20</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Haste_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Haste (Final Fantasy XII status effect)">Haste</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Labyrinth) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Abyssal - North) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Hall of Effulgent Light) / Trial Mode <a href="/wiki/Trial_Mode#90" title="Trial Mode">Stage 90</a> &amp; <a href="/wiki/Trial_Mode#97" title="Trial Mode">97</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Necrophobe_(Final_Fantasy_XII)" title="Necrophobe (Final Fantasy XII)">Necrophobe</a> (3%) / <a href="/wiki/C%C3%BAchulainn_(Final_Fantasy_XII_boss)" title="Cúchulainn (Final Fantasy XII boss)">Cúchulainn</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#41" title="Trial Mode">Stage 41</a> / <a href="/wiki/Trickster_(Final_Fantasy_XII)" title="Trickster (Final Fantasy XII)">Trickster</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#57" title="Trial Mode">Stage 57</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Wind Walkers</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Ring_of_Renewal_(Final_Fantasy_XII)" title="Ring of Renewal (Final Fantasy XII)"><span id="Ring_of_Renewal" class="attach">Ring of Renewal</span></a>
</th>
<td>6
</td>
<td>5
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
<td>—
</td>
<td>0
</td>
<td>(18,000)
</td>
<td><a href="/wiki/License_Board#Accessories_22-int" title="License Board">Accessories 22</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: <a href="/wiki/Regen_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Regen (Final Fantasy XII status effect)">Regen</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Uldobi Phullam Udiipraa) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Penumbra - South)<br><b>Steal:</b> <a href="/wiki/Shield_Wyrm" title="Shield Wyrm">Shield Wyrm</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#67" title="Trial Mode">Stage 67</a><br><b>Poach:</b> <a href="/wiki/Deadly_Nightshade_(Final_Fantasy_XII)" title="Deadly Nightshade (Final Fantasy XII)">Deadly Nightshade</a> (5%)<br><b>Sidequest:</b> <a href="/wiki/Skyferry#Ann_and_her_Sisters" title="Skyferry">Ann and her Sisters</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Orrachea_Armlet_(Final_Fantasy_XII)" title="Orrachea Armlet (Final Fantasy XII)"><span id="Orrachea_Armlet" class="attach">Orrachea Armlet</span></a>
</th>
<td>1
</td>
<td>1
</td>
<td>+25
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
<td>250
</td>
<td><a href="/wiki/License_Board#Accessories_1-int" title="License Board">Accessories 1</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Slightly raises max HP.
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (After receiving the Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (Shimmering Horizons) / <a href="/wiki/Royal_Palace_of_Rabanastre" title="Royal Palace of Rabanastre">Royal Palace of Rabanastre</a> (Lower Halls) / <a href="/wiki/Nalbina_Dungeons" title="Nalbina Dungeons">Nalbina Dungeons</a> (The Confiscatory) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Penumbra - North)<br><b>Gift:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> - Sandsea (<a href="/wiki/Tomaj" title="Tomaj">Tomaj</a> - after giving Hunt tutorial)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Blazer_Gloves_(Final_Fantasy_XII)" title="Blazer Gloves (Final Fantasy XII)"><span id="Blazer_Gloves" class="attach">Blazer Gloves</span></a>
</th>
<td>0
</td>
<td>0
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
<td>1
</td>
<td>3,000
</td>
<td><a href="/wiki/License_Board#Accessories_11-int" title="License Board">Accessories 11</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Increases strength when HP is full.
<p>(Normal attack damage increased by 50%. Same as the Focus augment.)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Caima Hills) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Lost Way, Uazcuff Hills) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Third Ascent</a> (Spire Ravel - 2nd Flight) / Trial Mode <a href="/wiki/Trial_Mode#30" title="Trial Mode">Stage 30</a> and <a href="/wiki/Trial_Mode#62" title="Trial Mode">62</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Lost_Soul_(Final_Fantasy_XII)" title="Lost Soul (Final Fantasy XII)">Lost Soul</a> (3%) / <a href="/wiki/Overlord_(Final_Fantasy_XII)" title="Overlord (Final Fantasy XII)">Overlord</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#72" title="Trial Mode">Stage 72</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Large Gloves</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Steel_Gorget_(Final_Fantasy_XII)" title="Steel Gorget (Final Fantasy XII)"><span id="Steel_Gorget" class="attach">Steel Gorget</span></a>
</th>
<td>1
</td>
<td>0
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
<td>—
</td>
<td>2
</td>
<td>1,300
</td>
<td><a href="/wiki/License_Board#Accessories_4-int" title="License Board">Accessories 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Increases strength when HP critical. (Normal attack damage doubled. Same as the Adrenaline augment.)
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (Corridor of Sand) / <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 2) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Oliphzak Rise) / Trial Mode <a href="/wiki/Trial_Mode#10" title="Trial Mode">Stage 10</a> &amp; <a href="/wiki/Trial_Mode#31" title="Trial Mode">31</a> (with Diamond Armlet)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Magick_Gloves_(Final_Fantasy_XII)" title="Magick Gloves (Final Fantasy XII)"><span id="Magick_Gloves" class="attach">Magick Gloves</span></a>
</th>
<td>0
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
<td>—
</td>
<td>0
</td>
<td>3,000
</td>
<td><a href="/wiki/License_Board#Accessories_13-int" title="License Board">Accessories 13</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Increases magick power when HP is full.
<p>(Magickal damage and healing +50%, and the accuracy of offensive status spells is doubled. Same as the Serenity augment.)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Hakawea Shore) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Uazcuff Hills) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Labyrinth) / Trial Mode <a href="/wiki/Trial_Mode#39" title="Trial Mode">Stage 39</a> &amp; <a href="/wiki/Trial_Mode#83" title="Trial Mode">83</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Lizard_(Final_Fantasy_XII)" title="Lizard (Final Fantasy XII)">Lizard</a> (Paramina Rift - 3%) / <a href="/wiki/Lich_(Final_Fantasy_XII)" title="Lich (Final Fantasy XII)">Lich</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#9" title="Trial Mode">Stage 9</a><br><b>Sidequest:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)#Patient_in_the_desert_/_cactite_family" title="Dalmasca Estersand (Final Fantasy XII)">Patient in the Desert</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Leather_Gorget_(Final_Fantasy_XII)" title="Leather Gorget (Final Fantasy XII)"><span id="Leather_Gorget" class="attach">Leather Gorget</span></a>
</th>
<td>1
</td>
<td>0
</td>
<td>—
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
<td>2
</td>
<td>1,200
</td>
<td><a href="/wiki/License_Board#Accessories_6-int" title="License Board">Accessories 6</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Increases magick power when HP Critical.
<p>(Damage is doubled, healing is increased by 50%, and offensive status spells have double the normal accuracy. Same as Spellbreaker augment.)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Rains</a> (Gizas South Bank) / <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Platform 2 - Refinery) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Reseta Strand) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Sundered Earth) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Ravel - 1st Flight) / Trial Mode <a href="/wiki/Trial_Mode#19" title="Trial Mode">Stage 19</a> &amp; <a href="/wiki/Trial_Mode#32" title="Trial Mode">32</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Bomb_(Final_Fantasy_XII)" title="Bomb (Final Fantasy XII)">Bomb</a> (Barheim Passage - 1%)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Amber_Armlet_(Final_Fantasy_XII)" title="Amber Armlet (Final Fantasy XII)"><span id="Amber_Armlet" class="attach">Amber Armlet</span></a>
</th>
<td>3
</td>
<td>0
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
<td>+2
</td>
<td>—
</td>
<td>0
</td>
<td>(5,000)
</td>
<td><a href="/wiki/License_Board#Accessories_9-int" title="License Board">Accessories 9</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Increases physical damage dealt while empty-handed.
<p>(Amount increased calculated as [(Strength + Level) / 2]. Same as Brawler augment.)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Golmore_Jungle_(Final_Fantasy_XII)" title="Golmore Jungle (Final Fantasy XII)">Golmore Jungle</a> (The Parting Glade) / <a href="/wiki/Giruvegan" title="Giruvegan">Giruvegan</a> (Gate of Fire) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Umbra - North) / Trial Mode <a href="/wiki/Trial_Mode#37" title="Trial Mode">Stage 37</a> (with Diamond Armlet)<br><b>Steal:</b> Master Joe (55%) in Trial Mode <a href="/wiki/Trial_Mode#66" title="Trial Mode">Stage 66</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Brawler's Fetish</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Elite_Marks" title="Hunt (Final Fantasy XII)">Little Love on the Big Plains</a> (<a href="/wiki/Cluckatrice_(Final_Fantasy_XII)" title="Cluckatrice (Final Fantasy XII)">Cluckatrice</a>)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Sage%27s_Ring_(Final_Fantasy_XII)" title="Sage's Ring (Final Fantasy XII)"><span id="Sage's_Ring" class="attach">Sage's Ring</span></a>
</th>
<td>0
</td>
<td>0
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
<td>Absorb: <a href="/wiki/Final_Fantasy_XII_elements#Holy" title="Final Fantasy XII elements">Holy</a>
</td>
<td>0
</td>
<td>(21,000)
</td>
<td><a href="/wiki/License_Board#Accessories_14-int" title="License Board">Accessories 14</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Reduces MP cost by half.
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Phase 2 Shaft) / <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Ward of Steel) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Umbra - South) / Trial Mode <a href="/wiki/Trial_Mode#80" title="Trial Mode">Stage 80</a> &amp; <a href="/wiki/Trial_Mode#94" title="Trial Mode">94</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Arioch_(Final_Fantasy_XII)" title="Arioch (Final Fantasy XII)">Arioch</a> (3%) / <a href="/wiki/Chaos_(Final_Fantasy_XII_boss)" title="Chaos (Final Fantasy XII boss)">Chaos</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#84" title="Trial Mode">Stage 84</a> / <a href="/wiki/Evil_Spirit_(Final_Fantasy_XII)" title="Evil Spirit (Final Fantasy XII)">Evil Spirit</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#88" title="Trial Mode">Stage 88</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Agate_Ring_(Final_Fantasy_XII)" title="Agate Ring (Final Fantasy XII)"><span id="Agate_Ring" class="attach">Agate Ring</span></a>
</th>
<td>0
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+20
</td>
<td>—
</td>
<td>Half: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a>
</td>
<td>0
</td>
<td>3,000
</td>
<td><a href="/wiki/License_Board#Accessories_14-int" title="License Board">Accessories 14</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Equip: Nullifies weather and terrain effects on elemental damage.
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (West Annex) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Skytrail) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Suffering) / Trial Mode <a href="/wiki/Trial_Mode#40" title="Trial Mode">Stage 40</a> &amp; <a href="/wiki/Trial_Mode#84" title="Trial Mode">84</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Onion_Queen" title="Onion Queen">Onion Queen</a> (Feywood - 3%) / <a href="/wiki/Lich_(Final_Fantasy_XII)" title="Lich (Final Fantasy XII)">Lich</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#9" title="Trial Mode">Stage 9</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Opal_Ring_(Final_Fantasy_XII)" title="Opal Ring (Final Fantasy XII)"><span id="Opal_Ring" class="attach">Opal Ring</span></a>
</th>
<td>2
</td>
<td>0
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
<td>—
</td>
<td>0
</td>
<td>(13,500)
</td>
<td><a href="/wiki/License_Board#Accessories_20-int" title="License Board">Accessories 20</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Magicks will not bounce off targets with <a href="/wiki/Reflect_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Reflect (Final Fantasy XII status effect)">Reflect</a> status.
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Banishment) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Abyssal - North) / <a href="/wiki/Nabreus_Deadlands" title="Nabreus Deadlands">Nabreus Deadlands</a> (Lifeless Strand) / Trial Mode <a href="/wiki/Trial_Mode#79" title="Trial Mode">Stage 79</a> &amp; <a href="/wiki/Trial_Mode#92" title="Trial Mode">92</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Grenade_(Final_Fantasy_XII)" title="Grenade (Final Fantasy XII)">Grenade</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Exquisite Ring</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Battle_Harness" title="Battle Harness"><span id="Battle_Harness" class="attach">Battle Harness</span></a>
</th>
<td>0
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
<td>1,000
</td>
<td><a href="/wiki/License_Board#Accessories_4-int" title="License Board">Accessories 4</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> When attacked, automatically counter with weapon in hand.
<p>(Speed / 2)&nbsp;% activation rate
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (after obtaining the Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Op Sector 36) / <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Sky) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Penumbra - North) / Trial Mode <a href="/wiki/Trial_Mode#79" title="Trial Mode">Stage 79</a> (with Diamond Armlet)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Back Harness</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Gauntlets_(Final_Fantasy_XII)" title="Gauntlets (Final Fantasy XII)"><span id="Gauntlets" class="attach">Gauntlets</span></a>
</th>
<td>1
</td>
<td>0
</td>
<td>—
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
<td>1,200
</td>
<td><a href="/wiki/License_Board#Accessories_8-int" title="License Board">Accessories 8</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Reduces physical damage when HP critical
<p>(Take half damage in HP Critical. Same as Last Stand augment.)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> Clan Provisioner (Rear Guard)<br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#27" title="Trial Mode">Stage 27</a> &amp; <a href="/wiki/Trial_Mode#35" title="Trial Mode">35</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Ripe_Rampager_(Final_Fantasy_XII)" title="Ripe Rampager (Final Fantasy XII)">Ripe Rampager</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#3" title="Trial Mode">Stage 3</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Marks_2" title="Hunt (Final Fantasy XII)">Waterway Haunting</a> (<a href="/wiki/Wraith_(Final_Fantasy_XII)" title="Wraith (Final Fantasy XII)">Wraith</a>)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Jade_Collar_(Final_Fantasy_XII)" title="Jade Collar (Final Fantasy XII)"><span id="Jade_Collar" class="attach">Jade Collar</span></a>
</th>
<td>0
</td>
<td>0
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
<td>+3
</td>
<td>—
</td>
<td>0
</td>
<td>(3,300)
</td>
<td><a href="/wiki/License_Board#Accessories_10-int" title="License Board">Accessories 10</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Improves chances of avoiding attacks.
<p>(Enables parrying and increases evasion by 30%)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 3 Cloaca Spur (Drained)) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Umbra - South) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Hall of Slumbering Might) / Trial Mode <a href="/wiki/Trial_Mode#100" title="Trial Mode">Stage 100</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Hell_Wyrm" title="Hell Wyrm">Hell Wyrm</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#87" title="Trial Mode">Stage 87</a><br><b>Sidequest:</b> <a href="/wiki/Pilika" title="Pilika">Pilika's Diary</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Cameo_Belt_(Final_Fantasy_XII)" title="Cameo Belt (Final Fantasy XII)"><span id="Cameo_Belt" class="attach">Cameo Belt</span></a>
</th>
<td>0
</td>
<td>0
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
<td>—
</td>
<td>0
</td>
<td>(9,000)
</td>
<td><a href="/wiki/License_Board#Accessories_16-int" title="License Board">Accessories 16</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Improves chance to hit.
<p>(Normal attacks always hit under normal circumstances)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Terminus No. 7 Adjunct) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Umbra - North) / Trial Mode <a href="/wiki/Trial_Mode#100" title="Trial Mode">Stage 100</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Archaeoaevis_(Final_Fantasy_XII)" title="Archaeoaevis (Final Fantasy XII)">Archaeoaevis</a> (1%)<br><b>Steal:</b> <a href="/wiki/C%C3%BAchulainn_(Final_Fantasy_XII_boss)" title="Cúchulainn (Final Fantasy XII boss)">Cúchulainn</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#41" title="Trial Mode">Stage 41</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Indigo_Pendant_(Final_Fantasy_XII)" title="Indigo Pendant (Final Fantasy XII)"><span id="Indigo_Pendant" class="attach">Indigo Pendant</span></a>
</th>
<td>0
</td>
<td>0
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
<td>+7
</td>
<td>—
</td>
<td>0
</td>
<td>(4,000)
</td>
<td><a href="/wiki/License_Board#Accessories_19-int" title="License Board">Accessories 19</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Improves chance to strike with magicks.
<p>(Magicks always hit under normal circumstances)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 9) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Penumbra - North)<br><b>Drop:</b> <a href="/wiki/Suriander_(Final_Fantasy_XII)" title="Suriander (Final Fantasy XII)">Suriander</a> (1%) (Level 38-39 only)<br><b>Steal:</b> <a href="/wiki/Mandragora_Prince_(Final_Fantasy_XII)" title="Mandragora Prince (Final Fantasy XII)">Mandragora Prince</a> (Feywood - 3%) / <a href="/wiki/C%C3%BAchulainn_(Final_Fantasy_XII_boss)" title="Cúchulainn (Final Fantasy XII boss)">Cúchulainn</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#41" title="Trial Mode">Stage 41</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Genji_Gloves_(Final_Fantasy_XII)" title="Genji Gloves (Final Fantasy XII)"><span id="Genji_Gloves" class="attach">Genji Gloves</span></a>
</th>
<td>0
</td>
<td>0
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
<td>—
</td>
<td>2
</td>
<td>(0)
</td>
<td><a href="/wiki/License_Board#Genji_Armor-int" title="License Board">Genji Armor</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Improves chance of scoring multiple hits.
<p>(Increase chance of <a href="/wiki/Hit_(term)#Final_Fantasy_XII" title="Hit (term)">combo attacks</a> to [Combo Rate x 1.8]%)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Steal:</b> <a href="/wiki/Gilgamesh_(Final_Fantasy_XII_boss)" title="Gilgamesh (Final Fantasy XII boss)">Gilgamesh</a> (First encounter - after switching weapons three times) / <a href="/wiki/Judge_Bergan_(boss)" title="Judge Bergan (boss)">Judge Bergan</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#100" title="Trial Mode">Stage 100</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Argyle_Armlet_(Final_Fantasy_XII)" title="Argyle Armlet (Final Fantasy XII)"><span id="Argyle_Armlet" class="attach">Argyle Armlet</span></a>
</th>
<td>0
</td>
<td>0
</td>
<td>—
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
<td>Half: <a href="/wiki/Dark_(Final_Fantasy_XII_element)" class="mw-redirect" title="Dark (Final Fantasy XII element)">Dark</a>
</td>
<td>0
</td>
<td>600
</td>
<td><a href="/wiki/License_Board#Accessories_3-int" title="License Board">Accessories 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Blind_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Blind (Final Fantasy XII status effect)">Blind</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan)  / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Sand-Swept Naze) / <a href="/wiki/Golmore_Jungle_(Final_Fantasy_XII)" title="Golmore Jungle (Final Fantasy XII)">Golmore Jungle</a> (The Greenswathe) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Oliphzak Rise) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Labyrinth) / Trial Mode <a href="/wiki/Trial_Mode#9" title="Trial Mode">Stage 9</a> &amp; <a href="/wiki/Trial_Mode#31" title="Trial Mode">31</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Avenger_(Final_Fantasy_XII_enemy)" title="Avenger (Final Fantasy XII enemy)">Avenger</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#72" title="Trial Mode">Stage 72</a><br><b>Poach:</b> <a href="/wiki/Danbania" title="Danbania">Danbania</a> (5%) / <a href="/wiki/Bull_Danbania" title="Bull Danbania">Bull Danbania</a> (5%)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Tourmaline_Ring_(Final_Fantasy_XII)" title="Tourmaline Ring (Final Fantasy XII)"><span id="Tourmaline_Ring" class="attach">Tourmaline Ring</span></a>
</th>
<td>0
</td>
<td>0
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
<td>Half: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a>
</td>
<td>0
</td>
<td>300
</td>
<td><a href="/wiki/License_Board#Accessories_5-int" title="License Board">Accessories 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Poison_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Poison (Final Fantasy XII status effect)">Poison</a>, <a href="/wiki/Sap_(Final_Fantasy_XII)" class="mw-redirect" title="Sap (Final Fantasy XII)">Sap</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Nalbina_Dungeons" title="Nalbina Dungeons">Nalbina Dungeons</a> (The Confiscatory) / <a href="/wiki/Ozmone_Plain" title="Ozmone Plain">Ozmone Plain</a> (Haulo Greens) / <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Sky) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Suffering) / Trial Mode <a href="/wiki/Trial_Mode#18" title="Trial Mode">Stage 18</a> &amp; <a href="/wiki/Trial_Mode#31" title="Trial Mode">31</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Deathgaze_(Final_Fantasy_XII)" title="Deathgaze (Final Fantasy XII)">Deathgaze</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#65" title="Trial Mode">Stage 65</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Rose_Corsage_(Final_Fantasy_XII)" title="Rose Corsage (Final Fantasy XII)"><span id="Rose_Corsage" class="attach">Rose Corsage</span></a>
</th>
<td>2
</td>
<td>0
</td>
<td>—
</td>
<td>—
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
<td>800
</td>
<td><a href="/wiki/License_Board#Accessories_7-int" title="License Board">Accessories 7</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Silence_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Silence (Final Fantasy XII status effect)">Silence</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Rains</a> (Warrior's Wash) / <a href="/wiki/Salikawood_(Final_Fantasy_XII)" title="Salikawood (Final Fantasy XII)">Salikawood</a> (Sun-dappled Path) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Fields of Eternity) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Banishment) / Trial Mode <a href="/wiki/Trial_Mode#20" title="Trial Mode">Stage 20</a> &amp; <a href="/wiki/Trial_Mode#35" title="Trial Mode">35</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Mimic_Queen_(Final_Fantasy_XII)" title="Mimic Queen (Final Fantasy XII)">Mimic Queen</a> (3%) / <a href="/wiki/Mindflayer_(Final_Fantasy_XII)" title="Mindflayer (Final Fantasy XII)">Mindflayer</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#17" title="Trial Mode">Stage 17</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Marks_2" title="Hunt (Final Fantasy XII)">Marauder in the Mines</a> (<a href="/wiki/Nidhogg_(Final_Fantasy_XII)" title="Nidhogg (Final Fantasy XII)">Nidhogg</a>)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Black_Belt_(Final_Fantasy_XII)" title="Black Belt (Final Fantasy XII)"><span id="Black_Belt" class="attach">Black Belt</span></a>
</th>
<td>1
</td>
<td>0
</td>
<td>—
</td>
<td>—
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
<td>0
</td>
<td>600
</td>
<td><a href="/wiki/License_Board#Accessories_9-int" title="License Board">Accessories 9</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Immobilize_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Immobilize (Final Fantasy XII status effect)">Immobilize</a>, <a href="/wiki/Disable_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Disable (Final Fantasy XII status effect)">Disable</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After Ondore's Estate) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Golmore_Jungle_(Final_Fantasy_XII)" title="Golmore Jungle (Final Fantasy XII)">Golmore Jungle</a> (The Branchway) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Oliphzak Rise) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Ascension) / Trial Mode <a href="/wiki/Trial_Mode#28" title="Trial Mode">Stage 28</a> &amp; <a href="/wiki/Trial_Mode#36" title="Trial Mode">36</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Vossler_(boss)" title="Vossler (boss)">Vossler</a> (3%) / <a href="/wiki/Topstalk" title="Topstalk">Topstalk</a> in Trial Mode <a href="/wiki/Trial_Mode#27" title="Trial Mode">Stage 27</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Nishijin_Belt" title="Nishijin Belt"><span id="Nishijin_Belt" class="attach">Nishijin Belt</span></a>
</th>
<td>0
</td>
<td>1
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
<td>—
</td>
<td>0
</td>
<td>800
</td>
<td><a href="/wiki/License_Board#Accessories_10-int" title="License Board">Accessories 10</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Sleep_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Sleep (Final Fantasy XII status effect)">Sleep</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Pora-Pora Sands) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Fields of Eternity) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Third Ascent</a> (Spire Ravel - 1st Flight) / Trial Mode <a href="/wiki/Trial_Mode#29" title="Trial Mode">Stage 29</a> and <a href="/wiki/Trial_Mode#62" title="Trial Mode">62</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Judge_Ghis_(boss)" title="Judge Ghis (boss)">Judge Ghis</a> (3%) / <a href="/wiki/Pumpkin_Star" title="Pumpkin Star">Pumpkin Star</a> in Trial Mode <a href="/wiki/Trial_Mode#27" title="Trial Mode">Stage 27</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Gillie_Boots" title="Gillie Boots"><span id="Gillie_Boots" class="attach">Gillie Boots</span></a>
</th>
<td>3
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+1
</td>
<td>—
</td>
<td>—
</td>
<td>+10
</td>
<td>—
</td>
<td>0
</td>
<td>(700)
</td>
<td><a href="/wiki/License_Board#Accessories_12-int" title="License Board">Accessories 12</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Oil_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Oil (Final Fantasy XII status effect)">Oil</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Trail of Sky-flung Stone) / <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (City of Other Days) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Umbra - South)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Ninja Footgear</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Marks_2" title="Hunt (Final Fantasy XII)">A Chase Through The Woods</a> (<a href="/wiki/Vorpal_Bunny_(Final_Fantasy_XII)" title="Vorpal Bunny (Final Fantasy XII)">Vorpal Bunny</a>)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Bowline_Sash" title="Bowline Sash"><span id="Bowline_Sash" class="attach">Bowline Sash</span></a>
</th>
<td>0
</td>
<td>0
</td>
<td>—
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
<td>1,000
</td>
<td><a href="/wiki/License_Board#Accessories_15-int" title="License Board">Accessories 15</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Confuse_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Confuse (Final Fantasy XII status effect)">Confuse</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (West Annex) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Reseta Strand) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Lost Way) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Banishment) / <a href="/wiki/Nabreus_Deadlands" title="Nabreus Deadlands">Nabreus Deadlands</a> (Lifeless Strand) / Trial Mode <a href="/wiki/Trial_Mode#48" title="Trial Mode">Stage 48</a> &amp; <a href="/wiki/Trial_Mode#85" title="Trial Mode">85</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Preying_Mantis_(Final_Fantasy_XII)" title="Preying Mantis (Final Fantasy XII)">Preying Mantis</a> (3%) / <a href="/wiki/Onion_Queen" title="Onion Queen">Onion Queen</a> in Trial Mode <a href="/wiki/Trial_Mode#27" title="Trial Mode">Stage 27</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Fuzzy_Miter" title="Fuzzy Miter"><span id="Fuzzy_Miter" class="attach">Fuzzy Miter</span></a>
</th>
<td>0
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
<td>1,200
</td>
<td><a href="/wiki/License_Board#Accessories_17-int" title="License Board">Accessories 17</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Petrify_(Final_Fantasy_XII)" class="mw-redirect" title="Petrify (Final Fantasy XII)">Petrify</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> (After defeating Vinuskar) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (After defeating Judge Bergan) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (West Annex) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Realm of the Elder Dream) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Banishment) / <a href="/wiki/Nabreus_Deadlands" title="Nabreus Deadlands">Nabreus Deadlands</a> (Lifeless Strand) / Trial Mode <a href="/wiki/Trial_Mode#58" title="Trial Mode">Stage 58</a> &amp; <a href="/wiki/Trial_Mode#87" title="Trial Mode">87</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Brown_Chocobo_(Final_Fantasy_XII)" title="Brown Chocobo (Final Fantasy XII)">Brown Chocobo</a> (Salikawood - 3%)<br><b>Sidequest:</b> <a href="/wiki/Ktjn" title="Ktjn">Conversations with Ktjn</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Sash_(Final_Fantasy_XII)" title="Sash (Final Fantasy XII)"><span id="Sash" class="attach">Sash</span></a>
</th>
<td>0
</td>
<td>0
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
<td>+20
</td>
<td>Half: <a href="/wiki/Fire_(Final_Fantasy_XII_element)" class="mw-redirect" title="Fire (Final Fantasy XII element)">Fire</a>
</td>
<td>0
</td>
<td>(800)
</td>
<td><a href="/wiki/License_Board#Accessories_18-int" title="License Board">Accessories 18</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Slow_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Slow (Final Fantasy XII status effect)">Slow</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Giruvegan" title="Giruvegan">Giruvegan</a> (The Trimahla Water-Steps) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Ascension) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Abyssal - North) / Trial Mode <a href="/wiki/Trial_Mode#70" title="Trial Mode">Stage 70</a> &amp; <a href="/wiki/Trial_Mode#91" title="Trial Mode">91</a> (with Diamond Armlet)<br><b>Gift:</b> <a href="/wiki/Salikawood_(Final_Fantasy_XII)" title="Salikawood (Final Fantasy XII)">Salikawood</a> (Boss Moogle - after fixing the gate)<br><b>Steal:</b> <a href="/wiki/Mandragora_Prince_(Final_Fantasy_XII)" title="Mandragora Prince (Final Fantasy XII)">Mandragora Prince</a> in Trial Mode <a href="/wiki/Trial_Mode#27" title="Trial Mode">Stage 27</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Power_Armlet_(Final_Fantasy_XII)" title="Power Armlet (Final Fantasy XII)"><span id="Power_Armlet" class="attach">Power Armlet</span></a>
</th>
<td>0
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
<td>0
</td>
<td>5,200
</td>
<td><a href="/wiki/License_Board#Accessories_18-int" title="License Board">Accessories 18</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Stop_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Stop (Final Fantasy XII status effect)">Stop</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (West Annex) / <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Crossover C) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Fields of Eternity) / <a href="/wiki/Feywood" title="Feywood">Feywood</a> (Ice Field of Clearsight) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Ravel - 3rd Flight) / Trial Mode <a href="/wiki/Trial_Mode#60" title="Trial Mode">Stage 60</a> &amp; <a href="/wiki/Trial_Mode#87" title="Trial Mode">87</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Wary_Wolf" title="Wary Wolf">Wary Wolf</a> (5%)<br><b>Steal:</b> <a href="/wiki/Mindflayer_(Final_Fantasy_XII)" title="Mindflayer (Final Fantasy XII)">Mindflayer</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#17" title="Trial Mode">Stage 17</a> / <a href="/wiki/Diabolos_(Final_Fantasy_XII)" title="Diabolos (Final Fantasy XII)">Diabolos</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#72" title="Trial Mode">Stage 72</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Germinas_Boots_(Final_Fantasy_XII)" title="Germinas Boots (Final Fantasy XII)"><span id="Germinas_Boots" class="attach">Germinas Boots</span></a>
</th>
<td>0
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+20
</td>
<td>+50
</td>
<td>—
</td>
<td>0
</td>
<td>(3,600)
</td>
<td><a href="/wiki/License_Board#Accessories_22-int" title="License Board">Accessories 22</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Immobilize_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Immobilize (Final Fantasy XII status effect)">Immobilize</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 6 South) / <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Crossover C) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Abyssal - North)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Quasimodo_Boots" title="Quasimodo Boots"><span id="Quasimodo_Boots" class="attach">Quasimodo Boots</span></a>
</th>
<td>0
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
<td>(800)
</td>
<td><a href="/wiki/License_Board#Accessories_21-int" title="License Board">Accessories 21</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: <a href="/wiki/Sap_(Final_Fantasy_XII)" class="mw-redirect" title="Sap (Final Fantasy XII)">Sap</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 5) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Banishment) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Abyssal - North) / Trial Mode <a href="/wiki/Trial_Mode#64" title="Trial Mode">Stage 64</a> (with Diamond Armlet)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Shoes of the Dead</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Ribbon_(Final_Fantasy_XII)" title="Ribbon (Final Fantasy XII)"><span id="Ribbon" class="attach">Ribbon</span></a>
</th>
<td>1
</td>
<td>1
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
<td>—
</td>
<td>0
</td>
<td>(10)
</td>
<td><a href="/wiki/License_Board#Ribbon" title="License Board">Ribbon</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Immune: All negative status effects (except Instant Death, X-Zone, and Stone). Equip: <a href="/wiki/Regen_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Regen (Final Fantasy XII status effect)">Regen</a>, <a href="/wiki/Libra_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Libra (Final Fantasy XII status effect)">Libra</a>.
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Special Charter Shaft) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Abyssal - North) / Trial Mode <a href="/wiki/Trial_Mode#100" title="Trial Mode">Stage 100</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Lv.99_Red_Chocobo" title="Lv.99 Red Chocobo">Lv.99 Red Chocobo</a> (100%) / <a href="/wiki/Vishno" title="Vishno">Vishno</a> (1%)<br><b>Steal:</b> <a href="/wiki/Hashmal_(Final_Fantasy_XII_boss)" title="Hashmal (Final Fantasy XII boss)">Hashmal</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#49" title="Trial Mode">Stage 49</a> / <a href="/wiki/Lv.99_Red_Chocobo" title="Lv.99 Red Chocobo">Lv.99 Red Chocobo</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#93" title="Trial Mode">Stage 93</a> / <a href="/wiki/Omega_Mark_XII" title="Omega Mark XII">Omega Mark XII</a> (10%) in Trial Mode <a href="/wiki/Trial_Mode#99" title="Trial Mode">Stage 99</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Steel_Poleyns" title="Steel Poleyns"><span id="Steel_Poleyns" class="attach">Steel Poleyns</span></a><br><small><a href="/wiki/Final_Fantasy_XII_accessories/Original#Steel_Poleyns" title="Final Fantasy XII accessories/Original">Original stats</a></small>
</th>
<td>0
</td>
<td>2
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
<td>—
</td>
<td>2
</td>
<td>1,000
</td>
<td><a href="/wiki/License_Board#Accessories_12-int" title="License Board">Accessories 12</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Move safely past <a href="/wiki/Trap_(term)" title="Trap (term)">traps</a>.
<p>(Effective against traps triggered by other party members)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> Clan Provisioner (Headhunter)<br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#38" title="Trial Mode">Stage 38</a> and <a href="/wiki/Trial_Mode#82" title="Trial Mode">82</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Worgen_(Final_Fantasy_XII)" title="Worgen (Final Fantasy XII)">Worgen</a> (3%), <a href="/wiki/Alpha_Worgen" title="Alpha Worgen">Alpha Worgen</a> (3%)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Diamond_Armlet_(Final_Fantasy_XII)" title="Diamond Armlet (Final Fantasy XII)"><span id="Diamond_Armlet" class="attach">Diamond Armlet</span></a>
</th>
<td>0
</td>
<td>0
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
<td>Immune: <a href="/wiki/Lightning_(Final_Fantasy_XII)" class="mw-redirect" title="Lightning (Final Fantasy XII)">Lightning</a>
</td>
<td>0
</td>
<td>12,000
</td>
<td><a href="/wiki/License_Board#Accessories_3-int" title="License Board">Accessories 3</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Obtain superior items from chests, coffers, and the like. Most treasures have 5% chance of the rare treasure and 95% of Knot of Rust when Diamond Armlet is equipped, <a href="/wiki/Trial_Mode" title="Trial Mode">Trial Mode</a> treasures being an exception.
<p>(Only effective when equipped on the party leader, or Vaan in towns.)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (After obtaining the Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (Windrace Dunes) / <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (Sandfalls) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Penumbra - North) / Trial Mode <a href="/wiki/Trial_Mode#1" title="Trial Mode">Stage 1</a><br><b>Drop:</b> <a href="/wiki/Mom_Bomb_(Final_Fantasy_XII)" title="Mom Bomb (Final Fantasy XII)">Mom Bomb</a> (5%)<br><b>Steal:</b> <a href="/wiki/Dheed" title="Dheed">Dheed</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#67" title="Trial Mode">Stage 67</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Thief%27s_Cuffs_(Final_Fantasy_XII)" title="Thief's Cuffs (Final Fantasy XII)"><span id="Thief's_Cuffs" class="attach">Thief's Cuffs</span></a>
</th>
<td>0
</td>
<td>0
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
<td>+1
</td>
<td>—
</td>
<td>0
</td>
<td>(2,600)
</td>
<td><a href="/wiki/License_Board#Accessories_8-int" title="License Board">Accessories 8</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Enables the theft of superior and rare items.
<p>(Common = 80%, Uncommon = 30%, Rare = 6%, can steal multiple items at once)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (The Undershore) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Babbling Vale) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Umbra - North) / Trial Mode <a href="/wiki/Trial_Mode#59" title="Trial Mode">Stage 59</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Vinuskar" title="Vinuskar">Vinuskar</a> (10%) / <a href="/wiki/Gil_Snapper_(Final_Fantasy_XII)" title="Gil Snapper (Final Fantasy XII)">Gil Snapper</a> (3%) in Trial Mode <a href="/wiki/Trial_Mode#30" title="Trial Mode">Stage 30</a> / <a href="/wiki/Gavial_(Final_Fantasy_XII)" title="Gavial (Final Fantasy XII)">Gavial</a> in Trial Mode <a href="/wiki/Trial_Mode#40" title="Trial Mode">Stage 40</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Pheasant_Netsuke_(Final_Fantasy_XII)" title="Pheasant Netsuke (Final Fantasy XII)"><span id="Pheasant_Netsuke" class="attach">Pheasant Netsuke</span></a>
</th>
<td>1
</td>
<td>0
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
<td>—
</td>
<td>0
</td>
<td>(3,000)
</td>
<td><a href="/wiki/License_Board#Accessories_11-int" title="License Board">Accessories 11</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Improves potency of restorative items such as potions. (Doubles effects on potions, ethers and elemental fangs)
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> (The Elderknoll) / <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (City of Other Days) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Umbra - South) / Trial Mode <a href="/wiki/Trial_Mode#78" title="Trial Mode">Stage 78</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Mu_(Final_Fantasy_XII)" title="Mu (Final Fantasy XII)">Mu</a> (3%) / <a href="/wiki/Alraune_King" title="Alraune King">Alraune King</a> in Trial Mode <a href="/wiki/Trial_Mode#27" title="Trial Mode">Stage 27</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Wing Cord</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Nihopalaoa" title="Nihopalaoa"><span id="Nihopalaoa" class="attach">Nihopalaoa</span></a>
</th>
<td>0
</td>
<td>0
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
<td>—
</td>
<td>0
</td>
<td>(30,000)
</td>
<td><a href="/wiki/License_Board#Accessories_21-int" title="License Board">Accessories 21</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Reverses effects of restorative items such as potions.
<p>(Potion, Eye Drops, Remedy, Phoenix Down, etc. Affects both allies and enemies)
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Phase 2 Dig) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Umbra - South)<br><b>Steal:</b> <a href="/wiki/Carrot_(Final_Fantasy_XII)" title="Carrot (Final Fantasy XII)">Carrot</a> in Trial Mode <a href="/wiki/Trial_Mode#70" title="Trial Mode">Stage 70</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Cursed Necklace</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Embroidered_Tippet_(Final_Fantasy_XII)" title="Embroidered Tippet (Final Fantasy XII)"><span id="Embroidered_Tippet" class="attach">Embroidered Tippet</span></a>
</th>
<td>0
</td>
<td>0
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
<td>—
</td>
<td>0
</td>
<td>(5,000)
</td>
<td><a href="/wiki/License_Board#Accessories_5-int" title="License Board">Accessories 5</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Doubles EXP earned for the user.
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Simoon Bluff) / <a href="/wiki/Feywood" title="Feywood">Feywood</a> (Antiquity's End) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Penumbra - South)<br><b>Poach:</b> <a href="/wiki/Coeurl_(Final_Fantasy_XII)" title="Coeurl (Final Fantasy XII)">Coeurl</a> (Tchita Uplands - 5%)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Firefly_(Final_Fantasy_XII)" title="Firefly (Final Fantasy XII)"><span id="Firefly" class="attach">Firefly</span></a>
</th>
<td>0
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>+1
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
<td>1,600
</td>
<td><a href="/wiki/License_Board#Accessories_2-int" title="License Board">Accessories 2</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Reduces EXP earned to 0.
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (After obtaining the Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Outpost) / <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (Invitation to Heresy) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Penumbra - North) / Trial Mode <a href="/wiki/Trial_Mode#89" title="Trial Mode">Stage 89</a> &amp; <a href="/wiki/Trial_Mode#97" title="Trial Mode">97</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Slaven_Wilder" title="Slaven Wilder">Slaven Wilder</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Blush of Light</a><br><b>Sidequest:</b> <a href="/wiki/Ktjn" title="Ktjn">Conversations with Ktjn</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Golden_Amulet_(Final_Fantasy_XII)" title="Golden Amulet (Final Fantasy XII)"><span id="Golden_Amulet" class="attach">Golden Amulet</span></a>
</th>
<td>0
</td>
<td>0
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
<td>—
</td>
<td>1
</td>
<td>(4,500)
</td>
<td><a href="/wiki/License_Board#Accessories_6-int" title="License Board">Accessories 6</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Doubles license points earned.
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Platform 1 - Refinery) / <a href="/wiki/Feywood" title="Feywood">Feywood</a> (White Magick's Embrace) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Penumbra - South) / <a href="/wiki/Trial_Mode" title="Trial Mode">Trial Mode</a> <a href="/wiki/Trial_Mode#77" title="Trial Mode">Stage 77</a> (with Diamond Armlet)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Gilt Phylactery</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Marks_2" title="Hunt (Final Fantasy XII)">The Defense of Ozmone Plain</a> (<a href="/wiki/Enkelados_(Final_Fantasy_XII)" title="Enkelados (Final Fantasy XII)">Enkelados</a>)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a> / <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)#Patient_in_the_desert_/_cactite_family" title="Dalmasca Estersand (Final Fantasy XII)">Patient in the Desert</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Cat-ear_Hood_(Final_Fantasy_XII)" title="Cat-ear Hood (Final Fantasy XII)"><span id="Cat-ear_Hood" class="attach">Cat-ear Hood</span></a>
</th>
<td>0
</td>
<td>0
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
<td>+3
</td>
<td>Half: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a><br>Half: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a>
</td>
<td>0
</td>
<td>50,000
</td>
<td><a href="/wiki/License_Board#Accessories_16-int" title="License Board">Accessories 16</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Obtained LP becomes gil.
<p>(Gil = [LP x character level] x 5), no LP is obtained. Works on reserve party members.
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> Clan Provisioner  (Brave Companion)<br><b>Treasure:</b> Trial Mode <a href="/wiki/Trial_Mode#86" title="Trial Mode">Stage 86</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Spee" title="Spee">Spee</a> (5%) in Trial Mode <a href="/wiki/Trial_Mode#69" title="Trial Mode">Stage 69</a> / <a href="/wiki/Crypt_Bunny" title="Crypt Bunny">Crypt Bunny</a> (5%) in <a href="/wiki/Trial_Mode#70" title="Trial Mode">Stage 70</a><br><b>Steal:</b> <a href="/wiki/Fury_(Final_Fantasy_XII)" title="Fury (Final Fantasy XII)">Fury</a> in Trial Mode <a href="/wiki/Trial_Mode#63" title="Trial Mode">Stage 63</a><br><b>Poach:</b> <a href="/wiki/Spee" title="Spee">Spee</a> in Trial Mode <a href="/wiki/Trial_Mode#69" title="Trial Mode">Stage 69</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Comfy Headgear</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Turtleshell_Choker" title="Turtleshell Choker"><span id="Turtleshell_Choker" class="attach">Turtleshell Choker</span></a>
</th>
<td>0
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>+2
</td>
<td>—
</td>
<td>+3
</td>
<td>—
</td>
<td>0
</td>
<td>(8,000)
</td>
<td><a href="/wiki/License_Board#Accessories_7-int" title="License Board">Accessories 7</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Enables casting of magicks with gil, rather than MP.
<p>(Gil used = 10 x [MP x 1.28])
</p>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Withering Shores) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Babbling Vale) / <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Umbra - North) / Trial Mode <a href="/wiki/Trial_Mode#88" title="Trial Mode">Stage 88</a> &amp; <a href="/wiki/Trial_Mode#97" title="Trial Mode">97</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Emeralditan" title="Emeralditan">Emeralditan</a> (3%) / <a href="/wiki/Gil_Snapper_(Final_Fantasy_XII)" title="Gil Snapper (Final Fantasy XII)">Gil Snapper</a> (55%) in Trial Mode <a href="/wiki/Trial_Mode#30" title="Trial Mode">Stage 30</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Shell-worked Collar</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Manufacted_Nethicite_(Final_Fantasy_XII_accessory)" title="Manufacted Nethicite (Final Fantasy XII accessory)"><span id="Manufacted_Nethicite" class="attach">Manufacted Nethicite</span></a>
</th>
<td>0
</td>
<td>3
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
<td>Half: All elements
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Effect: <a href="/wiki/Silence_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Silence (Final Fantasy XII status effect)">Silence</a>
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Gift:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> (from <a href="/wiki/Larsa_Ferrinas_Solidor" title="Larsa Ferrinas Solidor">Larsa</a>). Taken in the <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a>.
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Goddess%27s_Magicite_(Final_Fantasy_XII)" title="Goddess's Magicite (Final Fantasy XII)"><span id="Goddess's_Magicite" class="attach">Goddess's Magicite</span></a>
</th>
<td>0
</td>
<td>13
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
<td>—
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Effect: Reduces MP to 0 and prevents the player's Mist Gauge from rising.
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Find:</b> <a href="/wiki/Royal_Palace_of_Rabanastre" title="Royal Palace of Rabanastre">Royal Palace of Rabanastre</a> (Goddess's Statue), lost as part of the story aboard the <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Steal:</b> <a href="/wiki/Belias_(Final_Fantasy_XII_boss)" title="Belias (Final Fantasy XII boss)">Belias</a> in Trial Mode <a href="/wiki/Trial_Mode#10" title="Trial Mode">Stage 10</a> (3%)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Dawn_Shard_(Final_Fantasy_XII_accessory)" title="Dawn Shard (Final Fantasy XII accessory)"><span id="Dawn_Shard" class="attach">Dawn Shard</span></a>
</th>
<td>0
</td>
<td>20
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
<td>—
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Special Properties:</b> Effect: Reduces MP to 0 and prevents the player's Mist Gauge from rising.
</td></tr>
<tr>
<td colspan="12" style="text-align:left"><b>Other:</b> Gain at <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> (Chamber of First Light), lose at the top of <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos</a>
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
            $info[$kIn] = (trim(strip_tags($_in)) == '—') ? 0 : trim(strip_tags($_in));
            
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
            'img' => 0,
            'img2' => 0,
            'Accessory' => trim(strip_tags($_title)),
            'Defense' => $info['1'],
            'MagResist' => $info['2'],
            'HP' => $info['3'],
            'MP' => $info['4'],
            'Str' => $info['5'],
            'MagPwr' => $info['6'],
            'Vit' => $info['7'],
            'Spd' => $info['8'],
            'Evade' => 0,
            'Mag.Evade' => 0,
            'Element' => (strpos($info['9'], ':') !== false ? (explode(':', $info['9'])) : $info['9']),
            'Metal' => $info['10'],
            'Value' => $custo,
            'License' => $info['12'],
            'acquire' => ''
          ];

        }elseif($key > 1){
          if(strpos($tr, '<td colspan="12" style="text-align:left">') !== false){
            $_e_buy = explode('<td colspan="12" style="text-align:left">', $tr);
            // print_r($_e_buy);
            foreach($_e_buy as $__KB => $_buy){
              if($__KB > 0){
                if(strpos($_buy, '<br>')){
                    $__buy = explode('<br>', $_buy);
                    $_e_buy = [];
                    foreach($__buy as $kBuy => $buy){
                      $_xplod = explode(':', trim(strip_tags($buy)));
                      if(!empty($_xplod)){
                        if(count($_xplod) > 2){
                          $_e_buy[explode(':', trim(strip_tags($buy)))[0]] = $_xplod[1] . $_xplod[2];
                        } else {
                          $_e_buy[explode(':', trim(strip_tags($buy)))[0]] = $_xplod[1];
                        }
                        // echo 'teste' . $_xplod;
                      }
                    }
                }else{
                    $__buy = explode(':', trim(strip_tags($_buy)));
                    if(count($__buy) > 1){
                      $_e_buy = [];
                      if(count($__buy) > 2){
                        $prefixo  = '';
                        if($__buy[1] == ' Equip'){
                          $prefixo = 'Equipa: ';
                        }elseif($__buy[1] == ' Effect'){
                          $prefixo = '';
                        }

                        $_e_buy[$__buy[0]] = $prefixo . trim($__buy[2]);
                      } else {
                        $_e_buy[$__buy[0]] = $__buy[1];
                      }
                    }
                }
                if(isset($resultado[$k][$c]['Accessory'])){
                  $_xplod = $_e_buy;
                  $resultado[$k][$c]['obs'] = $_xplod;
                }else{
                  $_xplod = $_e_buy;
                  $resultado[$k][($c-1)]['buy'] = $_xplod;
                }
              }
            }
          }
          if(isset($resultado[$k][$c]['Accessory'])){
              $c++;
          }
        }
      }
    }
    foreach($resultado as $kCat => $cat){
      foreach($cat as $kWeapon => $weapon){

        if(isset($weapon['buy'])){
            foreach($weapon['buy'] as $kb => $b){
                // echo $b;
                $weapon['buy'][$kb] = explode('/', preg_replace("/\([^)]+\)/","",$b));
            }
        }
        $weapon['img'] = img($kCat);
        $weapon['category'] = categoria($kCat);
        
        
        
        $_observation = '';
        if(isset($weapon['buy']['Hunt'])){
          $_observation .= (count($weapon['buy']['Hunt']) > 1) ? 'Consiga através das caçadas' . implode(', ', $weapon['buy']['Hunt']) . '. ' : 'Consiga através da caçada' . implode(', ', $weapon['buy']['Hunt']) . '. ';
        }
        if(isset($weapon['buy']['Sidequest'])){
          if(strlen($_observation) > 0){
            $_observation .= '<br>';
          }
          $_observation .= (count($weapon['buy']['Sidequest']) > 1) ? 'Consiga através das Sidequests' . implode(', ', $weapon['buy']['Sidequest']) . '. ' : 'Consiga através da sidequest' . implode(', ', $weapon['buy']['Sidequest']) . '. ';
        }
        if(isset($weapon['buy']['Bazaar'])){
          if(strlen($_observation) > 0){
            $_observation .= '<br>';
          }
          $_observation .= 'Também é possível obter no <b>Bazaar</b>.';
        }
        if(strlen($_observation) > 0){
          $weapon['acquire'] = $_observation;
        }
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
          return 6;
          // return 7;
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
      return 0;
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

        $sql_in = "INSERT INTO `games_armors`(`games_id`, `games_armors_categories_id`, `acquire`, `name`, `evade`, `magic_evade`, `defense`, `magic_defense`, `hp`, `mp`, `strength`, `magic`, `vit`, `speed`, `metal`, `price`, `games_licenses_id`, `created_at`, `updated_at`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $data['category'], $data['acquire'], $data['Accessory'],$data['Evade'],$data['Mag.Evade'], $data['Defense'], $data['MagResist'], $data['HP'], $data['MP'], $data['Str'], $data['MagPwr'], $data['Vit'], $data['Spd'], $data['Metal'], $data['Value'], $lastLicense]);

        $lastEnemyQuery   = $app->Db()->query("SELECT id FROM games_armors ORDER BY id DESC LIMIT 0,1");
        $lastEnemyID = $lastEnemyQuery->fetchAll(\PDO::FETCH_ASSOC);
        $lastEnemy = $lastEnemyID[0]['id'];
        //commentToBeDeleted

        
        // $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        // $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        // $lastFile = $lastFileID[0]['id'];

        // $url = $data['img'];
        // if(!empty($url)){
        //   $file = explode('/', $url);
        //   if (!file_exists($server_api_path . '/guias/armaduras/' . $lastEnemy . '/')) {
        //       mkdir($server_api_path . '/guias/armaduras/' . $lastEnemy . '/', 0777, true);
        //   }
        //   $img = $server_api_path . '/guias/armaduras/' . $lastEnemy . '/' . fileNameEdit(end($file), $lastFile);
        //   file_put_contents($img, file_get_contents($url));

        //   // print_r(end($file)); die();
        //   $sql_in = "INSERT INTO `files`(`users_id`, `files_types_id`, `title`, `original_title`, `folder`, `extension`, `active`, `size`) 
        //                   VALUES (1, 1, ?, ?, '" . '/guias/armaduras/' . $lastEnemy . '/' . "', '" . explode('.', end($file))[1] . "', 1, 0)";
        //   $up  = $app->Db()->prepare($sql_in);
        //   $up->execute([fileNameEdit(end($file), $lastFile), end($file)]);

        //   $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        //   $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        //   $lastFile = $lastFileID[0]['id'];

        //   $sql_update = "UPDATE `games_armors` SET icon = $lastFile WHERE id = $lastEnemy";
        //   $up_enemies  = $app->Db()->prepare($sql_update);
        //   $up_enemies->execute();
        // }
        // $url = $data['img2'];
        // if(!empty($url)){
        //   $file = explode('/', $url);
        //   if (!file_exists($server_api_path . '/guias/armaduras/' . $lastEnemy . '/')) {
        //       mkdir($server_api_path . '/guias/armaduras/' . $lastEnemy . '/', 0777, true);
        //   }
        //   $img = $server_api_path . '/guias/armaduras/' . $lastEnemy . '/' . fileNameEdit(end($file), $lastFile);
        //   file_put_contents($img, file_get_contents($url));

        //   // print_r(end($file)); die();
        //   $sql_in = "INSERT INTO `files`(`users_id`, `files_types_id`, `title`, `original_title`, `folder`, `extension`, `active`, `size`) 
        //                   VALUES (1, 1, ?, ?, '" . '/guias/armaduras/' . $lastEnemy . '/' . "', '" . explode('.', end($file))[1] . "', 1, 0)";
        //   $up  = $app->Db()->prepare($sql_in);
        //   $up->execute([fileNameEdit(end($file), $lastFile), end($file)]);

        //   $lastFileIDQuery   = $app->Db()->query("SELECT id FROM files ORDER BY id DESC LIMIT 0,1");
        //   $lastFileID     = $lastFileIDQuery->fetchAll(\PDO::FETCH_ASSOC);
        //   $lastFile = $lastFileID[0]['id'];

        //   $sql_update = "UPDATE `games_armors` SET image = $lastFile WHERE id = $lastEnemy";
        //   $up_enemies  = $app->Db()->prepare($sql_update);
        //   $up_enemies->execute();
        // }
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