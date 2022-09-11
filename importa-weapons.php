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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Mythril_Sword_(Final_Fantasy_XII)" title="Mythril Sword (Final Fantasy XII)"><span id="Mythril_Sword" class="attach">Mythril Sword</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/cf/MythrilSword-ffxii.png/revision/latest?cb=20130704155704" class="image"><img alt="MythrilSword-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/cf/MythrilSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704155704" decoding="async" width="75" height="75" data-image-name="MythrilSword-ffxii.png" data-image-key="MythrilSword-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/cf/MythrilSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704155704" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Mythril_Sword" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>14
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>(300)
</td>
<td><a href="/wiki/License_Board#Smallswords-int" title="License Board">Smallswords</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Phase 2 Dig) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield)<br><b>Initial:</b> <a href="/wiki/Reks_(Final_Fantasy_XII_party_member)" title="Reks (Final Fantasy XII party member)">Reks</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Broadsword_(Final_Fantasy_XII)" title="Broadsword (Final Fantasy XII)"><span id="Broadsword" class="attach">Broadsword</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/06/Broadsword-ffxii.png/revision/latest?cb=20130703183422" class="image"><img alt="Broadsword-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/06/Broadsword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703183422" decoding="async" width="75" height="75" data-image-name="Broadsword-ffxii.png" data-image-key="Broadsword-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/06/Broadsword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703183422" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Broadsword" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>14
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>1
</td>
<td>390
</td>
<td><a href="/wiki/License_Board#Swords_1-int" title="License Board">Swords 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> (Corridor of Sand) / <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (Northern Sluiceway)<br><b>Drop:</b> <a href="/wiki/Sleipnir_(Final_Fantasy_XII)" title="Sleipnir (Final Fantasy XII)">Sleipnir</a> (3%)<br><b>Steal:</b> <a href="/wiki/Cactoid_(Final_Fantasy_XII)" title="Cactoid (Final Fantasy XII)">Cactoid</a> (3%) / <a href="/wiki/Cactite" title="Cactite">Cactite</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Longsword_(Final_Fantasy_XII)" title="Longsword (Final Fantasy XII)"><span id="Longsword" class="attach">Longsword</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/ad/Longsword-ffxii.png/revision/latest?cb=20130704120708" class="image"><img alt="Longsword-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/ad/Longsword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704120708" decoding="async" width="75" height="75" data-image-name="Longsword-ffxii.png" data-image-key="Longsword-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/ad/Longsword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704120708" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Longsword" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>20
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>1
</td>
<td>800
</td>
<td><a href="/wiki/License_Board#Swords_2-int" title="License Board">Swords 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 10 Channel (Flooded))<br><b>Initial:</b> <a href="/wiki/Ashe_(Final_Fantasy_XII_party_member)" title="Ashe (Final Fantasy XII party member)">Ashe</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Iron_Sword_(Final_Fantasy_XII)" title="Iron Sword (Final Fantasy XII)"><span id="Iron_Sword" class="attach">Iron Sword</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/4f/IronSword-ffxii.png/revision/latest?cb=20130704113903" class="image"><img alt="IronSword-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/4f/IronSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704113903" decoding="async" width="75" height="75" data-image-name="IronSword-ffxii.png" data-image-key="IronSword-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/4f/IronSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704113903" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Iron_Sword" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>25
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>2
</td>
<td>1,250
</td>
<td><a href="/wiki/License_Board#Swords_2-int" title="License Board">Swords 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> (Starboard Section)<br><b>Drop:</b> <a href="/wiki/Razorfin" title="Razorfin">Razorfin</a> (3%)<br><b>Steal:</b> <a href="/wiki/Mimic_(Final_Fantasy_XII)" title="Mimic (Final Fantasy XII)">Mimic</a> (3%) / <a href="/wiki/Seeker_(Final_Fantasy_XII)" title="Seeker (Final Fantasy XII)">Seeker</a> (10%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Iron-forged Blade</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Mythril_Blade_(Final_Fantasy_XII)" title="Mythril Blade (Final Fantasy XII)"><span id="Mythril_Blade" class="attach">Mythril Blade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b5/MythrilBlade-ffxii.png/revision/latest?cb=20130704143358" class="image"><img alt="MythrilBlade-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b5/MythrilBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704143358" decoding="async" width="75" height="81" data-image-name="MythrilBlade-ffxii.png" data-image-key="MythrilBlade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b5/MythrilBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704143358" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Mythril_Blade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>23
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>(1,500)
</td>
<td>―
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (The Slumbermead)<br><b>Initial:</b> <a href="/wiki/Basch_(Final_Fantasy_XII_party_member)" title="Basch (Final Fantasy XII party member)">Basch</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Zwill_Blade_(Final_Fantasy_XII)" title="Zwill Blade (Final Fantasy XII)"><span id="Zwill_Blade" class="attach">Zwill Blade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f4/ZwillBlade-ffxii.png/revision/latest?cb=20130705012749" class="image"><img alt="ZwillBlade-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f4/ZwillBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705012749" decoding="async" width="75" height="75" data-image-name="ZwillBlade-ffxii.png" data-image-key="ZwillBlade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f4/ZwillBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705012749" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Zwill_Blade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>30
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>1
</td>
<td>1,800
</td>
<td><a href="/wiki/License_Board#Swords_3-int" title="License Board">Swords 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> (Sub-control Room)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Ancient_Sword_(Final_Fantasy_XII)" title="Ancient Sword (Final Fantasy XII)"><span id="Ancient_Sword" class="attach">Ancient Sword</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/AncientSword-ffxii.png/revision/latest?cb=20130703135223" class="image"><img alt="AncientSword-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/AncientSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703135223" decoding="async" width="75" height="75" data-image-name="AncientSword-ffxii.png" data-image-key="AncientSword-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/AncientSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703135223" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Ancient_Sword" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>35
</td>
<td>5
</td>
<td>―
</td>
<td><a href="/wiki/Petrify_(Final_Fantasy_XII)" class="mw-redirect" title="Petrify (Final Fantasy XII)">Petrify</a> (15%)
</td>
<td>32
</td>
<td>5%
</td>
<td>1
</td>
<td>2,450
</td>
<td><a href="/wiki/License_Board#Swords_3-int" title="License Board">Swords 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Platform 1 - Refinery)<br><b>Steal:</b> <a href="/wiki/Urutan_Eater" title="Urutan Eater">Urutan Eater</a> (10%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Blood_Sword_(Final_Fantasy_XII)" title="Blood Sword (Final Fantasy XII)"><span id="Blood_Sword" class="attach">Blood Sword</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/48/BloodSword-ffxii.png/revision/latest?cb=20130703182305" class="image"><img alt="BloodSword-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/48/BloodSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703182305" decoding="async" width="75" height="76" data-image-name="BloodSword-ffxii.png" data-image-key="BloodSword-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/48/BloodSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703182305" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#BloodSword" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>38
</td>
<td>5
</td>
<td>―
</td>
<td><a href="/wiki/Sap_(Final_Fantasy_XII)" class="mw-redirect" title="Sap (Final Fantasy XII)">Sap</a> (100%)
</td>
<td>32
</td>
<td>5%
</td>
<td>1
</td>
<td>(2,880)
</td>
<td><a href="/wiki/License_Board#Blood_Sword-int" title="License Board">Blood Sword (50)</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> (Cloister of Flame) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Rays of Ashen Light) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road)<br><b>Drop:</b> <a href="/wiki/Seeker_(Final_Fantasy_XII)" title="Seeker (Final Fantasy XII)">Seeker</a> (Henne Mines - 1%) / <a href="/wiki/Seeker_(Final_Fantasy_XII)" title="Seeker (Final Fantasy XII)">Seeker</a> (Tomb of Raithwall - 1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Lohengrin_(Final_Fantasy_XII)" title="Lohengrin (Final Fantasy XII)"><span id="Lohengrin" class="attach">Lohengrin</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/85/Lohengrin-ffxii.png/revision/latest?cb=20130704120313" class="image"><img alt="Lohengrin-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/85/Lohengrin-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704120313" decoding="async" width="75" height="64" data-image-name="Lohengrin-ffxii.png" data-image-key="Lohengrin-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/85/Lohengrin-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704120313" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Lohengrin" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>40
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>1
</td>
<td>3,200
</td>
<td><a href="/wiki/License_Board#Swords_4-int" title="License Board">Swords 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Simoon Bluff)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Flametongue_(Final_Fantasy_XII)" title="Flametongue (Final Fantasy XII)"><span id="Flametongue" class="attach">Flametongue</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/cb/Flametongue-ffxii.png/revision/latest?cb=20130704001950" class="image"><img alt="Flametongue-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/cb/Flametongue-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704001950" decoding="async" width="75" height="75" data-image-name="Flametongue-ffxii.png" data-image-key="Flametongue-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/cb/Flametongue-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704001950" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Flametongue" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>45
</td>
<td>5
</td>
<td>Effect: <a href="/wiki/Fire_(Final_Fantasy_XII_element)" class="mw-redirect" title="Fire (Final Fantasy XII element)">Fire</a>
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>1
</td>
<td>4,000
</td>
<td><a href="/wiki/License_Board#Swords_4-int" title="License Board">Swords 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains</a> (Tracks of the Beast) / <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (Halls of Ardent Darkness) / <a href="/wiki/Ozmone_Plain" title="Ozmone Plain">Ozmone Plain</a> (The Shred) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Uazcuff Hills)<br><b>Steal:</b> <a href="/wiki/King_Bomb_(Final_Fantasy_XII)" title="King Bomb (Final Fantasy XII)">King Bomb</a> in Trial Mode <a href="/wiki/Trial_Mode#21" title="Trial Mode">Stage 21</a> (uncommon)<br><b>Poach:</b> <a href="/wiki/Jelly_(Final_Fantasy_XII)" title="Jelly (Final Fantasy XII)">Jelly</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Burning Blade</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Demonsbane_(Final_Fantasy_XII)" title="Demonsbane (Final Fantasy XII)"><span id="Demonsbane" class="attach">Demonsbane</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/1d/Demonsbane-ffxii.png/revision/latest?cb=20130703234741" class="image"><img alt="Demonsbane-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/1d/Demonsbane-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703234741" decoding="async" width="75" height="75" data-image-name="Demonsbane-ffxii.png" data-image-key="Demonsbane-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/1d/Demonsbane-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703234741" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Demonsbane" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>51
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>1
</td>
<td>5,200
</td>
<td><a href="/wiki/License_Board#Swords_5-int" title="License Board">Swords 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (The Yoma) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Icebound Flow)<br><b>Drop:</b> <a href="/wiki/Yeti_(Final_Fantasy_XII)" title="Yeti (Final Fantasy XII)">Yeti</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Icebrand_(Final_Fantasy_XII)" title="Icebrand (Final Fantasy XII)"><span id="Icebrand" class="attach">Icebrand</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/93/Icebrand-ffxii.png/revision/latest?cb=20130704062632" class="image"><img alt="Icebrand-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/93/Icebrand-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704062632" decoding="async" width="75" height="75" data-image-name="Icebrand-ffxii.png" data-image-key="Icebrand-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/93/Icebrand-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704062632" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Icebrand" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>55
</td>
<td>5
</td>
<td>Effect: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a>
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>2
</td>
<td>6,000
</td>
<td><a href="/wiki/License_Board#Swords_5-int" title="License Board">Swords 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (The Zeviah Span) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Silverflow's End)<br><b>Drop:</b> <a href="/wiki/Zombie_Warrior" title="Zombie Warrior">Zombie Warrior</a> (1%)<br><b>Steal:</b> <a href="/wiki/Mateus_(Final_Fantasy_XII_boss)" title="Mateus (Final Fantasy XII boss)">Mateus</a> (Trial Mode <a href="/wiki/Trial_Mode#16" title="Trial Mode">Stage 16</a>; rare)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#For_Whom_the_Wyrm_Tolls" title="Hunt (Final Fantasy XII)">For Whom the Wyrm Tolls</a> (<a href="/wiki/Ring_Wyrm" title="Ring Wyrm">Ring Wyrm</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Platinum_Sword_(Final_Fantasy_XII)" title="Platinum Sword (Final Fantasy XII)"><span id="Platinum_Sword" class="attach">Platinum Sword</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/a1/PlatinumSword-ffxii.png/revision/latest?cb=20130704172515" class="image"><img alt="PlatinumSword-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/a1/PlatinumSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704172515" decoding="async" width="75" height="75" data-image-name="PlatinumSword-ffxii.png" data-image-key="PlatinumSword-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/a1/PlatinumSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704172515" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Platinum_Sword" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>61
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>0
</td>
<td>7,400
</td>
<td><a href="/wiki/License_Board#Swords_6-int" title="License Board">Swords 6</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a><br><b>Treasure:</b> <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Reason)<br><b>Drop:</b> <a href="/wiki/Mandragora_(Final_Fantasy_XII)" title="Mandragora (Final Fantasy XII)">Mandragora</a> (1%)<br><b>Steal:</b> <a href="/wiki/Twintania_(Final_Fantasy_XII)" title="Twintania (Final Fantasy XII)">Twintania</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bastard_Sword_(Final_Fantasy_XII)" title="Bastard Sword (Final Fantasy XII)"><span id="Bastard_Sword" class="attach">Bastard Sword</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/03/BastardSword-ffxii.png/revision/latest?cb=20130703143729" class="image"><img alt="BastardSword-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/03/BastardSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703143729" decoding="async" width="75" height="75" data-image-name="BastardSword-ffxii.png" data-image-key="BastardSword-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/03/BastardSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703143729" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Bastard_Sword" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>67
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>2
</td>
<td>8,900
</td>
<td><a href="/wiki/License_Board#Swords_6-int" title="License Board">Swords 6</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Salikawood_(Final_Fantasy_XII)" title="Salikawood (Final Fantasy XII)">Salikawood</a> (Diverging Way) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Garden of Life's Circle)<br><b>Drop:</b> <a href="/wiki/Skulwyrm" title="Skulwyrm">Skulwyrm</a> (Zertinan Caverns - 1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Diamond_Sword_(Final_Fantasy_XII)" title="Diamond Sword (Final Fantasy XII)"><span id="Diamond_Sword" class="attach">Diamond Sword</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/0b/DiamondSword-ffxii.png/revision/latest?cb=20130703234917" class="image"><img alt="DiamondSword-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/0b/DiamondSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703234917" decoding="async" width="75" height="76" data-image-name="DiamondSword-ffxii.png" data-image-key="DiamondSword-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/0b/DiamondSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703234917" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Diamond_Sword" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>73
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>0
</td>
<td>10,600
</td>
<td><a href="/wiki/License_Board#Swords_7-int" title="License Board">Swords 7</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Caima Hills) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Garden of Life's Circle)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Warped Blade</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Runeblade_(Final_Fantasy_XII)" title="Runeblade (Final Fantasy XII)"><span id="Runeblade" class="attach">Runeblade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/71/Runeblade-ffxii.png/revision/latest?cb=20130704175448" class="image"><img alt="Runeblade-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/71/Runeblade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704175448" decoding="async" width="75" height="75" data-image-name="Runeblade-ffxii.png" data-image-key="Runeblade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/71/Runeblade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704175448" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Runeblade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>78
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>2
</td>
<td>12,100
</td>
<td><a href="/wiki/License_Board#Swords_7-int" title="License Board">Swords 7</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Uazcuff Hills) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Cloister of the Highborn)<br><b>Drop:</b> <a href="/wiki/Babil_(Final_Fantasy_XII)" title="Babil (Final Fantasy XII)">Babil</a> (3%)<br><b>Sidequest:</b> <a href="/wiki/Ktjn" title="Ktjn">Conversations with Ktjn</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Deathbringer_(Final_Fantasy_XII)" title="Deathbringer (Final Fantasy XII)"><span id="Deathbringer" class="attach">Deathbringer</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/8d/Deathbringer-ffxii.png/revision/latest?cb=20130703233806" class="image"><img alt="Deathbringer-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/8d/Deathbringer-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703233806" decoding="async" width="75" height="82" data-image-name="Deathbringer-ffxii.png" data-image-key="Deathbringer-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/8d/Deathbringer-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703233806" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Deathbringer" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>83
</td>
<td>5
</td>
<td>―
</td>
<td><a href="/wiki/K.O._(Final_Fantasy_XII)" class="mw-redirect" title="K.O. (Final Fantasy XII)">KO</a> (12%)
</td>
<td>32
</td>
<td>5%
</td>
<td>2
</td>
<td>13,700
</td>
<td><a href="/wiki/License_Board#Swords_8-int" title="License Board">Swords 8</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (The Edge of Reason)<br><b>Steal:</b> <a href="/wiki/Ithuno" title="Ithuno">Ithuno</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">The Leering Blade</a><br><b>Sidequest:</b> <a href="/wiki/Great_cockatrice_escape" title="Great cockatrice escape">Great cockatrice escape</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Stoneblade_(Final_Fantasy_XII)" title="Stoneblade (Final Fantasy XII)"><span id="Stoneblade" class="attach">Stoneblade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/7d/Stoneblade-ffxii.png/revision/latest?cb=20130704224609" class="image"><img alt="Stoneblade-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/7d/Stoneblade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704224609" decoding="async" width="75" height="75" data-image-name="Stoneblade-ffxii.png" data-image-key="Stoneblade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/7d/Stoneblade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704224609" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Stoneblade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>95
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>2
</td>
<td>(17,500)
</td>
<td><a href="/wiki/License_Board#Swords_8-int" title="License Board">Swords 8</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Terraced Bank)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Darksteel Blade</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Durandal_(Final_Fantasy_XII)" title="Durandal (Final Fantasy XII)"><span id="Durandal" class="attach">Durandal</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/45/Durandal-ffxii.png/revision/latest?cb=20130703235945" class="image"><img alt="Durandal-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/45/Durandal-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703235945" decoding="async" width="75" height="75" data-image-name="Durandal-ffxii.png" data-image-key="Durandal-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/45/Durandal-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703235945" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Durandal" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>99
</td>
<td>5
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>5%
</td>
<td>2
</td>
<td>(19,600)
</td>
<td><a href="/wiki/License_Board#Swords_9-int" title="License Board">Swords 9</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Terraced Bank)<br><b>Drop:</b> <a href="/wiki/Velelu" title="Velelu">Velelu</a> (1%)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Great_Trango" title="Great Trango"><span id="Great_Trango" class="attach">Great Trango</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/63/Trango_Tower_FFXII_Screenshot.png/revision/latest?cb=20190118175948" class="image"><img alt="Trango Tower FFXII Screenshot.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/63/Trango_Tower_FFXII_Screenshot.png/revision/latest/scale-to-width-down/75?cb=20190118175948" decoding="async" width="75" height="69" data-image-name="Trango Tower FFXII Screenshot.png" data-image-key="Trango_Tower_FFXII_Screenshot.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/63/Trango_Tower_FFXII_Screenshot.png/revision/latest/scale-to-width-down/75?cb=20190118175948" class=" lazyloaded"></a>
</th>
<td>153
</td>
<td>0
</td>
<td>―
</td>
<td>―
</td>
<td>25
</td>
<td>30%
</td>
<td>2
</td>
<td>(0)
</td>
<td>―
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Special Properties:</b> Invisible
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Subterra" title="Subterra">Pharos - Subterra</a> (Abyssal - South)<br><b>Steal:</b> <a href="/wiki/Zodiark_(Final_Fantasy_XII_boss)" title="Zodiark (Final Fantasy XII boss)">Zodiark</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Karkata" title="Karkata"><span id="Karkata" class="attach">Karkata</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/48/BloodSword-ffxii.png/revision/latest?cb=20130703182305" class="image"><img alt="BloodSword-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/48/BloodSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703182305" decoding="async" width="75" height="76" data-image-name="BloodSword-ffxii.png" data-image-key="BloodSword-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/48/BloodSword-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703182305" class=" ls-is-cached lazyloaded"></a><br>
</th>
<td>92
</td>
<td>16
</td>
<td>―
</td>
<td><a href="/wiki/Confuse_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Confuse (Final Fantasy XII status effect)">Confuse</a> (100%)
</td>
<td>32
</td>
<td>7%
</td>
<td>1
</td>
<td>(21,600)
</td>
<td><a href="/wiki/License_Board#Karkata-int" title="License Board">Karkata</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Crimson Blade</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Simha" title="Simha"><span id="Simha" class="attach">Simha</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/45/Durandal-ffxii.png/revision/latest?cb=20130703235945" class="image"><img alt="Durandal-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/45/Durandal-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703235945" decoding="async" width="75" height="75" data-image-name="Durandal-ffxii.png" data-image-key="Durandal-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/45/Durandal-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703235945" class=" ls-is-cached lazyloaded"></a><br>
</th>
<td>103
</td>
<td>15
</td>
<td>―
</td>
<td>―
</td>
<td>32
</td>
<td>10%
</td>
<td>2
</td>
<td>(23,600)
</td>
<td><a href="/wiki/License_Board#Swords_9-int" title="License Board">Swords 9</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Well-forged Blade</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Kumbha" title="Kumbha"><span id="Kumbha" class="attach">Kumbha</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/dc/Masamune-ffxii.png/revision/latest?cb=20130704140858" class="image"><img alt="Masamune-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/d/dc/Masamune-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140858" decoding="async" width="75" height="70" data-image-name="Masamune-ffxii.png" data-image-key="Masamune-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/dc/Masamune-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140858" class=" lazyloaded"></a>
</th>
<td>117
</td>
<td>40
</td>
<td>―
</td>
<td>―
</td>
<td>31
</td>
<td>35%
</td>
<td>2
</td>
<td>(27,700)
</td>
<td><a href="/wiki/License_Board#Kumbha-int" title="License Board">Kumbha</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Special Properties:</b> Range: 2 / Knockback: 0 / Damage Formula: Same as Katana
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Master-crafted Blade</a>
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Handaxe_(Final_Fantasy_XII)" title="Handaxe (Final Fantasy XII)"><span id="Handaxe" class="attach">Handaxe</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/5a/Handaxe-ffxii.png/revision/latest?cb=20130704055835" class="image"><img alt="Handaxe-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/5a/Handaxe-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704055835" decoding="async" width="75" height="80" data-image-name="Handaxe-ffxii.png" data-image-key="Handaxe-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/5a/Handaxe-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704055835" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Handaxe" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>17
</td>
<td>6
</td>
<td>—
</td>
<td>—
</td>
<td>29
</td>
<td>6%
</td>
<td>1
</td>
<td>420
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_1-int" title="License Board">Axes &amp; Hammers 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Banks of the Nebra)<br><b>Steal:</b> <a href="/wiki/Steeling" title="Steeling">Steeling</a> (Lhusu Mines - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Broadaxe_(Final_Fantasy_XII)" title="Broadaxe (Final Fantasy XII)"><span id="Broadaxe" class="attach">Broadaxe</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/60/Broadaxe-ffxii.png/revision/latest?cb=20130703183202" class="image"><img alt="Broadaxe-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/60/Broadaxe-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703183202" decoding="async" width="75" height="75" data-image-name="Broadaxe-ffxii.png" data-image-key="Broadaxe-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/60/Broadaxe-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703183202" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Broadaxe" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>36
</td>
<td>6
</td>
<td>—
</td>
<td>—
</td>
<td>29
</td>
<td>6%
</td>
<td>1
</td>
<td>1,600
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_2-int" title="License Board">Axes &amp; Hammers 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Drop:</b> <a href="/wiki/Tallow_(Final_Fantasy_XII)" title="Tallow (Final Fantasy XII)">Tallow</a> (1%)<br><b>Steal:</b> <a href="/wiki/Earth_Tyrant" title="Earth Tyrant">Earth Tyrant</a> (Trial Mode <a href="/wiki/Trial_Mode#19" title="Trial Mode">Stage 19</a>; common)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Slasher_(Final_Fantasy_XII)" title="Slasher (Final Fantasy XII)"><span id="Slasher" class="attach">Slasher</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f6/Slasher-ffxii.png/revision/latest?cb=20130704223322" class="image"><img alt="Slasher-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f6/Slasher-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704223322" decoding="async" width="75" height="72" data-image-name="Slasher-ffxii.png" data-image-key="Slasher-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f6/Slasher-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704223322" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Slasher" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>54
</td>
<td>6
</td>
<td>—
</td>
<td>—
</td>
<td>29
</td>
<td>6%
</td>
<td>1
</td>
<td>4,000
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_3-int" title="License Board">Axes &amp; Hammers 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Rains</a> (Gizas North Bank) / <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (Hourglass Basin, Halls of Ardent Darkness) / <a href="/wiki/Ozmone_Plain" title="Ozmone Plain">Ozmone Plain</a> (Field of Light Winds) / Trial Mode <a href="/wiki/Trial_Mode#40" title="Trial Mode">Stage 40</a> (with Diamond Armlet)<br><b>Drop:</b> <a href="/wiki/Werewolf_(Final_Fantasy_XII)" title="Werewolf (Final Fantasy XII)">Werewolf</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Hammerhead_(Final_Fantasy_XII)" title="Hammerhead (Final Fantasy XII)"><span id="Hammerhead" class="attach">Hammerhead</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/ab/Hammerhead-ffxii.png/revision/latest?cb=20130704055720" class="image"><img alt="Hammerhead-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/ab/Hammerhead-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704055720" decoding="async" width="75" height="81" data-image-name="Hammerhead-ffxii.png" data-image-key="Hammerhead-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/ab/Hammerhead-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704055720" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Hammerhead" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>81
</td>
<td>6
</td>
<td>—
</td>
<td>—
</td>
<td>29
</td>
<td>6%
</td>
<td>1
</td>
<td>8,000
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_4-int" title="License Board">Axes &amp; Hammers 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (The Yoma) / <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Reason)<br><b>Drop:</b> <a href="/wiki/Gorgimera_(Final_Fantasy_XII)" title="Gorgimera (Final Fantasy XII)">Gorgimera</a> (Zertinan Caverns - 1%)<br><b>Steal:</b> <a href="/wiki/Gorgimera_(Final_Fantasy_XII)" title="Gorgimera (Final Fantasy XII)">Gorgimera</a> (Sochen Cave Palace - 3%) / <a href="/wiki/Behemoth_(Final_Fantasy_XII)" title="Behemoth (Final Fantasy XII)">Behemoth</a> (rare) in Trial Mode <a href="/wiki/Trial_Mode#37" title="Trial Mode">Stage 37</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Francisca_(Final_Fantasy_XII)" title="Francisca (Final Fantasy XII)"><span id="Francisca" class="attach">Francisca</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/33/Francisca-ffxii.png/revision/latest?cb=20130704044703" class="image"><img alt="Francisca-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/33/Francisca-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704044703" decoding="async" width="75" height="75" data-image-name="Francisca-ffxii.png" data-image-key="Francisca-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/33/Francisca-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704044703" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Francisca" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>88
</td>
<td>6
</td>
<td>—
</td>
<td>—
</td>
<td>29
</td>
<td>6%
</td>
<td>1
</td>
<td>9,500
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_5-int" title="License Board">Axes &amp; Hammers 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Limatra Hills) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Highlands)<br><b>Drop:</b> <a href="/wiki/Mimeo" title="Mimeo">Mimeo</a> (Barheim Passage - 3%) / <a href="/wiki/Cerberus_(Final_Fantasy_XII)" title="Cerberus (Final Fantasy XII)">Cerberus</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">War Axe</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Greataxe_(Final_Fantasy_XII)" title="Greataxe (Final Fantasy XII)"><span id="Greataxe" class="attach">Greataxe</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b2/Greataxe-ffxii.png/revision/latest?cb=20130704054620" class="image"><img alt="Greataxe-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b2/Greataxe-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704054620" decoding="async" width="75" height="75" data-image-name="Greataxe-ffxii.png" data-image-key="Greataxe-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b2/Greataxe-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704054620" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Greataxe" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>110
</td>
<td>6
</td>
<td>—
</td>
<td>—
</td>
<td>29
</td>
<td>6%
</td>
<td>2
</td>
<td>12,000
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_6-int" title="License Board">Axes &amp; Hammers 6</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> (After Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (Colosseum)<br><b>Drop:</b> <a href="/wiki/Gemhorn" title="Gemhorn">Gemhorn</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Golden_Axe_(Final_Fantasy_XII)" title="Golden Axe (Final Fantasy XII)"><span id="Golden_Axe" class="attach">Golden Axe</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/ad/GoldenAxe-ffxii.png/revision/latest?cb=20130704051340" class="image"><img alt="GoldenAxe-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/ad/GoldenAxe-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704051340" decoding="async" width="75" height="59" data-image-name="GoldenAxe-ffxii.png" data-image-key="GoldenAxe-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/ad/GoldenAxe-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704051340" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Golden_Axe" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>120
</td>
<td>6
</td>
<td>—
</td>
<td>—
</td>
<td>29
</td>
<td>6%
</td>
<td>2
</td>
<td>(15,000)
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_6-int" title="License Board">Axes &amp; Hammers 6</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Terraced Bank) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Cloister of Reason)<br><b>Steal:</b> <a href="/wiki/Reaver_(Final_Fantasy_XII)" title="Reaver (Final Fantasy XII)">Reaver</a> (Pharos - Subterra - 3%) / <a href="/wiki/High_Reaver" title="High Reaver">High Reaver</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Golden Battle Axe</a>
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Iron_Hammer_(Final_Fantasy_XII)" title="Iron Hammer (Final Fantasy XII)"><span id="Iron_Hammer" class="attach">Iron Hammer</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/d9/IronHammer-ffxii.png/revision/latest?cb=20130704063219" class="image"><img alt="IronHammer-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/d/d9/IronHammer-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704063219" decoding="async" width="75" height="75" data-image-name="IronHammer-ffxii.png" data-image-key="IronHammer-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/d9/IronHammer-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704063219" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Iron_Hammer" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>24
</td>
<td>2
</td>
<td>—
</td>
<td>—
</td>
<td>32
</td>
<td>8%
</td>
<td>1
</td>
<td>900
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_2-int" title="License Board">Axes &amp; Hammers 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (The Zeviah Subterrane)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/War_Hammer_(Final_Fantasy_XII)" title="War Hammer (Final Fantasy XII)"><span id="War_Hammer" class="attach">War Hammer</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/63/WarHammer-ffxii.png/revision/latest?cb=20130705005906" class="image"><img alt="WarHammer-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/63/WarHammer-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705005906" decoding="async" width="75" height="73" data-image-name="WarHammer-ffxii.png" data-image-key="WarHammer-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/63/WarHammer-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705005906" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#War_Hammer" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>42
</td>
<td>2
</td>
<td>—
</td>
<td>—
</td>
<td>32
</td>
<td>8%
</td>
<td>1
</td>
<td>2,500
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_3-int" title="License Board">Axes &amp; Hammers 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (East Junction) / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Vaddu Strand)<br><b>Steal:</b> <a href="/wiki/Hybrid_Gator_(Final_Fantasy_XII)" title="Hybrid Gator (Final Fantasy XII)">Hybrid Gator</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Sledgehammer_(Final_Fantasy_XII)" title="Sledgehammer (Final Fantasy XII)"><span id="Sledgehammer" class="attach">Sledgehammer</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f3/Sledgehammer-ffxii.png/revision/latest?cb=20130704223534" class="image"><img alt="Sledgehammer-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f3/Sledgehammer-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704223534" decoding="async" width="75" height="75" data-image-name="Sledgehammer-ffxii.png" data-image-key="Sledgehammer-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f3/Sledgehammer-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704223534" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Sledgehammer" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>66
</td>
<td>2
</td>
<td>—
</td>
<td><a href="/wiki/Disable_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Disable (Final Fantasy XII status effect)">Disable</a> (20%)
</td>
<td>32
</td>
<td>8%
</td>
<td>2
</td>
<td>6,000
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_4-int" title="License Board">Axes &amp; Hammers 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (The Zeviah Span) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Silverflow's End)<br><b>Drop:</b> <a href="/wiki/Tyranorox" title="Tyranorox">Tyranorox</a> (1%) / <a href="/wiki/Humbaba_(Final_Fantasy_XII)" title="Humbaba (Final Fantasy XII)">Humbaba</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Morning_Star_(Final_Fantasy_XII)" title="Morning Star (Final Fantasy XII)"><span id="Morning_Star" class="attach">Morning Star</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/57/MorningStar-ffxii.png/revision/latest?cb=20130704142000" class="image"><img alt="MorningStar-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/57/MorningStar-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704142000" decoding="async" width="75" height="74" data-image-name="MorningStar-ffxii.png" data-image-key="MorningStar-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/57/MorningStar-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704142000" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Morning_Star" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>100
</td>
<td>2
</td>
<td>—
</td>
<td>—
</td>
<td>32
</td>
<td>8%
</td>
<td>2
</td>
<td>10,000
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_5-int" title="License Board">Axes &amp; Hammers 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (The Edge of Reason)<br><b>Drop:</b> <a href="/wiki/Ose_(Final_Fantasy_XII)" title="Ose (Final Fantasy XII)">Ose</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Scorpion_Tail_(Final_Fantasy_XII)" title="Scorpion Tail (Final Fantasy XII)"><span id="Scorpion_Tail" class="attach">Scorpion Tail</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/c1/ScorpionTail-ffxii.png/revision/latest?cb=20130704222022" class="image"><img alt="ScorpionTail-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/c1/ScorpionTail-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704222022" decoding="async" width="75" height="75" data-image-name="ScorpionTail-ffxii.png" data-image-key="ScorpionTail-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/c1/ScorpionTail-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704222022" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Scorpion_Tail" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>124
</td>
<td>2
</td>
<td>—
</td>
<td>—
</td>
<td>32
</td>
<td>8%
</td>
<td>2
</td>
<td>(19,000)
</td>
<td><a href="/wiki/License_Board#Axes_&amp;_Hammers_7-int" title="License Board">Axes &amp; Hammers 7</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield)<br><b>Drop:</b> <a href="/wiki/Glaring_Eye" title="Glaring Eye">Glaring Eye</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Vrscika" title="Vrscika"><span id="Vrscika" class="attach">Vrscika</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/c1/ScorpionTail-ffxii.png/revision/latest?cb=20130704222022" class="image"><img alt="ScorpionTail-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/c1/ScorpionTail-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704222022" decoding="async" width="75" height="75" data-image-name="ScorpionTail-ffxii.png" data-image-key="ScorpionTail-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/c1/ScorpionTail-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704222022" class=" lazyloaded"></a>
</th>
<td>133
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td>
<td>32
</td>
<td>20%
</td>
<td>2
</td>
<td>(26,800)
</td>
<td><a href="/wiki/License_Board#Vrscika-int" title="License Board">Vrscika</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">The Scorpion</a>
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Mace_(Final_Fantasy_XII)" title="Mace (Final Fantasy XII)"><span id="Mace" class="attach">Mace</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/a0/Mace-ffxii.png/revision/latest?cb=20130704140025" class="image"><img alt="Mace-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/a0/Mace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140025" decoding="async" width="75" height="75" data-image-name="Mace-ffxii.png" data-image-key="Mace-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/a0/Mace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140025" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Mace" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>17
</td>
<td>4
</td>
<td>—
</td>
<td>—
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>550
</td>
<td><a href="/wiki/License_Board#Maces_1-int" title="License Board">Maces 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 10 Channel (Flooded))
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bronze_Mace_(Final_Fantasy_XII)" title="Bronze Mace (Final Fantasy XII)"><span id="Bronze_Mace" class="attach">Bronze Mace</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/7a/BronzeMace-ffxii.png/revision/latest?cb=20130703183637" class="image"><img alt="BronzeMace-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/7a/BronzeMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703183637" decoding="async" width="75" height="75" data-image-name="BronzeMace-ffxii.png" data-image-key="BronzeMace-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/7a/BronzeMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703183637" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Bronze_Mace" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>24
</td>
<td>4
</td>
<td>—
</td>
<td>—
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>1,100
</td>
<td><a href="/wiki/License_Board#Maces_1-int" title="License Board">Maces 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Shaft Entry)<br><b>Drop:</b> <a href="/wiki/Mesmenir_(Final_Fantasy_XII)" title="Mesmenir (Final Fantasy XII)">Mesmenir</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bhuj_(Final_Fantasy_XII)" title="Bhuj (Final Fantasy XII)"><span id="Bhuj" class="attach">Bhuj</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/Bhuj-ffxii.png/revision/latest?cb=20130703181929" class="image"><img alt="Bhuj-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/Bhuj-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703181929" decoding="async" width="75" height="75" data-image-name="Bhuj-ffxii.png" data-image-key="Bhuj-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/Bhuj-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703181929" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Bhuj" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>34
</td>
<td>4
</td>
<td>—
</td>
<td>—
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>2,200
</td>
<td><a href="/wiki/License_Board#Maces_2-int" title="License Board">Maces 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Platform 1 - East Tanks, Platform 1 - South Tanks)<br><b>Poach:</b> <a href="/wiki/Treant_(Final_Fantasy_XII)" title="Treant (Final Fantasy XII)">Treant</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Miter" title="Miter"><span id="Miter" class="attach">Miter</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/35/Mitre-ffxii.png/revision/latest?cb=20130704141727" class="image"><img alt="Mitre-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/35/Mitre-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704141727" decoding="async" width="75" height="70" data-image-name="Mitre-ffxii.png" data-image-key="Mitre-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/35/Mitre-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704141727" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Mitre" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>42
</td>
<td>4
</td>
<td>Effect: <a href="/wiki/Water_(Final_Fantasy_XII_element)" class="mw-redirect" title="Water (Final Fantasy XII element)">Water</a>
</td>
<td>—
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>3,650
</td>
<td><a href="/wiki/License_Board#Maces_2-int" title="License Board">Maces 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (Hourglass Basin, Halls of Ardent Darkness) / Trial Mode <a href="/wiki/Trial_Mode#38" title="Trial Mode">Stage 38</a> (with Diamond Armlet)<br><b>Steal:</b> <a href="/wiki/Rain_Dancer" title="Rain Dancer">Rain Dancer</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Thorned_Mace_(Final_Fantasy_XII)" title="Thorned Mace (Final Fantasy XII)"><span id="Thorned_Mace" class="attach">Thorned Mace</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/8b/ThornedMace-ffxii.png/revision/latest?cb=20130704230025" class="image"><img alt="ThornedMace-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/8b/ThornedMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704230025" decoding="async" width="75" height="71" data-image-name="ThornedMace-ffxii.png" data-image-key="ThornedMace-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/8b/ThornedMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704230025" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Thorned_Mace" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>53
</td>
<td>4
</td>
<td>—
</td>
<td><a href="/wiki/Poison_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Poison (Final Fantasy XII status effect)">Poison</a> (15%)
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>5,400
</td>
<td><a href="/wiki/License_Board#Maces_3-int" title="License Board">Maces 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Special Op Sector 5) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Karydine Glacier)<br><b>Poach:</b> <a href="/wiki/Malboro_King_(Final_Fantasy_XII)" title="Malboro King (Final Fantasy XII)">Malboro King</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Chaos_Mace" title="Chaos Mace"><span id="Chaos_Mace" class="attach">Chaos Mace</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/58/ChaosMace-ffxii.png/revision/latest?cb=20130703190320" class="image"><img alt="ChaosMace-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/58/ChaosMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703190320" decoding="async" width="75" height="74" data-image-name="ChaosMace-ffxii.png" data-image-key="ChaosMace-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/58/ChaosMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703190320" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Chaos_Mace" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>69
</td>
<td>4
</td>
<td>—
</td>
<td><a href="/wiki/Confuse_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Confuse (Final Fantasy XII status effect)">Confuse</a> (15%)
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>7,700
</td>
<td><a href="/wiki/License_Board#Maces_3-int" title="License Board">Maces 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Salikawood_(Final_Fantasy_XII)" title="Salikawood (Final Fantasy XII)">Salikawood</a> (Trunkwall Road) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Skytrail)<br><b>Drop:</b> <a href="/wiki/Cubus" title="Cubus">Cubus</a> (rare) in Trial Mode <a href="/wiki/Trial_Mode#28" title="Trial Mode">Stage 28</a><br><b>Steal:</b> <a href="/wiki/Charybterix_(Final_Fantasy_XII)" title="Charybterix (Final Fantasy XII)">Charybterix</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Doom_Mace_(Final_Fantasy_XII)" title="Doom Mace (Final Fantasy XII)"><span id="Doom_Mace" class="attach">Doom Mace</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/77/DoomMace-ffxii.png/revision/latest?cb=20130703235137" class="image"><img alt="DoomMace-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/77/DoomMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703235137" decoding="async" width="75" height="75" data-image-name="DoomMace-ffxii.png" data-image-key="DoomMace-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/77/DoomMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703235137" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Doom_Mace" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>75
</td>
<td>4
</td>
<td>—
</td>
<td><a href="/wiki/Doom_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Doom (Final Fantasy XII status effect)">Doom</a> (15%)
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>9,700
</td>
<td><a href="/wiki/License_Board#Maces_4-int" title="License Board">Maces 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Oliphzak Rise) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Hall of Slumbering Might)<br><b>Drop:</b> <a href="/wiki/Gargoyle_Baron" title="Gargoyle Baron">Gargoyle Baron</a> (1%)<br><b>Steal:</b> <a href="/wiki/Zalera_(Final_Fantasy_XII_boss)" title="Zalera (Final Fantasy XII boss)">Zalera</a> (uncommon) in Trial Mode <a href="/wiki/Trial_Mode#32" title="Trial Mode">Stage 32</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Zeus_Mace_(Final_Fantasy_XII)" title="Zeus Mace (Final Fantasy XII)"><span id="Zeus_Mace" class="attach">Zeus Mace</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/a1/ZeusMace-ffxii.png/revision/latest?cb=20130705012615" class="image"><img alt="ZeusMace-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/a1/ZeusMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705012615" decoding="async" width="75" height="76" data-image-name="ZeusMace-ffxii.png" data-image-key="ZeusMace-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/a1/ZeusMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705012615" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Zeus_Mace" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>81
</td>
<td>4
</td>
<td>Potency: <a href="/wiki/Dark_(Final_Fantasy_XII_element)" class="mw-redirect" title="Dark (Final Fantasy XII element)">Dark</a> (+50%)
</td>
<td>—
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>(12,000)
</td>
<td><a href="/wiki/License_Board#Maces_4-int" title="License Board">Maces 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Terraced Bank) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Suffering)<br><b>Drop:</b> <a href="/wiki/Mimeo" title="Mimeo">Mimeo</a> (Pharos - First Ascent - 3%) / <a href="/wiki/Minibug" title="Minibug">Minibug</a> (1%)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#The_Child_Snatcher" title="Hunt (Final Fantasy XII)">The Child Snatcher</a> (<a href="/wiki/Diabolos_(Final_Fantasy_XII)" title="Diabolos (Final Fantasy XII)">Diabolos</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Grand_Mace_(Final_Fantasy_XII)" title="Grand Mace (Final Fantasy XII)"><span id="Grand_Mace" class="attach">Grand Mace</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/45/GrandMace-ffxii.png/revision/latest?cb=20130704051534" class="image"><img alt="GrandMace-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/45/GrandMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704051534" decoding="async" width="75" height="75" data-image-name="GrandMace-ffxii.png" data-image-key="GrandMace-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/45/GrandMace-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704051534" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Grand_Mace" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>88
</td>
<td>4
</td>
<td>—
</td>
<td>—
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>(14,000)
</td>
<td><a href="/wiki/License_Board#Maces_5-int" title="License Board">Maces 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Who's_The_Strongest!?" title="Hunt (Final Fantasy XII)">Who's The Strongest!?</a> (<a href="/wiki/Pylraster_(Final_Fantasy_XII)" title="Pylraster (Final Fantasy XII)">Pylraster</a>)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Bonebreaker_(Final_Fantasy_XII)" title="Bonebreaker (Final Fantasy XII)"><span id="Bonebreaker" class="attach">Bonebreaker</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/2/22/Guriguribanban-ffxii.png/revision/latest?cb=20130704055212" class="image"><img alt="Guriguribanban-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/2/22/Guriguribanban-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704055212" decoding="async" width="75" height="81" data-image-name="Guriguribanban-ffxii.png" data-image-key="Guriguribanban-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/2/22/Guriguribanban-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704055212" class=" lazyloaded"></a>
</th>
<td>10
</td>
<td>30
</td>
<td>—
</td>
<td><a href="/wiki/Sap_(Final_Fantasy_XII)" class="mw-redirect" title="Sap (Final Fantasy XII)">Sap</a> (100%)<br><a href="/wiki/Disease_(Final_Fantasy_XII)" class="mw-redirect" title="Disease (Final Fantasy XII)">Disease</a> (100%)
</td>
<td>30
</td>
<td>0%
</td>
<td>0
</td>
<td>(198)
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Special Properties:</b> Damage Formula: Same as Guns and Measures (Critical: 10%)
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River)<br><b>Drop:</b> <a href="/wiki/Omega_Mark_XII" title="Omega Mark XII">Omega Mark XII</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bone_of_Byblos" title="Bone of Byblos"><span id="Bone_of_Byblos" class="attach">Bone of Byblos</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/c3/ByblosBone-ffxii.png/revision/latest?cb=20130704044409" class="image"><img alt="ByblosBone-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/c3/ByblosBone-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704044409" decoding="async" width="75" height="75" data-image-name="ByblosBone-ffxii.png" data-image-key="ByblosBone-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/c3/ByblosBone-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704044409" class=" lazyloaded"></a>
</th>
<td>100
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>30
</td>
<td>5%
</td>
<td>0
</td>
<td>(2)
</td>
<td><a href="/wiki/License_Board#Maces_5-int" title="License Board">Maces 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 5) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Steal:</b> <a href="/wiki/Yiazmat_(Final_Fantasy_XII)" title="Yiazmat (Final Fantasy XII)">Yiazmat</a> (3%)
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Gilt_Measure" title="Gilt Measure"><span id="Gilt_Measure" class="attach">Gilt Measure</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/2/25/GiltMeasure-ffxii.png/revision/latest?cb=20130704053639" class="image"><img alt="GiltMeasure-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/2/25/GiltMeasure-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704053639" decoding="async" width="75" height="75" data-image-name="GiltMeasure-ffxii.png" data-image-key="GiltMeasure-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/2/25/GiltMeasure-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704053639" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Gilt_Measure" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>5
</td>
<td>35
</td>
<td>Effect: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a>
</td>
<td><a href="/wiki/Protect_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Protect (Final Fantasy XII status effect)">Protect</a> (70%)
</td>
<td>32
</td>
<td>0
</td>
<td>0
</td>
<td>(1,000)
</td>
<td><a href="/wiki/License_Board#Measures_1-int" title="License Board">Measures 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 11 Channel (Drained)) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road)<br><b>Drop:</b> <a href="/wiki/Gargoyle_(Final_Fantasy_XII)" title="Gargoyle (Final Fantasy XII)">Gargoyle</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Arc_Scale" title="Arc Scale"><span id="Arc_Scale" class="attach">Arc Scale</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/9d/ArcScale-ffxii.png/revision/latest?cb=20130703141004" class="image"><img alt="ArcScale-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/9d/ArcScale-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703141004" decoding="async" width="75" height="75" data-image-name="ArcScale-ffxii.png" data-image-key="ArcScale-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/9d/ArcScale-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703141004" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Arc_Scale" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>10
</td>
<td>35
</td>
<td>Effect: <a href="/wiki/Water_(Final_Fantasy_XII_element)" class="mw-redirect" title="Water (Final Fantasy XII element)">Water</a>
</td>
<td><a href="/wiki/Shell_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Shell (Final Fantasy XII status effect)">Shell</a> (70%)
</td>
<td>32
</td>
<td>0
</td>
<td>0
</td>
<td>(2,000)
</td>
<td><a href="/wiki/License_Board#Measures_2-int" title="License Board">Measures 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (Special Op Sector 5) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Multiscale" title="Multiscale"><span id="Multiscale" class="attach">Multiscale</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/76/Multiscale-ffxii.png/revision/latest?cb=20130704142300" class="image"><img alt="Multiscale-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/76/Multiscale-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704142300" decoding="async" width="75" height="70" data-image-name="Multiscale-ffxii.png" data-image-key="Multiscale-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/76/Multiscale-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704142300" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Multiscale" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>13
</td>
<td>35
</td>
<td>Effect: <a href="/wiki/Fire_(Final_Fantasy_XII_element)" class="mw-redirect" title="Fire (Final Fantasy XII element)">Fire</a>
</td>
<td><a href="/wiki/Bravery_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Bravery (Final Fantasy XII status effect)">Bravery</a> (70%)
</td>
<td>32
</td>
<td>0
</td>
<td>0
</td>
<td>(4,000)
</td>
<td><a href="/wiki/License_Board#Measures_2-int" title="License Board">Measures 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 3) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills)<br><b>Steal:</b> <a href="/wiki/Bagoly_(Final_Fantasy_XII)" title="Bagoly (Final Fantasy XII)">Bagoly</a> (Phon Coast - 3%) / <a href="/wiki/Apsara" title="Apsara">Apsara</a> (rare) in Trial Mode <a href="/wiki/Trial_Mode#31" title="Trial Mode">Stage 31</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Cross_Scale" title="Cross Scale"><span id="Cross_Scale" class="attach">Cross Scale</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/42/CrossScale-ffxii.png/revision/latest?cb=20130703191411" class="image"><img alt="CrossScale-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/42/CrossScale-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703191411" decoding="async" width="75" height="86" data-image-name="CrossScale-ffxii.png" data-image-key="CrossScale-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/42/CrossScale-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703191411" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Cross_Scale" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>16
</td>
<td>35
</td>
<td>Effect: <a href="/wiki/Lightning_(Final_Fantasy_XII)" class="mw-redirect" title="Lightning (Final Fantasy XII)">Lightning</a>
</td>
<td><a href="/wiki/Invisible_(Final_Fantasy_XII)" class="mw-redirect" title="Invisible (Final Fantasy XII)">Vanish</a> (70%)
</td>
<td>32
</td>
<td>0
</td>
<td>0
</td>
<td>(8,000)
</td>
<td><a href="/wiki/License_Board#Measures_3-int" title="License Board">Measures 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills) / <a href="/wiki/Nabreus_Deadlands" title="Nabreus Deadlands">Nabreus Deadlands</a> (Field of the Fallen Lord)<br><b>Steal:</b> <a href="/wiki/Alraune_King" title="Alraune King">Alraune King</a> (Feywood - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Caliper" title="Caliper"><span id="Caliper" class="attach">Caliper</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/02/Caliper-ffxii.png/revision/latest?cb=20130703185324" class="image"><img alt="Caliper-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/02/Caliper-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703185324" decoding="async" width="75" height="81" data-image-name="Caliper-ffxii.png" data-image-key="Caliper-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/02/Caliper-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703185324" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Caliper" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>19
</td>
<td>35
</td>
<td>Effect: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a>
</td>
<td><a href="/wiki/Haste_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Haste (Final Fantasy XII status effect)">Haste</a> (70%)
</td>
<td>32
</td>
<td>0
</td>
<td>0
</td>
<td>(16,000)
</td>
<td><a href="/wiki/License_Board#Measures_3-int" title="License Board">Measures 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Sirhru Phullam Praa)<br><b>Steal:</b> <a href="/wiki/Reaper_(Final_Fantasy_XII)" title="Reaper (Final Fantasy XII)">Reaper</a> (3%)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Rodeo_to_the_Death" title="Hunt (Final Fantasy XII)">Rodeo to the Death</a> (<a href="/wiki/Braegh" title="Braegh">Braegh</a>)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Euclid%27s_Sextant" title="Euclid's Sextant"><span id="Euclid's_Sextant" class="attach">Euclid's Sextant</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/6b/Euclid%27sSextant-ffxii.png/revision/latest?cb=20130704000733" class="image"><img alt="Euclid'sSextant-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/6b/Euclid%27sSextant-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000733" decoding="async" width="75" height="85" data-image-name="Euclid'sSextant-ffxii.png" data-image-key="Euclid%27sSextant-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/6b/Euclid%27sSextant-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000733" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Euclid's_Sextant" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>24
</td>
<td>35
</td>
<td>Effect: <a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Holy</a>
</td>
<td><a href="/wiki/Bubble_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Bubble (Final Fantasy XII status effect)">Bubble</a> (70%)
</td>
<td>32
</td>
<td>0
</td>
<td>0
</td>
<td>(32,000)
</td>
<td><a href="/wiki/License_Board#Measures_4-int" title="License Board">Measures 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Special Properties:</b> Does not inflict damage when on-hit effect activates.
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#A_Wild_Stench" title="Hunt (Final Fantasy XII)">A Wild Stench</a> (<a href="/wiki/Wild_Malboro" title="Wild Malboro">Wild Malboro</a>)
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Claymore_(Final_Fantasy_XII)" title="Claymore (Final Fantasy XII)"><span id="Claymore" class="attach">Claymore</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/34/Claymore-ffxii.png/revision/latest?cb=20130703191101" class="image"><img alt="Claymore-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/34/Claymore-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703191101" decoding="async" width="75" height="81" data-image-name="Claymore-ffxii.png" data-image-key="Claymore-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/34/Claymore-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703191101" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Claymore" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>83
</td>
<td>20
</td>
<td>―
</td>
<td>―
</td>
<td>35
</td>
<td>8%
</td>
<td>2
</td>
<td>(12,500)
</td>
<td><a href="/wiki/License_Board#Greatswords_1-int" title="License Board">Greatswords 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Draklor_Laboratory" title="Draklor Laboratory">Draklor Laboratory</a> (67th Floor - Room 6711 West) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills, Feddik River)<br><b>Poach:</b> <a href="/wiki/Spee" title="Spee">Spee</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Defender_(Final_Fantasy_XII)" title="Defender (Final Fantasy XII)"><span id="Defender" class="attach">Defender</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f0/Defender-ffxii.png/revision/latest?cb=20130703234102" class="image"><img alt="Defender-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f0/Defender-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703234102" decoding="async" width="75" height="75" data-image-name="Defender-ffxii.png" data-image-key="Defender-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f0/Defender-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703234102" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Defender" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>90
</td>
<td>37
</td>
<td>―
</td>
<td>—
</td>
<td>35
</td>
<td>5%
</td>
<td>2
</td>
<td>(14,800)
</td>
<td><a href="/wiki/License_Board#Greatswords_2-int" title="License Board">Greatswords 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Buy:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road) / <a href="/wiki/Feywood" title="Feywood">Feywood</a> (The Edge of Reason)<br><b>Drop:</b> <a href="/wiki/Leynir" title="Leynir">Leynir</a> (1%)<br><b>Steal:</b> <a href="/wiki/Orthros_(Final_Fantasy_XII)" title="Orthros (Final Fantasy XII)">Orthros</a> (rare) in Trial Mode <a href="/wiki/Trial_Mode#41" title="Trial Mode">Stage 41</a><br><b>Sidequest:</b> <a href="/wiki/Great_cockatrice_escape" title="Great cockatrice escape">Great cockatrice escape</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Save_the_Queen_(Final_Fantasy_XII)" title="Save the Queen (Final Fantasy XII)"><span id="Save_the_Queen" class="attach">Save the Queen</span></a> <br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/1b/SavetheQueen-ffxii.png/revision/latest?cb=20130704180645" class="image"><img alt="SavetheQueen-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/1b/SavetheQueen-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704180645" decoding="async" width="75" height="75" data-image-name="SavetheQueen-ffxii.png" data-image-key="SavetheQueen-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/1b/SavetheQueen-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704180645" class=" lazyloaded"></a>
</th>
<td>92
</td>
<td>20
</td>
<td>—
</td>
<td>—
</td>
<td>35
</td>
<td>8%
</td>
<td>2
</td>
<td>16,000
</td>
<td><a href="/wiki/License_Board#Greatswords_2-int" title="License Board">Greatswords 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> (After Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (Colosseum)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Attenuated Greatsword</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#The_Creature_Collector" title="Hunt (Final Fantasy XII)">The Creature Collector</a> (<a href="/wiki/Goliath_(Final_Fantasy_XII)" title="Goliath (Final Fantasy XII)">Goliath</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Ultima_Blade_(Final_Fantasy_XII)" title="Ultima Blade (Final Fantasy XII)"><span id="Ultima_Blade" class="attach">Ultima Blade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b0/UltimaBlade-ffxii.png/revision/latest?cb=20130704233211" class="image"><img alt="UltimaBlade-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b0/UltimaBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704233211" decoding="async" width="75" height="75" data-image-name="UltimaBlade-ffxii.png" data-image-key="UltimaBlade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b0/UltimaBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704233211" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Ultima_Blade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>109
</td>
<td>20
</td>
<td>—
</td>
<td>—
</td>
<td>35
</td>
<td>8%
</td>
<td>2
</td>
<td>(33600)
</td>
<td><a href="/wiki/License_Board#Greatswords_3-int" title="License Board">Greatswords 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Third Ascent</a> (Spire Ravel - 2nd Flight)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Ultimate Blade</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Ragnarok_(Final_Fantasy_XII)" title="Ragnarok (Final Fantasy XII)"><span id="Ragnarok" class="attach">Ragnarok</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/95/Ragnarok-ffxii.png/revision/latest?cb=20130704174226" class="image"><img alt="Ragnarok-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/95/Ragnarok-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704174226" decoding="async" width="75" height="74" data-image-name="Ragnarok-ffxii.png" data-image-key="Ragnarok-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/95/Ragnarok-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704174226" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Ragnarok" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>117
</td>
<td>20
</td>
<td>—
</td>
<td><a href="/wiki/Immobilize_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Immobilize (Final Fantasy XII status effect)">Immobilize</a> (25%)
</td>
<td>35
</td>
<td>8%
</td>
<td>2
</td>
<td>(42,000)
</td>
<td><a href="/wiki/License_Board#Greatswords_4-int" title="License Board">Greatswords 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Fishy_Dreams" title="Hunt (Final Fantasy XII)">Fishy Dreams</a> (<a href="/wiki/Ixion_(Final_Fantasy_XII)" title="Ixion (Final Fantasy XII)">Ixion</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Excalibur_(Final_Fantasy_XII)" title="Excalibur (Final Fantasy XII)"><span id="Excalibur" class="attach">Excalibur</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/e/e7/Excalibur-ffxii.png/revision/latest?cb=20130704000901" class="image"><img alt="Excalibur-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/e/e7/Excalibur-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000901" decoding="async" width="75" height="75" data-image-name="Excalibur-ffxii.png" data-image-key="Excalibur-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/e/e7/Excalibur-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000901" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Excalibur" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>127
</td>
<td>25
</td>
<td>Effect: <a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Holy</a>
</td>
<td>—
</td>
<td>35
</td>
<td>8%
</td>
<td>2
</td>
<td>(0)
</td>
<td><a href="/wiki/License_Board#Excalibur-int" title="License Board">Excalibur</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Crystal Peak)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Tournesol_(Final_Fantasy_XII)" title="Tournesol (Final Fantasy XII)"><span id="Tournesol" class="attach">Tournesol</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f8/Tournesol-ffxii.png/revision/latest?cb=20130704231523" class="image"><img alt="Tournesol-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f8/Tournesol-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704231523" decoding="async" width="75" height="75" data-image-name="Tournesol-ffxii.png" data-image-key="Tournesol-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f8/Tournesol-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704231523" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Tournesol" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>138
</td>
<td>30
</td>
<td>—
</td>
<td>—
</td>
<td>35
</td>
<td>10%
</td>
<td>0
</td>
<td>(56,000)
</td>
<td><a href="/wiki/License_Board#Tournesol-int" title="License Board">Tournesol</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">The Sunflower</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Wyrmhero_Blade_(Final_Fantasy_XII)" title="Wyrmhero Blade (Final Fantasy XII)"><span id="Wyrmhero_Blade" class="attach">Wyrmhero Blade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/bf/WyrmheroBlade-ffxii.png/revision/latest?cb=20130705010505" class="image"><img alt="WyrmheroBlade-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/bf/WyrmheroBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010505" decoding="async" width="75" height="75" data-image-name="WyrmheroBlade-ffxii.png" data-image-key="WyrmheroBlade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/bf/WyrmheroBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010505" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Wyrmhero_Blade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>131
</td>
<td>50
</td>
<td>Effect: <a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Holy</a>
</td>
<td>—
</td>
<td>99
</td>
<td>80%
</td>
<td>2
</td>
<td>(0)
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Special Properties:</b> Grants <a href="/wiki/Bravery_(ability)" title="Bravery (ability)">Bravery</a> and <a href="/wiki/Faith_(ability)" title="Faith (ability)">Faith</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Dragon Crest</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Excalipur_(Final_Fantasy_XII)" title="Excalipur (Final Fantasy XII)"><span id="Excalipur" class="attach">Excalipur</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/e/e7/Excalibur-ffxii.png/revision/latest?cb=20130704000901" class="image"><img alt="Excalibur-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/e/e7/Excalibur-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000901" decoding="async" width="75" height="75" data-image-name="Excalibur-ffxii.png" data-image-key="Excalibur-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/e/e7/Excalibur-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000901" class=" lazyloaded"></a>
</th>
<td>1
</td>
<td>20
</td>
<td>—
</td>
<td>—
</td>
<td>20
</td>
<td>0%
</td>
<td>0
</td>
<td>(20)
</td>
<td><a href="/wiki/License_Board#Excalipur-int" title="License Board">Excalipur (150)</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Special Properties:</b> Knockback: 0 / Damage Formula: Same as Guns and Measures (Critical: 20%)
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Battle_on_the_Big_Bridge" title="Hunt (Final Fantasy XII)">Battle on the Big Bridge</a> (<a href="/wiki/Gilgamesh_(Final_Fantasy_XII_boss)" title="Gilgamesh (Final Fantasy XII boss)">Gilgamesh</a> and <a href="/wiki/Enkidu_(Final_Fantasy_XII)" title="Enkidu (Final Fantasy XII)">Enkidu</a>)
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Treaty-Blade_(Final_Fantasy_XII)" title="Treaty-Blade (Final Fantasy XII)"><span id="Treaty-Blade" class="attach">Treaty-Blade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/d1/TreatyBlade-ffxii.png/revision/latest?cb=20130704232601" class="image"><img alt="TreatyBlade-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/d/d1/TreatyBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704232601" decoding="async" width="75" height="75" data-image-name="TreatyBlade-ffxii.png" data-image-key="TreatyBlade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/d1/TreatyBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704232601" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Treaty-Blade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>67
</td>
<td>30
</td>
<td>—
</td>
<td>—
</td>
<td>30
</td>
<td>25%
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Special Properties:</b> Knockback: 0
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Other:</b> After plot events in <a href="/wiki/Giruvegan" title="Giruvegan">Giruvegan</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Sword_of_Kings_(Final_Fantasy_XII)" title="Sword of Kings (Final Fantasy XII)"><span id="Sword_of_Kings" class="attach">Sword of Kings</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/e/e9/SwordofKings-ffxii.png/revision/latest?cb=20130704225817" class="image"><img alt="SwordofKings-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/e/e9/SwordofKings-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704225817" decoding="async" width="75" height="75" data-image-name="SwordofKings-ffxii.png" data-image-key="SwordofKings-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/e/e9/SwordofKings-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704225817" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Sword_of_Kings" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>53
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>30
</td>
<td>20%
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Special Properties:</b> Knockback: 0
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Other:</b> After plot events in <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a><br><b>Steal:</b> <a href="/wiki/Belias_(Final_Fantasy_XII)" title="Belias (Final Fantasy XII)">Belias</a> (Trial Mode <a href="/wiki/Trial_Mode#10" title="Trial Mode">Stage 10</a>; common)
</td></tr>
</tbody></table>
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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Kotetsu_(Final_Fantasy_XII)" title="Kotetsu (Final Fantasy XII)"><span id="Kotetsu" class="attach">Kotetsu</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/8d/Kotetsu-ffxii.png/revision/latest?cb=20130704115912" class="image"><img alt="Kotetsu-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/8d/Kotetsu-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704115912" decoding="async" width="75" height="93" data-image-name="Kotetsu-ffxii.png" data-image-key="Kotetsu-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/8d/Kotetsu-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704115912" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Kotetsu" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>16
</td>
<td>15
</td>
<td>—
</td>
<td>—
</td>
<td>31
</td>
<td>20%
</td>
<td>1
</td>
<td>500
</td>
<td><a href="/wiki/License_Board#Katana_1-int" title="License Board">Katana 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 11 Channel (Flooded))<br><b>Steal:</b> <a href="/wiki/Steeling" title="Steeling">Steeling</a> (Barheim Passage - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Osafune_(Final_Fantasy_XII)" title="Osafune (Final Fantasy XII)"><span id="Osafune" class="attach">Osafune</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/2/23/Osafune-ffxii.png/revision/latest?cb=20130704162930" class="image"><img alt="Osafune-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/2/23/Osafune-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704162930" decoding="async" width="75" height="74" data-image-name="Osafune-ffxii.png" data-image-key="Osafune-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/2/23/Osafune-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704162930" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Osafune" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>26
</td>
<td>17
</td>
<td>—
</td>
<td>—
</td>
<td>31
</td>
<td>20%
</td>
<td>1
</td>
<td>1,300
</td>
<td><a href="/wiki/License_Board#Katana_1-int" title="License Board">Katana 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Shaft Entry)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Kogarasumaru_(Final_Fantasy_XII)" title="Kogarasumaru (Final Fantasy XII)"><span id="Kogarasumaru" class="attach">Kogarasumaru</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/e/e6/Kogarasumaru-ffxii.png/revision/latest?cb=20130704115739" class="image"><img alt="Kogarasumaru-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/e/e6/Kogarasumaru-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704115739" decoding="async" width="75" height="99" data-image-name="Kogarasumaru-ffxii.png" data-image-key="Kogarasumaru-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/e/e6/Kogarasumaru-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704115739" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Kogarasumaru" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>40
</td>
<td>19
</td>
<td>—
</td>
<td>—
</td>
<td>31
</td>
<td>20%
</td>
<td>1
</td>
<td>2,500
</td>
<td><a href="/wiki/License_Board#Katana_2-int" title="License Board">Katana 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (East Junction, Platform 1 - South Tanks)<br><b>Drop:</b> <a href="/wiki/Wu" title="Wu">Wu</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Magoroku_(Final_Fantasy_XII)" title="Magoroku (Final Fantasy XII)"><span id="Magoroku" class="attach">Magoroku</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b5/Magoroku-ffxii.png/revision/latest?cb=20130704140503" class="image"><img alt="Magoroku-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b5/Magoroku-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140503" decoding="async" width="75" height="73" data-image-name="Magoroku-ffxii.png" data-image-key="Magoroku-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b5/Magoroku-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140503" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Magoroku" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>50
</td>
<td>21
</td>
<td>—
</td>
<td>—
</td>
<td>31
</td>
<td>20%
</td>
<td>1
</td>
<td>4,000
</td>
<td><a href="/wiki/License_Board#Katana_2-int" title="License Board">Katana 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains</a> (Tracks of the Beast) / <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (Halls of Ardent Darkness)<br><b>Drop:</b> <a href="/wiki/Urutan_Exile" title="Urutan Exile">Urutan Exile</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Murasame_(Final_Fantasy_XII)" title="Murasame (Final Fantasy XII)"><span id="Murasame" class="attach">Murasame</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/73/Murasame-ffxii.png/revision/latest?cb=20130704142757" class="image"><img alt="Murasame-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/73/Murasame-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704142757" decoding="async" width="75" height="72" data-image-name="Murasame-ffxii.png" data-image-key="Murasame-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/73/Murasame-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704142757" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Murasame" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>62
</td>
<td>23
</td>
<td>Effect: <a href="/wiki/Water_(Final_Fantasy_XII_element)" class="mw-redirect" title="Water (Final Fantasy XII element)">Water</a>
</td>
<td>—
</td>
<td>31
</td>
<td>20%
</td>
<td>2
</td>
<td>5,800
</td>
<td><a href="/wiki/License_Board#Katana_3-int" title="License Board">Katana 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (West Annex) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Karydine Glacier)<br><b>Poach:</b> <a href="/wiki/Pyrolisk_(Final_Fantasy_XII)" title="Pyrolisk (Final Fantasy XII)">Pyrolisk</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Kiku-ichimonji_(Final_Fantasy_XII)" title="Kiku-ichimonji (Final Fantasy XII)"><span id="Kiku-ichimonji" class="attach">Kiku-ichimonji</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/93/Kiku-ichimonji-ffxii.png/revision/latest?cb=20130704115000" class="image"><img alt="Kiku-ichimonji-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/93/Kiku-ichimonji-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704115000" decoding="async" width="75" height="89" data-image-name="Kiku-ichimonji-ffxii.png" data-image-key="Kiku-ichimonji-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/93/Kiku-ichimonji-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704115000" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Kiku-ichimonji" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>71
</td>
<td>25
</td>
<td>—
</td>
<td>—
</td>
<td>31
</td>
<td>20%
</td>
<td>2
</td>
<td>7,700
</td>
<td><a href="/wiki/License_Board#Katana_3-int" title="License Board">Katana 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Reason) / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Summit Path) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Garden of Life's Circle)<br><b>Drop:</b> <a href="/wiki/Scythe_Mantis_(Final_Fantasy_XII)" title="Scythe Mantis (Final Fantasy XII)">Scythe Mantis</a> (1%)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Yakei_(Final_Fantasy_XII)" title="Yakei (Final Fantasy XII)"><span id="Yakei" class="attach">Yakei</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/4e/Yakei-ffxii.png/revision/latest?cb=20130705010903" class="image"><img alt="Yakei-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/4e/Yakei-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010903" decoding="async" width="75" height="71" data-image-name="Yakei-ffxii.png" data-image-key="Yakei-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/4e/Yakei-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010903" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Yakei" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>83
</td>
<td>27
</td>
<td>—
</td>
<td><a href="/wiki/Poison_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Poison (Final Fantasy XII status effect)">Poison</a> (10%)
</td>
<td>31
</td>
<td>20%
</td>
<td>2
</td>
<td>9,300
</td>
<td><a href="/wiki/License_Board#Katana_4-int" title="License Board">Katana 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Lost Way) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Cloister of Distant Song)<br><b>Drop:</b> <a href="/wiki/Baknamy_(Final_Fantasy_XII)" title="Baknamy (Final Fantasy XII)">Baknamy (Unarmed, Dagger, and Gun)</a> (Nabreus Deadlands - 1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Ame-no-Murakumo_(Final_Fantasy_XII)" title="Ame-no-Murakumo (Final Fantasy XII)"><span id="Ame-no-Murakumo" class="attach">Ame-no-Murakumo</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/9a/AmenoMurakumo-ffxii.png/revision/latest?cb=20130703134809" class="image"><img alt="AmenoMurakumo-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/9a/AmenoMurakumo-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703134809" decoding="async" width="75" height="89" data-image-name="AmenoMurakumo-ffxii.png" data-image-key="AmenoMurakumo-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/9a/AmenoMurakumo-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703134809" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Ame-no-Murakumo" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>96
</td>
<td>29
</td>
<td>Effect: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a>
</td>
<td>—
</td>
<td>31
</td>
<td>20%
</td>
<td>2
</td>
<td>11,600
</td>
<td><a href="/wiki/License_Board#Katana_4-int" title="License Board">Katana 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> (After Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (Colosseum)<br><b>Steal:</b> <a href="/wiki/Etherian" title="Etherian">Etherian</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Samurai's Katana</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Muramasa_(Final_Fantasy_XII)" title="Muramasa (Final Fantasy XII)"><span id="Muramasa" class="attach">Muramasa</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/57/Muramasa-ffxii.png/revision/latest?cb=20130704142605" class="image"><img alt="Muramasa-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/57/Muramasa-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704142605" decoding="async" width="75" height="83" data-image-name="Muramasa-ffxii.png" data-image-key="Muramasa-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/57/Muramasa-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704142605" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Muramasa" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>104
</td>
<td>31
</td>
<td>—
</td>
<td>—
</td>
<td>31
</td>
<td>20%
</td>
<td>2
</td>
<td>(15,000)
</td>
<td><a href="/wiki/License_Board#Katana_4-int" title="License Board">Katana 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (The Bounds of Truth) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Terraced Bank)<br><b>Drop:</b> <a href="/wiki/Crypt_Bunny" title="Crypt Bunny">Crypt Bunny</a> (3%)<br><b>Steal:</b> <a href="/wiki/Avenger_(Final_Fantasy_XII_enemy)" title="Avenger (Final Fantasy XII enemy)">Avenger</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Masamune_(Final_Fantasy_XII)" title="Masamune (Final Fantasy XII)"><span id="Masamune" class="attach">Masamune</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/dc/Masamune-ffxii.png/revision/latest?cb=20130704140858" class="image"><img alt="Masamune-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/d/dc/Masamune-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140858" decoding="async" width="75" height="70" data-image-name="Masamune-ffxii.png" data-image-key="Masamune-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/dc/Masamune-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704140858" class=" ls-is-cached lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Masamune" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>111
</td>
<td>33
</td>
<td>—
</td>
<td>—
</td>
<td>31
</td>
<td>30%
</td>
<td>2
</td>
<td>(18,000)
</td>
<td><a href="/wiki/License_Board#Masamune-int" title="License Board">Masamune (130)</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 7)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Ashura_(Final_Fantasy_XII)" title="Ashura (Final Fantasy XII)"><span id="Ashura" class="attach">Ashura</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/15/Ashura-ffxii.png/revision/latest?cb=20130703141947" class="image"><img alt="Ashura-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/15/Ashura-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703141947" decoding="async" width="75" height="79" data-image-name="Ashura-ffxii.png" data-image-key="Ashura-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/15/Ashura-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703141947" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Ashura" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>72
</td>
<td>10
</td>
<td>—
</td>
<td><a href="/wiki/Blind_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Blind (Final Fantasy XII status effect)">Blind</a> (5%)
</td>
<td>22
</td>
<td>12%
</td>
<td>1
</td>
<td>(6,300)
</td>
<td><a href="/wiki/License_Board#Ninja_Swords_1-int" title="License Board">Ninja Swords 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Reason) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills)<br><b>Poach:</b> <a href="/wiki/Aeros_(Final_Fantasy_XII)" title="Aeros (Final Fantasy XII)">Aeros</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Sakura-saezuri" title="Sakura-saezuri"><span id="Sakura-saezuri" class="attach">Sakura-saezuri</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/a3/Sakurasaezuri-ffxii.png/revision/latest?cb=20130704175814" class="image"><img alt="Sakurasaezuri-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/a3/Sakurasaezuri-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704175814" decoding="async" width="75" height="84" data-image-name="Sakurasaezuri-ffxii.png" data-image-key="Sakurasaezuri-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/a3/Sakurasaezuri-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704175814" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Sakura-saezuri" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>77
</td>
<td>12
</td>
<td>—
</td>
<td><a href="/wiki/Slow_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Slow (Final Fantasy XII status effect)">Slow</a> (8%)
</td>
<td>22
</td>
<td>15%
</td>
<td>1
</td>
<td>(7,930)
</td>
<td><a href="/wiki/License_Board#Ninja_Swords_1-int" title="License Board">Ninja Swords 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Sochen_Cave_Palace" title="Sochen Cave Palace">Sochen Cave Palace</a> (Falls of Time) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills)<br><b>Drop:</b> <a href="/wiki/Midgardsormr_(Final_Fantasy_XII)" title="Midgardsormr (Final Fantasy XII)">Midgardsormr</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Kagenui_(Final_Fantasy_XII)" title="Kagenui (Final Fantasy XII)"><span id="Kagenui" class="attach">Kagenui</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/fe/Kagenui-ffxii.png/revision/latest?cb=20130704114719" class="image"><img alt="Kagenui-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/fe/Kagenui-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704114719" decoding="async" width="75" height="80" data-image-name="Kagenui-ffxii.png" data-image-key="Kagenui-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/fe/Kagenui-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704114719" class=" ls-is-cached lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Kagenui" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>81
</td>
<td>13
</td>
<td>—
</td>
<td><a href="/wiki/Slow_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Slow (Final Fantasy XII status effect)">Slow</a> (10%)
</td>
<td>22
</td>
<td>18%
</td>
<td>1
</td>
<td>(8,900)
</td>
<td><a href="/wiki/License_Board#Ninja_Swords_1-int" title="License Board">Ninja Swords 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (The Zeviah Span) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills)<br><b>Drop:</b> <a href="/wiki/Striker_(Final_Fantasy_XII)" title="Striker (Final Fantasy XII)">Striker</a> (1%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Jag-tooth Ninja Sword</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Koga_Blade_(Final_Fantasy_XII)" title="Koga Blade (Final Fantasy XII)"><span id="Koga_Blade" class="attach">Koga Blade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/e/e2/KogaBlade-ffxii.png/revision/latest?cb=20130704115355" class="image"><img alt="KogaBlade-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/e/e2/KogaBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704115355" decoding="async" width="75" height="67" data-image-name="KogaBlade-ffxii.png" data-image-key="KogaBlade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/e/e2/KogaBlade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704115355" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Koga_Blade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>87
</td>
<td>15
</td>
<td>Effect: <a href="/wiki/Earth_(Final_Fantasy_XII)" class="mw-redirect" title="Earth (Final Fantasy XII)">Earth</a>
</td>
<td>—
</td>
<td>22
</td>
<td>22%
</td>
<td>2
</td>
<td>(9,800)
</td>
<td><a href="/wiki/License_Board#Ninja_Swords_3-int" title="License Board">Ninja Swords 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 3) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River)<br><b>Drop:</b> <a href="/wiki/Ash_Wyrm" title="Ash Wyrm">Ash Wyrm</a> (3%)<br> <b>Sidequest:</b> <a href="/wiki/Great_cockatrice_escape" title="Great cockatrice escape">Great cockatrice escape</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Iga_Blade_(Final_Fantasy_XII)" title="Iga Blade (Final Fantasy XII)"><span id="Iga_Blade" class="attach">Iga Blade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/65/IgaBlade-ffxii.png/revision/latest?cb=20130704063038" class="image"><img alt="IgaBlade-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/65/IgaBlade-ffxii.png/revision/latest/scale-to-width-down/74?cb=20130704063038" decoding="async" width="74" height="100" data-image-name="IgaBlade-ffxii.png" data-image-key="IgaBlade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/65/IgaBlade-ffxii.png/revision/latest/scale-to-width-down/74?cb=20130704063038" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Iga_Blade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>87
</td>
<td>15
</td>
<td>Effect: <a href="/wiki/Water_(Final_Fantasy_XII_element)" class="mw-redirect" title="Water (Final Fantasy XII element)">Water</a>
</td>
<td>—
</td>
<td>22
</td>
<td>22%
</td>
<td>2
</td>
<td>(11,200)
</td>
<td><a href="/wiki/License_Board#Ninja_Swords_2-int" title="License Board">Ninja Swords 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 9) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Terraced Bank)<br><b>Drop:</b> <a href="/wiki/Bogey" title="Bogey">Bogey</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Orochi_(Final_Fantasy_XII)" title="Orochi (Final Fantasy XII)"><span id="Orochi" class="attach">Orochi</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/7a/Orochi-ffxii.png/revision/latest?cb=20130704162411" class="image"><img alt="Orochi-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/7a/Orochi-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704162411" decoding="async" width="75" height="76" data-image-name="Orochi-ffxii.png" data-image-key="Orochi-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/7a/Orochi-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704162411" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Orochi" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>94
</td>
<td>18
</td>
<td>—
</td>
<td><a href="/wiki/Disable_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Disable (Final Fantasy XII status effect)">Disable</a> (10%)
</td>
<td>22
</td>
<td>25%
</td>
<td>2
</td>
<td>(12,200)
</td>
<td><a href="/wiki/License_Board#Ninja_Swords_1-int" title="License Board">Ninja Swords 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 11) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Yagyu_Darkblade_(Final_Fantasy_XII)" title="Yagyu Darkblade (Final Fantasy XII)"><span id="Yagyu_Darkblade" class="attach">Yagyu Darkblade</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/83/YagyuDarkblade-ffxii.png/revision/latest?cb=20130705010740" class="image"><img alt="YagyuDarkblade-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/83/YagyuDarkblade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010740" decoding="async" width="75" height="80" data-image-name="YagyuDarkblade-ffxii.png" data-image-key="YagyuDarkblade-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/83/YagyuDarkblade-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010740" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Yagyu_Darkblade" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>98
</td>
<td>24
</td>
<td>Effect: <a href="/wiki/Dark_(Final_Fantasy_XII_element)" class="mw-redirect" title="Dark (Final Fantasy XII element)">Dark</a>
</td>
<td><a href="/wiki/Doom_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Doom (Final Fantasy XII status effect)">Doom</a> (20%)
</td>
<td>22
</td>
<td>28%
</td>
<td>2
</td>
<td>(15,000)
</td>
<td><a href="/wiki/License_Board#Yagyu-int" title="License Board">Yagyu Darkblade &amp; Mesa</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Sirhru Jilaam Pratii'vaa)<br><b>Drop:</b> <a href="/wiki/Bombshell_(Final_Fantasy_XII)" title="Bombshell (Final Fantasy XII)">Bombshell</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Mesa" title="Mesa"><span id="Mesa" class="attach">Mesa</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/7a/Orochi-ffxii.png/revision/latest?cb=20130704162411" class="image"><img alt="Orochi-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/7a/Orochi-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704162411" decoding="async" width="75" height="76" data-image-name="Orochi-ffxii.png" data-image-key="Orochi-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/7a/Orochi-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704162411" class=" ls-is-cached lazyloaded"></a>
</th>
<td>102
</td>
<td>32
</td>
<td>—
</td>
<td><a href="/wiki/Poison_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Poison (Final Fantasy XII status effect)">Poison</a> (20%)
</td>
<td>22
</td>
<td>32%
</td>
<td>2
</td>
<td>(21,000)
</td>
<td><a href="/wiki/License_Board#Yagyu-int" title="License Board">Yagyu Darkblade &amp; Mesa</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Serpent Blade</a>
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Javelin_(Final_Fantasy_XII)" title="Javelin (Final Fantasy XII)"><span id="Javelin" class="attach">Javelin</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/41/Javelin-ffxii.png/revision/latest?cb=20130704114414" class="image"><img alt="Javelin-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/41/Javelin-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704114414" decoding="async" width="75" height="75" data-image-name="Javelin-ffxii.png" data-image-key="Javelin-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/41/Javelin-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704114414" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Javelin" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>16
</td>
<td>8
</td>
<td>—
</td>
<td>—
</td>
<td>28
</td>
<td>4%
</td>
<td>1
</td>
<td>500
</td>
<td><a href="/wiki/License_Board#Spears_1-int" title="License Board">Spears 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (North Spur Sluiceway)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Light Spear</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Spear_(Final_Fantasy_XII)" title="Spear (Final Fantasy XII)"><span id="Spear" class="attach">Spear</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f6/Spear-ffxii.png/revision/latest?cb=20130704223925" class="image"><img alt="Spear-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f6/Spear-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704223925" decoding="async" width="75" height="75" data-image-name="Spear-ffxii.png" data-image-key="Spear-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f6/Spear-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704223925" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Spear" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>26
</td>
<td>8
</td>
<td>—
</td>
<td>—
</td>
<td>28
</td>
<td>4%
</td>
<td>1
</td>
<td>1,300
</td>
<td><a href="/wiki/License_Board#Spears_1-int" title="License Board">Spears 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Partisan_(Final_Fantasy_XII)" title="Partisan (Final Fantasy XII)"><span id="Partisan" class="attach">Partisan</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/06/Partisan-ffxii.png/revision/latest?cb=20130704165330" class="image"><img alt="Partisan-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/06/Partisan-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704165330" decoding="async" width="75" height="75" data-image-name="Partisan-ffxii.png" data-image-key="Partisan-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/06/Partisan-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704165330" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Partisan" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>34
</td>
<td>8
</td>
<td>—
</td>
<td>—
</td>
<td>28
</td>
<td>4%
</td>
<td>1
</td>
<td>2,300
</td>
<td><a href="/wiki/License_Board#Spears_2-int" title="License Board">Spears 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> (Port Section)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Heavy_Lance_(Final_Fantasy_XII)" title="Heavy Lance (Final Fantasy XII)"><span id="Heavy_Lance" class="attach">Heavy Lance</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/ce/HeavyLance-ffxii.png/revision/latest?cb=20130704060109" class="image"><img alt="HeavyLance-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/ce/HeavyLance-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704060109" decoding="async" width="75" height="75" data-image-name="HeavyLance-ffxii.png" data-image-key="HeavyLance-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/ce/HeavyLance-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704060109" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Heavy_Lance" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>42
</td>
<td>8
</td>
<td>—
</td>
<td><a href="/wiki/Slow_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Slow (Final Fantasy XII status effect)">Slow</a> (10%)
</td>
<td>28
</td>
<td>4%
</td>
<td>2
</td>
<td>3,500
</td>
<td><a href="/wiki/License_Board#Spears_2-int" title="License Board">Spears 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (The Urutan-Yensa Sea) / <a href="/wiki/Ozmone_Plain" title="Ozmone Plain">Ozmone Plain</a> (Field of Fallen Wings)<br><b>Drop:</b> <a href="/wiki/Fideliant" title="Fideliant">Fideliant</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Storm_Spear_(Final_Fantasy_XII)" title="Storm Spear (Final Fantasy XII)"><span id="Storm_Spear" class="attach">Storm Spear</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/2/21/StormSpear-ffxii.png/revision/latest?cb=20130704225201" class="image"><img alt="StormSpear-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/2/21/StormSpear-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704225201" decoding="async" width="75" height="75" data-image-name="StormSpear-ffxii.png" data-image-key="StormSpear-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/2/21/StormSpear-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704225201" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Storm_Spear" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>53
</td>
<td>8
</td>
<td>Effect: <a href="/wiki/Lightning_(Final_Fantasy_XII)" class="mw-redirect" title="Lightning (Final Fantasy XII)">Lightning</a>
</td>
<td>—
</td>
<td>28
</td>
<td>4%
</td>
<td>2
</td>
<td>5,600
</td>
<td><a href="/wiki/License_Board#Spears_3-int" title="License Board">Spears 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Icebound Flow) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Realm of the Elder Dream)<br><b>Drop:</b> <a href="/wiki/Garuda-Egi_(Final_Fantasy_XII)" title="Garuda-Egi (Final Fantasy XII)">Garuda-Egi</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Obelisk_(Final_Fantasy_XII)" title="Obelisk (Final Fantasy XII)"><span id="Obelisk" class="attach">Obelisk</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/96/Obelisk-ffxii.png/revision/latest?cb=20130704161101" class="image"><img alt="Obelisk-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/96/Obelisk-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704161101" decoding="async" width="75" height="74" data-image-name="Obelisk-ffxii.png" data-image-key="Obelisk-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/96/Obelisk-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704161101" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Obelisk" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>68
</td>
<td>8
</td>
<td>—
</td>
<td>—
</td>
<td>28
</td>
<td>4%
</td>
<td>2
</td>
<td>9,200
</td>
<td><a href="/wiki/License_Board#Spears_3-int" title="License Board">Spears 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Broken Sands) / <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Reason)<br><b>Drop:</b> <a href="/wiki/Anchag_(Final_Fantasy_XII)" title="Anchag (Final Fantasy XII)">Anchag</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Halberd_(Final_Fantasy_XII)" title="Halberd (Final Fantasy XII)"><span id="Halberd" class="attach">Halberd</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/0e/Halberd-ffxii.png/revision/latest?cb=20130704055353" class="image"><img alt="Halberd-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/0e/Halberd-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704055353" decoding="async" width="75" height="75" data-image-name="Halberd-ffxii.png" data-image-key="Halberd-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/0e/Halberd-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704055353" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Halberd" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>75
</td>
<td>8
</td>
<td>—
</td>
<td>—
</td>
<td>28
</td>
<td>4%
</td>
<td>2
</td>
<td>11,200
</td>
<td><a href="/wiki/License_Board#Spears_4-int" title="License Board">Spears 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a><br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (Cape Tialan) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Oliphzak Rise)<br><b>Steal:</b> <a href="/wiki/Cubus" title="Cubus">Cubus</a> (uncommon) in Trial Mode <a href="/wiki/Trial_Mode#28" title="Trial Mode">Stage 28</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Get_My_Stuff_Back!" title="Hunt (Final Fantasy XII)">Get My Stuff Back!</a> (<a href="/wiki/Vyraal_(Final_Fantasy_XII)" title="Vyraal (Final Fantasy XII)">Vyraal</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Trident_(Final_Fantasy_XII)" title="Trident (Final Fantasy XII)"><span id="Trident" class="attach">Trident</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f0/Trident-ffxii.png/revision/latest?cb=20130704232848" class="image"><img alt="Trident-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f0/Trident-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704232848" decoding="async" width="75" height="75" data-image-name="Trident-ffxii.png" data-image-key="Trident-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f0/Trident-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704232848" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Trident" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>85
</td>
<td>8
</td>
<td>Effect: <a href="/wiki/Ice_(Final_Fantasy_XII)" class="mw-redirect" title="Ice (Final Fantasy XII)">Ice</a>
</td>
<td>—
</td>
<td>28
</td>
<td>4%
</td>
<td>2
</td>
<td>13,500
</td>
<td><a href="/wiki/License_Board#Spears_4-int" title="License Board">Spears 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (The Edge of Reason)<br><b>Steal:</b> <a href="/wiki/Bangaa_Thief" title="Bangaa Thief">Bangaa Thief</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Forked Spear</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Holy_Lance_(Final_Fantasy_XII)" title="Holy Lance (Final Fantasy XII)"><span id="Holy_Lance" class="attach">Holy Lance</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/e/e0/HolyLance-ffxii.png/revision/latest?cb=20130704060510" class="image"><img alt="HolyLance-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/e/e0/HolyLance-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704060510" decoding="async" width="75" height="75" data-image-name="HolyLance-ffxii.png" data-image-key="HolyLance-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/e/e0/HolyLance-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704060510" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Holy_Lance" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>91
</td>
<td>8
</td>
<td>Effect: <a href="/wiki/Holy_(Final_Fantasy_XII_element)" class="mw-redirect" title="Holy (Final Fantasy XII element)">Holy</a>
</td>
<td>—
</td>
<td>28
</td>
<td>4%
</td>
<td>2
</td>
<td>15,700
</td>
<td><a href="/wiki/License_Board#Spears_5-int" title="License Board">Spears 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> (After Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (Colosseum)<br><b>Poach:</b> <a href="/wiki/Gizamaluk" title="Gizamaluk">Gizamaluk</a> (5%)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Gungnir_(Final_Fantasy_XII)" title="Gungnir (Final Fantasy XII)"><span id="Gungnir" class="attach">Gungnir</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/94/Gungnir-ffxii.png/revision/latest?cb=20130704054925" class="image"><img alt="Gungnir-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/94/Gungnir-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704054925" decoding="async" width="75" height="75" data-image-name="Gungnir-ffxii.png" data-image-key="Gungnir-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/94/Gungnir-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704054925" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Gungnir" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>95
</td>
<td>8
</td>
<td>Effect: <a href="/wiki/Fire_(Final_Fantasy_XII_element)" class="mw-redirect" title="Fire (Final Fantasy XII element)">Fire</a>
</td>
<td><a href="/wiki/Disable_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Disable (Final Fantasy XII status effect)">Disable</a> (10%)
</td>
<td>28
</td>
<td>4%
</td>
<td>2
</td>
<td>(17,800)
</td>
<td><a href="/wiki/License_Board#Spears_5-int" title="License Board">Spears 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Ravel - 3rd Flight)<br><b>Drop:</b> <a href="/wiki/Bune_(Final_Fantasy_XII)" title="Bune (Final Fantasy XII)">Bune</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Engraved Spear</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Dragon_Whisker_(Final_Fantasy_XII)" title="Dragon Whisker (Final Fantasy XII)"><span id="Dragon_Whisker" class="attach">Dragon Whisker</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/60/DragonWhisker-ffxii.png/revision/latest?cb=20130703235749" class="image"><img alt="DragonWhisker-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/60/DragonWhisker-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703235749" decoding="async" width="75" height="75" data-image-name="DragonWhisker-ffxii.png" data-image-key="DragonWhisker-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/60/DragonWhisker-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703235749" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Dragon_Whisker" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>100
</td>
<td>8
</td>
<td>—
</td>
<td><a href="/wiki/Disable_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Disable (Final Fantasy XII status effect)">Disable</a> (15%)
</td>
<td>28
</td>
<td>4%
</td>
<td>1
</td>
<td>(20,000)
</td>
<td><a href="/wiki/License_Board#Dragon_Whisker-int" title="License Board">Dragon Whisker (70)</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Lasche Span) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Vrsabha" title="Vrsabha"><span id="Vrsabha" class="attach">Vrsabha</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/60/DragonWhisker-ffxii.png/revision/latest?cb=20130703235749" class="image"><img alt="DragonWhisker-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/60/DragonWhisker-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703235749" decoding="async" width="75" height="75" data-image-name="DragonWhisker-ffxii.png" data-image-key="DragonWhisker-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/60/DragonWhisker-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703235749" class=" lazyloaded"></a>
</th>
<td>108
</td>
<td>40
</td>
<td>—
</td>
<td><a href="/wiki/Disable_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Disable (Final Fantasy XII status effect)">Disable</a> (50%)
</td>
<td>28
</td>
<td>10%
</td>
<td>1
</td>
<td>(25,000)
</td>
<td><a href="/wiki/License_Board#Vrsabha-int" title="License Board">Vrsabha</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Drop:</b> <a href="/wiki/Evil_Spirit_(Final_Fantasy_XII)" title="Evil Spirit (Final Fantasy XII)">Evil Spirit</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Zodiac_Spear_(Final_Fantasy_XII)" title="Zodiac Spear (Final Fantasy XII)"><span id="Zodiac_Spear" class="attach">Zodiac Spear</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/35/ZodiacSpear-ffxii.png/revision/latest?cb=20130703133215" class="image"><img alt="ZodiacSpear-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/35/ZodiacSpear-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703133215" decoding="async" width="75" height="76" data-image-name="ZodiacSpear-ffxii.png" data-image-key="ZodiacSpear-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/35/ZodiacSpear-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703133215" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Zodiac_Spear" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>141
</td>
<td>8
</td>
<td>—
</td>
<td><a href="/wiki/Disable_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Disable (Final Fantasy XII status effect)">Disable</a> (20%)
</td>
<td>28
</td>
<td>4%
</td>
<td>2
</td>
<td>(40,000)
</td>
<td><a href="/wiki/License_Board#Zodiac_Spear-int" title="License Board">Zodiac Spear</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Special Charter Shaft)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Oaken_Pole_(Final_Fantasy_XII)" title="Oaken Pole (Final Fantasy XII)"><span id="Oaken_Pole" class="attach">Oaken Pole</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f2/OakenPole-ffxii.png/revision/latest?cb=20130704160856" class="image"><img alt="OakenPole-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f2/OakenPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704160856" decoding="async" width="75" height="75" data-image-name="OakenPole-ffxii.png" data-image-key="OakenPole-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f2/OakenPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704160856" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Oaken_Pole" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>15
</td>
<td>30
</td>
<td>—
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>450
</td>
<td><a href="/wiki/License_Board#Poles_1-int" title="License Board">Poles 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 11 Channel (Flooded))<br><b>Drop:</b> <a href="/wiki/Specter_(Final_Fantasy_XII)" title="Specter (Final Fantasy XII)">Specter</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Cypress_Pole_(Final_Fantasy_XII)" title="Cypress Pole (Final Fantasy XII)"><span id="Cypress_Pole" class="attach">Cypress Pole</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/49/CypressPole-ffxii.png/revision/latest?cb=20130703232002" class="image"><img alt="CypressPole-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/49/CypressPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703232002" decoding="async" width="75" height="75" data-image-name="CypressPole-ffxii.png" data-image-key="CypressPole-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/49/CypressPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703232002" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Cypress_Pole" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>22
</td>
<td>30
</td>
<td>Effect: <a href="/wiki/Earth_(Final_Fantasy_XII)" class="mw-redirect" title="Earth (Final Fantasy XII)">Earth</a>
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>960
</td>
<td><a href="/wiki/License_Board#Poles_2-int" title="License Board">Poles 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (The Zeviah Subterrane)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Wooden Pole</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Battle_Bamboo_(Final_Fantasy_XII)" title="Battle Bamboo (Final Fantasy XII)"><span id="Battle_Bamboo" class="attach">Battle Bamboo</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b0/BattleBamboo-ffxii.png/revision/latest?cb=20130703143911" class="image"><img alt="BattleBamboo-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b0/BattleBamboo-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703143911" decoding="async" width="75" height="75" data-image-name="BattleBamboo-ffxii.png" data-image-key="BattleBamboo-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b0/BattleBamboo-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703143911" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Battle_Bamboo" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>34
</td>
<td>30
</td>
<td>—
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>2,310
</td>
<td><a href="/wiki/License_Board#Poles_2-int" title="License Board">Poles 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 2)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Musk_Stick_(Final_Fantasy_XII)" title="Musk Stick (Final Fantasy XII)"><span id="Musk_Stick" class="attach">Musk Stick</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/4b/MuskStick-ffxii.png/revision/latest?cb=20130704143343" class="image"><img alt="MuskStick-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/4b/MuskStick-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704143343" decoding="async" width="75" height="75" data-image-name="MuskStick-ffxii.png" data-image-key="MuskStick-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/4b/MuskStick-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704143343" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Musk_Stick" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>39
</td>
<td>30
</td>
<td>—
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>3,040
</td>
<td><a href="/wiki/License_Board#Poles_3-int" title="License Board">Poles 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Primary Tank Complex, Platform 1 - South Tanks)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Iron_Pole_(Final_Fantasy_XII)" title="Iron Pole (Final Fantasy XII)"><span id="Iron_Pole" class="attach">Iron Pole</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/9a/IronPole-ffxii.png/revision/latest?cb=20130704063429" class="image"><img alt="IronPole-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/9a/IronPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704063429" decoding="async" width="75" height="83" data-image-name="IronPole-ffxii.png" data-image-key="IronPole-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/9a/IronPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704063429" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Iron_Pole" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>46
</td>
<td>30
</td>
<td>—
</td>
<td><a href="/wiki/Slow_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Slow (Final Fantasy XII status effect)">Slow</a> (10%)
</td>
<td>25
</td>
<td>15%
</td>
<td>2
</td>
<td>4,230
</td>
<td><a href="/wiki/License_Board#Poles_3-int" title="License Board">Poles 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Rains</a> (Gizas North Bank)) / <a href="/wiki/Zertinan_Caverns" title="Zertinan Caverns">Zertinan Caverns</a> (Halls of Ardent Darkness)<br><b>Drop:</b> <a href="/wiki/Great_Malboro_(Final_Fantasy_XII)" title="Great Malboro (Final Fantasy XII)">Great Malboro</a> (1%) / <a href="/wiki/Clay_Golem_(Final_Fantasy_XII)" title="Clay Golem (Final Fantasy XII)">Clay Golem</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Iron-forged Pole</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Six-fluted_Pole_(Final_Fantasy_XII)" title="Six-fluted Pole (Final Fantasy XII)"><span id="Six-fluted_Pole" class="attach">Six-fluted Pole</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/dd/Sixflutedpole-ffxii.png/revision/latest?cb=20130704223726" class="image"><img alt="Sixflutedpole-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/d/dd/Sixflutedpole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704223726" decoding="async" width="75" height="75" data-image-name="Sixflutedpole-ffxii.png" data-image-key="Sixflutedpole-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/dd/Sixflutedpole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704223726" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Six-fluted_Pole" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>59
</td>
<td>30
</td>
<td>Potency: <a href="/wiki/Water_(Final_Fantasy_XII_element)" class="mw-redirect" title="Water (Final Fantasy XII element)">Water</a> (+50%)
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>6,960
</td>
<td><a href="/wiki/License_Board#Poles_4-int" title="License Board">Poles 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (West Annex) / <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Karydine Glacier)<br><b>Drop:</b> <a href="/wiki/Seeq_Cateran" title="Seeq Cateran">Seeq Cateran</a> (1%)<br><b>Steal:</b> <a href="/wiki/Cubus" title="Cubus">Cubus</a> (common) in Trial Mode <a href="/wiki/Trial_Mode#28" title="Trial Mode">Stage 28</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Gokuu_Pole_(Final_Fantasy_XII)" title="Gokuu Pole (Final Fantasy XII)"><span id="Gokuu_Pole" class="attach">Gokuu Pole</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/d/d9/GokuuPole-ffxii.png/revision/latest?cb=20130704054157" class="image"><img alt="GokuuPole-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/d/d9/GokuuPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704054157" decoding="async" width="75" height="75" data-image-name="GokuuPole-ffxii.png" data-image-key="GokuuPole-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/d/d9/GokuuPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704054157" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Gokuu_Pole" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>72
</td>
<td>30
</td>
<td>—
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>10,360
</td>
<td><a href="/wiki/License_Board#Poles_4-int" title="License Board">Poles 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Salikawood_(Final_Fantasy_XII)" title="Salikawood (Final Fantasy XII)">Salikawood</a> (Trunkwall Road) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Skytrail)<br><b>Steal:</b> <a href="/wiki/Wendigo_(Final_Fantasy_XII)" title="Wendigo (Final Fantasy XII)">Wendigo</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Zephyr_Pole_(Final_Fantasy_XII)" title="Zephyr Pole (Final Fantasy XII)"><span id="Zephyr_Pole" class="attach">Zephyr Pole</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/71/ZephyrPole-ffxii.png/revision/latest?cb=20130705012346" class="image"><img alt="ZephyrPole-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/71/ZephyrPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705012346" decoding="async" width="75" height="75" data-image-name="ZephyrPole-ffxii.png" data-image-key="ZephyrPole-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/71/ZephyrPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705012346" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Zephyr_Pole" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>77
</td>
<td>30
</td>
<td>Effect: <a href="/wiki/Wind_(Final_Fantasy_XII)" class="mw-redirect" title="Wind (Final Fantasy XII)">Wind</a>
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>11,850
</td>
<td><a href="/wiki/License_Board#Poles_5-int" title="License Board">Poles 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Sundered Earth) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Hall of the Ivory Covenant)<br><b>Poach:</b> <a href="/wiki/Bandercoeurl_(Final_Fantasy_XII)" title="Bandercoeurl (Final Fantasy XII)">Bandercoeurl</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Ivory_Pole_(Final_Fantasy_XII)" title="Ivory Pole (Final Fantasy XII)"><span id="Ivory_Pole" class="attach">Ivory Pole</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/5f/IvoryPole-ffxii.png/revision/latest?cb=20130704114158" class="image"><img alt="IvoryPole-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/5f/IvoryPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704114158" decoding="async" width="75" height="75" data-image-name="IvoryPole-ffxii.png" data-image-key="IvoryPole-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/5f/IvoryPole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704114158" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Ivory_Pole" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>83
</td>
<td>30
</td>
<td>—
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>13,770
</td>
<td><a href="/wiki/License_Board#Poles_5-int" title="License Board">Poles 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (The Edge of Reason)<br><b>Drop:</b> <a href="/wiki/Et%C3%A9m" title="Etém">Etém</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Elegant Pole</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Sweep_(Final_Fantasy_XII)" title="Sweep (Final Fantasy XII)"><span id="Sweep" class="attach">Sweep</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/06/Sweep-ffxii.png/revision/latest?cb=20130704225454" class="image"><img alt="Sweep-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/06/Sweep-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704225454" decoding="async" width="75" height="75" data-image-name="Sweep-ffxii.png" data-image-key="Sweep-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/06/Sweep-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704225454" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Sweep" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>88
</td>
<td>30
</td>
<td>—
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>(15,480)
</td>
<td><a href="/wiki/License_Board#Poles_6-int" title="License Board">Poles 6</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills) / <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (Path of Hidden Blessing)<br><b>Steal:</b> <a href="/wiki/Skulwyrm" title="Skulwyrm">Skulwyrm</a> (Great Crystal - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Eight-fluted_Pole_(Final_Fantasy_XII)" title="Eight-fluted Pole (Final Fantasy XII)"><span id="Eight-fluted_Pole" class="attach">Eight-fluted Pole</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/e/e1/Eightflutedpole-ffxii.png/revision/latest?cb=20130704000141" class="image"><img alt="Eightflutedpole-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/e/e1/Eightflutedpole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000141" decoding="async" width="75" height="75" data-image-name="Eightflutedpole-ffxii.png" data-image-key="Eightflutedpole-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/e/e1/Eightflutedpole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000141" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Eight-fluted_Pole" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>91
</td>
<td>30
</td>
<td>—
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>(17,500)
</td>
<td><a href="/wiki/License_Board#Poles_6-int" title="License Board">Poles 6</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills)<br><b>Drop:</b> <a href="/wiki/Etherian" title="Etherian">Etherian</a> (3%)<br><b>Steal:</b> <a href="/wiki/Abelisk_(Final_Fantasy_XII)" title="Abelisk (Final Fantasy XII)">Abelisk</a> (3%)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Whale_Whisker_(Final_Fantasy_XII)" title="Whale Whisker (Final Fantasy XII)"><span id="Whale_Whisker" class="attach">Whale Whisker</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/36/WhaleWhisker-ffxii.png/revision/latest?cb=20130705010040" class="image"><img alt="WhaleWhisker-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/36/WhaleWhisker-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010040" decoding="async" width="75" height="75" data-image-name="WhaleWhisker-ffxii.png" data-image-key="WhaleWhisker-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/36/WhaleWhisker-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010040" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Whale_Whisker" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>108
</td>
<td>30
</td>
<td>—
</td>
<td>—
</td>
<td>25
</td>
<td>15%
</td>
<td>0
</td>
<td>(23,320)
</td>
<td><a href="/wiki/License_Board#Whale_Whisker-int" title="License Board">Whale Whisker (90)</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 6 North) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Kanya" title="Kanya"><span id="Kanya" class="attach">Kanya</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/36/WhaleWhisker-ffxii.png/revision/latest?cb=20130705010040" class="image"><img alt="WhaleWhisker-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/36/WhaleWhisker-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010040" decoding="async" width="75" height="75" data-image-name="WhaleWhisker-ffxii.png" data-image-key="WhaleWhisker-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/36/WhaleWhisker-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705010040" class=" lazyloaded"></a>
</th>
<td>112
</td>
<td>35
</td>
<td>—
</td>
<td><a href="/wiki/Immobilize_(Final_Fantasy_XII_status_effect)" class="mw-redirect" title="Immobilize (Final Fantasy XII status effect)">Immobilize</a> (10%)
</td>
<td>25
</td>
<td>35%
</td>
<td>0
</td>
<td>(27,700)
</td>
<td><a href="/wiki/License_Board#Kanya-int" title="License Board">Kanya (180)</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Whisker of the Beast</a>
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
</th>
<th style="width:5%">CT
</th>
<th style="width:6%">Critical rate
</th>
<th style="width:6%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th>License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Shortbow_(Final_Fantasy_XII)" title="Shortbow (Final Fantasy XII)"><span id="Shortbow" class="attach">Shortbow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b7/Shortbow-ffxii.png/revision/latest?cb=20130704222517" class="image"><img alt="Shortbow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b7/Shortbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704222517" decoding="async" width="75" height="75" data-image-name="Shortbow-ffxii.png" data-image-key="Shortbow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b7/Shortbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704222517" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Shortbow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>15
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>450
</td>
<td><a href="/wiki/License_Board#Bows_1-int" title="License Board">Bows 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Dalmasca_Estersand_(Final_Fantasy_XII)" title="Dalmasca Estersand (Final Fantasy XII)">Dalmasca Estersand</a> (Banks of the Nebra)<br><b>Drop:</b> <a href="/wiki/Slaven" title="Slaven">Slaven</a> (Giza Plains - The Dry - 3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Bow &amp; Bodkin</a><br><b>Initial:</b> <a href="/wiki/Fran_(Final_Fantasy_XII_party_member)" title="Fran (Final Fantasy XII party member)">Fran</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Silver_Bow_(Final_Fantasy_XII)" title="Silver Bow (Final Fantasy XII)"><span id="Silver_Bow" class="attach">Silver Bow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/51/SilverBow-ffxii.png/revision/latest?cb=20130704222849" class="image"><img alt="SilverBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/51/SilverBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704222849" decoding="async" width="75" height="76" data-image-name="SilverBow-ffxii.png" data-image-key="SilverBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/51/SilverBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704222849" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Silver_Bow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>19
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>1
</td>
<td>720
</td>
<td><a href="/wiki/License_Board#Bows_2-int" title="License Board">Bows 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Aevis_Killer_(Final_Fantasy_XII)" title="Aevis Killer (Final Fantasy XII)"><span id="Aevis_Killer" class="attach">Aevis Killer</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/44/AevisKiller-ffxii.png/revision/latest?cb=20130703134016" class="image"><img alt="AevisKiller-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/44/AevisKiller-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703134016" decoding="async" width="75" height="75" data-image-name="AevisKiller-ffxii.png" data-image-key="AevisKiller-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/44/AevisKiller-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703134016" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Aevis_Killer" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>25
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>1,250
</td>
<td><a href="/wiki/License_Board#Bows_2-int" title="License Board">Bows 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Drop:</b> <a href="/wiki/Slaven" title="Slaven">Slaven</a> (Lhusu Mines - 3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Killer_Bow_(Final_Fantasy_XII)" title="Killer Bow (Final Fantasy XII)"><span id="Killer_Bow" class="attach">Killer Bow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/ab/KillerBow-ffxii.png/revision/latest?cb=20130704115145" class="image"><img alt="KillerBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/ab/KillerBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704115145" decoding="async" width="75" height="75" data-image-name="KillerBow-ffxii.png" data-image-key="KillerBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/ab/KillerBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704115145" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Killer_Bow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>36
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>2,500
</td>
<td><a href="/wiki/License_Board#Bows_3-int" title="License Board">Bows 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dalmasca_Westersand" title="Dalmasca Westersand">Dalmasca Westersand</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Platform 1 - Refinery)<br><b>Other:</b> From Supinelu in Jahara (sold the Jaya Stick)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Longbow_(Final_Fantasy_XII)" title="Longbow (Final Fantasy XII)"><span id="Longbow" class="attach">Longbow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/1c/Longbow-ffxii.png/revision/latest?cb=20130704120543" class="image"><img alt="Longbow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/1c/Longbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704120543" decoding="async" width="75" height="75" data-image-name="Longbow-ffxii.png" data-image-key="Longbow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/1c/Longbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704120543" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Longbow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>48
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>4,600
</td>
<td><a href="/wiki/License_Board#Bows_3-int" title="License Board">Bows 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Arrows Alight</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Elfin_Bow_(Final_Fantasy_XII)" title="Elfin Bow (Final Fantasy XII)"><span id="Elfin_Bow" class="attach">Elfin Bow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/63/ElfinBow-ffxii.png/revision/latest?cb=20130704000413" class="image"><img alt="ElfinBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/63/ElfinBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000413" decoding="async" width="75" height="75" data-image-name="ElfinBow-ffxii.png" data-image-key="ElfinBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/63/ElfinBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704000413" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Elfin_Bow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>54
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>5,830
</td>
<td><a href="/wiki/License_Board#Bows_4-int" title="License Board">Bows 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Frozen Brook)<br><b>Steal:</b> <a href="/wiki/Malboro_(Final_Fantasy_XII)" title="Malboro (Final Fantasy XII)">Malboro</a> (Golmore Jungle - 3%)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#A_Scream_from_the_Sky" title="Hunt (Final Fantasy XII)">A Scream from the Sky</a> (<a href="/wiki/Wyvern_Lord" title="Wyvern Lord">Wyvern Lord</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Loxley_Bow_(Final_Fantasy_XII)" title="Loxley Bow (Final Fantasy XII)"><span id="Loxley_Bow" class="attach">Loxley Bow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/LoxleyBow-ffxii.png/revision/latest?cb=20130704135906" class="image"><img alt="LoxleyBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/LoxleyBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704135906" decoding="async" width="75" height="78" data-image-name="LoxleyBow-ffxii.png" data-image-key="LoxleyBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/LoxleyBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704135906" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Loxley_Bow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>60
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>7,200
</td>
<td><a href="/wiki/License_Board#Bows_4-int" title="License Board">Bows 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a><br><b>Treasure:</b> <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Silverflow's End) / <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Reason)<br><b>Drop:</b> <a href="/wiki/Wyrdhare" title="Wyrdhare">Wyrdhare</a> (1%)<br><b>Steal:</b> <a href="/wiki/Cultsworn_Lich" title="Cultsworn Lich">Cultsworn Lich</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Hollow-shaft Arrows</a><br><b>Sidequest:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)#Viera_Matchmaking" title="Rabanastre (Final Fantasy XII)">Viera Matchmaking</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Giant_Stonebow" title="Giant Stonebow"><span id="Giant_Stonebow" class="attach">Giant Stonebow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/0c/GiantStonebow-ffxii.png/revision/latest?cb=20130704053444" class="image"><img alt="GiantStonebow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/0c/GiantStonebow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704053444" decoding="async" width="75" height="75" data-image-name="GiantStonebow-ffxii.png" data-image-key="GiantStonebow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/0c/GiantStonebow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704053444" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Giant_Stonebow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>73
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>10,650
</td>
<td><a href="/wiki/License_Board#Bows_5-int" title="License Board">Bows 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> / <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a><br><b>Treasure:</b> <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a> (Northern Skirts) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Skytrail)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Burning_Bow" title="Burning Bow"><span id="Burning_Bow" class="attach">Burning Bow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/39/BurningBow-ffxii.png/revision/latest?cb=20130703184241" class="image"><img alt="BurningBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/39/BurningBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703184241" decoding="async" width="75" height="85" data-image-name="BurningBow-ffxii.png" data-image-key="BurningBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/39/BurningBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703184241" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Burning_Bow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>77
</td>
<td>0
</td>
<td>Potency: <a href="/wiki/Fire_(Final_Fantasy_XII_element)" class="mw-redirect" title="Fire (Final Fantasy XII element)">Fire</a> (+50%)
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>11,850
</td>
<td><a href="/wiki/License_Board#Bows_5-int" title="License Board">Bows 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Garden of Life's Circle) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Cloister of Distant Song)<br><b>Drop:</b> <a href="/wiki/Dive_Talon" title="Dive Talon">Dive Talon</a> (1%)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Lost_in_the_Pudding" title="Hunt (Final Fantasy XII)">Lost in the Pudding</a> (<a href="/wiki/White_Mousse_(Final_Fantasy_XII)" title="White Mousse (Final Fantasy XII)">White Mousse</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Traitor%27s_Bow_(Final_Fantasy_XII)" title="Traitor's Bow (Final Fantasy XII)"><span id="Traitor's_Bow" class="attach">Traitor's Bow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/bc/Traitor%27sBow-ffxii.png/revision/latest?cb=20130704232136" class="image"><img alt="Traitor'sBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/bc/Traitor%27sBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704232136" decoding="async" width="75" height="75" data-image-name="Traitor'sBow-ffxii.png" data-image-key="Traitor%27sBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/bc/Traitor%27sBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704232136" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Traitor's_Bow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>82
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>13,500
</td>
<td><a href="/wiki/License_Board#Bows_6-int" title="License Board">Bows 6</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (The Edge of Reason)<br><b>Drop:</b> <a href="/wiki/Pumpkin_Star" title="Pumpkin Star">Pumpkin Star</a> (Feywood - 3%)<br><b>Steal:</b> <a href="/wiki/Adrammelech_(Final_Fantasy_XII_boss)" title="Adrammelech (Final Fantasy XII boss)">Adrammelech</a> (uncommon) in Trial Mode <a href="/wiki/Trial_Mode#35" title="Trial Mode">Stage 35</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Yoichi_Bow_(Final_Fantasy_XII)" title="Yoichi Bow (Final Fantasy XII)"><span id="Yoichi_Bow" class="attach">Yoichi Bow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/1b/Yoichi%27sBow-ffxii.png/revision/latest?cb=20130705011030" class="image"><img alt="Yoichi'sBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/1b/Yoichi%27sBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705011030" decoding="async" width="75" height="75" data-image-name="Yoichi'sBow-ffxii.png" data-image-key="Yoichi%27sBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/1b/Yoichi%27sBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705011030" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Yoichi_Bow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>89
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>15,800
</td>
<td><a href="/wiki/License_Board#Bows_6-int" title="License Board">Bows 6</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a> (After Treaty-Blade)<br><b>Treasure:</b> <a href="/wiki/Ridorana_Cataract_(Final_Fantasy_XII)" title="Ridorana Cataract (Final Fantasy XII)">Ridorana Cataract</a> (Colosseum)<br><b>Sidequest:</b> <a href="/wiki/Great_cockatrice_escape" title="Great cockatrice escape">Great cockatrice escape</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Perseus_Bow_(Final_Fantasy_XII)" title="Perseus Bow (Final Fantasy XII)"><span id="Perseus_Bow" class="attach">Perseus Bow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f6/PerseusBow-ffxii.png/revision/latest?cb=20130704170441" class="image"><img alt="PerseusBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f6/PerseusBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704170441" decoding="async" width="75" height="75" data-image-name="PerseusBow-ffxii.png" data-image-key="PerseusBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f6/PerseusBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704170441" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Perseus_Bow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>92
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>(16,900)
</td>
<td><a href="/wiki/License_Board#Bows_7-int" title="License Board">Bows 7</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - First Ascent</a> (Wellspring Ravel - 2nd Flight)<br><b>Drop:</b> <a href="/wiki/Bug_(Final_Fantasy_XII)" title="Bug (Final Fantasy XII)">Bug</a> (1%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Permafrost Bow &amp; Quiver</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Artemis_Bow_(Final_Fantasy_XII)" title="Artemis Bow (Final Fantasy XII)"><span id="Artemis_Bow" class="attach">Artemis Bow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/ac/ArtemisBow-ffxii.png/revision/latest?cb=20130703141346" class="image"><img alt="ArtemisBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/ac/ArtemisBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703141346" decoding="async" width="75" height="80" data-image-name="ArtemisBow-ffxii.png" data-image-key="ArtemisBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/ac/ArtemisBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703141346" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Artemis_Bow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>94
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>(17,600)
</td>
<td><a href="/wiki/License_Board#Bows_7-int" title="License Board">Bows 7</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Uldobi Phullam Pratii'dii)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Bow of the Moon Goddess</a><br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Sagittarius_(Final_Fantasy_XII)" title="Sagittarius (Final Fantasy XII)"><span id="Sagittarius" class="attach">Sagittarius</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/87/SagittariusBow-ffxii.png/revision/latest?cb=20130704175655" class="image"><img alt="SagittariusBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/87/SagittariusBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704175655" decoding="async" width="75" height="77" data-image-name="SagittariusBow-ffxii.png" data-image-key="SagittariusBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/87/SagittariusBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704175655" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Sagittarius" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>97
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>5%
</td>
<td>0
</td>
<td>(19,000)
</td>
<td><a href="/wiki/License_Board#Sagittarius-int" title="License Board">Sagittarius (130)</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Crossfield)<br><b>Steal:</b> <a href="/wiki/Luxollid" title="Luxollid">Luxollid</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Dhanusha" title="Dhanusha"><span id="Dhanusha" class="attach">Dhanusha</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/87/SagittariusBow-ffxii.png/revision/latest?cb=20130704175655" class="image"><img alt="SagittariusBow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/87/SagittariusBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704175655" decoding="async" width="75" height="77" data-image-name="SagittariusBow-ffxii.png" data-image-key="SagittariusBow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/87/SagittariusBow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704175655" class=" lazyloaded"></a>
</th>
<td>109
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>36
</td>
<td>20%
</td>
<td>0
</td>
<td>(24,800)
</td>
<td><a href="/wiki/License_Board#Dhanusha-int" title="License Board">Dhanusha (200)</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Silver Bow</a>
</td></tr>
<tr>
<th rowspan="3"><a href="/wiki/Seitengrat_(Final_Fantasy_XII)" title="Seitengrat (Final Fantasy XII)"><span id="Seitengrat" class="attach">Seitengrat</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/3f/Seitengrat_FFXII_Screenshot.png/revision/latest?cb=20190118152829" class="image"><img alt="Seitengrat FFXII Screenshot.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/3f/Seitengrat_FFXII_Screenshot.png/revision/latest/scale-to-width-down/70?cb=20190118152829" decoding="async" width="70" height="100" data-image-name="Seitengrat FFXII Screenshot.png" data-image-key="Seitengrat_FFXII_Screenshot.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/3f/Seitengrat_FFXII_Screenshot.png/revision/latest/scale-to-width-down/70?cb=20190118152829" class=" lazyloaded"></a>
</th>
<td>224
</td>
<td>75
</td>
<td>—
</td>
<td>—
</td>
<td>10
</td>
<td>25%
</td>
<td>0
</td>
<td>(0)
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Special Properties:</b> Range: 20 / Invisible
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Skyferry" title="Skyferry">Skyferry</a> (Air Deck)
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
</th>
<th style="width:5%">CT
</th>
<th style="width:6%">Critical rate
</th>
<th style="width:6%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th>License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Bowgun_(Final_Fantasy_XII)" title="Bowgun (Final Fantasy XII)"><span id="Bowgun" class="attach">Bowgun</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/59/Bowgun-ffxii.png/revision/latest?cb=20130703182943" class="image"><img alt="Bowgun-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/59/Bowgun-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703182943" decoding="async" width="75" height="75" data-image-name="Bowgun-ffxii.png" data-image-key="Bowgun-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/59/Bowgun-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703182943" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Bowgun" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>21
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td>
<td>24
</td>
<td>7%
</td>
<td>1
</td>
<td>880
</td>
<td><a href="/wiki/License_Board#Crossbows_1-int" title="License Board">Crossbows 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 10 Channel (Flooded))<br><b>Steal:</b> <a href="/wiki/Alraune_(Final_Fantasy_XII)" title="Alraune (Final Fantasy XII)">Alraune</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Crossbow_(Final_Fantasy_XII)" title="Crossbow (Final Fantasy XII)"><span id="Crossbow" class="attach">Crossbow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b3/Crossbow-ffxii.png/revision/latest?cb=20130703191613" class="image"><img alt="Crossbow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b3/Crossbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703191613" decoding="async" width="75" height="75" data-image-name="Crossbow-ffxii.png" data-image-key="Crossbow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b3/Crossbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703191613" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Crossbow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>31
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td>
<td>24
</td>
<td>7%
</td>
<td>1
</td>
<td>1,900
</td>
<td><a href="/wiki/License_Board#Crossbows_1-int" title="License Board">Crossbows 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> (Port Section)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Ranger's Crossbow</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Paramina_Crossbow_(Final_Fantasy_XII)" title="Paramina Crossbow (Final Fantasy XII)"><span id="Paramina_Crossbow" class="attach">Paramina Crossbow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/7/7f/ParaminaCrossbow-ffxii.png/revision/latest?cb=20130704165011" class="image"><img alt="ParaminaCrossbow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/7/7f/ParaminaCrossbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704165011" decoding="async" width="75" height="75" data-image-name="ParaminaCrossbow-ffxii.png" data-image-key="ParaminaCrossbow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/7/7f/ParaminaCrossbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704165011" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Paramina_Crossbow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>42
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td>
<td>24
</td>
<td>7%
</td>
<td>1
</td>
<td>3,300
</td>
<td><a href="/wiki/License_Board#Crossbows_2-int" title="License Board">Crossbows 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Central Junction) / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> (Southfall Passage)<br><b>Steal:</b> <a href="/wiki/White_Wolf_(Final_Fantasy_XII)" title="White Wolf (Final Fantasy XII)">White Wolf</a> (3%) / <a href="/wiki/Ghast_(Final_Fantasy_XII)" title="Ghast (Final Fantasy XII)">Ghast</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Recurve_Crossbow_(Final_Fantasy_XII)" title="Recurve Crossbow (Final Fantasy XII)"><span id="Recurve_Crossbow" class="attach">Recurve Crossbow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/5a/RecurveCrossbow-ffxii.png/revision/latest?cb=20130704174953" class="image"><img alt="RecurveCrossbow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/5a/RecurveCrossbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704174953" decoding="async" width="75" height="64" data-image-name="RecurveCrossbow-ffxii.png" data-image-key="RecurveCrossbow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/5a/RecurveCrossbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704174953" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Recurve_Crossbow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>57
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td>
<td>24
</td>
<td>7%
</td>
<td>1
</td>
<td>6,400
</td>
<td><a href="/wiki/License_Board#Crossbows_2-int" title="License Board">Crossbows 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Icebound Flow)<br><b>Steal:</b> <a href="/wiki/Balloon_(Final_Fantasy_XII)" title="Balloon (Final Fantasy XII)">Balloon</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Huntsman's Crossbow</a><br><b>Other:</b> From Supinelu in Jahara (gave the Jaya Stick)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Hunting_Crossbow_(Final_Fantasy_XII)" title="Hunting Crossbow (Final Fantasy XII)"><span id="" class="attach">Hunting Crossbow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/4/4e/HuntingCrossbow-ffxii.png/revision/latest?cb=20130704062102" class="image"><img alt="HuntingCrossbow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/4/4e/HuntingCrossbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704062102" decoding="async" width="75" height="75" data-image-name="HuntingCrossbow-ffxii.png" data-image-key="HuntingCrossbow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/4/4e/HuntingCrossbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704062102" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Hunting_Crossbow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>70
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td>
<td>24
</td>
<td>7%
</td>
<td>2
</td>
<td>9,500
</td>
<td><a href="/wiki/License_Board#Crossbows_3-int" title="License Board">Crossbows 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a><br><b>Treasure:</b> <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Silverflow's End) / <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Reason)<br><b>Steal:</b> <a href="/wiki/Tarasque_(Final_Fantasy_XII)" title="Tarasque (Final Fantasy XII)">Tarasque</a> / <a href="/wiki/Zalera_(Final_Fantasy_XII_boss)" title="Zalera (Final Fantasy XII boss)">Zalera</a> (rare) in Trial Mode <a href="/wiki/Trial_Mode#32" title="Trial Mode">Stage 32</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Blindflight Quarrels</a><br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Befoulment_of_the_Beast" title="Hunt (Final Fantasy XII)">Befoulment of the Beast</a> (<a href="/wiki/Feral_Retriever" title="Feral Retriever">Feral Retriever</a>)<br><b>Sidequest:</b> <a href="/wiki/Ktjn" title="Ktjn">Conversations with Ktjn</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Penetrator_Crossbow_(Final_Fantasy_XII)" title="Penetrator Crossbow (Final Fantasy XII)"><span id="Penetrator_Crossbow" class="attach">Penetrator Crossbow</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/19/PenetratorCrossbow-ffxii.png/revision/latest?cb=20130704170201" class="image"><img alt="PenetratorCrossbow-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/19/PenetratorCrossbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704170201" decoding="async" width="75" height="63" data-image-name="PenetratorCrossbow-ffxii.png" data-image-key="PenetratorCrossbow-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/19/PenetratorCrossbow-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704170201" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Penetrator_Crossbow" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>79
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td>
<td>24
</td>
<td>7%
</td>
<td>2
</td>
<td>12,600
</td>
<td><a href="/wiki/License_Board#Crossbows_3-int" title="License Board">Crossbows 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Archades" title="Archades">Archades</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Skytrail) / <a href="/wiki/Necrohol_of_Nabudis" title="Necrohol of Nabudis">Necrohol of Nabudis</a> (Hall of Effulgent Light)<br><b>Drop:</b> <a href="/wiki/Pallicant" title="Pallicant">Pallicant</a> (uncommon) in Trial Mode <a href="/wiki/Trial_Mode#43" title="Trial Mode">Stage 43</a><br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Scout's Crossbow</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Gastrophetes_(Final_Fantasy_XII)" title="Gastrophetes (Final Fantasy XII)"><span id="Gastrophetes" class="attach">Gastrophetes</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/2/2e/Gastrophetes-ffxii.png/revision/latest?cb=20130704045448" class="image"><img alt="Gastrophetes-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/2/2e/Gastrophetes-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704045448" decoding="async" width="75" height="75" data-image-name="Gastrophetes-ffxii.png" data-image-key="Gastrophetes-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/2/2e/Gastrophetes-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704045448" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Gastrophetes" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>84
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td>
<td>24
</td>
<td>7%
</td>
<td>2
</td>
<td>(15,700)
</td>
<td><a href="/wiki/License_Board#Crossbows_4-int" title="License Board">Crossbows 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road)<br><b>Steal:</b> <a href="/wiki/Pallicant" title="Pallicant">Pallicant</a> (3%)<br><b>Poach:</b> <a href="/wiki/Pallicant" title="Pallicant">Pallicant</a> in Trial Mode <a href="/wiki/Trial_Mode#43" title="Trial Mode">Stage 43</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Tula" title="Tula"><span id="Tula" class="attach">Tula</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/2/2e/Gastrophetes-ffxii.png/revision/latest?cb=20130704045448" class="image"><img alt="Gastrophetes-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/2/2e/Gastrophetes-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704045448" decoding="async" width="75" height="75" data-image-name="Gastrophetes-ffxii.png" data-image-key="Gastrophetes-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/2/2e/Gastrophetes-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704045448" class=" ls-is-cached lazyloaded"></a>
</th>
<td>91
</td>
<td>5
</td>
<td>—
</td>
<td>—
</td>
<td>24
</td>
<td>7%
</td>
<td>2
</td>
<td>(20,500)
</td>
<td><a href="/wiki/License_Board#Crossbows_4-int" title="License Board">Crossbows 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Second Ascent</a> (Station of Suffering)<br><b>Sidequest:</b> <a href="/wiki/Hunt_Club" title="Hunt Club">Hunt Club</a>
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
</th>
<th style="width:5%">CT
</th>
<th style="width:6%">Critical rate
</th>
<th style="width:6%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%"><span class="advanced-tooltip tooltips-init-complete" style="">Value</span>
</th>
<th>License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Altair_(Final_Fantasy_XII)" title="Altair (Final Fantasy XII)"><span id="" class="attach">Altair</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/9b/Altair-ffxii.png/revision/latest?cb=20130703134516" class="image"><img alt="Altair-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/9b/Altair-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703134516" decoding="async" width="75" height="72" data-image-name="Altair-ffxii.png" data-image-key="Altair-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/9b/Altair-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703134516" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Altair" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>6
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>1
</td>
<td>400
</td>
<td><a href="/wiki/License_Board#Guns_1-int" title="License Board">Guns 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Giza_Plains_(Final_Fantasy_XII)" title="Giza Plains (Final Fantasy XII)">Giza Plains - The Dry</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (East Waterway Control)<br><b>Initial:</b> <a href="/wiki/Balthier" title="Balthier">Balthier</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Capella_(Final_Fantasy_XII)" title="Capella (Final Fantasy XII)"><span id="Capella" class="attach">Capella</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/a/a6/Capella-ffxii.png/revision/latest?cb=20130703185547" class="image"><img alt="Capella-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/a/a6/Capella-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703185547" decoding="async" width="75" height="94" data-image-name="Capella-ffxii.png" data-image-key="Capella-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/a/a6/Capella-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703185547" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Capella" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>8
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>1
</td>
<td>900
</td>
<td><a href="/wiki/License_Board#Guns_2-int" title="License Board">Guns 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nalbina_Fortress" title="Nalbina Fortress">Nalbina Fortress</a> / <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a><br><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (The Zeviah Subterrane)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Marksman's Delight</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Vega_(Final_Fantasy_XII)" title="Vega (Final Fantasy XII)"><span id="Vega" class="attach">Vega</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/9/93/Vega-ffxii.png/revision/latest?cb=20130705005228" class="image"><img alt="Vega-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/9/93/Vega-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705005228" decoding="async" width="75" height="72" data-image-name="Vega-ffxii.png" data-image-key="Vega-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/9/93/Vega-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705005228" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Vega" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>13
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>1
</td>
<td>1,400
</td>
<td><a href="/wiki/License_Board#Guns_2-int" title="License Board">Guns 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Bhujerba" title="Bhujerba">Bhujerba</a> / <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a><br><b>Treasure:</b> <a href="/wiki/Dreadnought_Leviathan" title="Dreadnought Leviathan">Dreadnought <i>Leviathan</i></a> (Sub-control Room)<br><b>Drop:</b> <a href="/wiki/Axebeak_(Final_Fantasy_XII)" title="Axebeak (Final Fantasy XII)">Axebeak</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Rain of Tears</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Sirius_(Final_Fantasy_XII)" title="Sirius (Final Fantasy XII)"><span id="Sirius" class="attach">Sirius</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/30/Sirius-ffxii.png/revision/latest?cb=20130704223124" class="image"><img alt="Sirius-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/30/Sirius-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704223124" decoding="async" width="75" height="82" data-image-name="Sirius-ffxii.png" data-image-key="Sirius-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/30/Sirius-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704223124" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Sirius" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>17
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>1
</td>
<td>2,600
</td>
<td><a href="/wiki/License_Board#Guns_3-int" title="License Board">Guns 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Rabanastre_(Final_Fantasy_XII)" title="Rabanastre (Final Fantasy XII)">Rabanastre</a> / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> / <a href="/wiki/Tomb_of_Raithwall" title="Tomb of Raithwall">Tomb of Raithwall</a> / <a href="/wiki/Jahara" title="Jahara">Jahara</a> / <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Ogir-Yensa_Sandsea" title="Ogir-Yensa Sandsea">Ogir-Yensa Sandsea</a> (Primary Tank Complex) / <a href="/wiki/Nam-Yensa_Sandsea" title="Nam-Yensa Sandsea">Nam-Yensa Sandsea</a> (Simoon Bluff)<br><b>Steal:</b> <a href="/wiki/Wooly_Gator" title="Wooly Gator">Wooly Gator</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Betelgeuse_(Final_Fantasy_XII)" title="Betelgeuse (Final Fantasy XII)"><span id="Betelgeuse" class="attach">Betelgeuse</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f1/Betelgeuse-ffxii.png/revision/latest?cb=20130703144226" class="image"><img alt="Betelgeuse-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f1/Betelgeuse-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703144226" decoding="async" width="75" height="85" data-image-name="Betelgeuse-ffxii.png" data-image-key="Betelgeuse-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f1/Betelgeuse-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703144226" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Betelgeuse" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>22
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>1
</td>
<td>4,500
</td>
<td><a href="/wiki/License_Board#Guns_3-int" title="License Board">Guns 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Eruyt_Village" title="Eruyt Village">Eruyt Village</a> / <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a><br><b>Treasure:</b> <a href="/wiki/Paramina_Rift" title="Paramina Rift">Paramina Rift</a> (Karydine Glacier) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (Uazcuff Hills)<br><b>Drop:</b> <a href="/wiki/Barmuu" title="Barmuu">Barmuu</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Ras_Algethi_(Final_Fantasy_XII)" title="Ras Algethi (Final Fantasy XII)"><span id="Ras_Algethi" class="attach">Ras Algethi</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/8f/RasAlgethi-ffxii.png/revision/latest?cb=20130704174351" class="image"><img alt="RasAlgethi-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/8f/RasAlgethi-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704174351" decoding="async" width="75" height="100" data-image-name="RasAlgethi-ffxii.png" data-image-key="RasAlgethi-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/8f/RasAlgethi-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704174351" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Ras_Algethi" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>29
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>1
</td>
<td>6,000
</td>
<td><a href="/wiki/License_Board#Guns_4-int" title="License Board">Guns 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Mt_Bur-Omisace" title="Mt Bur-Omisace">Mt Bur-Omisace</a> / <a href="/wiki/Mosphoran_Highwaste" title="Mosphoran Highwaste">Mosphoran Highwaste</a><br><b>Treasure:</b> <a href="/wiki/Stilshrine_of_Miriam" title="Stilshrine of Miriam">Stilshrine of Miriam</a> (Walk of Reason) / <a href="/wiki/Salikawood_(Final_Fantasy_XII)" title="Salikawood (Final Fantasy XII)">Salikawood</a> (Diverging Way)<br><b>Steal:</b> <a href="/wiki/Adrammelech_(Final_Fantasy_XII_boss)" title="Adrammelech (Final Fantasy XII boss)">Adrammelech</a> (common) in Trial Mode <a href="/wiki/Trial_Mode#35" title="Trial Mode">Stage 35</a><br><b>Poach:</b> <a href="/wiki/Phyllo" title="Phyllo">Phyllo</a> (5%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Aldebaran_(Final_Fantasy_XII)" title="Aldebaran (Final Fantasy XII)"><span id="Aldebaran" class="attach">Aldebaran</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/1e/Aldebaran-ffxii.png/revision/latest?cb=20130703134231" class="image"><img alt="Aldebaran-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/1e/Aldebaran-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703134231" decoding="async" width="75" height="78" data-image-name="Aldebaran-ffxii.png" data-image-key="Aldebaran-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/1e/Aldebaran-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703134231" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Aldebaran" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>33
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>1
</td>
<td>7,700
</td>
<td><a href="/wiki/License_Board#Guns_4-int" title="License Board">Guns 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> / <a href="/wiki/Archades" title="Archades">Archades</a> <br><b>Treasure:</b> <a href="/wiki/Phon_Coast" title="Phon Coast">Phon Coast</a> (The Hakawea Shore) / <a href="/wiki/Tchita_Uplands" title="Tchita Uplands">Tchita Uplands</a> (The Lost Way)<br><b>Drop:</b> <a href="/wiki/Bangaa_Pirate" title="Bangaa Pirate">Bangaa Pirate</a> (1%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Spica_(Final_Fantasy_XII)" title="Spica (Final Fantasy XII)"><span id="Spica" class="attach">Spica</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/cf/Spica-ffxii.png/revision/latest?cb=20130704224055" class="image"><img alt="Spica-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/cf/Spica-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704224055" decoding="async" width="75" height="66" data-image-name="Spica-ffxii.png" data-image-key="Spica-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/cf/Spica-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704224055" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Spica" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>38
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>2
</td>
<td>11,000
</td>
<td><a href="/wiki/License_Board#Guns_5-int" title="License Board">Guns 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Shop:</b> <a href="/wiki/Balfonheim_Port" title="Balfonheim Port">Balfonheim Port</a><br><b>Treasure:</b> <a href="/wiki/Feywood" title="Feywood">Feywood</a> (The Edge of Reason)<br><b>Poach:</b> <a href="/wiki/Shadonir" title="Shadonir">Shadonir</a> (5%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Armor-piercing Shot</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Antares_(Final_Fantasy_XII_weapon)" title="Antares (Final Fantasy XII weapon)"><span id="Antares" class="attach">Antares</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/6f/Antares-ffxii-weapon.png/revision/latest?cb=20130703140154" class="image"><img alt="Antares-ffxii-weapon.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/6f/Antares-ffxii-weapon.png/revision/latest/scale-to-width-down/75?cb=20130703140154" decoding="async" width="75" height="77" data-image-name="Antares-ffxii-weapon.png" data-image-key="Antares-ffxii-weapon.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/6f/Antares-ffxii-weapon.png/revision/latest/scale-to-width-down/75?cb=20130703140154" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Antares" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>41
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>2
</td>
<td>(13,000)
</td>
<td><a href="/wiki/License_Board#Guns_5-int" title="License Board">Guns 5</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road) / <a href="/wiki/Pharos_(Final_Fantasy_XII)" title="Pharos (Final Fantasy XII)">Pharos - Third Ascent</a> (Spire Ravel - 1st Flight)<br><b>Drop:</b> <a href="/wiki/Deidar_(Final_Fantasy_XII)" title="Deidar (Final Fantasy XII)">Deidar</a> (3%)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Arcturus_(Final_Fantasy_XII)" title="Arcturus (Final Fantasy XII)"><span id="Arcturus" class="attach">Arcturus</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/be/Arcturus-ffxii.png/revision/latest?cb=20130703140654" class="image"><img alt="Arcturus-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/be/Arcturus-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703140654" decoding="async" width="75" height="76" data-image-name="Arcturus-ffxii.png" data-image-key="Arcturus-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/be/Arcturus-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703140654" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Arcturus" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>45
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>2
</td>
<td>(20,000)
</td>
<td><a href="/wiki/License_Board#Guns_6-int" title="License Board">Guns 6</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 5) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Late-model Rifle</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Fomalhaut_(Final_Fantasy_XII)" title="Fomalhaut (Final Fantasy XII)"><span id="Fomalhaut" class="attach">Fomalhaut</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/e/ec/Fomalhaut-ffxii.png/revision/latest?cb=20220619102201" class="image"><img alt="Fomalhaut-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/e/ec/Fomalhaut-ffxii.png/revision/latest/scale-to-width-down/75?cb=20220619102201" decoding="async" width="75" height="84" data-image-name="Fomalhaut-ffxii.png" data-image-key="Fomalhaut-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/e/ec/Fomalhaut-ffxii.png/revision/latest/scale-to-width-down/75?cb=20220619102201" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Fomalhaut" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>52
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>5%
</td>
<td>2
</td>
<td>(26,000)
</td>
<td><a href="/wiki/License_Board#Guns_6-int" title="License Board">Guns 6</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Phase 2 Dig) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Feddik River)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Mithuna" title="Mithuna"><span id="Mithuna" class="attach">Mithuna</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/1e/Aldebaran-ffxii.png/revision/latest?cb=20130703134231" class="image"><img alt="Aldebaran-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/1e/Aldebaran-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703134231" decoding="async" width="75" height="78" data-image-name="Aldebaran-ffxii.png" data-image-key="Aldebaran-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/1e/Aldebaran-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703134231" class=" ls-is-cached lazyloaded"></a>
</th>
<td>66
</td>
<td>25
</td>
<td>—
</td>
<td>—
</td>
<td>50
</td>
<td>10%
</td>
<td>1
</td>
<td>(31,500)
</td>
<td><a href="/wiki/License_Board#Mithuna-int" title="License Board">Mithuna</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Mudslinger</a>
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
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
<th rowspan="2"><a href="/wiki/Hornito_(Final_Fantasy_XII)" title="Hornito (Final Fantasy XII)"><span id="Hornito" class="attach">Hornito</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/6/6d/Hornito-ffxii.png/revision/latest?cb=20130704061146" class="image"><img alt="Hornito-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/6/6d/Hornito-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704061146" decoding="async" width="75" height="75" data-image-name="Hornito-ffxii.png" data-image-key="Hornito-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/6/6d/Hornito-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704061146" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Hornito" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>66
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>(5,000)
</td>
<td><a href="/wiki/License_Board#Hand-bombs_1-int" title="License Board">Hand-bombs 1</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Garamsythe_Waterway_(Final_Fantasy_XII)" title="Garamsythe Waterway (Final Fantasy XII)">Garamsythe Waterway</a> (No. 10 Channel (Drained)) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills)<br><b>Drop:</b> <a href="/wiki/Emperor_Aevis" title="Emperor Aevis">Emperor Aevis</a> (1%)<br><b>Steal:</b> <a href="/wiki/Earth_Tyrant" title="Earth Tyrant">Earth Tyrant</a> (Trial Mode <a href="/wiki/Trial_Mode#19" title="Trial Mode">Stage 19</a>; uncommon)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Fumarole_(Final_Fantasy_XII)" title="Fumarole (Final Fantasy XII)"><span id="Fumarole" class="attach">Fumarole</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/c/cf/Fumarole-ffxii.png/revision/latest?cb=20130704044941" class="image"><img alt="Fumarole-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/c/cf/Fumarole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704044941" decoding="async" width="75" height="75" data-image-name="Fumarole-ffxii.png" data-image-key="Fumarole-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/c/cf/Fumarole-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704044941" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Fumarole" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>71
</td>
<td>0
</td>
<td>Potency: <a href="/wiki/Water_(Final_Fantasy_XII_element)" class="mw-redirect" title="Water (Final Fantasy XII element)">Water</a> (+50%)
</td>
<td>—
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>(7,200)
</td>
<td><a href="/wiki/License_Board#Hand-bombs_2-int" title="License Board">Hand-bombs 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Barheim_Passage" title="Barheim Passage">Barheim Passage</a> (West Annex) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (South Liavell Hills)<br><b>Steal:</b> <a href="/wiki/Archaeosaur_(Final_Fantasy_XII)" title="Archaeosaur (Final Fantasy XII)">Archaeosaur</a> (3%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Noisome Incendiaries</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Tumulus_(Final_Fantasy_XII)" title="Tumulus (Final Fantasy XII)"><span id="Tumulus" class="attach">Tumulus</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/3/3b/Tumulus-ffxii.png/revision/latest?cb=20130704233024" class="image"><img alt="Tumulus-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/3/3b/Tumulus-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704233024" decoding="async" width="75" height="75" data-image-name="Tumulus-ffxii.png" data-image-key="Tumulus-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/3/3b/Tumulus-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130704233024" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Tumulus" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>76
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>(9,800)
</td>
<td><a href="/wiki/License_Board#Hand-bombs_2-int" title="License Board">Hand-bombs 2</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Lhusu_Mines" title="Lhusu Mines">Lhusu Mines</a> (Site 3) / <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (Old Elanise Road)<br><b>Drop:</b> <a href="/wiki/Seeq_Explorer" title="Seeq Explorer">Seeq Explorer</a> (1%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Oil-Soaked Incendiaries</a><br><b>Sidequest:</b> <a href="/wiki/Great_cockatrice_escape" title="Great cockatrice escape">Great cockatrice escape</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Caldera_(Final_Fantasy_XII)" title="Caldera (Final Fantasy XII)"><span id="Caldera" class="attach">Caldera</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/b/b5/Caldera-ffxii.png/revision/latest?cb=20130703185003" class="image"><img alt="Caldera-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/b/b5/Caldera-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703185003" decoding="async" width="75" height="76" data-image-name="Caldera-ffxii.png" data-image-key="Caldera-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/b/b5/Caldera-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130703185003" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Caldera" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>83
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>(12,800)
</td>
<td><a href="/wiki/License_Board#Hand-bombs_3-int" title="License Board">Hand-bombs 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (North Liavell Hills) / <a href="/wiki/Great_Crystal_(Final_Fantasy_XII)" title="Great Crystal (Final Fantasy XII)">Great Crystal</a> (Dhebon Jilaam Avaapratii)<br><b>Drop:</b> <a href="/wiki/Cataract_Aevis" title="Cataract Aevis">Cataract Aevis</a> (1%)<br><b>Bazaar:</b> <a href="/wiki/Bazaar_(Final_Fantasy_XII)#Zodiac_versions" title="Bazaar (Final Fantasy XII)">Devastating Incendiaries</a>
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Volcano_(Final_Fantasy_XII)" title="Volcano (Final Fantasy XII)"><span id="Volcano" class="attach">Volcano</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f2/Volcano-ffxii.png/revision/latest?cb=20130705005744" class="image"><img alt="Volcano-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f2/Volcano-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705005744" decoding="async" width="75" height="73" data-image-name="Volcano-ffxii.png" data-image-key="Volcano-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f2/Volcano-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705005744" class=" lazyloaded"></a><br><small><a href="/wiki/Final_Fantasy_XII_weapons/Original#Volcano" title="Final Fantasy XII weapons/Original">Original stats</a></small>
</th>
<td>90
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>(15,000)
</td>
<td><a href="/wiki/License_Board#Hand-bombs_3-int" title="License Board">Hand-bombs 3</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Cerobi_Steppe" title="Cerobi Steppe">Cerobi Steppe</a> (The Northsward)<br><b>Hunt:</b> <a href="/wiki/Hunt_(Final_Fantasy_XII)#Paying_for_the_Past" title="Hunt (Final Fantasy XII)">Paying for the Past</a> (<a href="/wiki/Catoblepas_(Final_Fantasy_XII)" title="Catoblepas (Final Fantasy XII)">Catoblepas</a>)
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Makara_(Final_Fantasy_XII)" title="Makara (Final Fantasy XII)"><span id="Makara" class="attach">Makara</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/f/f2/Volcano-ffxii.png/revision/latest?cb=20130705005744" class="image"><img alt="Volcano-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/f/f2/Volcano-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705005744" decoding="async" width="75" height="73" data-image-name="Volcano-ffxii.png" data-image-key="Volcano-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/f/f2/Volcano-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705005744" class=" lazyloaded"></a>
</th>
<td>96
</td>
<td>0
</td>
<td>—
</td>
<td>—
</td>
<td>33
</td>
<td>0
</td>
<td>0
</td>
<td>(20,000)
</td>
<td><a href="/wiki/License_Board#Hand-bombs_4-int" title="License Board">Hand-bombs 4</a>
</td></tr>
<tr>
<td colspan="9" style="text-align:left"><b>Treasure:</b> <a href="/wiki/Henne_Mines" title="Henne Mines">Henne Mines</a> (Phase 2 Dig, Phase 2 Shaft)
</td></tr></tbody></table>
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
<th style="width:19%">On-Hit
</th>
<th style="width:5%">CT
</th>
<th style="width:6%">Combo rate
</th>
<th style="width:6%"><a href="/wiki/Magnetize" title="Magnetize">Metal</a>
</th>
<th style="width:8%">Value
</th>
<th style="width:14%">License
</th></tr>
<tr>
<th rowspan="2"><a href="/wiki/Chirijiraden" class="mw-disambig" title="Chirijiraden"><span id="Chirijiraden" class="attach">Chirijiraden</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/5e/Chirijiraden-ffxii.png/revision/latest?cb=20130705002915" class="image"><img alt="Chirijiraden-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/5e/Chirijiraden-ffxii.png/revision/latest/scale-to-width-down/72?cb=20130705002915" decoding="async" width="72" height="100" data-image-name="Chirijiraden-ffxii.png" data-image-key="Chirijiraden-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/5e/Chirijiraden-ffxii.png/revision/latest/scale-to-width-down/72?cb=20130705002915" class=" lazyloaded"></a>
</th>
<td>76
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>30
</td>
<td>15
</td>
<td>?
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left;height:1px"><a href="/wiki/Reddas_(Final_Fantasy_XII_party_member)" title="Reddas (Final Fantasy XII party member)">Reddas</a>'s main weapon. Can hit flying targets.
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Kunai" title="Kunai"><span id="Ninja_Knife" class="attach">Ninja Knife</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/8/8a/NinjaKnife-ffxii.png/revision/latest?cb=20130705003855" class="image"><img alt="NinjaKnife-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/8/8a/NinjaKnife-ffxii.png/revision/latest/scale-to-width-down/61?cb=20130705003855" decoding="async" width="61" height="100" data-image-name="NinjaKnife-ffxii.png" data-image-key="NinjaKnife-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/8/8a/NinjaKnife-ffxii.png/revision/latest/scale-to-width-down/61?cb=20130705003855" class=" lazyloaded"></a>
</th>
<td>—
</td>
<td>25
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>—
</td>
<td>?
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left;height:1px">Reddas's secondary weapon. It acts like a shield.
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Joyeuse" title="Joyeuse"><span id="Joyeuse" class="attach">Joyeuse</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/0c/Joyeuse-ffxii.png/revision/latest?cb=20130705002325" class="image"><img alt="Joyeuse-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/0c/Joyeuse-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705002325" decoding="async" width="75" height="80" data-image-name="Joyeuse-ffxii.png" data-image-key="Joyeuse-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/0c/Joyeuse-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705002325" class=" lazyloaded"></a>
</th>
<td>30
</td>
<td>15
</td>
<td>—
</td>
<td>—
</td>
<td>25
</td>
<td>15
</td>
<td>?
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left;height:1px"><a href="/wiki/Larsa_Ferrinas_Solidor" title="Larsa Ferrinas Solidor">Larsa's</a> main weapon. Used when joining the party the first time.
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Joyeuse" title="Joyeuse"><span id="Joyeuse" class="attach">Joyeuse</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/0/0c/Joyeuse-ffxii.png/revision/latest?cb=20130705002325" class="image"><img alt="Joyeuse-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/0/0c/Joyeuse-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705002325" decoding="async" width="75" height="80" data-image-name="Joyeuse-ffxii.png" data-image-key="Joyeuse-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/0/0c/Joyeuse-ffxii.png/revision/latest/scale-to-width-down/75?cb=20130705002325" class=" ls-is-cached lazyloaded"></a>
</th>
<td>40
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>30
</td>
<td>10
</td>
<td>?
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left;height:1px">Larsa's main weapon. Used when joining the party the second time. Can hit flying targets.
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Sword_Breaker" title="Sword Breaker"><span id="Swordbreaker" class="attach">Swordbreaker</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/Swordbreaker-ffxii.png/revision/latest?cb=20130626163316" class="image"><img alt="Swordbreaker-ffxii.png" src="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/Swordbreaker-ffxii.png/revision/latest/scale-to-width-down/42?cb=20130626163316" decoding="async" width="42" height="100" data-image-name="Swordbreaker-ffxii.png" data-image-key="Swordbreaker-ffxii.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/5/5b/Swordbreaker-ffxii.png/revision/latest/scale-to-width-down/42?cb=20130626163316" class=" lazyloaded"></a>
</th>
<td>—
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
<td>?
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left;height:1px">Larsa's secondary weapon. It acts like a shield.
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Nightmare_(weapon)" title="Nightmare (weapon)"><span id="Nightmare" class="attach">Nightmare</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/15/Nightmare-ffxii-weapon.png/revision/latest?cb=20130708153833" class="image"><img alt="Nightmare-ffxii-weapon.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/15/Nightmare-ffxii-weapon.png/revision/latest/scale-to-width-down/75?cb=20130708153833" decoding="async" width="75" height="75" data-image-name="Nightmare-ffxii-weapon.png" data-image-key="Nightmare-ffxii-weapon.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/15/Nightmare-ffxii-weapon.png/revision/latest/scale-to-width-down/75?cb=20130708153833" class=" ls-is-cached lazyloaded"></a>
</th>
<td>27
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>35
</td>
<td>12
</td>
<td>?
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left;height:1px"><a href="/wiki/Vossler_(Final_Fantasy_XII_gameplay)" title="Vossler (Final Fantasy XII gameplay)">Vossler's</a> weapon. Used when joining the party the first time.
</td></tr>
<tr>
<th rowspan="2"><a href="/wiki/Nightmare_(weapon)" title="Nightmare (weapon)"><span id="Nightmare" class="attach">Nightmare</span></a><br><a href="https://static.wikia.nocookie.net/finalfantasy/images/1/15/Nightmare-ffxii-weapon.png/revision/latest?cb=20130708153833" class="image"><img alt="Nightmare-ffxii-weapon.png" src="https://static.wikia.nocookie.net/finalfantasy/images/1/15/Nightmare-ffxii-weapon.png/revision/latest/scale-to-width-down/75?cb=20130708153833" decoding="async" width="75" height="75" data-image-name="Nightmare-ffxii-weapon.png" data-image-key="Nightmare-ffxii-weapon.png" data-src="https://static.wikia.nocookie.net/finalfantasy/images/1/15/Nightmare-ffxii-weapon.png/revision/latest/scale-to-width-down/75?cb=20130708153833" class=" lazyloaded"></a>
</th>
<td>30
</td>
<td>10
</td>
<td>—
</td>
<td>—
</td>
<td>30
</td>
<td>14
</td>
<td>?
</td>
<td>—
</td>
<td>—
</td></tr>
<tr>
<td colspan="9" style="text-align:left;height:1px">Vossler's weapon. Used when joining the party the second time.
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
                
                preg_match_all('!\d+!', trim(strip_tags($infos[8])), $custo);
                $infos[9] = trim(strip_tags($infos[9]));
                $infos[3] = trim(strip_tags($infos[3]));
                $resultado[$k][$c] = [
                    'img'=> explode('/revision', $_img)[0], 
                    'name' => $_title, 
                    'custo' => implode('', $custo[0]), 
                    'ataque' => trim(strip_tags($infos[1])), 
                    'evade' => trim(strip_tags($infos[2])), 
                    'onHit' =>  processStatus(trim(strip_tags($infos[4]))),
                    'element' =>  (strpos($infos[3], 'Effect') !== false ? explode('Effect: ', $infos[3])[1] : null),
                    'ct' =>  trim(strip_tags($infos[5])),
                    'comboRate' =>  trim(strip_tags($infos[6])),
                    'metal' =>  trim(strip_tags($infos[7])),
                    'license' => (strpos($infos[9], '(') !== false ? explode('(', $infos[9])[0] : $infos[9])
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
    $lastCount = 0;
    function categoria($pos){
        $retorno = 0;
        if($pos === 1){
            $retorno = 7;
        }elseif($pos === 2){
            $retorno = 4;
        }elseif($pos === 3){
            $retorno = 3;
        }elseif($pos === 4){
            $retorno = 23;
        }elseif($pos === 5){
            $retorno = 70;
        }elseif($pos === 6){
            $retorno = 19;
        }elseif($pos === 7){
            $retorno = 45;
        }elseif($pos === 8){
            $retorno = 61;
        }elseif($pos === 9){
            $retorno = 31;
        }elseif($pos === 10){
            $retorno = 24;
        }elseif($pos === 11){
            $retorno = 12;
        }elseif($pos === 12){
            $retorno = 13;
        }elseif($pos === 13){
            $retorno = 17;
        }elseif($pos === 14){
            $retorno = 10;
        }elseif($pos === 15){
            $retorno = 71;
        }

        return $retorno;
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