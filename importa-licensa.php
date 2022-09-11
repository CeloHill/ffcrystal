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
<table class="full-width FFXII sortable article-table jquery-tablesorter" style="text-align:center">

<thead><tr>
<th style="width:19%" class="headerSort" tabindex="0" role="columnheader button" title="Sort ascending">License
</th>
<th style="width:10%" class="headerSort" tabindex="0" role="columnheader button" title="Sort ascending">Category
</th>
<th style="width:7%" class="headerSort" tabindex="0" role="columnheader button" title="Sort ascending">LP cost
</th>
<th style="width:30%" class="headerSort" tabindex="0" role="columnheader button" title="Sort ascending">Board
</th>
<th style="width:34%" class="unsortable">Items
</th></tr></thead><tbody>
<tr id="Essentials-int">
<th><span id="Essentials" class="attach">Essentials</span>
</th>
<td>Essentials
</td>
<td>1
</td>
<td style="text-align:right">White Mage: I11<br>Uhlan: C12<br>Machinist: G5<br>Red Battlemage: G7<br>Knight: E9<br>Monk: G4<br>Time Battlemage: L9<br>Foebreaker: I5<br>Archer: K9<br>Black Mage: I7<br>Bushi: I8<br>Shikari: F8
</td>
<td style="text-align:left"><a href="/wiki/Final_Fantasy_XII_abilities#Attack" title="Final Fantasy XII abilities">Attack</a>, <a href="/wiki/Final_Fantasy_XII_abilities#Items" title="Final Fantasy XII abilities">Items</a>
</td></tr>
<tr id="Second_Board-int">
<th><span id="Second_Board" class="attach">Second Board</span>
</th>
<td>Second Board
</td>
<td>30
</td>
<td style="text-align:right">White Mage: K7<br>Uhlan: G10<br>Machinist: G2<br>Red Battlemage: E5<br>Knight: F7<br>Monk: J1<br>Time Battlemage: J6<br>Foebreaker: K8<br>Archer: J13<br>Black Mage: G8<br>Bushi: G5<br>Shikari: D5
</td>
<td style="text-align:left">Allows the use of a second license board.
</td></tr>
<tr id="White_Magick_1-int">
<th><span id="White_Magick_1" class="attach">White Magick 1</span>
</th>
<td>Magick
</td>
<td>15
</td>
<td style="text-align:right">White Mage: I12
</td>
<td style="text-align:left"><a href="/wiki/Cure_(Final_Fantasy_XII)" title="Cure (Final Fantasy XII)">Cure</a>, <a href="/wiki/Blindna_(Final_Fantasy_XII)" title="Blindna (Final Fantasy XII)">Blindna</a>
</td></tr>
<tr id="White_Magick_2-int">
<th><span id="White_Magick_2" class="attach">White Magick 2</span>
</th>
<td>Magick
</td>
<td>20
</td>
<td style="text-align:right">White Mage: I13<br>Red Battlemage: F1*
</td>
<td style="text-align:left"><a href="/wiki/Vox_(Final_Fantasy_XII)" title="Vox (Final Fantasy XII)">Vox</a>, <a href="/wiki/Poisona_(Final_Fantasy_XII)" title="Poisona (Final Fantasy XII)">Poisona</a>
</td></tr>
<tr id="White_Magick_3-int">
<th><span id="White_Magick_3" class="attach">White Magick 3</span>
</th>
<td>Magick
</td>
<td>25
</td>
<td style="text-align:right">White Mage: I14<br>Red Battlemage: H4
</td>
<td style="text-align:left"><a href="/wiki/Protect_(Final_Fantasy_XII)" title="Protect (Final Fantasy XII)">Protect</a>, <a href="/wiki/White_Magicks_(Final_Fantasy_XII)#Shell-int" title="White Magicks (Final Fantasy XII)">Shell</a>
</td></tr>
<tr id="White_Magick_4-int">
<th><span id="White_Magick_4" class="attach">White Magick 4</span>
</th>
<td>Magick
</td>
<td>30
</td>
<td style="text-align:right">White Mage: I15<br>Red Battlemage: I5<br>Monk: A8*<br>Time Battlemage: J1*<br>Archer: N6*
</td>
<td style="text-align:left"><a href="/wiki/Cura_(Final_Fantasy_XII)" title="Cura (Final Fantasy XII)">Cura</a>, <a href="/wiki/Raise_(Final_Fantasy_XII)" title="Raise (Final Fantasy XII)">Raise</a>
</td></tr>
<tr id="White_Magick_5-int">
<th><span id="White_Magick_5" class="attach">White Magick 5</span>
</th>
<td>Magick
</td>
<td>40
</td>
<td style="text-align:right">White Mage: I16<br>Red Battlemage: K5
</td>
<td style="text-align:left"><a href="/wiki/Dispel_(Final_Fantasy_XII)" title="Dispel (Final Fantasy XII)">Dispel</a>, <a href="/wiki/Stona_(Final_Fantasy_XII)" title="Stona (Final Fantasy XII)">Stona</a>
</td></tr>
<tr id="White_Magick_6-int">
<th><span id="White_Magick_6" class="attach">White Magick 6</span>
</th>
<td>Magick
</td>
<td>50
</td>
<td style="text-align:right">White Mage: I17<br>Red Battlemage: M5<br>Knight: A5*
</td>
<td style="text-align:left"><a href="/wiki/Curaga_(Final_Fantasy_XII)" title="Curaga (Final Fantasy XII)">Curaga</a>, <a href="/wiki/White_Magicks_(Final_Fantasy_XII)#Regen-int" title="White Magicks (Final Fantasy XII)">Regen</a>
</td></tr>
<tr id="White_Magick_7-int">
<th><span id="White_Magick_7" class="attach">White Magick 7</span>
</th>
<td>Magick
</td>
<td>60
</td>
<td style="text-align:right">White Mage: J17<br>Red Battlemage: K2*<br>Knight: A4*
</td>
<td style="text-align:left"><a href="/wiki/Cleanse_(Final_Fantasy_XII)" title="Cleanse (Final Fantasy XII)">Cleanse</a>, <a href="/wiki/Esuna_(Final_Fantasy_XII)" title="Esuna (Final Fantasy XII)">Esuna</a>
</td></tr>
<tr id="White_Magick_8-int">
<th><span id="White_Magick_8" class="attach">White Magick 8</span>
</th>
<td>Magick
</td>
<td>70
</td>
<td style="text-align:right">White Mage: H17<br>Knight: B17*
</td>
<td style="text-align:left"><a href="/wiki/White_Magicks_(Final_Fantasy_XII)#Confuse-int" title="White Magicks (Final Fantasy XII)">Confuse</a>, <a href="/wiki/White_Magicks_(Final_Fantasy_XII)#Faith-int" title="White Magicks (Final Fantasy XII)">Faith</a>
</td></tr>
<tr id="White_Magick_9-int">
<th><span id="White_Magick_9" class="attach">White Magick 9</span>
</th>
<td>Magick
</td>
<td>80
</td>
<td style="text-align:right">White Mage: K17<br>Knight: C17*<br>Monk: A6*
</td>
<td style="text-align:left"><a href="/wiki/White_Magicks_(Final_Fantasy_XII)#Bravery-int" title="White Magicks (Final Fantasy XII)">Bravery</a>, <a href="/wiki/Curaja_(Final_Fantasy_XII)" title="Curaja (Final Fantasy XII)">Curaja</a>
</td></tr>
<tr id="White_Magick_10-int">
<th><span id="White_Magick_10" class="attach">White Magick 10</span>
</th>
<td>Magick
</td>
<td>90
</td>
<td style="text-align:right">White Mage: G17<br>Monk: J15*
</td>
<td style="text-align:left"><a href="/wiki/Dispelga_(Final_Fantasy_XII)" title="Dispelga (Final Fantasy XII)">Dispelga</a>, <a href="/wiki/Arise_(Final_Fantasy_XII)" title="Arise (Final Fantasy XII)">Arise</a>
</td></tr>
<tr id="White_Magick_11-int">
<th><span id="White_Magick_11" class="attach">White Magick 11</span>
</th>
<td>Magick
</td>
<td>100
</td>
<td style="text-align:right">White Mage: L17<br>Monk: P9*
</td>
<td style="text-align:left"><a href="/wiki/White_Magicks_(Final_Fantasy_XII)#Holy-int" title="White Magicks (Final Fantasy XII)">Holy</a>, <a href="/wiki/Esunaga_(Final_Fantasy_XII)" title="Esunaga (Final Fantasy XII)">Esunaga</a>
</td></tr>
<tr id="White_Magick_12-int">
<th><span id="White_Magick_12" class="attach">White Magick 12</span>
</th>
<td>Magick
</td>
<td>110
</td>
<td style="text-align:right">White Mage: F17<br>Monk: P10*<br>Shikari: J4
</td>
<td style="text-align:left"><a href="/wiki/Protectga_(Final_Fantasy_XII)" class="mw-redirect" title="Protectga (Final Fantasy XII)">Protectga</a>, <a href="/wiki/White_Magicks_(Final_Fantasy_XII)#Shellga-int" title="White Magicks (Final Fantasy XII)">Shellga</a>
</td></tr>
<tr id="White_Magick_13-int">
<th><span id="White_Magick_13" class="attach">White Magick 13</span>
</th>
<td>Magick
</td>
<td>155
</td>
<td style="text-align:right">White Mage: C8<br>Monk: L15*
</td>
<td style="text-align:left"><a href="/wiki/Renew_(Final_Fantasy_XII)" title="Renew (Final Fantasy XII)">Renew</a>
</td></tr>
<tr id="Black_Magick_1-int">
<th><span id="Black_Magick_1" class="attach">Black Magick 1</span>
</th>
<td>Magick
</td>
<td>15
</td>
<td style="text-align:right">Black Mage: I8
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Fire-int" title="Black Magicks (Final Fantasy XII)">Fire</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Thunder-int" title="Black Magicks (Final Fantasy XII)">Thunder</a>
</td></tr>
<tr id="Black_Magick_2-int">
<th><span id="Black_Magick_2" class="attach">Black Magick 2</span>
</th>
<td>Magick
</td>
<td>20
</td>
<td style="text-align:right">Black Mage: I9
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Blizzard-int" title="Black Magicks (Final Fantasy XII)">Blizzard</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Blind-int" title="Black Magicks (Final Fantasy XII)">Blind</a>
</td></tr>
<tr id="Black_Magick_3-int">
<th><span id="Black_Magick_3" class="attach">Black Magick 3</span>
</th>
<td>Magick
</td>
<td>25
</td>
<td style="text-align:right">Red Battlemage: I4<br>Black Mage: I10
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Aqua-int" title="Black Magicks (Final Fantasy XII)">Aqua</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Silence-int" title="Black Magicks (Final Fantasy XII)">Silence</a>
</td></tr>
<tr id="Black_Magick_4-int">
<th><span id="Black_Magick_4" class="attach">Black Magick 4</span>
</th>
<td>Magick
</td>
<td>30
</td>
<td style="text-align:right">Red Battlemage: K4<br>Black Mage: I11
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Aero-int" title="Black Magicks (Final Fantasy XII)">Aero</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Sleep-int" title="Black Magicks (Final Fantasy XII)">Sleep</a>
</td></tr>
<tr id="Black_Magick_5-int">
<th><span id="Black_Magick_5" class="attach">Black Magick 5</span>
</th>
<td>Magick
</td>
<td>40
</td>
<td style="text-align:right">Uhlan: G3*<br>Red Battlemage: L4<br>Black Mage: I12
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Fira-int" title="Black Magicks (Final Fantasy XII)">Fira</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Poison-int" title="Black Magicks (Final Fantasy XII)">Poison</a>
</td></tr>
<tr id="Black_Magick_6-int">
<th><span id="Black_Magick_6" class="attach">Black Magick 6</span>
</th>
<td>Magick
</td>
<td>50
</td>
<td style="text-align:right">Uhlan: G2*<br>Red Battlemage: M4<br>Black Mage: H12
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Thundara-int" title="Black Magicks (Final Fantasy XII)">Thundara</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Blizzara-int" title="Black Magicks (Final Fantasy XII)">Blizzara</a>
</td></tr>
<tr id="Black_Magick_7-int">
<th><span id="Black_Magick_7" class="attach">Black Magick 7</span>
</th>
<td>Magick
</td>
<td>60
</td>
<td style="text-align:right">Uhlan: N9*<br>Black Mage: G12
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Bio-int" title="Black Magicks (Final Fantasy XII)">Bio</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Blindga-int" title="Black Magicks (Final Fantasy XII)">Blindga</a>
</td></tr>
<tr id="Black_Magick_8-int">
<th><span id="Black_Magick_8" class="attach">Black Magick 8</span>
</th>
<td>Magick
</td>
<td>70
</td>
<td style="text-align:right">Uhlan: N10*<br>Black Mage: F12
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Aeroga-int" title="Black Magicks (Final Fantasy XII)">Aeroga</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Silencega-int" title="Black Magicks (Final Fantasy XII)">Silencega</a>
</td></tr>
<tr id="Black_Magick_9-int">
<th><span id="Black_Magick_9" class="attach">Black Magick 9</span>
</th>
<td>Magick
</td>
<td>90
</td>
<td style="text-align:right">Red Battlemage: L7*<br>Black Mage: E12
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Firaga-int" title="Black Magicks (Final Fantasy XII)">Firaga</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Thundaga-int" title="Black Magicks (Final Fantasy XII)">Thundaga</a>
</td></tr>
<tr id="Black_Magick_10-int">
<th><span id="Black_Magick_10" class="attach">Black Magick 10</span>
</th>
<td>Magick
</td>
<td>90
</td>
<td style="text-align:right">Red Battlemage: M7*<br>Black Mage: D12
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Blizzaga-int" title="Black Magicks (Final Fantasy XII)">Blizzaga</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Sleepga-int" title="Black Magicks (Final Fantasy XII)">Sleepga</a>
</td></tr>
<tr id="Black_Magick_11-int">
<th><span id="Black_Magick_11" class="attach">Black Magick 11</span>
</th>
<td>Magick
</td>
<td>100
</td>
<td style="text-align:right">Black Mage: D11
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Toxify-int" title="Black Magicks (Final Fantasy XII)">Toxify</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Shock-int" title="Black Magicks (Final Fantasy XII)">Shock</a>
</td></tr>
<tr id="Black_Magick_12-int">
<th><span id="Black_Magick_12" class="attach">Black Magick 12</span>
</th>
<td>Magick
</td>
<td>120
</td>
<td style="text-align:right">Black Mage: D10
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Scourge-int" title="Black Magicks (Final Fantasy XII)">Scourge</a>, <a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Flare-int" title="Black Magicks (Final Fantasy XII)">Flare</a>
</td></tr>
<tr id="Black_Magick_13-int">
<th><span id="Black_Magick_13" class="attach">Black Magick 13</span>
</th>
<td>Magick
</td>
<td>165
</td>
<td style="text-align:right">Black Mage: D9
</td>
<td style="text-align:left"><a href="/wiki/Black_Magicks_(Final_Fantasy_XII)#Scathe-int" title="Black Magicks (Final Fantasy XII)">Scathe</a>
</td></tr>
<tr id="Time_Magick_1-int">
<th><span id="Time_Magick_1" class="attach">Time Magick 1</span>
</th>
<td>Magick
</td>
<td>20
</td>
<td style="text-align:right">Red Battlemage: H6<br>Time Battlemage: L8
</td>
<td style="text-align:left"><a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Slow-int" title="Time Magicks (Final Fantasy XII)">Slow</a>, <a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Immobilize-int" title="Time Magicks (Final Fantasy XII)">Immobilize</a>
</td></tr>
<tr id="Time_Magick_2-int">
<th><span id="Time_Magick_2" class="attach">Time Magick 2</span>
</th>
<td>Magick
</td>
<td>30
</td>
<td style="text-align:right">Red Battlemage: H3<br>Time Battlemage: L7
</td>
<td style="text-align:left"><a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Reflect-int" title="Time Magicks (Final Fantasy XII)">Reflect</a>, <a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Disable-int" title="Time Magicks (Final Fantasy XII)">Disable</a>
</td></tr>
<tr id="Time_Magick_3-int">
<th><span id="Time_Magick_3" class="attach">Time Magick 3</span>
</th>
<td>Magick
</td>
<td>40
</td>
<td style="text-align:right">Red Battlemage: N4<br>Time Battlemage: L6
</td>
<td style="text-align:left"><a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Vanish-int" title="Time Magicks (Final Fantasy XII)">Vanish</a>, <a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Balance-int" title="Time Magicks (Final Fantasy XII)">Balance</a>
</td></tr>
<tr id="Time_Magick_4-int">
<th><span id="Time_Magick_4" class="attach">Time Magick 4</span>
</th>
<td>Magick
</td>
<td>50
</td>
<td style="text-align:right">Time Battlemage: L5
</td>
<td style="text-align:left"><a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Gravity-int" title="Time Magicks (Final Fantasy XII)">Gravity</a>, <a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Haste-int" title="Time Magicks (Final Fantasy XII)">Haste</a>
</td></tr>
<tr id="Time_Magick_5-int">
<th><span id="Time_Magick_5" class="attach">Time Magick 5</span>
</th>
<td>Magick
</td>
<td>60
</td>
<td style="text-align:right">Time Battlemage: J4
</td>
<td style="text-align:left"><a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Stop-int" title="Time Magicks (Final Fantasy XII)">Stop</a>, <a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Bleed-int" title="Time Magicks (Final Fantasy XII)">Bleed</a>
</td></tr>
<tr id="Time_Magick_6-int">
<th><span id="Time_Magick_6" class="attach">Time Magick 6</span>
</th>
<td>Magick
</td>
<td>70
</td>
<td style="text-align:right">Time Battlemage: G4
</td>
<td style="text-align:left"><a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Break-int" title="Time Magicks (Final Fantasy XII)">Break</a>, <a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Countdown-int" title="Time Magicks (Final Fantasy XII)">Countdown</a>
</td></tr>
<tr id="Time_Magick_7-int">
<th><span id="Time_Magick_7" class="attach">Time Magick 7</span>
</th>
<td>Magick
</td>
<td>80
</td>
<td style="text-align:right">Time Battlemage: F5
</td>
<td style="text-align:left"><a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Float-int" title="Time Magicks (Final Fantasy XII)">Float</a>, <a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Berserk-int" title="Time Magicks (Final Fantasy XII)">Berserk</a>
</td></tr>
<tr id="Time_Magick_8-int">
<th><span id="Time_Magick_8" class="attach">Time Magick 8</span>
</th>
<td>Magick
</td>
<td>90
</td>
<td style="text-align:right">Machinist: O10*<br>Time Battlemage: F8
</td>
<td style="text-align:left"><a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Vanishga-int" title="Time Magicks (Final Fantasy XII)">Vanishga</a>, <a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Warp-int" title="Time Magicks (Final Fantasy XII)">Warp</a>
</td></tr>
<tr id="Time_Magick_9-int">
<th><span id="Time_Magick_9" class="attach">Time Magick 9</span>
</th>
<td>Magick
</td>
<td>100
</td>
<td style="text-align:right">Machinist: O9*<br>Time Battlemage: E10
</td>
<td style="text-align:left"><a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Reflectga-int" title="Time Magicks (Final Fantasy XII)">Reflectga</a>, <a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Slowga-int" title="Time Magicks (Final Fantasy XII)">Slowga</a>
</td></tr>
<tr id="Time_Magick_10-int">
<th><span id="Time_Magick_10" class="attach">Time Magick 10</span>
</th>
<td>Magick
</td>
<td>125
</td>
<td style="text-align:right">Machinist: P9*<br>Time Battlemage: C11
</td>
<td style="text-align:left"><a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Graviga-int" title="Time Magicks (Final Fantasy XII)">Graviga</a>, <a href="/wiki/Time_Magicks_(Final_Fantasy_XII)#Hastega-int" title="Time Magicks (Final Fantasy XII)">Hastega</a>
</td></tr>
<tr id="Green_Magick_1-int">
<th><span id="Green_Magick_1" class="attach">Green Magick 1</span>
</th>
<td>Magick
</td>
<td>40
</td>
<td style="text-align:right">White Mage: H16<br>Machinist: B1*<br>Red Battlemage: H5<br>Time Battlemage: N15<br>Black Mage: N12
</td>
<td style="text-align:left"><a href="/wiki/Green_Magicks_(Final_Fantasy_XII)#Decoy-int" title="Green Magicks (Final Fantasy XII)">Decoy</a>, <a href="/wiki/Green_Magicks_(Final_Fantasy_XII)#Oil-int" title="Green Magicks (Final Fantasy XII)">Oil</a>
</td></tr>
<tr id="Green_Magick_2-int">
<th><span id="Green_Magick_2" class="attach">Green Magick 2</span>
</th>
<td>Magick
</td>
<td>50
</td>
<td style="text-align:right">White Mage: J16<br>Red Battlemage: J4<br>Time Battlemage: L15<br>Black Mage: G15
</td>
<td style="text-align:left"><a href="/wiki/Green_Magicks_(Final_Fantasy_XII)#Drain-int" title="Green Magicks (Final Fantasy XII)">Drain</a>, <a href="/wiki/Green_Magicks_(Final_Fantasy_XII)#Reverse-int" title="Green Magicks (Final Fantasy XII)">Reverse</a>
</td></tr>
<tr id="Green_Magick_3-int">
<th><span id="Green_Magick_3" class="attach">Green Magick 3</span>
</th>
<td>Magick
</td>
<td>90
</td>
<td style="text-align:right">White Mage: K15<br>Red Battlemage: L5<br>Time Battlemage: E15<br>Black Mage: P15
</td>
<td style="text-align:left"><a href="/wiki/Green_Magicks_(Final_Fantasy_XII)#Bubble" title="Green Magicks (Final Fantasy XII)">Bubble</a>, <a href="/wiki/Green_Magicks_(Final_Fantasy_XII)#Syphon-int" title="Green Magicks (Final Fantasy XII)">Syphon</a>
</td></tr>
<tr id="Arcane_Magick_1-int">
<th><span id="Arcane_Magick_1" class="attach">Arcane Magick 1</span>
</th>
<td>Magick
</td>
<td>40
</td>
<td style="text-align:right">Red Battlemage: G6
</td>
<td style="text-align:left"><a href="/wiki/Arcane_Magicks_(Final_Fantasy_XII)#Dark-int" title="Arcane Magicks (Final Fantasy XII)">Dark</a>, <a href="/wiki/Arcane_Magicks_(Final_Fantasy_XII)#Darkra-int" title="Arcane Magicks (Final Fantasy XII)">Darkra</a>
</td></tr>
<tr id="Arcane_Magick_2-int">
<th><span id="Arcane_Magick_2" class="attach">Arcane Magick 2</span>
</th>
<td>Magick
</td>
<td>50
</td>
<td style="text-align:right">Red Battlemage: J5
</td>
<td style="text-align:left"><a href="/wiki/Arcane_Magicks_(Final_Fantasy_XII)#Death-int" title="Arcane Magicks (Final Fantasy XII)">Death</a>, <a href="/wiki/Arcane_Magicks_(Final_Fantasy_XII)#Darkga-int" title="Arcane Magicks (Final Fantasy XII)">Darkga</a>
</td></tr>
<tr id="Arcane_Magick_3-int">
<th><span id="Arcane_Magick_3" class="attach">Arcane Magick 3</span>
</th>
<td>Magick
</td>
<td>110
</td>
<td style="text-align:right">Red Battlemage: N5
</td>
<td style="text-align:left"><a href="/wiki/Arcane_Magicks_(Final_Fantasy_XII)#Ardor-int" title="Arcane Magicks (Final Fantasy XII)">Ardor</a>
</td></tr>
<tr id="Steal-int">
<th><span id="Steal" class="attach">Steal</span>
</th>
<td>Technick
</td>
<td>20
</td>
<td style="text-align:right">Machinist: G10<br>Red Battlemage: D1*<br>Archer: L11<br>Black Mage: N9*
</td>
<td style="text-align:left"><a href="/wiki/Steal_(Final_Fantasy_XII)" title="Steal (Final Fantasy XII)">Steal</a>
</td></tr>
<tr id="Libra-int">
<th><span id="Libra" class="attach">Libra</span>
</th>
<td>Technick
</td>
<td>25
</td>
<td style="text-align:right">White Mage:F1*<br>Machinist: G8<br>Monk: J2<br>Archer: K7<br>Bushi: F6*<br>Shikari: E9
</td>
<td style="text-align:left"><a href="/wiki/Libra_(Final_Fantasy_XII)" title="Libra (Final Fantasy XII)">Libra</a>
</td></tr>
<tr id="First_Aid-int">
<th><span id="First_Aid" class="attach">First Aid</span>
</th>
<td>Technick
</td>
<td>20
</td>
<td style="text-align:right">Uhlan: C14<br>Knight: E10<br>Monk: I2<br>Archer: K8<br>Shikari: E7
</td>
<td style="text-align:left"><a href="/wiki/First_Aid_(Final_Fantasy_XII)" title="First Aid (Final Fantasy XII)">First Aid</a>
</td></tr>
<tr id="Charge-int">
<th><span id="Charge" class="attach">Charge</span>
</th>
<td>Technick
</td>
<td>30
</td>
<td style="text-align:right">White Mage: J6<br>Red Battlemage: H10<br>Time Battlemage: I3<br>Black Mage: K13
</td>
<td style="text-align:left"><a href="/wiki/Charge_(Final_Fantasy_XII)" title="Charge (Final Fantasy XII)">Charge</a>
</td></tr>
<tr id="Horology-int">
<th><span id="Horology" class="attach">Horology</span>
</th>
<td>Technick
</td>
<td>50
</td>
<td style="text-align:right">Machinist: K12<br>Time Battlemage: D7<br>Foebreaker: L7*
</td>
<td style="text-align:left"><a href="/wiki/Technicks#Horology" title="Technicks">Horology</a>
</td></tr>
<tr id="Poach-int">
<th><span id="Poach" class="attach">Poach</span>
</th>
<td>Technick
</td>
<td>30
</td>
<td style="text-align:right">Uhlan: D2<br>Machinist: L3<br>Time Battlemage: L3<br>Archer: K6<br>Black Mage: N8*
</td>
<td style="text-align:left"><a href="/wiki/Poach_(Final_Fantasy_XII)" title="Poach (Final Fantasy XII)">Poach</a>
</td></tr>
<tr id="Souleater-int">
<th><span id="Souleater" class="attach">Souleater</span>
</th>
<td>Technick
</td>
<td>35
</td>
<td style="text-align:right">White Mage: D16*<br>Uhlan: K16<br>Red Battlemage: P15<br>Knight: C2<br>Monk: F15*<br>Bushi: I2*
</td>
<td style="text-align:left"><a href="/wiki/Souleater_(Final_Fantasy_XII)" title="Souleater (Final Fantasy XII)">Souleater</a>
</td></tr>
<tr id="Infuse-int">
<th><span id="Infuse" class="attach">Infuse</span>
</th>
<td>Technick
</td>
<td>30
</td>
<td style="text-align:right">Uhlan: E6<br>Knight: B12<br>Foebreaker: H4<br>Archer: A9*<br>Bushi: N9
</td>
<td style="text-align:left"><a href="/wiki/Infuse_(Final_Fantasy_XII)" title="Infuse (Final Fantasy XII)">Infuse</a>
</td></tr>
<tr id="1000_Needles-int">
<th><span id="1000_Needles" class="attach">1000 Needles</span>
</th>
<td>Technick
</td>
<td>40
</td>
<td style="text-align:right">Archer: A10*<br>Bushi: R7<br>Shikari: L15
</td>
<td style="text-align:left"><a href="/wiki/1000_Needles_(Final_Fantasy_XII)" title="1000 Needles (Final Fantasy XII)">1000 Needles</a>
</td></tr>
<tr id="Traveler-int">
<th><span id="Traveler" class="attach">Traveler</span>
</th>
<td>Technick
</td>
<td>50
</td>
<td style="text-align:right">Machinist: I12<br>Monk: A4*<br>Foebreaker: J17*<br>Archer: I3<br>Shikari: M12
</td>
<td style="text-align:left"><a href="/wiki/Traveler_(Final_Fantasy_XII)" title="Traveler (Final Fantasy XII)">Traveler</a>
</td></tr>
<tr id="Shear-int">
<th><span id="Shear" class="attach">Shear</span>
</th>
<td>Technick
</td>
<td>50
</td>
<td style="text-align:right">Time Battlemage: I9*<br>Foebreaker: F3<br>Archer: D9
</td>
<td style="text-align:left"><a href="/wiki/Shear" title="Shear">Shear</a>
</td></tr>
<tr id="Charm-int">
<th><span id="Charm" class="attach">Charm</span>
</th>
<td>Technick
</td>
<td>30
</td>
<td style="text-align:right">Uhlan: B8<br>Machinist: F12<br>Archer: J4<br>Black Mage: I15
</td>
<td style="text-align:left"><a href="/wiki/Charm_(Final_Fantasy_XII)" title="Charm (Final Fantasy XII)">Charm</a>
</td></tr>
<tr id="Addle-int">
<th><span id="Addle" class="attach">Addle</span>
</th>
<td>Technick
</td>
<td>50
</td>
<td style="text-align:right">Time Battlemage: H9*<br>Foebreaker: C14<br>Archer: D10
</td>
<td style="text-align:left"><a href="/wiki/Addle_(Final_Fantasy_XII)" title="Addle (Final Fantasy XII)">Addle</a>
</td></tr>
<tr id="Expose-int">
<th><span id="Expose" class="attach">Expose</span>
</th>
<td>Technick
</td>
<td>50
</td>
<td style="text-align:right">Uhlan: L5*<br>Monk: F13<br>Foebreaker: D12
</td>
<td style="text-align:left"><a href="/wiki/Expose_(Final_Fantasy_XII)" title="Expose (Final Fantasy XII)">Expose</a>
</td></tr>
<tr id="Shades_of_Black-int">
<th><span id="Shades_of_Black" class="attach">Shades of Black</span>
</th>
<td>Technick
</td>
<td>70
</td>
<td style="text-align:right">Uhlan: E4<br>Monk: J13<br>Foebreaker: D1*<br>Archer: F11<br>Bushi: Q9<br>Shikari: D1*
</td>
<td style="text-align:left"><a href="/wiki/Shades_of_Black_(Final_Fantasy_XII)" title="Shades of Black (Final Fantasy XII)">Shades of Black</a>
</td></tr>
<tr id="Revive-int">
<th><span id="Revive" class="attach">Revive</span>
</th>
<td>Technick
</td>
<td>40
</td>
<td style="text-align:right">Uhlan: F16<br>Knight: M16*<br>Monk: F11<br>Archer: H2<br>Shikari: C15
</td>
<td style="text-align:left"><a href="/wiki/Revive_(Final_Fantasy_XII)" title="Revive (Final Fantasy XII)">Revive</a>
</td></tr>
<tr id="Gil_Toss-int">
<th><span id="Gil_Toss" class="attach">Gil Toss</span>
</th>
<td>Technick
</td>
<td>30
</td>
<td style="text-align:right">Machinist: L9<br>Archer: L15<br>Bushi: R8<br>Shikari: H4*
</td>
<td style="text-align:left"><a href="/wiki/Gil_Toss_(Final_Fantasy_XII)" title="Gil Toss (Final Fantasy XII)">Gil Toss</a>
</td></tr>
<tr id="Numerology-int">
<th><span id="Numerology" class="attach">Numerology</span>
</th>
<td>Technick
</td>
<td>40
</td>
<td style="text-align:right">White Mage: D10*<br>Machinist: L11<br>Monk: C6<br>Time Battlemage: O15
</td>
<td style="text-align:left"><a href="/wiki/Numerology" title="Numerology">Numerology</a>
</td></tr>
<tr id="Stamp-int">
<th><span id="Stamp" class="attach">Stamp</span>
</th>
<td>Technick
</td>
<td>40
</td>
<td style="text-align:right">White Mage: E4<br>Machinist: P13<br>Time Battlemage: D10<br>Bushi: F13*<br>Shikari: O6*
</td>
<td style="text-align:left"><a href="/wiki/Technicks#Stamp" title="Technicks">Stamp</a>
</td></tr>
<tr id="Sight_Unseeing-int">
<th><span id="Sight_Unseeing" class="attach">Sight Unseeing</span>
</th>
<td>Technick
</td>
<td>40
</td>
<td style="text-align:right">Knight: L13<br>Monk: P7*<br>Foebreaker: D10<br>Bushi: R6
</td>
<td style="text-align:left"><a href="/wiki/Sight_Unseeing_(Final_Fantasy_XII)" title="Sight Unseeing (Final Fantasy XII)">Sight Unseeing</a>
</td></tr>
<tr id="Achilles-int">
<th><span id="Achilles" class="attach">Achilles</span>
</th>
<td>Technick
</td>
<td>40
</td>
<td style="text-align:right">White Mage: O8<br>Uhlan: J12<br>Machinist: L7<br>Monk: I12<br>Archer: J16
</td>
<td style="text-align:left"><a href="/wiki/Achilles_(Final_Fantasy_XII)" title="Achilles (Final Fantasy XII)">Achilles</a>
</td></tr>
<tr id="Wither-int">
<th><span id="Wither" class="attach">Wither</span>
</th>
<td>Technick
</td>
<td>50
</td>
<td style="text-align:right">Uhlan: L17*<br>Monk: C13<br>Foebreaker: D14
</td>
<td style="text-align:left"><a href="/wiki/Wither_(Final_Fantasy_XII)" title="Wither (Final Fantasy XII)">Wither</a>
</td></tr>
<tr id="Bonecrusher-int">
<th><span id="Bonecrusher" class="attach">Bonecrusher</span>
</th>
<td>Technick
</td>
<td>30
</td>
<td style="text-align:right">Uhlan: H12*<br>Monk: G11<br>Bushi: O9<br>Shikari: C12*
</td>
<td style="text-align:left"><a href="/wiki/Bonecrusher_(Final_Fantasy_XII)" title="Bonecrusher (Final Fantasy XII)">Bonecrusher</a>
</td></tr>
<tr id="Telekinesis-int">
<th><span id="Telekinesis" class="attach">Telekinesis</span>
</th>
<td>Technick
</td>
<td>80
</td>
<td style="text-align:right">Knight: Q13*<br>Black Mage: A14*<br>Shikari: P8
</td>
<td style="text-align:left"><a href="/wiki/Telekinesis_(Final_Fantasy_XII)" title="Telekinesis (Final Fantasy XII)">Telekinesis</a>
</td></tr>
<tr id="+30_HP-int">
<th><span id="+30_HP" class="attach">+30 HP</span>
</th>
<td>Augment
</td>
<td>20
</td>
<td style="text-align:right">White Mage: H14<br>Uhlan: E8<br>Machinist: E13<br>Knight: C10<br>Monk: F4<br>Foebreaker: I7<br>Archer: K5<br>Shikari: D8
</td>
<td style="text-align:left">Increases max HP by 30.
</td></tr>
<tr id="+70_HP-int">
<th><span id="+70_HP" class="attach">+70 HP</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">White Mage: E8<br>Uhlan: F8<br>Machinist: E14<br>Knight: C9<br>Monk: F5<br>Foebreaker: I9<br>Archer: K4<br>Black Mage: I1*<br>Bushi: H8<br>Shikari: E10
</td>
<td style="text-align:left">Increases max HP by 70.
</td></tr>
<tr id="+110_HP-int">
<th><span id="+110_HP" class="attach">+110 HP</span>
</th>
<td>Augment
</td>
<td>40
</td>
<td style="text-align:right">White Mage: O5<br>Uhlan: G8<br>Machinist: D14<br>Red Battlemage: L11<br>Knight: B9<br>Monk: F6<br>Time Battlemage: O14<br>Foebreaker: I11<br>Archer: J3<br>Bushi: H9<br>Shikari: D9
</td>
<td style="text-align:left">Increases max HP by 110.
</td></tr>
<tr id="+150_HP-int">
<th><span id="+150_HP" class="attach">+150 HP</span>
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">White Mage: E13*<br>Uhlan: H8<br>Machinist: D13<br>Knight: B11<br>Monk: F7<br>Time Battlemage: H1*<br>Foebreaker: I13<br>Archer: I4<br>Black Mage: L14<br>Bushi: H7<br>Shikari: E11
</td>
<td style="text-align:left">Increases max HP by 150.
</td></tr>
<tr id="+190_HP-int">
<th><span id="+190_HP" class="attach">+190 HP</span>
</th>
<td>Augment
</td>
<td>60
</td>
<td style="text-align:right">White Mage: I3*<br>Uhlan: I8<br>Machinist: C13<br>Red Battlemage: L15<br>Knight: A9<br>Monk: F8<br>Time Battlemage: D6<br>Foebreaker: I15<br>Archer: H4<br>Black Mage: F17*<br>Bushi: H5<br>Shikari: D10
</td>
<td style="text-align:left">Increases max HP by 190.
</td></tr>
<tr id="+230_HP-int">
<th><span id="+230_HP" class="attach">+230 HP</span>
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">White Mage: L1*<br>Uhlan: I7<br>Machinist: C14<br>Red Battlemage: M2*<br>Knight: D6<br>Monk: F10<br>Time Battlemage: O5*<br>Foebreaker: K15<br>Archer: G2<br>Black Mage: E17*<br>Bushi: I4<br>Shikari: C9
</td>
<td style="text-align:left">Increases max HP by 230.
</td></tr>
<tr id="+270_HP-int">
<th><span id="+270_HP" class="attach">+270 HP</span>
</th>
<td>Augment
</td>
<td>80
</td>
<td style="text-align:right">White Mage: A4*<br>Uhlan: I6<br>Machinist: B14<br>Red Battlemage: O16<br>Knight: C3<br>Monk: F12<br>Time Battlemage: H11*<br>Foebreaker: M15<br>Archer: G3<br>Black Mage: P12<br>Bushi: K4<br>Shikari: F13
</td>
<td style="text-align:left">Increases max HP by 270.
</td></tr>
<tr id="+310_HP-int">
<th><span id="+310_HP" class="attach">+310 HP</span>
</th>
<td>Augment
</td>
<td>90
</td>
<td style="text-align:right">White Mage: Q4*<br>Uhlan: I5<br>Machinist: B13<br>Knight: K11<br>Monk: M7<br>Foebreaker: N14<br>Archer: F3<br>Black Mage: K18*<br>Bushi: M4<br>Shikari: B10
</td>
<td style="text-align:left">Increases max HP by 310.
</td></tr>
<tr id="+350_HP-int">
<th><span id="+350_HP" class="attach">+350 HP</span>
</th>
<td>Augment
</td>
<td>100
</td>
<td style="text-align:right">Uhlan: I4<br>Machinist: N1*<br>Knight: M8*<br>Monk: M8<br>Foebreaker: O14<br>Bushi: O11*<br>Shikari: M11
</td>
<td style="text-align:left">Increases max HP by 350.
</td></tr>
<tr id="+390_HP-int">
<th><span id="+390_HP" class="attach">+390 HP</span>
</th>
<td>Augment
</td>
<td>115
</td>
<td style="text-align:right">Machinist: R12*<br>Knight: L16*<br>Monk: M9<br>Foebreaker: A6*<br>Archer: D3*<br>Black Mage: B4*<br>Bushi: P3*<br>Shikari: P10
</td>
<td style="text-align:left">Increases max HP by 390.
</td></tr>
<tr id="+435_HP-int">
<th><span id="+435_HP" class="attach">+435 HP</span>
</th>
<td>Augment
</td>
<td>130
</td>
<td style="text-align:right">Red Battlemage: D13*<br>Monk: D13<br>Archer: C5*<br>Bushi: E16*<br>Shikari: H13*
</td>
<td style="text-align:left">Increases max HP by 435.
</td></tr>
<tr id="+500_HP-int">
<th><span id="+500_HP" class="attach">+500 HP</span>
</th>
<td>Augment
</td>
<td>220
</td>
<td style="text-align:right">Monk: M10<br>Bushi: A12*
</td>
<td style="text-align:left">Increases max HP by 500.
</td></tr>
<tr id="Battle_Lore-int">
<th><span id="Battle_Lore" class="attach">Battle Lore</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">Bushi: H17<br>Foebreaker: I14<br>Knight: L4<br>Monk: D2<br>Shikari: D14<br>Time Battlemage: K14<br>Uhlan: J11<br>White Mage: N3
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">Bushi: G16<br>Foebreaker: I12<br>Knight: K3<br>Machinist: P3<br>Monk: C4<br>Red Battlemage: P7*<br>Shikari: E14<br>Time Battlemage: L14<br>Uhlan: I15<br>White Mage: O6
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">Archer: Q10<br>Bushi: G15<br>Foebreaker: I8<br>Knight: G3<br>Machinist: O3<br>Monk: E4<br>Red Battlemage: K11*<br>Shikari: E12<br>Time Battlemage: N14<br>Uhlan: C13<br>White Mage: J9
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">Archer: F6<br>Bushi: H16<br>Foebreaker: I10<br>Knight: I3<br>Machinist: O2<br>Monk: C5<br>Red Battlemage: O7<br>Shikari: E13<br>Time Battlemage: M14<br>Uhlan: B10<br>White Mage: M7
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">Bushi: G17<br>Foebreaker: J15<br>Knight: L6<br>Monk: C3<br>Shikari: E15<br>Time Battlemage: J14<br>Uhlan: I16<br>White Mage: K19*
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">Bushi: H18<br>Foebreaker: L15<br>Knight: L10<br>Monk: C7<br>Shikari: F15<br>Time Battlemage: I14<br>Uhlan: K10<br>White Mage: M10*
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">Bushi: P2*<br>Foebreaker: N15<br>Knight: L12<br>Monk: C9<br>Time Battlemage: H14<br>Uhlan: J15<br>White Mage: D15*
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">Bushi: O12*<br>Foebreaker: O15<br>Knight: M13<br>Monk: C10<br>Time Battlemage: D15<br>Uhlan: K11
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Foebreaker: N13<br>Knight: N12<br>Monk: C11<br>Time Battlemage: C15<br>Uhlan: J13
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Foebreaker: N12<br>Knight: N13<br>Monk: C12<br>Time Battlemage: B4*<br>Uhlan: K12
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Foebreaker: N11<br>Knight: I7*<br>Monk: N10<br>Time Battlemage: A9*<br>Uhlan: K13
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Foebreaker: G17*<br>Knight: Q12*<br>Monk: N11<br>Uhlan: K14
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>100
</td>
<td style="text-align:right">Foebreaker: D17*<br>Monk: M14<br>Uhlan: K15
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>100
</td>
<td style="text-align:right">Monk: O12<br>Uhlan: A7*
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>100
</td>
<td style="text-align:right">Monk: O13
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr>
<th>Battle Lore
</th>
<td>Augment
</td>
<td>100
</td>
<td style="text-align:right">Monk: N14
</td>
<td style="text-align:left">Increases physical attack damage.
</td></tr>
<tr id="Magick_Lore-int">
<th>Magick Lore
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">Archer: L16<br>Black Mage: H6<br>Bushi: H6<br>Foebreaker: A10*<br>Machinist: M3<br>Red Battlemage: K15<br>Shikari: M13<br>Time Battlemage: K8<br>Uhlan: L12<br>White Mage: J12
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th><span id="Magick_Lore" class="attach">Magick Lore</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">Archer: D12*<br>Black Mage: H5<br>Bushi: H4<br>Foebreaker: A11*<br>Machinist: N3<br>Red Battlemage: J14<br>Shikari: M14<br>Time Battlemage: K5<br>Uhlan: L13<br>White Mage: K13
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">Archer: D13*<br>Black Mage: H3<br>Bushi: J4<br>Foebreaker: A12*<br>Machinist: O4<br>Red Battlemage: K16<br>Shikari: N14<br>Time Battlemage: K3<br>Uhlan: L14<br>White Mage: H15
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">Archer: C13*<br>Black Mage: L10<br>Bushi: M4<br>Foebreaker: A13*<br>Machinist: J15*<br>Red Battlemage: J15<br>Shikari: N15<br>Time Battlemage: J3<br>Uhlan: L15<br>White Mage: G14
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">Archer: B13*<br>Black Mage: M12<br>Bushi: M3<br>Foebreaker: O17*<br>Machinist: N16*<br>Red Battlemage: I15<br>Shikari: O14<br>Time Battlemage: H3<br>Uhlan: C18*<br>White Mage: J15
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">Archer: B14*<br>Black Mage: O13<br>Bushi: M2<br>Machinist: O16*<br>Red Battlemage: I14<br>Time Battlemage: F3<br>Uhlan: B17*<br>White Mage: F15
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">Black Mage: P13<br>Bushi: D10<br>Machinist: P16*<br>Red Battlemage: H14<br>Time Battlemage: E5<br>White Mage: L5
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">Black Mage: D8<br>Bushi: C10<br>Red Battlemage: H15<br>Time Battlemage: E8<br>White Mage: F5
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Black Mage: D7<br>Bushi: C11<br>Red Battlemage: G15<br>Time Battlemage: B10<br>White Mage: N5
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Black Mage: D6<br>Bushi: C12<br>Red Battlemage: G14<br>White Mage: E7
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Black Mage: D5<br>Bushi: C13<br>Red Battlemage: F14<br>White Mage: N7
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Black Mage: D15<br>Bushi: C14<br>Red Battlemage: F15<br>White Mage: D8
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>100
</td>
<td style="text-align:right">Black Mage: C15<br>Bushi: B16*<br>White Mage: D4
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>100
</td>
<td style="text-align:right">Black Mage: D14<br>Bushi: C16*<br>White Mage: O7
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>100
</td>
<td style="text-align:right">Black Mage: C14<br>White Mage: C7
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr>
<th>Magick Lore
</th>
<td>Augment
</td>
<td>100
</td>
<td style="text-align:right">Black Mage: B15
</td>
<td style="text-align:left">Increases magick potency.
</td></tr>
<tr id="Focus-int">
<th><span id="Focus" class="attach">Focus</span>
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Uhlan: J8<br>Knight: B13<br>Monk: L6<br>Foebreaker: F13<br>Archer: H3<br>Shikari: M9
</td>
<td style="text-align:left">Increases strength to x1.5 when HP is full.
</td></tr>
<tr id="Serenity-int">
<th><span id="Serenity" class="attach">Serenity</span>
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">White Mage: D5<br>Red Battlemage: N15<br>Time Battlemage: E9<br>Black Mage: K15<br>Bushi: N2
</td>
<td style="text-align:left">Increases magick when HP is full.
</td></tr>
<tr id="Adrenaline-int">
<th><span id="Adrenaline" class="attach">Adrenaline</span>
</th>
<td>Augment
</td>
<td>65
</td>
<td style="text-align:right">Uhlan: I2<br>Knight: D2<br>Monk: I13<br>Foebreaker: F9<br>Shikari: B8
</td>
<td style="text-align:left">Increases strength when HP Critical. (Physical damage doubled.)
</td></tr>
<tr id="Spellbreaker-int">
<th><span id="Spellbreaker" class="attach">Spellbreaker</span>
</th>
<td>Augment
</td>
<td>65
</td>
<td style="text-align:right">White Mage: L4<br>Red Battlemage: L13<br>Time Battlemage: M3<br>Black Mage: N13<br>Bushi: L4
</td>
<td style="text-align:left">Increases magick power when HP Critical.
</td></tr>
<tr id="Last_Stand-int">
<th><span id="Last_Stand" class="attach">Last Stand</span>
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Uhlan: J10<br>Machinist: M9<br>Knight: B10<br>Monk: K7<br>Time Battlemage: E7<br>Archer: L13<br>Foebreaker: D3<br>Bushi: L8<br>Shikari: C8
</td>
<td style="text-align:left">Increases defense when HP Critical.
</td></tr>
<tr id="Brawler-int">
<th><span id="Brawler" class="attach">Brawler</span>
</th>
<td>Augment
</td>
<td>90
</td>
<td style="text-align:right">Monk: C2<br>Bushi: J17*<br>Shikari: O15
</td>
<td style="text-align:left">Increases attack power when fighting empty-handed.<sup id="cite_ref-1" class="reference"><a href="#cite_note-1">[note 1]</a></sup>
</td></tr>
<tr id="Shield_Block-int">
<th><span id="Shield_Block" class="attach">Shield Block</span>
</th>
<td>Augment
</td>
<td>25
</td>
<td style="text-align:right">Knight: E3<br>Foebreaker: F8<br>Bushi: D8*<br>Shikari: L9
</td>
<td style="text-align:left">Increases chance to block with a shield by 5%.
</td></tr>
<tr>
<th>Shield Block
</th>
<td>Augment
</td>
<td>45
</td>
<td style="text-align:right">Knight: K9<br>Foebreaker: F10<br>Shikari: M8
</td>
<td style="text-align:left">Increases chance to block with a shield by 5%.
</td></tr>
<tr>
<th>Shield Block
</th>
<td>Augment
</td>
<td>75
</td>
<td style="text-align:right">Knight: K13<br>Foebreaker: F12
</td>
<td style="text-align:left">Increases chance to block with a shield by 5%.
</td></tr>
<tr id="Inquisitor-int">
<th><span id="Inquisitor" class="attach">Inquisitor</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">White Mage: F4<br>Uhlan: D15<br>Machinist: J5<br>Red Battlemage: K13<br>Knight: D8<br>Monk: F2<br>Time Battlemage: N10<br>Foebreaker: F7<br>Archer: M10<br>Black Mage: L12<br>Bushi: I5<br>Shikari: F12
</td>
<td style="text-align:left">Gain MP after dealing physical damage.<sup id="cite_ref-MPgain_2-0" class="reference"><a href="#cite_note-MPgain-2">[note 2]</a></sup>
</td></tr>
<tr id="Warmage-int">
<th><span id="Warmage" class="attach">Warmage</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">White Mage: M8<br>Red Battlemage: K10<br>Time Battlemage: G3<br>Black Mage: K11
</td>
<td style="text-align:left">Gain MP after dealing magick damage.<sup id="cite_ref-MPgain_2-1" class="reference"><a href="#cite_note-MPgain-2">[note 2]</a></sup>
</td></tr>
<tr id="Headsman-int">
<th><span id="Headsman" class="attach">Headsman</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">White Mage: M5<br>Uhlan: E5<br>Machinist: M5<br>Red Battlemage: N16<br>Knight: E2<br>Monk: C8<br>Time Battlemage: E4<br>Foebreaker: F11<br>Archer: N9<br>Black Mage: P14<br>Bushi: M5<br>Shikari: C10
</td>
<td style="text-align:left">Gain MP after defeating a foe.<sup id="cite_ref-3" class="reference"><a href="#cite_note-3">[note 3]</a></sup>
</td></tr>
<tr id="Martyr-int">
<th><span id="Martyr" class="attach">Martyr</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">White Mage: H13<br>Uhlan: B11<br>Machinist: E4<br>Red Battlemage: F4<br>Knight: D4<br>Monk: G2<br>Time Battlemage: K10<br>Foebreaker: G3<br>Archer: M9<br>Black Mage: L6<br>Bushi: I11<br>Shikari: E8
</td>
<td style="text-align:left">Gain MP after taking damage.<sup id="cite_ref-MPgain_2-2" class="reference"><a href="#cite_note-MPgain-2">[note 2]</a></sup>
</td></tr>
<tr id="Swiftness-int">
<th><span id="Swiftness" class="attach">Swiftness</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">White Mage: N8<br>Uhlan: E3<br>Machinist: N12<br>Red Battlemage: M15<br>Knight: M14<br>Monk: N9<br>Time Battlemage: H4<br>Foebreaker: C13<br>Archer: N10<br>Black Mage: M17<br>Bushi: I6<br>Shikari: D4
</td>
<td style="text-align:left">Reduces action time by 10%.
</td></tr>
<tr>
<th>Swiftness
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">White Mage: D7<br>Uhlan: I3<br>Machinist: O13<br>Monk: Q12*<br>Time Battlemage: F11<br>Foebreaker: F1*<br>Archer: K17<br>Black Mage: O17<br>Bushi: K5<br>Shikari: D15
</td>
<td style="text-align:left">Reduces action time by 10%.
</td></tr>
<tr>
<th>Swiftness
</th>
<td>Augment
</td>
<td>80
</td>
<td style="text-align:right">Machinist: Q13<br>Monk: Q13*<br>Time Battlemage: B11<br>Foebreaker: O8*<br>Archer: H16<br>Bushi: G18<br>Shikari: L14
</td>
<td style="text-align:left">Reduces action time by 10%.
</td></tr>
<tr id="Channeling-int">
<th><span id="Channeling" class="attach">Channeling</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">White Mage: J14<br>Red Battlemage: L14<br>Time Battlemage: E3<br>Black Mage: H4
</td>
<td style="text-align:left">Reduces magick MP cost by 10%.
</td></tr>
<tr>
<th>Channeling
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">White Mage: L6<br>Red Battlemage: M16<br>Time Battlemage: E11<br>Black Mage: O12
</td>
<td style="text-align:left">Reduces magick MP cost by 10%.
</td></tr>
<tr>
<th>Channeling
</th>
<td>Augment
</td>
<td>80
</td>
<td style="text-align:right">White Mage: N6<br>Red Battlemage: A6*<br>Time Battlemage: F1*<br>Black Mage: F14
</td>
<td style="text-align:left">Reduces magick MP cost by 10%.
</td></tr>
<tr id="Spellbound-int">
<th><span id="Spellbound" class="attach">Spellbound</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">White Mage: L16<br>Uhlan: J16<br>Machinist: F14<br>Red Battlemage: P16<br>Knight: K12<br>Monk: L7<br>Time Battlemage: D8<br>Foebreaker: D11<br>Archer: Q9<br>Black Mage: K17<br>Bushi: R9<br>Shikari: B9
</td>
<td style="text-align:left">Increases duration of status effects.
</td></tr>
<tr id="Potion_Lore_1-int">
<th><span id="Potion_Lore_1" class="attach">Potion Lore 1</span>
</th>
<td>Augment
</td>
<td>20
</td>
<td style="text-align:right">Uhlan: E15<br>Machinist: K4<br>Knight: G6*<br>Monk: J6<br>Archer: O10<br>Shikari: L12
</td>
<td style="text-align:left">Potions restore 10% more HP.
</td></tr>
<tr id="Potion_Lore_2-int">
<th><span id="Potion_Lore_2" class="attach">Potion Lore 2</span>
</th>
<td>Augment
</td>
<td>35
</td>
<td style="text-align:right">Uhlan: H16<br>Machinist: L6<br>Knight: K1*<br>Monk: F9<br>Archer: R9<br>Shikari: L13
</td>
<td style="text-align:left">Potions restore 15% more HP.
</td></tr>
<tr id="Potion_Lore_3-int">
<th><span id="Potion_Lore_3" class="attach">Potion Lore 3</span>
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Uhlan: N13*<br>Machinist: L10<br>Monk: A10*<br>Archer: R10<br>Shikari: M15
</td>
<td style="text-align:left">Potions restore 25% more HP.
</td></tr>
<tr id="Ether_Lore_1-int">
<th><span id="Ether_Lore_1" class="attach">Ether Lore 1</span>
</th>
<td>Augment
</td>
<td>20
</td>
<td style="text-align:right">White Mage: J7<br>Machinist: L8<br>Red Battlemage: L12<br>Time Battlemage: D9<br>Black Mage: K9
</td>
<td style="text-align:left">Ethers restore 10% more MP.
</td></tr>
<tr id="Ether_Lore_2-int">
<th><span id="Ether_Lore_2" class="attach">Ether Lore 2</span>
</th>
<td>Augment
</td>
<td>35
</td>
<td style="text-align:right">White Mage: E5<br>Time Battlemage: L4<br>Black Mage: M13
</td>
<td style="text-align:left">Ethers restore 15% more MP.
</td></tr>
<tr id="Ether_Lore_3-int">
<th><span id="Ether_Lore_3" class="attach">Ether Lore 3</span>
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Time Battlemage: H6*<br>Black Mage: O15
</td>
<td style="text-align:left">Ethers restore 25% more MP.
</td></tr>
<tr id="Remedy_Lore_1-int">
<th><span id="Remedy_Lore_1" class="attach">Remedy Lore 1</span>
</th>
<td>Augment
</td>
<td>20
</td>
<td style="text-align:right">Uhlan: B9<br>Machinist: H12<br>Time Battlemage: O10<br>Archer: O9<br>Black Mage: J14<br>Bushi: M10<br>Shikari: F14
</td>
<td style="text-align:left">Remedies remove <a href="/wiki/Final_Fantasy_XII_statuses#Sleep" title="Final Fantasy XII statuses">Sleep</a>, <a href="/wiki/Final_Fantasy_XII_statuses#Sap" title="Final Fantasy XII statuses">Sap</a>, <a href="/wiki/Final_Fantasy_XII_statuses#Immobilize" title="Final Fantasy XII statuses">Immobilize</a>, and <a href="/wiki/Final_Fantasy_XII_statuses#Disable" title="Final Fantasy XII statuses">Disable</a>.
</td></tr>
<tr id="Remedy_Lore_2-int">
<th><span id="Remedy_Lore_2" class="attach">Remedy Lore 2</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">Uhlan: K9<br>Machinist: J12<br>Time Battlemage: E6<br>Archer: P10<br>Black Mage: O14<br>Bushi: P9<br>Shikari: E3
</td>
<td style="text-align:left">Remedies remove <a href="/wiki/Final_Fantasy_XII_statuses#Petrify" title="Final Fantasy XII statuses">Petrify</a>, <a href="/wiki/Final_Fantasy_XII_statuses#Confuse" title="Final Fantasy XII statuses">Confuse</a>, and <a href="/wiki/Final_Fantasy_XII_statuses#Oil" title="Final Fantasy XII statuses">Oil</a>.
</td></tr>
<tr id="Remedy_Lore_3-int">
<th><span id="Remedy_Lore_3" class="attach">Remedy Lore 3</span>
</th>
<td>Augment
</td>
<td>70
</td>
<td style="text-align:right">Machinist: L12<br>Archer: C9<br>Shikari: C14
</td>
<td style="text-align:left">Remedies remove <a href="/wiki/Final_Fantasy_XII_statuses#Stop" title="Final Fantasy XII statuses">Stop</a>, <a href="/wiki/Final_Fantasy_XII_statuses#Doom" title="Final Fantasy XII statuses">Doom</a>, and <a href="/wiki/Final_Fantasy_XII_statuses#Disease" title="Final Fantasy XII statuses">Disease</a>.
</td></tr>
<tr id="Phoenix_Lore-int">
<th><span id="Phoenix_Lore" class="attach">Phoenix Lore</span>
</th>
<td>Augment
</td>
<td>30
</td>
<td style="text-align:right">Uhlan: E7<br>Machinist: E12<br>Monk: J7<br>Archer: P9<br>Shikari: N1*
</td>
<td style="text-align:left">Phoenix Down restores more HP.<sup id="cite_ref-phoenixdown_4-0" class="reference"><a href="#cite_note-phoenixdown-4">[note 4]</a></sup>
</td></tr>
<tr>
<th>Phoenix Lore
</th>
<td>Augment
</td>
<td>50
</td>
<td style="text-align:right">Uhlan: E2<br>Monk: O5*<br>Archer: I17<br>Shikari: O1*
</td>
<td style="text-align:left">Phoenix Down restores more HP.<sup id="cite_ref-phoenixdown_4-1" class="reference"><a href="#cite_note-phoenixdown-4">[note 4]</a></sup>
</td></tr>
<tr>
<th>Phoenix Lore
</th>
<td>Augment
</td>
<td>90
</td>
<td style="text-align:right">Archer: C10
</td>
<td style="text-align:left">Phoenix Down restores more HP.<sup id="cite_ref-phoenixdown_4-2" class="reference"><a href="#cite_note-phoenixdown-4">[note 4]</a></sup>
</td></tr>
<tr id="Gambit_Slot-int">
<th><span id="Gambit_Slot" class="attach">Gambit Slot</span>
</th>
<td>Gambit
</td>
<td>15
</td>
<td style="text-align:right">White Mage: J11<br>Uhlan: D13<br>Machinist: G6<br>Red Battlemage: G5<br>Knight: D10<br>Monk: H3<br>Time Battlemage: M9<br>Foebreaker: I4<br>Archer: L8<br>Black Mage: I6<br>Bushi: M8<br>Shikari: F6
</td>
<td style="text-align:left">Adds a gambit slot.
</td></tr>
<tr>
<th>Gambit Slot
</th>
<td>Gambit
</td>
<td>20
</td>
<td style="text-align:right">White Mage: H12<br>Uhlan: D14<br>Machinist: G3<br>Red Battlemage: G4<br>Knight: C8<br>Monk: I3<br>Time Battlemage: M8<br>Foebreaker: J4<br>Archer: L7<br>Black Mage: I5<br>Bushi: M9<br>Shikari: E6
</td>
<td style="text-align:left">Adds a gambit slot.
</td></tr>
<tr>
<th>Gambit Slot
</th>
<td>Gambit
</td>
<td>25
</td>
<td style="text-align:right">White Mage: J13<br>Uhlan: E14<br>Machinist: F3<br>Red Battlemage: G3<br>Knight: C7<br>Monk: J3<br>Time Battlemage: K11<br>Foebreaker: I3<br>Archer: L6<br>Black Mage: J6<br>Bushi: N8<br>Shikari: F5
</td>
<td style="text-align:left">Adds a gambit slot.
</td></tr>
<tr>
<th>Gambit Slot
</th>
<td>Gambit
</td>
<td>30
</td>
<td style="text-align:right">White Mage: G13<br>Uhlan: F14<br>Machinist: E3<br>Red Battlemage: F3<br>Knight: C6<br>Monk: J4<br>Time Battlemage: M7<br>Foebreaker: J3<br>Archer: L5<br>Black Mage: I4<br>Bushi: O8<br>Shikari: E5
</td>
<td style="text-align:left">Adds a gambit slot.
</td></tr>
<tr>
<th>Gambit Slot
</th>
<td>Gambit
</td>
<td>35
</td>
<td style="text-align:right">White Mage: K14<br>Uhlan: F15<br>Machinist: D3<br>Red Battlemage: E4<br>Knight: C5<br>Monk: J5<br>Time Battlemage: M6<br>Foebreaker: G4<br>Archer: L4<br>Black Mage: I3<br>Bushi: P8<br>Shikari: F4
</td>
<td style="text-align:left">Adds a gambit slot.
</td></tr>
<tr>
<th>Gambit Slot
</th>
<td>Gambit
</td>
<td>40
</td>
<td style="text-align:right">White Mage: L15<br>Uhlan: G15<br>Machinist: D4<br>Red Battlemage: E3<br>Knight: C4<br>Monk: K6<br>Time Battlemage: M5<br>Foebreaker: F4<br>Archer: L3<br>Black Mage: K6<br>Bushi: Q8<br>Shikari: E4
</td>
<td style="text-align:left">Adds a gambit slot.
</td></tr>
<tr>
<th>Gambit Slot
</th>
<td>Gambit
</td>
<td>45
</td>
<td style="text-align:right">White Mage: G15<br>Uhlan: H15<br>Machinist: D2<br>Red Battlemage: L9<br>Knight: A10<br>Monk: M6<br>Time Battlemage: M4<br>Foebreaker: E4<br>Archer: K3<br>Black Mage: L8<br>Bushi: Q7<br>Shikari: F3
</td>
<td style="text-align:left">Adds a gambit slot.
</td></tr>
<tr>
<th>Gambit Slot
</th>
<td>Gambit
</td>
<td>50
</td>
<td style="text-align:right">White Mage: K16<br>Uhlan: H14<br>Machinist: C4<br>Red Battlemage: N9<br>Knight: A11<br>Monk: N6<br>Time Battlemage: D3<br>Foebreaker: D4<br>Archer: K2<br>Black Mage: L16<br>Bushi: Q6<br>Shikari: D3
</td>
<td style="text-align:left">Adds a gambit slot.
</td></tr>
<tr>
<th>Gambit Slot
</th>
<td>Gambit
</td>
<td>70
</td>
<td style="text-align:right">White Mage: G16<br>Uhlan: I14<br>Machinist: C3<br>Red Battlemage: O9<br>Knight: A12<br>Monk: N7<br>Time Battlemage: D4<br>Foebreaker: C4<br>Archer: J2<br>Black Mage: H14<br>Bushi: Q5<br>Shikari: C4
</td>
<td style="text-align:left">Adds a gambit slot.
</td></tr>
<tr>
<th>Gambit Slot
</th>
<td>Gambit
</td>
<td>100
</td>
<td style="text-align:right">White Mage: F16<br>Uhlan: J14<br>Machinist: C2<br>Red Battlemage: P9<br>Knight: A13<br>Monk: N8<br>Time Battlemage: D5<br>Foebreaker: D9<br>Archer: I2<br>Black Mage: N16<br>Bushi: R5<br>Shikari: C3
</td>
<td style="text-align:left">Adds a gambit slot.
</td></tr>
<tr id="Accessories_1-int">
<th><span id="Accessories_1" class="attach">Accessories 1</span>
</th>
<td>Accessory
</td>
<td>5
</td>
<td style="text-align:right">White Mage: I10<br>Uhlan: D12<br>Machinist: G4<br>Red Battlemage: G8<br>Knight: F9<br>Monk: H4<br>Time Battlemage: L10<br>Foebreaker: J5<br>Archer: J9<br>Black Mage: J7<br>Bushi: J8<br>Shikari: F9
</td>
<td style="text-align:left"><a href="/wiki/Orrachea_Armlet_(Final_Fantasy_XII)" title="Orrachea Armlet (Final Fantasy XII)">Orrachea Armlet</a>
</td></tr>
<tr id="Accessories_2-int">
<th><span id="Accessories_2" class="attach">Accessories 2</span>
</th>
<td>Accessory
</td>
<td>20
</td>
<td style="text-align:right">White Mage: I9<br>Uhlan: D11<br>Machinist: F4<br>Red Battlemage: G9<br>Knight: G9<br>Monk: I4<br>Time Battlemage: M10<br>Foebreaker: J6<br>Archer: J10<br>Black Mage: K7<br>Bushi: K8<br>Shikari: F10
</td>
<td style="text-align:left"><a href="/wiki/Bangle_(Final_Fantasy_XII)" title="Bangle (Final Fantasy XII)">Bangle</a>, <a href="/wiki/Firefly_(Final_Fantasy_XII)" title="Firefly (Final Fantasy XII)">Firefly</a>
</td></tr>
<tr id="Accessories_3-int">
<th><span id="Accessories_3" class="attach">Accessories 3</span>
</th>
<td>Accessory
</td>
<td>25
</td>
<td style="text-align:right">White Mage: I8<br>Uhlan: D10<br>Machinist: F5<br>Red Battlemage: G10<br>Knight: F10<br>Monk: I5<br>Time Battlemage: M11<br>Foebreaker: J7<br>Archer: I9<br>Black Mage: K8<br>Bushi: L9<br>Shikari: G10
</td>
<td style="text-align:left"><a href="/wiki/Diamond_Armlet_(Final_Fantasy_XII)" title="Diamond Armlet (Final Fantasy XII)">Diamond Armlet</a>, <a href="/wiki/Argyle_Armlet_(Final_Fantasy_XII)" title="Argyle Armlet (Final Fantasy XII)">Argyle Armlet</a>
</td></tr>
<tr id="Accessories_4-int">
<th><span id="Accessories_4" class="attach">Accessories 4</span>
</th>
<td>Accessory
</td>
<td>35
</td>
<td style="text-align:right">White Mage: I7<br>Uhlan: D9<br>Machinist: F6<br>Red Battlemage: F9<br>Knight: G10<br>Monk: I6<br>Time Battlemage: N11<br>Foebreaker: J8<br>Archer: I10<br>Black Mage: L7<br>Bushi: L10<br>Shikari: F11
</td>
<td style="text-align:left"><a href="/wiki/Battle_Harness" title="Battle Harness">Battle Harness</a>, <a href="/wiki/Steel_Gorget_(Final_Fantasy_XII)" title="Steel Gorget (Final Fantasy XII)">Steel Gorget</a>
</td></tr>
<tr id="Accessories_5-int">
<th><span id="Accessories_5" class="attach">Accessories 5</span>
</th>
<td>Accessory
</td>
<td>35
</td>
<td style="text-align:right">White Mage: I6<br>Uhlan: E9<br>Machinist: F7<br>Red Battlemage: F10<br>Knight: F11<br>Monk: I7<br>Time Battlemage: N12<br>Foebreaker: J9<br>Archer: H9<br>Black Mage: L9<br>Bushi: L11<br>Shikari: G11
</td>
<td style="text-align:left"><a href="/wiki/Tourmaline_Ring_(Final_Fantasy_XII)" title="Tourmaline Ring (Final Fantasy XII)">Tourmaline Ring</a>, <a href="/wiki/Embroidered_Tippet_(Final_Fantasy_XII)" title="Embroidered Tippet (Final Fantasy XII)">Embroidered Tippet</a>
</td></tr>
<tr id="Accessories_6-int">
<th><span id="Accessories_6" class="attach">Accessories 6</span>
</th>
<td>Accessory
</td>
<td>35
</td>
<td style="text-align:right">White Mage: I5<br>Uhlan: F9<br>Machinist: F8<br>Red Battlemage: E9<br>Knight: G11<br>Monk: I8<br>Time Battlemage: N13<br>Foebreaker: J10<br>Archer: H10<br>Black Mage: K10<br>Bushi: M11<br>Shikari: H10
</td>
<td style="text-align:left"><a href="/wiki/Golden_Amulet_(Final_Fantasy_XII)" title="Golden Amulet (Final Fantasy XII)">Golden Amulet</a>, <a href="/wiki/Leather_Gorget_(Final_Fantasy_XII)" title="Leather Gorget (Final Fantasy XII)">Leather Gorget</a>
</td></tr>
<tr id="Accessories_7-int">
<th><span id="Accessories_7" class="attach">Accessories 7</span>
</th>
<td>Accessory
</td>
<td>40
</td>
<td style="text-align:right">White Mage: J5<br>Uhlan: G9<br>Machinist: F9<br>Red Battlemage: E10<br>Knight: F12<br>Monk: J8<br>Time Battlemage: M13<br>Foebreaker: J11<br>Archer: G9<br>Black Mage: L11<br>Bushi: L12<br>Shikari: H11
</td>
<td style="text-align:left"><a href="/wiki/Rose_Corsage_(Final_Fantasy_XII)" title="Rose Corsage (Final Fantasy XII)">Rose Corsage</a>, <a href="/wiki/Turtleshell_Choker" title="Turtleshell Choker">Turtleshell Choker</a>
</td></tr>
<tr id="Accessories_8-int">
<th><span id="Accessories_8" class="attach">Accessories 8</span>
</th>
<td>Accessory
</td>
<td>45
</td>
<td style="text-align:right">White Mage: H5<br>Uhlan: H9<br>Machinist: F10<br>Red Battlemage: D9<br>Knight: G12<br>Monk: I9<br>Time Battlemage: L13<br>Foebreaker: J12<br>Archer: G10<br>Black Mage: I12<br>|Bushi: M12<br>Shikari: I10
</td>
<td style="text-align:left"><a href="/wiki/Thief%27s_Cuffs_(Final_Fantasy_XII)" title="Thief's Cuffs (Final Fantasy XII)">Thief's Cuffs</a>, <a href="/wiki/Gauntlets_(Final_Fantasy_XII)" title="Gauntlets (Final Fantasy XII)">Gauntlets</a>
</td></tr>
<tr id="Accessories_9-int">
<th><span id="Accessories_9" class="attach">Accessories 9</span>
</th>
<td>Accessory
</td>
<td>30
</td>
<td style="text-align:right">White Mage: K5<br>Uhlan: I9<br>Machinist: F11<br>Red Battlemage: D10<br>Knight: F13<br>Monk: J9<br>Time Battlemage: K13<br>Foebreaker: J13<br>Archer: G8<br>Black Mage: L13<br>Bushi: L13<br>Shikari: I11
</td>
<td style="text-align:left"><a href="/wiki/Amber_Armlet" class="mw-disambig" title="Amber Armlet">Amber Armlet</a>, <a href="/wiki/Black_Belt_(Final_Fantasy_XII)" title="Black Belt (Final Fantasy XII)">Black Belt</a>
</td></tr>
<tr id="Accessories_10-int">
<th><span id="Accessories_10" class="attach">Accessories 10</span>
</th>
<td>Accessory
</td>
<td>40
</td>
<td style="text-align:right">White Mage: G5<br>Uhlan: J9<br>Machinist: F12<br>Red Battlemage: D4<br>Knight: G13<br>Monk: I10<br>Time Battlemage: J13<br>Foebreaker: J14<br>Archer: G11<br>Black Mage: K14<br>Bushi: M13<br>Shikari: J10
</td>
<td style="text-align:left"><a href="/wiki/Jade_Collar_(Final_Fantasy_XII)" title="Jade Collar (Final Fantasy XII)">Jade Collar</a>, <a href="/wiki/Nishijin_Belt" title="Nishijin Belt">Nishijin Belt</a>
</td></tr>
<tr id="Accessories_11-int">
<th><span id="Accessories_11" class="attach">Accessories 11</span>
</th>
<td>Accessory
</td>
<td>45
</td>
<td style="text-align:right">White Mage: K4<br>Uhlan: J7<br>Machinist: F13<br>Red Battlemage: D3<br>Knight: F14<br>Monk: J10<br>Time Battlemage: I13<br>Foebreaker: K14<br>Archer: F9<br>Black Mage: L15<br>Bushi: L14<br>Shikari: J11
</td>
<td style="text-align:left"><a href="/wiki/Pheasant_Netsuke_(Final_Fantasy_XII)" title="Pheasant Netsuke (Final Fantasy XII)">Pheasant Netsuke</a>, <a href="/wiki/Blazer_Gloves_(Final_Fantasy_XII)" title="Blazer Gloves (Final Fantasy XII)">Blazer Gloves</a>
</td></tr>
<tr id="Accessories_12-int">
<th><span id="Accessories_12" class="attach">Accessories 12</span>
</th>
<td>Accessory
</td>
<td>60
</td>
<td style="text-align:right">White Mage: G4<br>Uhlan: K8<br>Machinist: G13<br>Red Battlemage: D8<br>Knight: G14<br>Monk: I11<br>Time Battlemage: H13<br>Foebreaker: L14<br>Archer: F10<br>Black Mage: J15<br>Bushi: M15<br>Shikari: K10
</td>
<td style="text-align:left"><a href="/wiki/Gillie_Boots" title="Gillie Boots">Gillie Boots</a>, <a href="/wiki/Steel_Poleyns" title="Steel Poleyns">Steel Poleyns</a>
</td></tr>
<tr id="Accessories_13-int">
<th><span id="Accessories_13" class="attach">Accessories 13</span>
</th>
<td>Accessory
</td>
<td>60
</td>
<td style="text-align:right">White Mage: K3<br>Uhlan: J6<br>Machinist: H13<br>Red Battlemage: D5<br>Knight: E14<br>Monk: J11<br>Time Battlemage: G13<br>Foebreaker: M14<br>Archer: G7<br>Black Mage: K16<br>Bushi: M14<br>Shikari: K11
</td>
<td style="text-align:left"><a href="/wiki/Berserker_Bracers" title="Berserker Bracers">Berserker Bracers</a>, <a href="/wiki/Magick_Gloves_(Final_Fantasy_XII)" title="Magick Gloves (Final Fantasy XII)">Magick Gloves</a>
</td></tr>
<tr id="Accessories_14-int">
<th><span id="Accessories_14" class="attach">Accessories 14</span>
</th>
<td>Accessory
</td>
<td>70
</td>
<td style="text-align:right">White Mage: G3<br>Uhlan: L8<br>Machinist: I13<br>Red Battlemage: C4<br>Knight: F14<br>Monk: J12<br>Time Battlemage: F13<br>Foebreaker: M13<br>Archer: G12<br>Black Mage: L17<br>Bushi: K14<br>Shikari: L10
</td>
<td style="text-align:left"><a href="/wiki/Sage%27s_Ring_(Final_Fantasy_XII)" title="Sage's Ring (Final Fantasy XII)">Sage's Ring</a>, <a href="/wiki/Agate_Ring_(Final_Fantasy_XII)" title="Agate Ring (Final Fantasy XII)">Agate Ring</a>
</td></tr>
<tr id="Accessories_15-int">
<th><span id="Accessories_15" class="attach">Accessories 15</span>
</th>
<td>Accessory
</td>
<td>70
</td>
<td style="text-align:right">White Mage: L3<br>Uhlan: J5<br>Machinist: J13<br>Red Battlemage: C9<br>Knight: G15<br>Monk: K12<br>Time Battlemage: F14<br>Foebreaker: M12<br>Archer: E9<br>Black Mage: I14<br>Bushi: L15<br>Shikari: L11
</td>
<td style="text-align:left"><a href="/wiki/Ruby_Ring_(Final_Fantasy_XII)" title="Ruby Ring (Final Fantasy XII)">Ruby Ring</a>, <a href="/wiki/Bowline_Sash" title="Bowline Sash">Bowline Sash</a>
</td></tr>
<tr id="Accessories_16-int">
<th><span id="Accessories_16" class="attach">Accessories 16</span>
</th>
<td>Accessory
</td>
<td>70
</td>
<td style="text-align:right">White Mage: F3<br>Uhlan: L9<br>Machinist: K13<br>Red Battlemage: C3<br>Knight: E15<br>Monk: K13<br>Time Battlemage: E13<br>Foebreaker: M11<br>Archer: F8<br>Black Mage: M16<br>Bushi: K15<br>Shikari: M10
</td>
<td style="text-align:left"><a href="/wiki/Cameo_Belt_(Final_Fantasy_XII)" title="Cameo Belt (Final Fantasy XII)">Cameo Belt</a>, <a href="/wiki/Cat-ear_Hood_(Final_Fantasy_XII)" title="Cat-ear Hood (Final Fantasy XII)">Cat-ear Hood</a>
</td></tr>
<tr id="Accessories_17-int">
<th><span id="Accessories_17" class="attach">Accessories 17</span>
</th>
<td>Accessory
</td>
<td>80
</td>
<td style="text-align:right">White Mage: M3<br>Uhlan: J4<br>Machinist: L13<br>Red Battlemage: C10<br>Knight: D14<br>Monk: L12<br>Time Battlemage: E14<br>Foebreaker: M10<br>Archer: E10<br>Black Mage: H14<br>Bushi: J14<br>Shikari: N10
</td>
<td style="text-align:left"><a href="/wiki/Bubble_Belt" title="Bubble Belt">Bubble Belt</a>, <a href="/wiki/Fuzzy_Miter" title="Fuzzy Miter">Fuzzy Miter</a>
</td></tr>
<tr id="Accessories_18-int">
<th><span id="Accessories_18" class="attach">Accessories 18</span>
</th>
<td>Accessory
</td>
<td>80
</td>
<td style="text-align:right">White Mage: E3<br>Uhlan: L10<br>Machinist: L14<br>Red Battlemage: C8<br>Knight: D15<br>Monk: L13<br>Time Battlemage: D13<br>Foebreaker: N10<br>Archer: F12<br>Black Mage: N17<br>Bushi: J15<br>Shikari: N9
</td>
<td style="text-align:left"><a href="/wiki/Sash_(Final_Fantasy_XII)" title="Sash (Final Fantasy XII)">Sash</a>, <a href="/wiki/Power_Armlet_(Final_Fantasy_XII)" title="Power Armlet (Final Fantasy XII)">Power Armlet</a>
</td></tr>
<tr id="Accessories_19-int">
<th><span id="Accessories_19" class="attach">Accessories 19</span>
</th>
<td>Accessory
</td>
<td>100
</td>
<td style="text-align:right">White Mage: M4<br>Uhlan: J3<br>Machinist: M14<br>Red Battlemage: D7<br>Knight: C14<br>Monk: M12<br>Time Battlemage: D14<br>Foebreaker: O10<br>Archer: G6<br>Black Mage: G14<br>Bushi: I14<br>Shikari: N8
</td>
<td style="text-align:left"><a href="/wiki/Indigo_Pendant" class="mw-disambig" title="Indigo Pendant">Indigo Pendant</a>, <a href="/wiki/Winged_Boots_(Final_Fantasy_XII)" title="Winged Boots (Final Fantasy XII)">Winged Boots</a>
</td></tr>
<tr id="Accessories_20-int">
<th><span id="Accessories_20" class="attach">Accessories 20</span>
</th>
<td>Accessory
</td>
<td>115
</td>
<td style="text-align:right">White Mage: D3<br>Uhlan: L11<br>Machinist: N14<br>Red Battlemage: D6<br>Knight: C15<br>Monk: M13<br>Time Battlemage: C13<br>Foebreaker: O13<br>Archer: G13<br>Black Mage: O16<br>Bushi: I15<br>Shikari: O10
</td>
<td style="text-align:left"><a href="/wiki/Opal_Ring_(Final_Fantasy_XII)" title="Opal Ring (Final Fantasy XII)">Opal Ring</a>, <a href="/wiki/Hermes_Sandals_(Final_Fantasy_XII)" title="Hermes Sandals (Final Fantasy XII)">Hermes Sandals</a>
</td></tr>
<tr id="Accessories_21-int">
<th><span id="Accessories_21" class="attach">Accessories 21</span>
</th>
<td>Accessory
</td>
<td>130
</td>
<td style="text-align:right">White Mage: N4<br>Uhlan: J2<br>Machinist: O14<br>Red Battlemage: C7<br>Knight: B14<br>Monk: N13<br>Time Battlemage: C14<br>Foebreaker: O12<br>Archer: F7<br>Black Mage: F15<br>Bushi: H14<br>Shikari: O9
</td>
<td style="text-align:left"><a href="/wiki/Quasimodo_Boots" title="Quasimodo Boots">Quasimodo Boots</a>, <a href="/wiki/Nihopalaoa" title="Nihopalaoa">Nihopalaoa</a>
</td></tr>
<tr id="Accessories_22-int">
<th><span id="Accessories_22" class="attach">Accessories 22</span>
</th>
<td>Accessory
</td>
<td>160
</td>
<td style="text-align:right">White Mage: C3<br>Uhlan: K3<br>Machinist: P14<br>Red Battlemage: C5<br>Knight: B15<br>Monk: M11<br>Time Battlemage: B14<br>Foebreaker: O11<br>Archer: F13<br>Black Mage: P17<br>Bushi: H15<br>Shikari: O8
</td>
<td style="text-align:left"><a href="/wiki/Germinas_Boots_(Final_Fantasy_XII)" title="Germinas Boots (Final Fantasy XII)">Germinas Boots</a>, <a href="/wiki/Ring_of_Renewal_(Final_Fantasy_XII)" title="Ring of Renewal (Final Fantasy XII)">Ring of Renewal</a>
</td></tr>
<tr id="Ribbon-int">
<th><span id="Ribbon" class="attach">Ribbon</span>
</th>
<td>Accessory
</td>
<td>215
</td>
<td style="text-align:right">White Mage: O3<br>Uhlan: K2<br>Machinist: Q14<br>Red Battlemage: C6<br>Knight: A15<br>Monk: N12<br>Time Battlemage: B15<br>Foebreaker: C15<br>Archer: G4<br>Black Mage: E14<br>Bushi: G14<br>Shikari: P9
</td>
<td style="text-align:left"><a href="/wiki/Ribbon_(Final_Fantasy_XII)" title="Ribbon (Final Fantasy XII)">Ribbon</a>
</td></tr>
<tr id="Shields_1-int">
<th><span id="Shields_1" class="attach">Shields 1</span>
</th>
<td>Armor
</td>
<td>15
</td>
<td style="text-align:right">Red Battlemage: I10<br>Knight: E7<br>Foebreaker: G7
</td>
<td style="text-align:left"><a href="/wiki/Leather_Shield_(Final_Fantasy_XII)" title="Leather Shield (Final Fantasy XII)">Leather Shield</a>, <a href="/wiki/Buckler_(Final_Fantasy_XII)" title="Buckler (Final Fantasy XII)">Buckler</a>
</td></tr>
<tr id="Shields_2-int">
<th><span id="Shields_2" class="attach">Shields 2</span>
</th>
<td>Armor
</td>
<td>20
</td>
<td style="text-align:right">Red Battlemage: K9<br>Knight: E5<br>Foebreaker: G8<br>Shikari: I7
</td>
<td style="text-align:left"><a href="/wiki/Bronze_Shield_(Final_Fantasy_XII)" title="Bronze Shield (Final Fantasy XII)">Bronze Shield</a>, <a href="/wiki/Round_Shield_(Final_Fantasy_XII)" title="Round Shield (Final Fantasy XII)">Round Shield</a>
</td></tr>
<tr id="Shields_3-int">
<th><span id="Shields_3" class="attach">Shields 3</span>
</th>
<td>Armor
</td>
<td>25
</td>
<td style="text-align:right">Red Battlemage: M9<br>Knight: F4<br>Foebreaker: G9<br>Shikari: K7
</td>
<td style="text-align:left"><a href="/wiki/Golden_Shield_(Final_Fantasy_XII)" title="Golden Shield (Final Fantasy XII)">Golden Shield</a>, <a href="/wiki/Ice_Shield_(Final_Fantasy_XII)" title="Ice Shield (Final Fantasy XII)">Ice Shield</a>, <a href="/wiki/Flame_Shield_(Final_Fantasy_XII)" title="Flame Shield (Final Fantasy XII)">Flame Shield</a>
</td></tr>
<tr id="Shields_4-int">
<th><span id="Shields_4" class="attach">Shields 4</span>
</th>
<td>Armor
</td>
<td>30
</td>
<td style="text-align:right">Red Battlemage: P10<br>Knight: H4<br>Foebreaker: G10<br>Shikari: L8
</td>
<td style="text-align:left"><a href="/wiki/Diamond_Shield_(Final_Fantasy_XII)" title="Diamond Shield (Final Fantasy XII)">Diamond Shield</a>, <a href="/wiki/Platinum_Shield_(Final_Fantasy_XII)" title="Platinum Shield (Final Fantasy XII)">Platinum Shield</a>, <a href="/wiki/Dragon_Shield_(Final_Fantasy_XII)" title="Dragon Shield (Final Fantasy XII)">Dragon Shield</a>
</td></tr>
<tr id="Shields_5-int">
<th><span id="Shields_5" class="attach">Shields 5</span>
</th>
<td>Armor
</td>
<td>35
</td>
<td style="text-align:right">Red Battlemage: P11<br>Knight: J4<br>Foebreaker: G11<br>Shikari: M7
</td>
<td style="text-align:left"><a href="/wiki/Crystal_Shield_(Final_Fantasy_XII)" title="Crystal Shield (Final Fantasy XII)">Crystal Shield</a>, <a href="/wiki/Kaiser_Shield_(Final_Fantasy_XII)" title="Kaiser Shield (Final Fantasy XII)">Kaiser Shield</a>
</td></tr>
<tr id="Shields_6-int">
<th><span id="Shields_6" class="attach">Shields 6</span>
</th>
<td>Armor
</td>
<td>40
</td>
<td style="text-align:right">Red Battlemage: P12<br>Knight: K5<br>Foebreaker: G12<br>Shikari: M5
</td>
<td style="text-align:left"><a href="/wiki/Aegis_Shield_(Final_Fantasy_XII)" title="Aegis Shield (Final Fantasy XII)">Aegis Shield</a>, <a href="/wiki/Demon_Shield_(Final_Fantasy_XII)" title="Demon Shield (Final Fantasy XII)">Demon Shield</a>
</td></tr>
<tr id="Shields_7-int">
<th><span id="Shields_7" class="attach">Shields 7</span>
</th>
<td>Armor
</td>
<td>65
</td>
<td style="text-align:right">Red Battlemage: P13<br>Knight: K7<br>Foebreaker: G13<br>Shikari: N4
</td>
<td style="text-align:left"><a href="/wiki/Venetian_Shield_(Final_Fantasy_XII)" title="Venetian Shield (Final Fantasy XII)">Venetian Shield</a>
</td></tr>
<tr id="Shell_Shield-int">
<th><span id="Shell_Shield" class="attach">Shell Shield</span>
</th>
<td>Armor
</td>
<td>90
</td>
<td style="text-align:right">Red Battlemage: P14<br>Knight: M12<br>Foebreaker: C3
</td>
<td style="text-align:left"><a href="/wiki/Shell_Shield_(Final_Fantasy_XII)" title="Shell Shield (Final Fantasy XII)">Shell Shield</a>
</td></tr>
<tr id="Ensanguined_Shield-int">
<th><span id="Ensanguined_Shield" class="attach">Ensanguined Shield</span>
</th>
<td>Armor
</td>
<td>100
</td>
<td style="text-align:right">Red Battlemage: E14<br>Knight: L14<br>Foebreaker: D13
</td>
<td style="text-align:left"><a href="/wiki/Ensanguined_Shield_(Final_Fantasy_XII)" title="Ensanguined Shield (Final Fantasy XII)">Ensanguined Shield</a>
</td></tr>
<tr id="Zodiac_Escutcheon-int">
<th><span id="Zodiac_Escutcheon" class="attach">Zodiac Escutcheon</span>
</th>
<td>Armor
</td>
<td>235
</td>
<td style="text-align:right">Red Battlemage: E15<br>Knight: N14<br>Foebreaker: D15
</td>
<td style="text-align:left"><a href="/wiki/Zodiac_Escutcheon_(Final_Fantasy_XII)" title="Zodiac Escutcheon (Final Fantasy XII)">Zodiac Escutcheon</a>
</td></tr>
<tr id="Light_Armor_1-int">
<th><span id="Light_Armor_1" class="attach">Light Armor 1</span>
</th>
<td>Armor
</td>
<td>10
</td>
<td style="text-align:right">Machinist: H4<br>Monk: G3<br>Archer: K10<br>Shikari: G8
</td>
<td style="text-align:left"><a href="/wiki/Leather_Cap_(Final_Fantasy_XII)" title="Leather Cap (Final Fantasy XII)">Leather Cap</a>, <a href="/wiki/Leather_Clothing_(Final_Fantasy_XII)" title="Leather Clothing (Final Fantasy XII)">Leather Clothing</a>
</td></tr>
<tr id="Light_Armor_2-int">
<th><span id="Light_Armor_2" class="attach">Light Armor 2</span>
</th>
<td>Armor
</td>
<td>15
</td>
<td style="text-align:right">Machinist: I4<br>Monk: F3<br>Archer: K11<br>Shikari: G7
</td>
<td style="text-align:left"><a href="/wiki/Headgear_(Final_Fantasy_XII)" title="Headgear (Final Fantasy XII)">Headgear</a>, <a href="/wiki/Headguard_(Final_Fantasy_XII)" title="Headguard (Final Fantasy XII)">Headguard</a>, <a href="/wiki/Chromed_Leathers" title="Chromed Leathers">Chromed Leathers</a>, <a href="/wiki/Leather_Breastplate_(Final_Fantasy_XII)" title="Leather Breastplate (Final Fantasy XII)">Leather Breastplate</a>
</td></tr>
<tr id="Light_Armor_3-int">
<th><span id="Light_Armor_3" class="attach">Light Armor 3</span>
</th>
<td>Armor
</td>
<td>20
</td>
<td style="text-align:right">Machinist: J4<br>Monk: E3<br>Archer: K12<br>Shikari: H8
</td>
<td style="text-align:left"><a href="/wiki/Leather_Headgear_(Final_Fantasy_XII)" title="Leather Headgear (Final Fantasy XII)">Leather Headgear</a>, <a href="/wiki/Horned_Hat_(Final_Fantasy_XII)" title="Horned Hat (Final Fantasy XII)">Horned Hat</a>, <a href="/wiki/Bronze_Chestplate_(Final_Fantasy_XII)" title="Bronze Chestplate (Final Fantasy XII)">Bronze Chestplate</a>, <a href="/wiki/Ringmail_(Final_Fantasy_XII)" title="Ringmail (Final Fantasy XII)">Ringmail</a>
</td></tr>
<tr id="Light_Armor_4-int">
<th><span id="Light_Armor_4" class="attach">Light Armor 4</span>
</th>
<td>Armor
</td>
<td>25
</td>
<td style="text-align:right">Machinist: L4<br>Monk: D3<br>Archer: K13<br>Shikari: I8
</td>
<td style="text-align:left"><a href="/wiki/Balaclava_(Final_Fantasy_XII)" title="Balaclava (Final Fantasy XII)">Balaclava</a>, <a href="/wiki/Soldier%27s_Cap" title="Soldier's Cap">Soldier's Cap</a>, <a href="/wiki/Windbreaker_(Final_Fantasy_XII)" title="Windbreaker (Final Fantasy XII)">Windbreaker</a>, <a href="/wiki/Heavy_Coat_(Final_Fantasy_XII)" title="Heavy Coat (Final Fantasy XII)">Heavy Coat</a>
</td></tr>
<tr id="Light_Armor_5-int">
<th><span id="Light_Armor_5" class="attach">Light Armor 5</span>
</th>
<td>Armor
</td>
<td>30
</td>
<td style="text-align:right">Machinist: M4<br>Monk: D4<br>Archer: K14<br>Shikari: J7
</td>
<td style="text-align:left"><a href="/wiki/Green_Beret_(Final_Fantasy_XII)" title="Green Beret (Final Fantasy XII)">Green Beret</a>, <a href="/wiki/Red_Cap_(Final_Fantasy_XII)" title="Red Cap (Final Fantasy XII)">Red Cap</a>, <a href="/wiki/Survival_Vest_(Final_Fantasy_XII)" title="Survival Vest (Final Fantasy XII)">Survival Vest</a>, <a href="/wiki/Brigandine_(Final_Fantasy_XII)" title="Brigandine (Final Fantasy XII)">Brigandine</a>
</td></tr>
<tr id="Light_Armor_6-int">
<th><span id="Light_Armor_6" class="attach">Light Armor 6</span>
</th>
<td>Armor
</td>
<td>40
</td>
<td style="text-align:right">Machinist: M6<br>Monk: D5<br>Archer: K16<br>Shikari: K8
</td>
<td style="text-align:left"><a href="/wiki/Headband_(Final_Fantasy_XII)" title="Headband (Final Fantasy XII)">Headband</a>, <a href="/wiki/Pirate_Hat_(Final_Fantasy_XII)" title="Pirate Hat (Final Fantasy XII)">Pirate Hat</a>, <a href="/wiki/Jujitsu_Gi_(Final_Fantasy_XII)" title="Jujitsu Gi (Final Fantasy XII)">Jujitsu Gi</a>, <a href="/wiki/Viking_Coat_(Final_Fantasy_XII)" title="Viking Coat (Final Fantasy XII)">Viking Coat</a>
</td></tr>
<tr id="Light_Armor_7-int">
<th><span id="Light_Armor_7" class="attach">Light Armor 7</span>
</th>
<td>Armor
</td>
<td>50
</td>
<td style="text-align:right">Machinist: M7<br>Monk: D6<br>Archer: J15<br>Shikari: L7
</td>
<td style="text-align:left"><a href="/wiki/Goggle_Mask_(Final_Fantasy_XII)" title="Goggle Mask (Final Fantasy XII)">Goggle Mask</a>, <a href="/wiki/Adamant_Hat_(Final_Fantasy_XII)" title="Adamant Hat (Final Fantasy XII)">Adamant Hat</a>, <a href="/wiki/Metal_Jerkin_(Final_Fantasy_XII)" title="Metal Jerkin (Final Fantasy XII)">Metal Jerkin</a>, <a href="/wiki/Adamant_Vest_(Final_Fantasy_XII)" title="Adamant Vest (Final Fantasy XII)">Adamant Vest</a>
</td></tr>
<tr id="Light_Armor_8-int">
<th><span id="Light_Armor_8" class="attach">Light Armor 8</span>
</th>
<td>Armor
</td>
<td>60
</td>
<td style="text-align:right">Machinist: M8<br>Monk: D7<br>Archer: I15<br>Shikari: M6
</td>
<td style="text-align:left"><a href="/wiki/Officer%27s_Hat_(Final_Fantasy_XII)" title="Officer's Hat (Final Fantasy XII)">Officer's Hat</a>, <a href="/wiki/Chakra_Band_(Final_Fantasy_XII)" title="Chakra Band (Final Fantasy XII)">Chakra Band</a>, <a href="/wiki/Barrel_Coat" class="mw-disambig" title="Barrel Coat">Barrel Coat</a>, <a href="/wiki/Power_Vest_(Final_Fantasy_XII)" title="Power Vest (Final Fantasy XII)">Power Vest</a>
</td></tr>
<tr id="Light_Armor_9-int">
<th><span id="Light_Armor_9" class="attach">Light Armor 9</span>
</th>
<td>Armor
</td>
<td>70
</td>
<td style="text-align:right">Machinist: M10<br>Monk: D8<br>Archer: H15<br>Shikari: L5
</td>
<td style="text-align:left"><a href="/wiki/Thief%27s_Cap_(Final_Fantasy_XII)" title="Thief's Cap (Final Fantasy XII)">Thief's Cap</a>, <a href="/wiki/Gigas_Hat_(Final_Fantasy_XII)" title="Gigas Hat (Final Fantasy XII)">Gigas Hat</a>, <a href="/wiki/Ninja_Gear_(Final_Fantasy_XII)" title="Ninja Gear (Final Fantasy XII)">Ninja Gear</a>, <a href="/wiki/Gigas_Chestplate_(Final_Fantasy_XII)" title="Gigas Chestplate (Final Fantasy XII)">Gigas Chestplate</a>
</td></tr>
<tr id="Light_Armor_10-int">
<th><span id="Light_Armor_10" class="attach">Light Armor 10</span>
</th>
<td>Armor
</td>
<td>75
</td>
<td style="text-align:right">Machinist: M11<br>Monk: D9<br>Archer: G15<br>Shikari: L3
</td>
<td style="text-align:left"><a href="/wiki/Chaperon" class="mw-disambig" title="Chaperon">Chaperon</a>, <a href="/wiki/Minerva_Bustier_(Final_Fantasy_XII)" title="Minerva Bustier (Final Fantasy XII)">Minerva Bustier</a>
</td></tr>
<tr id="Light_Armor_11-int">
<th><span id="Light_Armor_11" class="attach">Light Armor 11</span>
</th>
<td>Armor
</td>
<td>80
</td>
<td style="text-align:right">Machinist: M12<br>Monk: D10<br>Archer: G16<br>Shikari: M4
</td>
<td style="text-align:left"><a href="/wiki/Crown_of_Laurels_(Final_Fantasy_XII)" title="Crown of Laurels (Final Fantasy XII)">Crown of Laurels</a>, <a href="/wiki/Rubber_Suit_(Final_Fantasy_XII)" title="Rubber Suit (Final Fantasy XII)">Rubber Suit</a>
</td></tr>
<tr id="Light_Armor_12-int">
<th><span id="Light_Armor_12" class="attach">Light Armor 12</span>
</th>
<td>Armor
</td>
<td>90
</td>
<td style="text-align:right">Machinist: M13<br>Monk: D11<br>Archer: F16<br>Shikari: N3
</td>
<td style="text-align:left"><a href="/wiki/Renewing_Morion_(Final_Fantasy_XII)" title="Renewing Morion (Final Fantasy XII)">Renewing Morion</a>, <a href="/wiki/Mirage_Vest_(Final_Fantasy_XII)" title="Mirage Vest (Final Fantasy XII)">Mirage Vest</a>
</td></tr>
<tr id="Light_Armor_13-int">
<th><span id="Light_Armor_13" class="attach">Light Armor 13</span>
</th>
<td>Armor
</td>
<td>110
</td>
<td style="text-align:right">Machinist: N13<br>Monk: D12<br>Archer: F17<br>Shikari: O4
</td>
<td style="text-align:left"><a href="/wiki/Dueling_Mask_(Final_Fantasy_XII)" title="Dueling Mask (Final Fantasy XII)">Dueling Mask</a>, <a href="/wiki/Brave_Suit_(Final_Fantasy_XII)" title="Brave Suit (Final Fantasy XII)">Brave Suit</a>
</td></tr>
<tr id="Heavy_Armor_1-int">
<th><span id="Heavy_Armor_1" class="attach">Heavy Armor 1</span>
</th>
<td>Armor
</td>
<td>25
</td>
<td style="text-align:right">Uhlan: C11<br>Knight: D9<br>Time Battlemage: K9<br>Foebreaker: H5
</td>
<td style="text-align:left"><a href="/wiki/Leather_Helm_(Final_Fantasy_XII)" title="Leather Helm (Final Fantasy XII)">Leather Helm</a>, <a href="/wiki/Bronze_Helm_(Final_Fantasy_XII)" title="Bronze Helm (Final Fantasy XII)">Bronze Helm</a>, <a href="/wiki/Leather_Armor_(Final_Fantasy_XII)" title="Leather Armor (Final Fantasy XII)">Leather Armor</a>, <a href="/wiki/Bronze_Armor_(Final_Fantasy_XII)" title="Bronze Armor (Final Fantasy XII)">Bronze Armor</a>
</td></tr>
<tr id="Heavy_Armor_2-int">
<th><span id="Heavy_Armor_2" class="attach">Heavy Armor 2</span>
</th>
<td>Armor
</td>
<td>30
</td>
<td style="text-align:right">Uhlan: C10<br>Knight: D7<br>Time Battlemage: K7<br>Foebreaker: G5
</td>
<td style="text-align:left"><a href="/wiki/Sallet_(Final_Fantasy_XII)" title="Sallet (Final Fantasy XII)">Sallet</a>, <a href="/wiki/Iron_Helm_(Final_Fantasy_XII)" title="Iron Helm (Final Fantasy XII)">Iron Helm</a>, <a href="/wiki/Scale_Armor_(Final_Fantasy_XII)" title="Scale Armor (Final Fantasy XII)">Scale Armor</a>, <a href="/wiki/Iron_Armor_(Final_Fantasy_XII)" title="Iron Armor (Final Fantasy XII)">Iron Armor</a>
</td></tr>
<tr id="Heavy_Armor_3-int">
<th><span id="Heavy_Armor_3" class="attach">Heavy Armor 3</span>
</th>
<td>Armor
</td>
<td>35
</td>
<td style="text-align:right">Uhlan: C9<br>Knight: D5<br>Time Battlemage: K6<br>Foebreaker: F5
</td>
<td style="text-align:left"><a href="/wiki/Barbut_(Final_Fantasy_XII)" title="Barbut (Final Fantasy XII)">Barbut</a>, <a href="/wiki/Winged_Helm_(Final_Fantasy_XII)" title="Winged Helm (Final Fantasy XII)">Winged Helm</a>, <a href="/wiki/Linen_Cuirass_(Final_Fantasy_XII)" title="Linen Cuirass (Final Fantasy XII)">Linen Cuirass</a>, <a href="/wiki/Chainmail_(Final_Fantasy_XII)" title="Chainmail (Final Fantasy XII)">Chainmail</a>
</td></tr>
<tr id="Heavy_Armor_4-int">
<th><span id="Heavy_Armor_4" class="attach">Heavy Armor 4</span>
</th>
<td>Armor
</td>
<td>40
</td>
<td style="text-align:right">Uhlan: C8<br>Knight: D3<br>Time Battlemage: K4<br>Foebreaker: E5
</td>
<td style="text-align:left"><a href="/wiki/Golden_Helm_(Final_Fantasy_XII)" title="Golden Helm (Final Fantasy XII)">Golden Helm</a>, <a href="/wiki/Burgonet_(Final_Fantasy_XII)" title="Burgonet (Final Fantasy XII)">Burgonet</a>, <a href="/wiki/Golden_Armor_(Final_Fantasy_XII)" title="Golden Armor (Final Fantasy XII)">Golden Armor</a>, <a href="/wiki/Shielded_Armor_(Final_Fantasy_XII)" title="Shielded Armor (Final Fantasy XII)">Shielded Armor</a>
</td></tr>
<tr id="Heavy_Armor_5-int">
<th><span id="Heavy_Armor_5" class="attach">Heavy Armor 5</span>
</th>
<td>Armor
</td>
<td>50
</td>
<td style="text-align:right">Uhlan: D8<br>Knight: F3<br>Time Battlemage: I4<br>Foebreaker: D5
</td>
<td style="text-align:left"><a href="/wiki/Close_Helmet_(Final_Fantasy_XII)" title="Close Helmet (Final Fantasy XII)">Close Helmet</a>, <a href="/wiki/Bone_Helm_(Final_Fantasy_XII)" title="Bone Helm (Final Fantasy XII)">Bone Helm</a>, <a href="/wiki/Demon_Mail_(Final_Fantasy_XII)" title="Demon Mail (Final Fantasy XII)">Demon Mail</a>, <a href="/wiki/Bone_Mail_(Final_Fantasy_XII)" title="Bone Mail (Final Fantasy XII)">Bone Mail</a>
</td></tr>
<tr id="Heavy_Armor_6-int">
<th><span id="Heavy_Armor_6" class="attach">Heavy Armor 6</span>
</th>
<td>Armor
</td>
<td>55
</td>
<td style="text-align:right">Uhlan: D7<br>Knight: H3<br>Time Battlemage: F4<br>Foebreaker: C5
</td>
<td style="text-align:left"><a href="/wiki/Diamond_Helm_(Final_Fantasy_XII)" title="Diamond Helm (Final Fantasy XII)">Diamond Helm</a>, <a href="/wiki/Diamond_Armor_(Final_Fantasy_XII)" title="Diamond Armor (Final Fantasy XII)">Diamond Armor</a>
</td></tr>
<tr id="Heavy_Armor_7-int">
<th><span id="Heavy_Armor_7" class="attach">Heavy Armor 7</span>
</th>
<td>Armor
</td>
<td>60
</td>
<td style="text-align:right">Uhlan: D6<br>Knight: J3<br>Time Battlemage: F6<br>Foebreaker: C6<br>Black Mage: R14*
</td>
<td style="text-align:left"><a href="/wiki/Steel_Mask_(Final_Fantasy_XII)" title="Steel Mask (Final Fantasy XII)">Steel Mask</a>, <a href="/wiki/Mirror_Mail_(Final_Fantasy_XII)" title="Mirror Mail (Final Fantasy XII)">Mirror Mail</a>
</td></tr>
<tr id="Heavy_Armor_8-int">
<th><span id="Heavy_Armor_8" class="attach">Heavy Armor 8</span>
</th>
<td>Armor
</td>
<td>65
</td>
<td style="text-align:right">Uhlan: D5<br>Red Battlemage: O3*<br>Knight: L3<br>Time Battlemage: F7<br>Foebreaker: C7<br>Black Mage: O19*
</td>
<td style="text-align:left"><a href="/wiki/Platinum_Helm_(Final_Fantasy_XII)" title="Platinum Helm (Final Fantasy XII)">Platinum Helm</a>, <a href="/wiki/Platinum_Armor_(Final_Fantasy_XII)" title="Platinum Armor (Final Fantasy XII)">Platinum Armor</a>
</td></tr>
<tr id="Heavy_Armor_9-int">
<th><span id="Heavy_Armor_9" class="attach">Heavy Armor 9</span>
</th>
<td>Armor
</td>
<td>70
</td>
<td style="text-align:right">Uhlan: D4<br>Red Battlemage: O2*<br>Knight: L5<br>Time Battlemage: F9<br>Foebreaker: C8<br>Black Mage: I17*<br>Bushi: E18*
</td>
<td style="text-align:left"><a href="/wiki/Giant%27s_Helmet_(Final_Fantasy_XII)" title="Giant's Helmet (Final Fantasy XII)">Giant's Helmet</a>, <a href="/wiki/Carabineer_Mail_(Final_Fantasy_XII)" title="Carabineer Mail (Final Fantasy XII)">Carabineer Mail</a>
</td></tr>
<tr id="Heavy_Armor_10-int">
<th><span id="Heavy_Armor_10" class="attach">Heavy Armor 10</span>
</th>
<td>Armor
</td>
<td>80
</td>
<td style="text-align:right">Uhlan: D3<br>Red Battlemage: P2*<br>Knight: L8<br>Time Battlemage: F10<br>Foebreaker: C9<br>Archer: I19*<br>Bushi: D18*
</td>
<td style="text-align:left"><a href="/wiki/Dragon_Helm_(Final_Fantasy_XII)" title="Dragon Helm (Final Fantasy XII)">Dragon Helm</a>, <a href="/wiki/Dragon_Mail_(Final_Fantasy_XII)" title="Dragon Mail (Final Fantasy XII)">Dragon Mail</a>
</td></tr>
<tr id="Heavy_Armor_11-int">
<th><span id="Heavy_Armor_11" class="attach">Heavy Armor 11</span>
</th>
<td>Armor
</td>
<td>90
</td>
<td style="text-align:right">Uhlan: C3<br>Knight: M11<br>Time Battlemage: D11<br>Foebreaker: C10<br>Archer: H19*<br>Bushi: D19*
</td>
<td style="text-align:left"><a href="/wiki/Magepower_Shishak_(Final_Fantasy_XII)" title="Magepower Shishak (Final Fantasy XII)">Magepower Shishak</a>, <a href="/wiki/Maximillian_(Final_Fantasy_XII)" title="Maximillian (Final Fantasy XII)">Maximillian</a>
</td></tr>
<tr id="Heavy_Armor_12-int">
<th><span id="Heavy_Armor_12" class="attach">Heavy Armor 12</span>
</th>
<td>Armor
</td>
<td>110
</td>
<td style="text-align:right">Uhlan: C2<br>Knight: O11<br>Time Battlemage: C10<br>Foebreaker: C11<br>Archer: G19*
</td>
<td style="text-align:left"><a href="/wiki/Grand_Helm_(Final_Fantasy_XII)" title="Grand Helm (Final Fantasy XII)">Grand Helm</a>, <a href="/wiki/Grand_Armor_(Final_Fantasy_XII)" title="Grand Armor (Final Fantasy XII)">Grand Armor</a>
</td></tr>
<tr id="Mystic_Armor_1-int">
<th><span id="Mystic_Armor_1" class="attach">Mystic Armor 1</span>
</th>
<td>Armor
</td>
<td>10
</td>
<td style="text-align:right">White Mage: H11<br>Red Battlemage: H7<br>Black Mage: H7<br>Bushi: I9
</td>
<td style="text-align:left"><a href="/wiki/Cotton_Cap_(Final_Fantasy_XII)" title="Cotton Cap (Final Fantasy XII)">Cotton Cap</a>, <a href="/wiki/Magick_Curch" title="Magick Curch">Magick Curch</a>, <a href="/wiki/Cotton_Shirt_(Final_Fantasy_XII)" title="Cotton Shirt (Final Fantasy XII)">Cotton Shirt</a>, <a href="/wiki/Light_Woven_Shirt" class="mw-disambig" title="Light Woven Shirt">Light Woven Shirt</a>
</td></tr>
<tr id="Mystic_Armor_2-int">
<th><span id="Mystic_Armor_2" class="attach">Mystic Armor 2</span>
</th>
<td>Armor
</td>
<td>15
</td>
<td style="text-align:right">White Mage: H10<br>Red Battlemage: H9<br>Black Mage: H8<br>Bushi: I10
</td>
<td style="text-align:left"><a href="/wiki/Pointy_Hat_(Final_Fantasy_XII)" title="Pointy Hat (Final Fantasy XII)">Pointy Hat</a>, <a href="/wiki/Topkapi_Hat" title="Topkapi Hat">Topkapi Hat</a>, <a href="/wiki/Silken_Shirt_(Final_Fantasy_XII)" title="Silken Shirt (Final Fantasy XII)">Silken Shirt</a>, <a href="/wiki/Kilimweave_Shirt_(Final_Fantasy_XII)" title="Kilimweave Shirt (Final Fantasy XII)">Kilimweave Shirt</a>
</td></tr>
<tr id="Mystic_Armor_3-int">
<th><span id="Mystic_Armor_3" class="attach">Mystic Armor 3</span>
</th>
<td>Armor
</td>
<td>20
</td>
<td style="text-align:right">White Mage: H9<br>Red Battlemage: I9<br>Black Mage: H10<br>Bushi: H10
</td>
<td style="text-align:left"><a href="/wiki/Calot_Hat" title="Calot Hat">Calot Hat</a>, <a href="/wiki/Wizard%27s_Hat_(Final_Fantasy_XII)" title="Wizard's Hat (Final Fantasy XII)">Wizard's Hat</a>, <a href="/wiki/Shepherd%27s_Bolero_(Final_Fantasy_XII)" title="Shepherd's Bolero (Final Fantasy XII)">Shepherd's Bolero</a>, <a href="/wiki/Wizard%27s_Robes_(Final_Fantasy_XII)" title="Wizard's Robes (Final Fantasy XII)">Wizard's Robes</a>
</td></tr>
<tr id="Mystic_Armor_4-int">
<th><span id="Mystic_Armor_4" class="attach">Mystic Armor 4</span>
</th>
<td>Armor
</td>
<td>25
</td>
<td style="text-align:right">White Mage: H8<br>Red Battlemage: J9<br>Black Mage: H11<br>Bushi: H11
</td>
<td style="text-align:left"><a href="/wiki/Lambent_Hat_(Final_Fantasy_XII)" title="Lambent Hat (Final Fantasy XII)">Lambent Hat</a>, <a href="/wiki/Feathered_Cap_(Final_Fantasy_XII)" title="Feathered Cap (Final Fantasy XII)">Feathered Cap</a>, <a href="/wiki/Chanter%27s_Djellaba_(Final_Fantasy_XII)" title="Chanter's Djellaba (Final Fantasy XII)">Chanter's Djellaba</a>, <a href="/wiki/Traveler%27s_Vestment_(Final_Fantasy_XII)" title="Traveler's Vestment (Final Fantasy XII)">Traveler's Vestment</a>
</td></tr>
<tr id="Mystic_Armor_5-int">
<th><span id="Mystic_Armor_5" class="attach">Mystic Armor 5</span>
</th>
<td>Armor
</td>
<td>30
</td>
<td style="text-align:right">White Mage: H7<br>Red Battlemage: L10<br>Black Mage: F11<br>Bushi: G10
</td>
<td style="text-align:left"><a href="/wiki/Mage%27s_Hat_(Final_Fantasy_XII)" title="Mage's Hat (Final Fantasy XII)">Mage's Hat</a>, <a href="/wiki/Lamia%27s_Tiara_(Final_Fantasy_XII)" title="Lamia's Tiara (Final Fantasy XII)">Lamia's Tiara</a>, <a href="/wiki/Mage%27s_Habit_(Final_Fantasy_XII)" title="Mage's Habit (Final Fantasy XII)">Mage's Habit</a>, <a href="/wiki/Enchanter%27s_Habit" title="Enchanter's Habit">Enchanter's Habit</a>
</td></tr>
<tr id="Mystic_Armor_6-int">
<th><span id="Mystic_Armor_6" class="attach">Mystic Armor 6</span>
</th>
<td>Armor
</td>
<td>40
</td>
<td style="text-align:right">White Mage: H6<br>Red Battlemage: M10<br>Black Mage: E11<br>Bushi: G11
</td>
<td style="text-align:left"><a href="/wiki/Sorcerer%27s_Hat" title="Sorcerer's Hat">Sorcerer's Hat</a>, <a href="/wiki/Black_Cowl_(Final_Fantasy_XII)" title="Black Cowl (Final Fantasy XII)">Black Cowl</a>, <a href="/wiki/Sorcerer%27s_Habit" class="mw-redirect" title="Sorcerer's Habit">Sorcerer's Habit</a>, <a href="/wiki/Black_Garb_(Final_Fantasy_XII)" title="Black Garb (Final Fantasy XII)">Black Garb</a>
</td></tr>
<tr id="Mystic_Armor_7-int">
<th><span id="Mystic_Armor_7" class="attach">Mystic Armor 7</span>
</th>
<td>Armor
</td>
<td>50
</td>
<td style="text-align:right">White Mage: G6<br>Red Battlemage: N10<br>Black Mage: E9<br>Bushi: F10
</td>
<td style="text-align:left"><a href="/wiki/Astrakhan_Hat_(Final_Fantasy_XII)" title="Astrakhan Hat (Final Fantasy XII)">Astrakhan Hat</a>, <a href="/wiki/Gaia_Hat_(Final_Fantasy_XII)" title="Gaia Hat (Final Fantasy XII)">Gaia Hat</a>, <a href="/wiki/Carmagnole_(Final_Fantasy_XII)" title="Carmagnole (Final Fantasy XII)">Carmagnole</a>, <a href="/wiki/Maduin_Gear_(Final_Fantasy_XII)" title="Maduin Gear (Final Fantasy XII)">Maduin Gear</a>
</td></tr>
<tr id="Mystic_Armor_8-int">
<th><span id="Mystic_Armor_8" class="attach">Mystic Armor 8</span>
</th>
<td>Armor
</td>
<td>60
</td>
<td style="text-align:right">White Mage: F6<br>Red Battlemage: O10<br>Black Mage: E8<br>Bushi: F11
</td>
<td style="text-align:left"><a href="/wiki/Hypnocrown_(Final_Fantasy_XII)" title="Hypnocrown (Final Fantasy XII)">Hypnocrown</a>, <a href="/wiki/Gold_Hairpin_(Final_Fantasy_XII)" title="Gold Hairpin (Final Fantasy XII)">Gold Hairpin</a>, <a href="/wiki/Jade_Gown" class="mw-disambig" title="Jade Gown">Jade Gown</a>, <a href="/wiki/Gaia_Gear_(Final_Fantasy_XII)" title="Gaia Gear (Final Fantasy XII)">Gaia Gear</a>
</td></tr>
<tr id="Mystic_Armor_9-int">
<th><span id="Mystic_Armor_9" class="attach">Mystic Armor 9</span>
</th>
<td>Armor
</td>
<td>70
</td>
<td style="text-align:right">White Mage: E6<br>Red Battlemage: O11<br>Black Mage: E6<br>Bushi: E10
</td>
<td style="text-align:left"><a href="/wiki/Celebrant%27s_Miter_(Final_Fantasy_XII)" title="Celebrant's Miter (Final Fantasy XII)">Celebrant's Miter</a>, <a href="/wiki/Cleric%27s_Robes_(Final_Fantasy_XII)" title="Cleric's Robes (Final Fantasy XII)">Cleric's Robes</a>
</td></tr>
<tr id="Mystic_Armor_10-int">
<th><span id="Mystic_Armor_10" class="attach">Mystic Armor 10</span>
</th>
<td>Armor
</td>
<td>75
</td>
<td style="text-align:right">White Mage: D6<br>Red Battlemage: O12<br>Black Mage: E5<br>Bushi: E11
</td>
<td style="text-align:left"><a href="/wiki/Black_Mask_(Final_Fantasy_XII)" title="Black Mask (Final Fantasy XII)">Black Mask</a>, <a href="/wiki/Black_Robes_(Final_Fantasy_XII)" title="Black Robes (Final Fantasy XII)">Black Robes</a>
</td></tr>
<tr id="Mystic_Armor_11-int">
<th><span id="Mystic_Armor_11" class="attach">Mystic Armor 11</span>
</th>
<td>Armor
</td>
<td>80
</td>
<td style="text-align:right">White Mage: C6<br>Red Battlemage: O13<br>Black Mage: D4<br>Bushi: D11
</td>
<td style="text-align:left"><a href="/wiki/White_Mask_(Final_Fantasy_XII)" title="White Mask (Final Fantasy XII)">White Mask</a>, <a href="/wiki/White_Robes_(Final_Fantasy_XII)" title="White Robes (Final Fantasy XII)">White Robes</a>
</td></tr>
<tr id="Mystic_Armor_12-int">
<th><span id="Mystic_Armor_12" class="attach">Mystic Armor 12</span>
</th>
<td>Armor
</td>
<td>90
</td>
<td style="text-align:right">White Mage: C5<br>Red Battlemage: O14<br>Black Mage: E3<br>Bushi: D12
</td>
<td style="text-align:left"><a href="/wiki/Golden_Skullcap_(Final_Fantasy_XII)" title="Golden Skullcap (Final Fantasy XII)">Golden Skullcap</a>, <a href="/wiki/Glimmering_Robes_(Final_Fantasy_XII)" title="Glimmering Robes (Final Fantasy XII)">Glimmering Robes</a>
</td></tr>
<tr id="Mystic_Armor_13-int">
<th><span id="Mystic_Armor_13" class="attach">Mystic Armor 13</span>
</th>
<td>Armor
</td>
<td>110
</td>
<td style="text-align:right">White Mage: C4<br>Red Battlemage: O15<br>Black Mage: D3<br>Bushi: D13
</td>
<td style="text-align:left"><a href="/wiki/Circlet_(Final_Fantasy_XII)" title="Circlet (Final Fantasy XII)">Circlet</a>, <a href="/wiki/Lordly_Robes_(Final_Fantasy_XII)" title="Lordly Robes (Final Fantasy XII)">Lordly Robes</a>
</td></tr>
<tr>
<th><span id="Genji_Armor" class="attach">Genji Armor</span>
</th>
<td>Armor
</td>
<td>190
</td>
<td style="text-align:right">Knight: O13<br>Foebreaker: C12<br>Bushi: D14
</td>
<td style="text-align:left"><a href="/wiki/Genji_Shield_(Final_Fantasy_XII)" title="Genji Shield (Final Fantasy XII)">Genji Shield</a>, <a href="/wiki/Genji_Helm_(Final_Fantasy_XII)" title="Genji Helm (Final Fantasy XII)">Genji Helm</a>, <a href="/wiki/Genji_Armor_(Final_Fantasy_XII)" title="Genji Armor (Final Fantasy XII)">Genji Armor</a>, <a href="/wiki/Genji_Gloves_(Final_Fantasy_XII)" title="Genji Gloves (Final Fantasy XII)">Genji Gloves</a>
</td></tr>
<tr id="Swords_1-int">
<th><span id="Swords_1" class="attach">Swords 1</span>
</th>
<td>Weapon 1
</td>
<td>15
</td>
<td style="text-align:right">Knight: E8
</td>
<td style="text-align:left"><a href="/wiki/Broadsword_(Final_Fantasy_XII)" title="Broadsword (Final Fantasy XII)">Broadsword</a>
</td></tr>
<tr id="Swords_2-int">
<th><span id="Swords_2" class="attach">Swords 2</span>
</th>
<td>Weapon 1
</td>
<td>25
</td>
<td style="text-align:right">Knight: E6
</td>
<td style="text-align:left"><a href="/wiki/Longsword_(Final_Fantasy_XII)" title="Longsword (Final Fantasy XII)">Longsword</a>, <a href="/wiki/Iron_Sword_(Final_Fantasy_XII)" title="Iron Sword (Final Fantasy XII)">Iron Sword</a>
</td></tr>
<tr id="Swords_3-int">
<th><span id="Swords_3" class="attach">Swords 3</span>
</th>
<td>Weapon 1
</td>
<td>35
</td>
<td style="text-align:right">Knight: E4
</td>
<td style="text-align:left"><a href="/wiki/Zwill_Blade_(Final_Fantasy_XII)" title="Zwill Blade (Final Fantasy XII)">Zwill Blade</a>, <a href="/wiki/Ancient_Sword_(Final_Fantasy_XII)" title="Ancient Sword (Final Fantasy XII)">Ancient Sword</a>
</td></tr>
<tr id="Swords_4-int">
<th><span id="Swords_4" class="attach">Swords 4</span>
</th>
<td>Weapon 1
</td>
<td>50
</td>
<td style="text-align:right">Knight: G4
</td>
<td style="text-align:left"><a href="/wiki/Lohengrin_(Final_Fantasy_XII)" title="Lohengrin (Final Fantasy XII)">Lohengrin</a>, <a href="/wiki/Flametongue_(Final_Fantasy_XII)" title="Flametongue (Final Fantasy XII)">Flametongue</a>
</td></tr>
<tr id="Swords_5-int">
<th><span id="Swords_5" class="attach">Swords 5</span>
</th>
<td>Weapon 1
</td>
<td>55
</td>
<td style="text-align:right">Knight: I4
</td>
<td style="text-align:left"><a href="/wiki/Demonsbane_(Final_Fantasy_XII)" title="Demonsbane (Final Fantasy XII)">Demonsbane</a>, <a href="/wiki/Icebrand_(Final_Fantasy_XII)" title="Icebrand (Final Fantasy XII)">Icebrand</a>
</td></tr>
<tr id="Swords_6-int">
<th><span id="Swords_6" class="attach">Swords 6</span>
</th>
<td>Weapon 1
</td>
<td>60
</td>
<td style="text-align:right">Knight: K4
</td>
<td style="text-align:left"><a href="/wiki/Platinum_Sword_(Final_Fantasy_XII)" title="Platinum Sword (Final Fantasy XII)">Platinum Sword</a>, <a href="/wiki/Bastard_Sword_(Final_Fantasy_XII)" title="Bastard Sword (Final Fantasy XII)">Bastard Sword</a>
</td></tr>
<tr id="Swords_7-int">
<th><span id="Swords_7" class="attach">Swords 7</span>
</th>
<td>Weapon 1
</td>
<td>70
</td>
<td style="text-align:right">Knight: K6<br>Time Battlemage: G16*
</td>
<td style="text-align:left"><a href="/wiki/Diamond_Sword_(Final_Fantasy_XII)" title="Diamond Sword (Final Fantasy XII)">Diamond Sword</a>, <a href="/wiki/Runeblade_(Final_Fantasy_XII)" title="Runeblade (Final Fantasy XII)">Runeblade</a>
</td></tr>
<tr id="Swords_8-int">
<th><span id="Swords_8" class="attach">Swords 8</span>
</th>
<td>Weapon 1
</td>
<td>80
</td>
<td style="text-align:right">Knight: K8<br>Time Battlemage: G17*
</td>
<td style="text-align:left"><a href="/wiki/Deathbringer_(Final_Fantasy_XII)" title="Deathbringer (Final Fantasy XII)">Deathbringer</a>, <a href="/wiki/Stoneblade_(Final_Fantasy_XII)" title="Stoneblade (Final Fantasy XII)">Stoneblade</a>
</td></tr>
<tr id="Swords_9-int">
<th><span id="Swords_9" class="attach">Swords 9</span>
</th>
<td>Weapon 1
</td>
<td>90
</td>
<td style="text-align:right">Knight: K10<br>Time Battlemage: C17*
</td>
<td style="text-align:left"><a href="/wiki/Durandal_(Final_Fantasy_XII)" title="Durandal (Final Fantasy XII)">Durandal</a>, <a href="/wiki/Simha" title="Simha">Simha</a>
</td></tr>
<tr id="Blood_Sword-int">
<th><span id="Blood_Sword" class="attach">Blood Sword</span>
</th>
<td>Weapon 1
</td>
<td>50
</td>
<td style="text-align:right">Knight: A14<br>Bushi: K2*
</td>
<td style="text-align:left"><a href="/wiki/Blood_Sword_(Final_Fantasy_XII)" title="Blood Sword (Final Fantasy XII)">Blood Sword</a>
</td></tr>
<tr id="Karkata-int">
<th><span id="Karkata" class="attach">Karkata</span>
</th>
<td>Weapon 1
</td>
<td>80
</td>
<td style="text-align:right">Knight: K14<br>Bushi: K1*
</td>
<td style="text-align:left"><a href="/wiki/Karkata" title="Karkata">Karkata</a>
</td></tr>
<tr id="Bows_1-int">
<th><span id="Bows_1" class="attach">Bows 1</span>
</th>
<td>Weapon 1
</td>
<td>20
</td>
<td style="text-align:right">Archer: L9
</td>
<td style="text-align:left"><a href="/wiki/Shortbow_(Final_Fantasy_XII)" title="Shortbow (Final Fantasy XII)">Shortbow</a>, <a href="/wiki/Silver_Bow_(Final_Fantasy_XII)" title="Silver Bow (Final Fantasy XII)">Silver Bow</a>
</td></tr>
<tr id="Bows_2-int">
<th><span id="Bows_2" class="attach">Bows 2</span>
</th>
<td>Weapon 1
</td>
<td>30
</td>
<td style="text-align:right">Archer: L10
</td>
<td style="text-align:left"><a href="/wiki/Aevis_Killer_(Final_Fantasy_XII)" title="Aevis Killer (Final Fantasy XII)">Aevis Killer</a>
</td></tr>
<tr id="Bows_3-int">
<th><span id="Bows_3" class="attach">Bows 3</span>
</th>
<td>Weapon 1
</td>
<td>35
</td>
<td style="text-align:right">Archer: L12
</td>
<td style="text-align:left"><a href="/wiki/Longbow_(Final_Fantasy_XII)" title="Longbow (Final Fantasy XII)">Longbow</a>, <a href="/wiki/Killer_Bow_(Final_Fantasy_XII)" title="Killer Bow (Final Fantasy XII)">Killer Bow</a>
</td></tr>
<tr id="Bows_4-int">
<th><span id="Bows_4" class="attach">Bows 4</span>
</th>
<td>Weapon 1
</td>
<td>45
</td>
<td style="text-align:right">Archer: L14
</td>
<td style="text-align:left"><a href="/wiki/Elfin_Bow_(Final_Fantasy_XII)" title="Elfin Bow (Final Fantasy XII)">Elfin Bow</a>, <a href="/wiki/Loxley_Bow_(Final_Fantasy_XII)" title="Loxley Bow (Final Fantasy XII)">Loxley Bow</a>
</td></tr>
<tr id="Bows_5-int">
<th><span id="Bows_5" class="attach">Bows 5</span>
</th>
<td>Weapon 1
</td>
<td>60
</td>
<td style="text-align:right">Archer: K16
</td>
<td style="text-align:left"><a href="/wiki/Giant_Stonebow" title="Giant Stonebow">Giant Stonebow</a>, <a href="/wiki/Burning_Bow" title="Burning Bow">Burning Bow</a>
</td></tr>
<tr id="Bows_6-int">
<th><span id="Bows_6" class="attach">Bows 6</span>
</th>
<td>Weapon 1
</td>
<td>70
</td>
<td style="text-align:right">Archer: J17
</td>
<td style="text-align:left"><a href="/wiki/Traitor%27s_Bow_(Final_Fantasy_XII)" title="Traitor's Bow (Final Fantasy XII)">Traitor's Bow</a>, <a href="/wiki/Yoichi_Bow_(Final_Fantasy_XII)" title="Yoichi Bow (Final Fantasy XII)">Yoichi Bow</a>
</td></tr>
<tr id="Bows_7-int">
<th><span id="Bows_7" class="attach">Bows 7</span>
</th>
<td>Weapon 1
</td>
<td>90
</td>
<td style="text-align:right">Archer: I16
</td>
<td style="text-align:left"><a href="/wiki/Perseus_Bow_(Final_Fantasy_XII)" title="Perseus Bow (Final Fantasy XII)">Perseus Bow</a>, <a href="/wiki/Artemis_Bow_(Final_Fantasy_XII)" title="Artemis Bow (Final Fantasy XII)">Artemis Bow</a>
</td></tr>
<tr id="Sagittarius-int">
<th><span id="Sagittarius" class="attach">Sagittarius</span>
</th>
<td>Weapon 1
</td>
<td>130
</td>
<td style="text-align:right">Archer: H17
</td>
<td style="text-align:left"><a href="/wiki/Sagittarius_(Final_Fantasy_XII)" title="Sagittarius (Final Fantasy XII)">Sagittarius</a>
</td></tr>
<tr id="Dhanusha-int">
<th><span id="Dhanusha" class="attach">Dhanusha</span>
</th>
<td>Weapon 1
</td>
<td>200
</td>
<td style="text-align:right">Archer: G17
</td>
<td style="text-align:left"><a href="/wiki/Dhanusha" title="Dhanusha">Dhanusha</a>
</td></tr>
<tr id="Spears_1-int">
<th><span id="Spears_1" class="attach">Spears 1</span>
</th>
<td>Weapon 1
</td>
<td>20
</td>
<td style="text-align:right">Uhlan: B12
</td>
<td style="text-align:left"><a href="/wiki/Javelin_(Final_Fantasy_XII)" title="Javelin (Final Fantasy XII)">Javelin</a>, <a href="/wiki/Spear_(Final_Fantasy_XII)" title="Spear (Final Fantasy XII)">Spear</a>
</td></tr>
<tr id="Spears_2-int">
<th><span id="Spears_2" class="attach">Spears 2</span>
</th>
<td>Weapon 1
</td>
<td>25
</td>
<td style="text-align:right">Uhlan: B13
</td>
<td style="text-align:left"><a href="/wiki/Partisan_(Final_Fantasy_XII)" title="Partisan (Final Fantasy XII)">Partisan</a>, <a href="/wiki/Heavy_Lance_(Final_Fantasy_XII)" title="Heavy Lance (Final Fantasy XII)">Heavy Lance</a>
</td></tr>
<tr id="Spears_3-int">
<th><span id="Spears_3" class="attach">Spears 3</span>
</th>
<td>Weapon 1
</td>
<td>35
</td>
<td style="text-align:right">Uhlan: B14
</td>
<td style="text-align:left"><a href="/wiki/Storm_Spear_(Final_Fantasy_XII)" title="Storm Spear (Final Fantasy XII)">Storm Spear</a>, <a href="/wiki/Obelisk_(Final_Fantasy_XII)" title="Obelisk (Final Fantasy XII)">Obelisk</a>
</td></tr>
<tr id="Spears_4-int">
<th><span id="Spears_4" class="attach">Spears 4</span>
</th>
<td>Weapon 1
</td>
<td>60
</td>
<td style="text-align:right">Uhlan: C15
</td>
<td style="text-align:left"><a href="/wiki/Halberd_(Final_Fantasy_XII)" title="Halberd (Final Fantasy XII)">Halberd</a>, <a href="/wiki/Trident_(Final_Fantasy_XII)" title="Trident (Final Fantasy XII)">Trident</a>
</td></tr>
<tr id="Spears_5-int">
<th><span id="Spears_5" class="attach">Spears 5</span>
</th>
<td>Weapon 1
</td>
<td>40
</td>
<td style="text-align:right">Uhlan: B15
</td>
<td style="text-align:left"><a href="/wiki/Holy_Lance_(Final_Fantasy_XII)" title="Holy Lance (Final Fantasy XII)">Holy Lance</a>, <a href="/wiki/Gungnir_(Final_Fantasy_XII)" title="Gungnir (Final Fantasy XII)">Gungnir</a>
</td></tr>
<tr id="Dragon_Whisker-int">
<th><span id="Dragon_Whisker" class="attach">Dragon Whisker</span>
</th>
<td>Weapon 1
</td>
<td>70
</td>
<td style="text-align:right">Uhlan: C16
</td>
<td style="text-align:left"><a href="/wiki/Dragon_Whisker_(Final_Fantasy_XII)" title="Dragon Whisker (Final Fantasy XII)">Dragon Whisker</a>
</td></tr>
<tr id="Vrsabha-int">
<th><span id="Vrsabha" class="attach">Vrsabha</span>
</th>
<td>Weapon 1
</td>
<td>100
</td>
<td style="text-align:right">Uhlan: D16
</td>
<td style="text-align:left"><a href="/wiki/Vrsabha" title="Vrsabha">Vrsabha</a>
</td></tr>
<tr id="Zodiac_Spear-int">
<th><span id="Zodiac_Spear" class="attach">Zodiac Spear</span>
</th>
<td>Weapon 1
</td>
<td>240
</td>
<td style="text-align:right">Uhlan: E16
</td>
<td style="text-align:left"><a href="/wiki/Zodiac_Spear_(Final_Fantasy_XII)" title="Zodiac Spear (Final Fantasy XII)">Zodiac Spear</a>
</td></tr>
<tr id="Axes_&amp;_Hammers_1-int">
<th><span id="Axes_&amp;_Hammers_1" class="attach">Axes &amp; Hammers 1</span>
</th>
<td>Weapon 1
</td>
<td>20
</td>
<td style="text-align:right">Foebreaker: I6
</td>
<td style="text-align:left"><a href="/wiki/Handaxe_(Final_Fantasy_XII)" title="Handaxe (Final Fantasy XII)">Handaxe</a>
</td></tr>
<tr id="Axes_&amp;_Hammers_2-int">
<th><span id="Axes_&amp;_Hammers_2" class="attach">Axes &amp; Hammers 2</span>
</th>
<td>Weapon 1
</td>
<td>25
</td>
<td style="text-align:right">Foebreaker: H6
</td>
<td style="text-align:left"><a href="/wiki/Iron_Hammer_(Final_Fantasy_XII)" title="Iron Hammer (Final Fantasy XII)">Iron Hammer</a>, <a href="/wiki/Broadaxe_(Final_Fantasy_XII)" title="Broadaxe (Final Fantasy XII)">Broadaxe</a>
</td></tr>
<tr id="Axes_&amp;_Hammers_3-int">
<th><span id="Axes_&amp;_Hammers_3" class="attach">Axes &amp; Hammers 3</span>
</th>
<td>Weapon 1
</td>
<td>35
</td>
<td style="text-align:right">Foebreaker: G6
</td>
<td style="text-align:left"><a href="/wiki/War_Hammer_(Final_Fantasy_XII)" title="War Hammer (Final Fantasy XII)">War Hammer</a>, <a href="/wiki/Slasher_(Final_Fantasy_XII)" title="Slasher (Final Fantasy XII)">Slasher</a>
</td></tr>
<tr id="Axes_&amp;_Hammers_4-int">
<th><span id="Axes_&amp;_Hammers_4" class="attach">Axes &amp; Hammers 4</span>
</th>
<td>Weapon 1
</td>
<td>50
</td>
<td style="text-align:right">Foebreaker: F6
</td>
<td style="text-align:left"><a href="/wiki/Sledgehammer_(Final_Fantasy_XII)" title="Sledgehammer (Final Fantasy XII)">Sledgehammer</a>, <a href="/wiki/Hammerhead_(Final_Fantasy_XII)" title="Hammerhead (Final Fantasy XII)">Hammerhead</a>
</td></tr>
<tr id="Axes_&amp;_Hammers_5-int">
<th><span id="Axes_&amp;_Hammers_5" class="attach">Axes &amp; Hammers 5</span>
</th>
<td>Weapon 1
</td>
<td>60
</td>
<td style="text-align:right">Foebreaker: E6
</td>
<td style="text-align:left"><a href="/wiki/Francisca_(Final_Fantasy_XII)" title="Francisca (Final Fantasy XII)">Francisca</a>, <a href="/wiki/Morning_Star_(Final_Fantasy_XII)" title="Morning Star (Final Fantasy XII)">Morning Star</a>
</td></tr>
<tr id="Axes_&amp;_Hammers_6-int">
<th><span id="Axes_&amp;_Hammers_6" class="attach">Axes &amp; Hammers 6</span>
</th>
<td>Weapon 1
</td>
<td>65
</td>
<td style="text-align:right">Foebreaker: D6
</td>
<td style="text-align:left"><a href="/wiki/Greataxe_(Final_Fantasy_XII)" title="Greataxe (Final Fantasy XII)">Greataxe</a>, <a href="/wiki/Golden_Axe_(Final_Fantasy_XII)" title="Golden Axe (Final Fantasy XII)">Golden Axe</a>
</td></tr>
<tr id="Axes_&amp;_Hammers_7-int">
<th><span id="Axes_&amp;_Hammers_7" class="attach">Axes &amp; Hammers 7</span>
</th>
<td>Weapon 1
</td>
<td>85
</td>
<td style="text-align:right">Foebreaker: D7
</td>
<td style="text-align:left"><a href="/wiki/Scorpion_Tail_(Final_Fantasy_XII)" title="Scorpion Tail (Final Fantasy XII)">Scorpion Tail</a>
</td></tr>
<tr id="Vrscika-int">
<th><span id="Vrscika" class="attach">Vrscika</span>
</th>
<td>Weapon 1
</td>
<td>175
</td>
<td style="text-align:right">Foebreaker: D8
</td>
<td style="text-align:left"><a href="/wiki/Vrscika" title="Vrscika">Vrscika</a>
</td></tr>
<tr id="Katana_1-int">
<th><span id="Katana_1" class="attach">Katana 1</span>
</th>
<td>Weapon 1
</td>
<td>35
</td>
<td style="text-align:right">Bushi: I7
</td>
<td style="text-align:left"><a href="/wiki/Kotetsu_(Final_Fantasy_XII)" title="Kotetsu (Final Fantasy XII)">Kotetsu</a>, <a href="/wiki/Osafune_(Final_Fantasy_XII)" title="Osafune (Final Fantasy XII)">Osafune</a>
</td></tr>
<tr id="Katana_2-int">
<th><span id="Katana_2" class="attach">Katana 2</span>
</th>
<td>Weapon 1
</td>
<td>50
</td>
<td style="text-align:right">Bushi: J5
</td>
<td style="text-align:left"><a href="/wiki/Kogarasumaru_(Final_Fantasy_XII)" title="Kogarasumaru (Final Fantasy XII)">Kogarasumaru</a>, <a href="/wiki/Magoroku_(Final_Fantasy_XII)" title="Magoroku (Final Fantasy XII)">Magoroku</a>
</td></tr>
<tr id="Katana_3-int">
<th><span id="Katana_3" class="attach">Katana 3</span>
</th>
<td>Weapon 1
</td>
<td>70
</td>
<td style="text-align:right">Bushi: L5
</td>
<td style="text-align:left"><a href="/wiki/Murasame_(Final_Fantasy_XII)" title="Murasame (Final Fantasy XII)">Murasame</a>, <a href="/wiki/Kiku-ichimonji_(Final_Fantasy_XII)" title="Kiku-ichimonji (Final Fantasy XII)">Kiku-ichimonji</a>
</td></tr>
<tr id="Katana_4-int">
<th><span id="Katana_4" class="attach">Katana 4</span>
</th>
<td>Weapon 1
</td>
<td>90
</td>
<td style="text-align:right">Bushi: N5
</td>
<td style="text-align:left"><a href="/wiki/Yakei_(Final_Fantasy_XII)" title="Yakei (Final Fantasy XII)">Yakei</a>, <a href="/wiki/Ame-no-Murakumo_(Final_Fantasy_XII)" title="Ame-no-Murakumo (Final Fantasy XII)">Ame-no-Murakumo</a>
</td></tr>
<tr id="Katana_5-int">
<th><span id="Katana_5" class="attach">Katana 5</span>
</th>
<td>Weapon 1
</td>
<td>100
</td>
<td style="text-align:right">Bushi: N3
</td>
<td style="text-align:left"><a href="/wiki/Muramasa_(Final_Fantasy_XII)" title="Muramasa (Final Fantasy XII)">Muramasa</a>
</td></tr>
<tr id="Masamune-int">
<th><span id="Masamune" class="attach">Masamune</span>
</th>
<td>Weapon 1
</td>
<td>130
</td>
<td style="text-align:right">Bushi: M1
</td>
<td style="text-align:left"><a href="/wiki/Masamune_(Final_Fantasy_XII)" title="Masamune (Final Fantasy XII)">Masamune</a>
</td></tr>
<tr id="Kumbha-int">
<th><span id="Kumbha" class="attach">Kumbha</span>
</th>
<td>Weapon 1
</td>
<td>200
</td>
<td style="text-align:right">Bushi: N1
</td>
<td style="text-align:left"><a href="/wiki/Kumbha" title="Kumbha">Kumbha</a>
</td></tr>
<tr id="Greatswords_1-int">
<th><span id="Greatswords_1" class="attach">Greatswords 1</span>
</th>
<td>Weapon 1
</td>
<td>50
</td>
<td style="text-align:right">White Mage: B9*<br>Red Battlemage: R13*<br>Knight: L7
</td>
<td style="text-align:left"><a href="/wiki/Claymore_(Final_Fantasy_XII)" title="Claymore (Final Fantasy XII)">Claymore</a>
</td></tr>
<tr id="Greatswords_2-int">
<th><span id="Greatswords_2" class="attach">Greatswords 2</span>
</th>
<td>Weapon 1
</td>
<td>70
</td>
<td style="text-align:right">White Mage: Q5*<br>Red Battlemage: R12*<br>Knight: L9
</td>
<td style="text-align:left"><a href="/wiki/Defender_(Final_Fantasy_XII)" title="Defender (Final Fantasy XII)">Defender</a>, <a href="/wiki/Save_the_Queen_(Final_Fantasy_XII)" title="Save the Queen (Final Fantasy XII)">Save the Queen</a>
</td></tr>
<tr id="Greatswords_3-int">
<th><span id="Greatswords_3" class="attach">Greatswords 3</span>
</th>
<td>Weapon 1
</td>
<td>80
</td>
<td style="text-align:right">Red Battlemage: N18*<br>Knight: L11
</td>
<td style="text-align:left"><a href="/wiki/Ultima_Blade_(Final_Fantasy_XII)" title="Ultima Blade (Final Fantasy XII)">Ultima Blade</a>
</td></tr>
<tr id="Greatswords_4-int">
<th><span id="Greatswords_4" class="attach">Greatswords 4</span>
</th>
<td>Weapon 1
</td>
<td>100
</td>
<td style="text-align:right">Red Battlemage: G12*<br>Knight: N11
</td>
<td style="text-align:left"><a href="/wiki/Ragnarok_(Final_Fantasy_XII)" title="Ragnarok (Final Fantasy XII)">Ragnarok</a>
</td></tr>
<tr id="Excalibur-int">
<th><span id="Excalibur" class="attach">Excalibur</span>
</th>
<td>Weapon 1
</td>
<td>135
</td>
<td style="text-align:right">Knight: O12
</td>
<td style="text-align:left"><a href="/wiki/Excalibur_(Final_Fantasy_XII)" title="Excalibur (Final Fantasy XII)">Excalibur</a>
</td></tr>
<tr id="Excalipur-int">
<th><span id="Excalipur" class="attach">Excalipur</span>
</th>
<td>Weapon 1
</td>
<td>150
</td>
<td style="text-align:right">Knight: N16*
</td>
<td style="text-align:left"><a href="/wiki/Excalipur_(Final_Fantasy_XII)" title="Excalipur (Final Fantasy XII)">Excalipur</a>
</td></tr>
<tr id="Tournesol-int">
<th><span id="Tournesol" class="attach">Tournesol</span>
</th>
<td>Weapon 1
</td>
<td>225
</td>
<td style="text-align:right">Knight: O14
</td>
<td style="text-align:left"><a href="/wiki/Tournesol_(Final_Fantasy_XII)" title="Tournesol (Final Fantasy XII)">Tournesol</a>
</td></tr>
<tr id="Rods_1-int">
<th><span id="Rods_1" class="attach">Rods 1</span>
</th>
<td>Weapon 2
</td>
<td>20
</td>
<td style="text-align:right">White Mage: J10
</td>
<td style="text-align:left"><a href="/wiki/Rod_(Final_Fantasy_XII)" title="Rod (Final Fantasy XII)">Rod</a>, <a href="/wiki/Serpent_Rod_(Final_Fantasy_XII)" title="Serpent Rod (Final Fantasy XII)">Serpent Rod</a>
</td></tr>
<tr id="Rods_2-int">
<th><span id="Rods_2" class="attach">Rods 2</span>
</th>
<td>Weapon 2
</td>
<td>30
</td>
<td style="text-align:right">White Mage: J8
</td>
<td style="text-align:left"><a href="/wiki/Healing_Rod_(Final_Fantasy_XII)" title="Healing Rod (Final Fantasy XII)">Healing Rod</a>, <a href="/wiki/Gaia_Rod_(Final_Fantasy_XII)" title="Gaia Rod (Final Fantasy XII)">Gaia Rod</a>
</td></tr>
<tr id="Rods_3-int">
<th><span id="Rods_3" class="attach">Rods 3</span>
</th>
<td>Weapon 2
</td>
<td>40
</td>
<td style="text-align:right">White Mage: K6
</td>
<td style="text-align:left"><a href="/wiki/Power_Rod_(Final_Fantasy_XII)" title="Power Rod (Final Fantasy XII)">Power Rod</a>, <a href="/wiki/Empyrean_Rod_(Final_Fantasy_XII)" title="Empyrean Rod (Final Fantasy XII)">Empyrean Rod</a>
</td></tr>
<tr id="Rods_4-int">
<th><span id="Rods_4" class="attach">Rods 4</span>
</th>
<td>Weapon 2
</td>
<td>50
</td>
<td style="text-align:right">White Mage: M6
</td>
<td style="text-align:left"><a href="/wiki/Holy_Rod_(Final_Fantasy_XII)" title="Holy Rod (Final Fantasy XII)">Holy Rod</a>
</td></tr>
<tr id="Rod_of_Faith-int">
<th><span id="Rod_of_Faith" class="attach">Rod of Faith</span>
</th>
<td>Weapon 2
</td>
<td>130
</td>
<td style="text-align:right">White Mage: O4
</td>
<td style="text-align:left"><a href="/wiki/Rod_of_Faith_(Final_Fantasy_XII)" title="Rod of Faith (Final Fantasy XII)">Rod of Faith</a>
</td></tr>
<tr id="Staves_1-int">
<th><span id="Staves_1" class="attach">Staves 1</span>
</th>
<td>Weapon 2
</td>
<td>15
</td>
<td style="text-align:right">Black Mage: H9
</td>
<td style="text-align:left"><a href="/wiki/Oak_Staff_(Final_Fantasy_XII)" title="Oak Staff (Final Fantasy XII)">Oak Staff</a>
</td></tr>
<tr id="Staves_2-int">
<th><span id="Staves_2" class="attach">Staves 2</span>
</th>
<td>Weapon 2
</td>
<td>25
</td>
<td style="text-align:right">Black Mage: G11
</td>
<td style="text-align:left"><a href="/wiki/Cherry_Staff_(Final_Fantasy_XII)" title="Cherry Staff (Final Fantasy XII)">Cherry Staff</a>, <a href="/wiki/Wizard%27s_Staff_(Final_Fantasy_XII)" title="Wizard's Staff (Final Fantasy XII)">Wizard's Staff</a>
</td></tr>
<tr id="Staves_3-int">
<th><span id="Staves_3" class="attach">Staves 3</span>
</th>
<td>Weapon 2
</td>
<td>30
</td>
<td style="text-align:right">Black Mage: E10
</td>
<td style="text-align:left"><a href="/wiki/Flame_Staff_(Final_Fantasy_XII)" title="Flame Staff (Final Fantasy XII)">Flame Staff</a>, <a href="/wiki/Storm_Staff_(Final_Fantasy_XII)" title="Storm Staff (Final Fantasy XII)">Storm Staff</a>
</td></tr>
<tr id="Staves_4-int">
<th><span id="Staves_4" class="attach">Staves 4</span>
</th>
<td>Weapon 2
</td>
<td>40
</td>
<td style="text-align:right">Black Mage: E7
</td>
<td style="text-align:left"><a href="/wiki/Glacial_Staff_(Final_Fantasy_XII)" title="Glacial Staff (Final Fantasy XII)">Glacial Staff</a>, <a href="/wiki/Golden_Staff_(Final_Fantasy_XII)" title="Golden Staff (Final Fantasy XII)">Golden Staff</a>
</td></tr>
<tr id="Staves_5-int">
<th><span id="Staves_5" class="attach">Staves 5</span>
</th>
<td>Weapon 2
</td>
<td>65
</td>
<td style="text-align:right">Black Mage: E4
</td>
<td style="text-align:left"><a href="/wiki/Judicer%27s_Staff_(Final_Fantasy_XII)" title="Judicer's Staff (Final Fantasy XII)">Judicer's Staff</a>, <a href="/wiki/Cloud_Staff_(Final_Fantasy_XII)" title="Cloud Staff (Final Fantasy XII)">Cloud Staff</a>
</td></tr>
<tr id="Staff_of_the_Magi-int">
<th><span id="Staff_of_the_Magi" class="attach">Staff of the Magi</span>
</th>
<td>Weapon 2
</td>
<td>115
</td>
<td style="text-align:right">Black Mage: P16
</td>
<td style="text-align:left"><a href="/wiki/Staff_of_the_Magi_(Final_Fantasy_XII)" title="Staff of the Magi (Final Fantasy XII)">Staff of the Magi</a>
</td></tr>
<tr id="Maces_1-int">
<th><span id="Maces_1" class="attach">Maces 1</span>
</th>
<td>Weapon 2
</td>
<td>30
</td>
<td style="text-align:right">Red Battlemage: H8
</td>
<td style="text-align:left"><a href="/wiki/Mace_(Final_Fantasy_XII)" title="Mace (Final Fantasy XII)">Mace</a>, <a href="/wiki/Bronze_Mace_(Final_Fantasy_XII)" title="Bronze Mace (Final Fantasy XII)">Bronze Mace</a>
</td></tr>
<tr id="Maces_2-int">
<th><span id="Maces_2" class="attach">Maces 2</span>
</th>
<td>Weapon 2
</td>
<td>40
</td>
<td style="text-align:right">Red Battlemage: J10
</td>
<td style="text-align:left"><a href="/wiki/Bhuj_(Final_Fantasy_XII)" title="Bhuj (Final Fantasy XII)">Bhuj</a>, <a href="/wiki/Miter" title="Miter">Miter</a>
</td></tr>
<tr id="Maces_3-int">
<th><span id="Maces_3" class="attach">Maces 3</span>
</th>
<td>Weapon 2
</td>
<td>60
</td>
<td style="text-align:right">Red Battlemage: K12
</td>
<td style="text-align:left"><a href="/wiki/Thorned_Mace_(Final_Fantasy_XII)" title="Thorned Mace (Final Fantasy XII)">Thorned Mace</a>, <a href="/wiki/Chaos_Mace" title="Chaos Mace">Chaos Mace</a>
</td></tr>
<tr id="Maces_4-int">
<th><span id="Maces_4" class="attach">Maces 4</span>
</th>
<td>Weapon 2
</td>
<td>65
</td>
<td style="text-align:right">Red Battlemage: K14
</td>
<td style="text-align:left"><a href="/wiki/Doom_Mace_(Final_Fantasy_XII)" title="Doom Mace (Final Fantasy XII)">Doom Mace</a>, <a href="/wiki/Zeus_Mace_(Final_Fantasy_XII)" title="Zeus Mace (Final Fantasy XII)">Zeus Mace</a>
</td></tr>
<tr id="Maces_5-int">
<th><span id="Maces_5" class="attach">Maces 5</span>
</th>
<td>Weapon 2
</td>
<td>50
</td>
<td style="text-align:right">Red Battlemage: L16
</td>
<td style="text-align:left"><a href="/wiki/Grand_Mace_(Final_Fantasy_XII)" title="Grand Mace (Final Fantasy XII)">Grand Mace</a>, <a href="/wiki/Bone_of_Byblos" title="Bone of Byblos">Bone of Byblos</a>
</td></tr>
<tr id="Measures_1-int">
<th><span id="Measures_1" class="attach">Measures 1</span>
</th>
<td>Weapon 2
</td>
<td>40
</td>
<td style="text-align:right">Machinist: G7
</td>
<td style="text-align:left"><a href="/wiki/Gilt_Measure" title="Gilt Measure">Gilt Measure</a>
</td></tr>
<tr id="Measures_2-int">
<th><span id="Measures_2" class="attach">Measures 2</span>
</th>
<td>Weapon 2
</td>
<td>50
</td>
<td style="text-align:right">Machinist: G9
</td>
<td style="text-align:left"><a href="/wiki/Arc_Scale" title="Arc Scale">Arc Scale</a>, <a href="/wiki/Multiscale" title="Multiscale">Multiscale</a>
</td></tr>
<tr id="Measures_3-int">
<th><span id="Measures_3" class="attach">Measures 3</span>
</th>
<td>Weapon 2
</td>
<td>70
</td>
<td style="text-align:right">Machinist: G11
</td>
<td style="text-align:left"><a href="/wiki/Cross_Scale" title="Cross Scale">Cross Scale</a>, <a href="/wiki/Caliper" title="Caliper">Caliper</a>
</td></tr>
<tr id="Measures_4-int">
<th><span id="Measures_4" class="attach">Measures 4</span>
</th>
<td>Weapon 2
</td>
<td>100
</td>
<td style="text-align:right">Machinist: G14
</td>
<td style="text-align:left"><a href="/wiki/Euclid%27s_Sextant" title="Euclid's Sextant">Euclid's Sextant</a>
</td></tr>
<tr id="Daggers_1-int">
<th><span id="Daggers_1" class="attach">Daggers 1</span>
</th>
<td>Weapon 3
</td>
<td>15
</td>
<td style="text-align:right">Shikari: F7
</td>
<td style="text-align:left"><a href="/wiki/Dagger_(Final_Fantasy_XII)" title="Dagger (Final Fantasy XII)">Dagger</a>
</td></tr>
<tr id="Daggers_2-int">
<th><span id="Daggers_2" class="attach">Daggers 2</span>
</th>
<td>Weapon 3
</td>
<td>20
</td>
<td style="text-align:right">Shikari: H7
</td>
<td style="text-align:left"><a href="/wiki/Mage_Masher_(Final_Fantasy_XII)" title="Mage Masher (Final Fantasy XII)">Mage Masher</a>, <a href="/wiki/Assassin%27s_Dagger_(Final_Fantasy_XII)" title="Assassin's Dagger (Final Fantasy XII)">Assassin's Dagger</a>
</td></tr>
<tr id="Daggers_3-int">
<th><span id="Daggers_3" class="attach">Daggers 3</span>
</th>
<td>Weapon 3
</td>
<td>35
</td>
<td style="text-align:right">Shikari: J8
</td>
<td style="text-align:left"><a href="/wiki/Chopper_(Final_Fantasy_XII)" title="Chopper (Final Fantasy XII)">Chopper</a>, <a href="/wiki/Main_Gauche_(Final_Fantasy_XII)" title="Main Gauche (Final Fantasy XII)">Main Gauche</a>
</td></tr>
<tr id="Daggers_4-int">
<th><span id="Daggers_4" class="attach">Daggers 4</span>
</th>
<td>Weapon 3
</td>
<td>45
</td>
<td style="text-align:right">Shikari: L6
</td>
<td style="text-align:left"><a href="/wiki/Gladius_(Final_Fantasy_XII)" title="Gladius (Final Fantasy XII)">Gladius</a>, <a href="/wiki/Avenger_(Final_Fantasy_XII_weapon)" title="Avenger (Final Fantasy XII weapon)">Avenger</a>
</td></tr>
<tr id="Daggers_5-int">
<th><span id="Daggers_5" class="attach">Daggers 5</span>
</th>
<td>Weapon 3
</td>
<td>60
</td>
<td style="text-align:right">White Mage: E10*<br>Shikari: L4
</td>
<td style="text-align:left"><a href="/wiki/Orichalcum_Dirk_(Final_Fantasy_XII)" title="Orichalcum Dirk (Final Fantasy XII)">Orichalcum Dirk</a>, <a href="/wiki/Platinum_Dagger_(Final_Fantasy_XII)" title="Platinum Dagger (Final Fantasy XII)">Platinum Dagger</a>
</td></tr>
<tr id="Daggers_6-int">
<th><span id="Daggers_6" class="attach">Daggers 6</span>
</th>
<td>Weapon 3
</td>
<td>80
</td>
<td style="text-align:right">Shikari: M3
</td>
<td style="text-align:left"><a href="/wiki/Zwill_Crossblade_(Final_Fantasy_XII)" title="Zwill Crossblade (Final Fantasy XII)">Zwill Crossblade</a>
</td></tr>
<tr id="Nagasa-int">
<th><span id="Shikari_Nagasa_&amp;_Mina" class="attach">Shikari Nagasa &amp; Mina</span>
</th>
<td>Weapon 3
</td>
<td>220
</td>
<td style="text-align:right">Shikari: O3
</td>
<td style="text-align:left"><a href="/wiki/Shikari_Nagasa_(Final_Fantasy_XII)" title="Shikari Nagasa (Final Fantasy XII)">Shikari Nagasa</a>, <a href="/wiki/Mina_(Final_Fantasy_XII)" title="Mina (Final Fantasy XII)">Mina</a>
</td></tr>
<tr id="Guns_1-int">
<th><span id="Guns_1" class="attach">Guns 1</span>
</th>
<td>Weapon 3
</td>
<td>30
</td>
<td style="text-align:right">Machinist: H5
</td>
<td style="text-align:left"><a href="/wiki/Altair_(Final_Fantasy_XII)" title="Altair (Final Fantasy XII)">Altair</a>
</td></tr>
<tr id="Guns_2-int">
<th><span id="Guns_2" class="attach">Guns 2</span>
</th>
<td>Weapon 3
</td>
<td>50
</td>
<td style="text-align:right">Machinist: I5
</td>
<td style="text-align:left"><a href="/wiki/Capella_(Final_Fantasy_XII)" title="Capella (Final Fantasy XII)">Capella</a>, <a href="/wiki/Vega_(Final_Fantasy_XII)" title="Vega (Final Fantasy XII)">Vega</a>
</td></tr>
<tr id="Guns_3-int">
<th><span id="Guns_3" class="attach">Guns 3</span>
</th>
<td>Weapon 3
</td>
<td>60
</td>
<td style="text-align:right">Machinist: K5
</td>
<td style="text-align:left"><a href="/wiki/Sirius_(Final_Fantasy_XII)" title="Sirius (Final Fantasy XII)">Sirius</a>, <a href="/wiki/Betelgeuse_(Final_Fantasy_XII)" title="Betelgeuse (Final Fantasy XII)">Betelgeuse</a>
</td></tr>
<tr id="Guns_4-int">
<th><span id="Guns_4" class="attach">Guns 4</span>
</th>
<td>Weapon 3
</td>
<td>70
</td>
<td style="text-align:right">Machinist: L5
</td>
<td style="text-align:left"><a href="/wiki/Ras_Algethi_(Final_Fantasy_XII)" title="Ras Algethi (Final Fantasy XII)">Ras Algethi</a>, <a href="/wiki/Aldebaran_(Final_Fantasy_XII)" title="Aldebaran (Final Fantasy XII)">Aldebaran</a>
</td></tr>
<tr id="Guns_5-int">
<th><span id="Guns_5" class="attach">Guns 5</span>
</th>
<td>Weapon 3
</td>
<td>90
</td>
<td style="text-align:right">Machinist: N4<br>Shikari: D17*
</td>
<td style="text-align:left"><a href="/wiki/Spica_(Final_Fantasy_XII)" title="Spica (Final Fantasy XII)">Spica</a>, <a href="/wiki/Antares_(Final_Fantasy_XII_weapon)" title="Antares (Final Fantasy XII weapon)">Antares</a>
</td></tr>
<tr id="Guns_6-int">
<th><span id="Guns_6" class="attach">Guns 6</span>
</th>
<td>Weapon 3
</td>
<td>100
</td>
<td style="text-align:right">Machinist: P4<br>Shikari: C17*
</td>
<td style="text-align:left"><a href="/wiki/Arcturus_(Final_Fantasy_XII)" title="Arcturus (Final Fantasy XII)">Arcturus</a>, <a href="/wiki/Fomalhaut_(Final_Fantasy_XII)" title="Fomalhaut (Final Fantasy XII)">Fomalhaut</a>
</td></tr>
<tr id="Mithuna-int">
<th><span id="Mithuna" class="attach">Mithuna</span>
</th>
<td>Weapon 3
</td>
<td>190
</td>
<td style="text-align:right">Machinist: P2
</td>
<td style="text-align:left"><a href="/wiki/Mithuna" title="Mithuna">Mithuna</a>
</td></tr>
<tr id="Poles_1-int">
<th><span id="Poles_1" class="attach">Poles 1</span>
</th>
<td>Weapon 3
</td>
<td>20
</td>
<td style="text-align:right">Monk: G5
</td>
<td style="text-align:left"><a href="/wiki/Oaken_Pole_(Final_Fantasy_XII)" title="Oaken Pole (Final Fantasy XII)">Oaken Pole</a>
</td></tr>
<tr id="Poles_2-int">
<th><span id="Poles_2" class="attach">Poles 2</span>
</th>
<td>Weapon 3
</td>
<td>30
</td>
<td style="text-align:right">Monk: G6
</td>
<td style="text-align:left"><a href="/wiki/Battle_Bamboo_(Final_Fantasy_XII)" title="Battle Bamboo (Final Fantasy XII)">Battle Bamboo</a>, <a href="/wiki/Cypress_Pole_(Final_Fantasy_XII)" title="Cypress Pole (Final Fantasy XII)">Cypress Pole</a>
</td></tr>
<tr id="Poles_3-int">
<th><span id="Poles_3" class="attach">Poles 3</span>
</th>
<td>Weapon 3
</td>
<td>35
</td>
<td style="text-align:right">Monk: G7
</td>
<td style="text-align:left"><a href="/wiki/Musk_Stick_(Final_Fantasy_XII)" title="Musk Stick (Final Fantasy XII)">Musk Stick</a>, <a href="/wiki/Iron_Pole_(Final_Fantasy_XII)" title="Iron Pole (Final Fantasy XII)">Iron Pole</a>
</td></tr>
<tr id="Poles_4-int">
<th><span id="Poles_4" class="attach">Poles 4</span>
</th>
<td>Weapon 3
</td>
<td>40
</td>
<td style="text-align:right">Monk: G8
</td>
<td style="text-align:left"><a href="/wiki/Six-fluted_Pole_(Final_Fantasy_XII)" title="Six-fluted Pole (Final Fantasy XII)">Six-fluted Pole</a>, <a href="/wiki/Gokuu_Pole_(Final_Fantasy_XII)" title="Gokuu Pole (Final Fantasy XII)">Gokuu Pole</a>
</td></tr>
<tr id="Poles_5-int">
<th><span id="Poles_5" class="attach">Poles 5</span>
</th>
<td>Weapon 3
</td>
<td>50
</td>
<td style="text-align:right">Monk: G9
</td>
<td style="text-align:left"><a href="/wiki/Zephyr_Pole_(Final_Fantasy_XII)" title="Zephyr Pole (Final Fantasy XII)">Zephyr Pole</a>, <a href="/wiki/Ivory_Pole_(Final_Fantasy_XII)" title="Ivory Pole (Final Fantasy XII)">Ivory Pole</a>
</td></tr>
<tr id="Poles_6-int">
<th><span id="Poles_6" class="attach">Poles 6</span>
</th>
<td>Weapon 3
</td>
<td>60
</td>
<td style="text-align:right">Monk: G10
</td>
<td style="text-align:left"><a href="/wiki/Sweep_(Final_Fantasy_XII)" title="Sweep (Final Fantasy XII)">Sweep</a>, <a href="/wiki/Eight-fluted_Pole_(Final_Fantasy_XII)" title="Eight-fluted Pole (Final Fantasy XII)">Eight-fluted Pole</a>
</td></tr>
<tr id="Whale_Whisker-int">
<th><span id="Whale_Whisker" class="attach">Whale Whisker</span>
</th>
<td>Weapon 3
</td>
<td>90
</td>
<td style="text-align:right">Monk: G12
</td>
<td style="text-align:left"><a href="/wiki/Whale_Whisker_(Final_Fantasy_XII)" title="Whale Whisker (Final Fantasy XII)">Whale Whisker</a>
</td></tr>
<tr id="Kanya-int">
<th><span id="Kanya" class="attach">Kanya</span>
</th>
<td>Weapon 3
</td>
<td>180
</td>
<td style="text-align:right">Monk: G13
</td>
<td style="text-align:left"><a href="/wiki/Kanya" title="Kanya">Kanya</a>
</td></tr>
<tr id="Crossbows_1-int">
<th><span id="Crossbows_1" class="attach">Crossbows 1</span>
</th>
<td>Weapon 3
</td>
<td>25
</td>
<td style="text-align:right">Time Battlemage: L11
</td>
<td style="text-align:left"><a href="/wiki/Bowgun_(Final_Fantasy_XII)" title="Bowgun (Final Fantasy XII)">Bowgun</a>, <a href="/wiki/Crossbow_(Final_Fantasy_XII)" title="Crossbow (Final Fantasy XII)">Crossbow</a>
</td></tr>
<tr id="Crossbows_2-int">
<th><span id="Crossbows_2" class="attach">Crossbows 2</span>
</th>
<td>Weapon 3
</td>
<td>40
</td>
<td style="text-align:right">Time Battlemage: O11
</td>
<td style="text-align:left"><a href="/wiki/Paramina_Crossbow_(Final_Fantasy_XII)" title="Paramina Crossbow (Final Fantasy XII)">Paramina Crossbow</a>, <a href="/wiki/Recurve_Crossbow_(Final_Fantasy_XII)" title="Recurve Crossbow (Final Fantasy XII)">Recurve Crossbow</a>
</td></tr>
<tr id="Crossbows_3-int">
<th><span id="Crossbows_3" class="attach">Crossbows 3</span>
</th>
<td>Weapon 3
</td>
<td>60
</td>
<td style="text-align:right">Time Battlemage: M15
</td>
<td style="text-align:left"><a href="/wiki/Hunting_Crossbow_(Final_Fantasy_XII)" title="Hunting Crossbow (Final Fantasy XII)">Hunting Crossbow</a>, <a href="/wiki/Penetrator_Crossbow_(Final_Fantasy_XII)" title="Penetrator Crossbow (Final Fantasy XII)">Penetrator Crossbow</a>
</td></tr>
<tr id="Crossbows_4-int">
<th><span id="Crossbows_4" class="attach">Crossbows 4</span>
</th>
<td>Weapon 3
</td>
<td>115
</td>
<td style="text-align:right">Time Battlemage: G14
</td>
<td style="text-align:left"><a href="/wiki/Gastrophetes_(Final_Fantasy_XII)" title="Gastrophetes (Final Fantasy XII)">Gastrophetes</a>, <a href="/wiki/Tula" title="Tula">Tula</a>
</td></tr>
<tr id="Hand-bombs_1-int">
<th><span id="Hand-bombs_1" class="attach">Hand-bombs 1</span>
</th>
<td>Weapon 3
</td>
<td>35
</td>
<td style="text-align:right">Foebreaker: G14
</td>
<td style="text-align:left"><a href="/wiki/Hornito_(Final_Fantasy_XII)" title="Hornito (Final Fantasy XII)">Hornito</a>
</td></tr>
<tr id="Hand-bombs_2-int">
<th><span id="Hand-bombs_2" class="attach">Hand-bombs 2</span>
</th>
<td>Weapon 3
</td>
<td>55
</td>
<td style="text-align:right">Foebreaker: F14<br>Black Mage: K3*
</td>
<td style="text-align:left"><a href="/wiki/Fumarole_(Final_Fantasy_XII)" title="Fumarole (Final Fantasy XII)">Fumarole</a>, <a href="/wiki/Tumulus_(Final_Fantasy_XII)" title="Tumulus (Final Fantasy XII)">Tumulus</a>
</td></tr>
<tr id="Hand-bombs_3-int">
<th><span id="Hand-bombs_3" class="attach">Hand-bombs 3</span>
</th>
<td>Weapon 3
</td>
<td>75
</td>
<td style="text-align:right">Machinist: F16*<br>Foebreaker: G15<br>Black Mage: G2*
</td>
<td style="text-align:left"><a href="/wiki/Caldera_(Final_Fantasy_XII)" title="Caldera (Final Fantasy XII)">Caldera</a>, <a href="/wiki/Volcano_(Final_Fantasy_XII)" title="Volcano (Final Fantasy XII)">Volcano</a>
</td></tr>
<tr id="Makara-int">
<th><span id="Hand-bombs_4" class="attach">Hand-bombs 4</span>
</th>
<td>Weapon 3
</td>
<td>105
</td>
<td style="text-align:right">Machinist: A12*<br>Foebreaker: F15<br>Black Mage: O10*
</td>
<td style="text-align:left"><a href="/wiki/Makara_(Final_Fantasy_XII)" title="Makara (Final Fantasy XII)">Makara</a>
</td></tr>
<tr id="Ninja_Swords_1-int">
<th><span id="Ninja_Swords_1" class="attach">Ninja Swords 1</span>
</th>
<td>Weapon 3
</td>
<td>100
</td>
<td style="text-align:right">Shikari: A7*
</td>
<td style="text-align:left"><a href="/wiki/Ashura_(Final_Fantasy_XII)" title="Ashura (Final Fantasy XII)">Ashura</a>, <a href="/wiki/Sakura-saezuri" title="Sakura-saezuri">Sakura-saezuri</a>, <a href="/wiki/Kagenui_(Final_Fantasy_XII)" title="Kagenui (Final Fantasy XII)">Kagenui</a>, <a href="/wiki/Orochi_(Final_Fantasy_XII)" title="Orochi (Final Fantasy XII)">Orochi</a>
</td></tr>
<tr id="Ninja_Swords_2-int">
<th><span id="Ninja_Swords_2" class="attach">Ninja Swords 2</span>
</th>
<td>Weapon 3
</td>
<td>120
</td>
<td style="text-align:right">Shikari: B5*
</td>
<td style="text-align:left"><a href="/wiki/Iga_Blade_(Final_Fantasy_XII)" title="Iga Blade (Final Fantasy XII)">Iga Blade</a>
</td></tr>
<tr id="Ninja_Swords_3-int">
<th><span id="Ninja_Swords_3" class="attach">Ninja Swords 3</span>
</th>
<td>Weapon 3
</td>
<td>120
</td>
<td style="text-align:right">Shikari: A15*
</td>
<td style="text-align:left"><a href="/wiki/Koga_Blade_(Final_Fantasy_XII)" title="Koga Blade (Final Fantasy XII)">Koga Blade</a>
</td></tr>
<tr id="Yagyu-int">
<th><span id="Yagyu_Darkblade_&amp;_Mesa" class="attach">Yagyu Darkblade &amp; Mesa</span>
</th>
<td>Weapon 3
</td>
<td>180
</td>
<td style="text-align:right">Shikari: N17*
</td>
<td style="text-align:left"><a href="/wiki/Yagyu_Darkblade_(Final_Fantasy_XII)" title="Yagyu Darkblade (Final Fantasy XII)">Yagyu Darkblade</a>, <a href="/wiki/Mesa" title="Mesa">Mesa</a>
</td></tr>
<tr id="Belias">
<th><span id="Belias" class="attach">Belias</span>
</th>
<td>Summon
</td>
<td>20
</td>
<td style="text-align:right">White Mage: K8<br>Uhlan: F10<br>Machinist: F2<br>Red Battlemage: F5<br>Knight: F6<br>Monk: I1<br>Time Battlemage: J7<br>Foebreaker: K7<br>Archer: J12<br>Black Mage: G9<br>Bushi: G6<br>Shikari: D6
</td>
<td style="text-align:left"><a href="/wiki/Belias_(Final_Fantasy_XII)" title="Belias (Final Fantasy XII)">Belias</a>
</td></tr>
<tr id="Mateus">
<th><span id="Mateus" class="attach">Mateus</span>
</th>
<td>Summon
</td>
<td>30
</td>
<td style="text-align:right">White Mage: G8<br>Uhlan: C17<br>Machinist: D5<br>Red Battlemage: H2<br>Knight: B5<br>Monk: K10<br>Time Battlemage: N5<br>Foebreaker: K11<br>Archer: J6<br>Black Mage: G3<br>Bushi: K6<br>Shikari: G4
</td>
<td style="text-align:left"><a href="/wiki/Mateus_(Final_Fantasy_XII)" title="Mateus (Final Fantasy XII)">Mateus</a>
</td></tr>
<tr id="Zalera">
<th><span id="Zalera" class="attach">Zalera</span>
</th>
<td>Summon
</td>
<td>30
</td>
<td style="text-align:right">White Mage: M16<br>Uhlan: G16<br>Machinist: E8<br>Red Battlemage: B10<br>Knight: D13<br>Monk: B4<br>Time Battlemage: H5<br>Foebreaker: J16<br>Archer: M4<br>Black Mage: M9<br>Bushi: L2<br>Shikari: G13
</td>
<td style="text-align:left"><a href="/wiki/Zalera_(Final_Fantasy_XII)" title="Zalera (Final Fantasy XII)">Zalera</a>
</td></tr>
<tr id="Adrammelech">
<th><span id="Adrammelech" class="attach">Adrammelech</span>
</th>
<td>Summon
</td>
<td>35
</td>
<td style="text-align:right">White Mage: E15<br>Uhlan: B7<br>Machinist: J3<br>Red Battlemage: E11<br>Knight: H13<br>Monk: L5<br>Time Battlemage: F2<br>Foebreaker: G16<br>Archer: M14<br>Black Mage: J3<br>Bushi: I3<br>Shikari: D2
</td>
<td style="text-align:left"><a href="/wiki/Adrammelech_(Final_Fantasy_XII)" title="Adrammelech (Final Fantasy XII)">Adrammelech</a>
</td></tr>
<tr id="Shemhazai">
<th><span id="Shemhazai" class="attach">Shemhazai</span>
</th>
<td>Summon
</td>
<td>50
</td>
<td style="text-align:right">White Mage: L2<br>Uhlan: F5<br>Machinist: F15<br>Red Battlemage: K3<br>Knight: K2<br>Monk: B10<br>Time Battlemage: P15<br>Foebreaker: B4<br>Archer: I18<br>Black Mage: Q14<br>Bushi: D9<br>Shikari: D16
</td>
<td style="text-align:left"><a href="/wiki/Shemhazai_(Final_Fantasy_XII)" title="Shemhazai (Final Fantasy XII)">Shemhazai</a>
</td></tr>
<tr id="Hashmal">
<th><span id="Hashmal" class="attach">Hashmal</span>
</th>
<td>Summon
</td>
<td>50
</td>
<td style="text-align:right">White Mage: H18<br>Uhlan: I12<br>Machinist: H10<br>Red Battlemage: D2<br>Knight: B16<br>Monk: B8<br>Time Battlemage: J2<br>Foebreaker: F2<br>Archer: J1<br>Black Mage: O11<br>Bushi: M6<br>Shikari: C11
</td>
<td style="text-align:left"><a href="/wiki/Hashmal_(Final_Fantasy_XII)" title="Hashmal (Final Fantasy XII)">Hashmal</a>
</td></tr>
<tr id="Cúchulainn">
<th><span id="Cúchulainn" class="attach">Cúchulainn</span>
</th>
<td>Summon
</td>
<td>50
</td>
<td style="text-align:right">White Mage: F2<br>Uhlan: K17<br>Machinist: J14<br>Red Battlemage: L6<br>Knight: J7<br>Monk: D1<br>Time Battlemage: J15<br>Foebreaker: D2<br>Archer: O11<br>Black Mage: M18<br>Bushi: E13<br>Shikari: K4
</td>
<td style="text-align:left"><a href="/wiki/C%C3%BAchulainn_(Final_Fantasy_XII)" title="Cúchulainn (Final Fantasy XII)">Cúchulainn</a>
</td></tr>
<tr id="Zeromus">
<th><span id="Zeromus" class="attach">Zeromus</span>
</th>
<td>Summon
</td>
<td>65
</td>
<td style="text-align:right">White Mage: B4<br>Uhlan: C1<br>Machinist: A13<br>Red Battlemage: B6<br>Knight: J12<br>Monk: O7<br>Time Battlemage: G9<br>Foebreaker: B13<br>Archer: H7<br>Black Mage: I16<br>Bushi: C15<br>Shikari: K13
</td>
<td style="text-align:left"><a href="/wiki/Zeromus_(Final_Fantasy_XII)" title="Zeromus (Final Fantasy XII)">Zeromus</a>
</td></tr>
<tr id="Exodus-int">
<th><span id="Exodus" class="attach">Exodus</span>
</th>
<td>Summon
</td>
<td>65
</td>
<td style="text-align:right">White Mage: M9<br>Uhlan: H6<br>Machinist: B2<br>Red Battlemage: O4<br>Knight: M8<br>Monk: F14<br>Time Battlemage: C4<br>Foebreaker: B10<br>Archer: Q8<br>Black Mage: O18<br>Bushi: B12<br>Shikari: N6
</td>
<td style="text-align:left"><a href="/wiki/Exodus_(Final_Fantasy_XII)" title="Exodus (Final Fantasy XII)">Exodus</a>
</td></tr>
<tr id="Famfrit">
<th><span id="Famfrit" class="attach">Famfrit</span>
</th>
<td>Summon
</td>
<td>100
</td>
<td style="text-align:right">White Mage: E9<br>Uhlan: M13<br>Machinist: N10<br>Red Battlemage: O8<br>Knight: N10<br>Monk: J14<br>Time Battlemage: B9<br>Foebreaker: O16<br>Archer: E3<br>Black Mage: F16<br>Bushi: J13<br>Shikari: N12
</td>
<td style="text-align:left"><a href="/wiki/Famfrit_(Final_Fantasy_XII)" title="Famfrit (Final Fantasy XII)">Famfrit</a>
</td></tr>
<tr id="Chaos">
<th><span id="Chaos" class="attach">Chaos</span>
</th>
<td>Summon
</td>
<td>100
</td>
<td style="text-align:right">White Mage: P4<br>Uhlan: M9<br>Machinist: O1<br>Red Battlemage: N17<br>Knight: L15<br>Monk: O9<br>Time Battlemage: H12<br>Foebreaker: P15<br>Archer: E12<br>Black Mage: D16<br>Bushi: I17<br>Shikari: P3
</td>
<td style="text-align:left"><a href="/wiki/Chaos_(Final_Fantasy_XII)" title="Chaos (Final Fantasy XII)">Chaos</a>
</td></tr>
<tr id="Ultima">
<th><span id="Ultima" class="attach">Ultima</span>
</th>
<td>Summon
</td>
<td>115
</td>
<td style="text-align:right">White Mage: P7<br>Uhlan: K5<br>Machinist: N15<br>Red Battlemage: Q13<br>Knight: P13<br>Monk: P12<br>Time Battlemage: G15<br>Foebreaker: O9<br>Archer: B9<br>Black Mage: B14<br>Bushi: G13<br>Shikari: N2
</td>
<td style="text-align:left"><a href="/wiki/Ultima_(Final_Fantasy_XII)" title="Ultima (Final Fantasy XII)">Ultima</a>
</td></tr>
<tr id="Zodiark">
<th><span id="Zodiark" class="attach">Zodiark</span>
</th>
<td>Summon
</td>
<td>200
</td>
<td style="text-align:right">White Mage: B8<br>Uhlan: L3<br>Machinist: Q12<br>Red Battlemage: G13<br>Knight: N15<br>Monk: M15<br>Time Battlemage: C16<br>Foebreaker: P10<br>Archer: B10<br>Black Mage: E2<br>Bushi: F18<br>Shikari: P14
</td>
<td style="text-align:left"><a href="/wiki/Zodiark_(Final_Fantasy_XII)" title="Zodiark (Final Fantasy XII)">Zodiark</a>
</td></tr>
<tr id="Quickening-int">
<th><span id="Quickening" class="attach">Quickening</span>
</th>
<td>Quickening
</td>
<td>50
</td>
<td style="text-align:right">White Mage: F13<br>Uhlan: A9<br>Machinist: J6<br>Red Battlemage: F2<br>Knight: H11<br>Monk: K4<br>Time Battlemage: N7<br>Foebreaker: J2<br>Archer: M6<br>Black Mage: I2<br>Bushi: J11<br>Shikari: A8
</td>
<td style="text-align:left"><i><a href="/wiki/Quickening_(ability)" title="Quickening (ability)">Quickening</a></i>
</td></tr>
<tr>
<th>Quickening
</th>
<td>Quickening
</td>
<td>75
</td>
<td style="text-align:right">White Mage: I4<br>Uhlan: G14<br>Machinist: D1<br>Red Battlemage: M3<br>Knight: G2<br>Monk: B6<br>Time Battlemage: H2<br>Foebreaker: G2<br>Archer: H13<br>Black Mage: K18<br>Bushi: O10<br>Shikari: B4
</td>
<td style="text-align:left"><i><a href="/wiki/Quickening_(ability)" title="Quickening (ability)">Quickening</a></i>
</td></tr>
<tr>
<th>Quickening
</th>
<td>Quickening
</td>
<td>100
</td>
<td style="text-align:right">White Mage: K18<br>Uhlan: H3<br>Machinist: N7<br>Red Battlemage: I16<br>Knight: M5<br>Monk: L9<br>Time Battlemage: C7<br>Foebreaker: B6<br>Archer: C8<br>Black Mage: F7<br>Bushi: O3<br>Shikari: B15
</td>
<td style="text-align:left"><i><a href="/wiki/Quickening_(ability)" title="Quickening (ability)">Quickening</a></i>
</td></tr>
<tr>
<th>Quickening
</th>
<td>Quickening
</td>
<td>125
</td>
<td style="text-align:right">White Mage: N2<br>Uhlan: J1<br>Machinist: P15<br>Red Battlemage: D14<br>Knight: M15<br>Monk: O6<br>Time Battlemage: E16<br>Foebreaker: D16<br>Archer: G1<br>Black Mage: C4<br>Bushi: F16<br>Shikari: N16
</td>
<td style="text-align:left"><i><a href="/wiki/Quickening_(ability)" title="Quickening (ability)">Quickening</a></i>
</td></tr></tbody><tfoot></tfoot></table>
EOD;
    
    $getTable = explode('<tr', $str);
    foreach($getTable as $key => $item){
      // print_r($getTable);
      // die();
      if($key > 1){
        if(strpos($item, 'class="attach"') !== false){
          $_title_ex = explode('</span>', explode('class="attach">', $item)[1])[0];
          $_title = trim(strip_tags($_title_ex));

          $_category = trim(strip_tags(explode('</td>', explode('<td>', $item)[1])[0]));
          $_lp = trim(strip_tags(explode('</td>', explode('<td>', $item)[2])[0]));
          $_board = trim(explode('</td>', explode('<td style="text-align:right">', $item)[1])[0]);
          $_unlocks = trim(strip_tags(explode('</td>', explode('<td style="text-align:left">', $item)[1])[0]));

          $resultado[] = [
            'name' => $_title, 
            'lp' => $_lp, 
            'categoria' => $_category, 
            'boards' => $_board, 
            'unlocks' => $_unlocks
          ];
        }
      }
    }

    require 'app/init/init.php';
    header('Content-Type: text/html; charset=utf-8');
    ini_set('default_charset', 'UTF-8');
    // print_r($new_new_trophies); die();


    $game = 11603; //get correct gameId

    $_local = 'online';
    if($_SERVER['HTTP_HOST'] == 'localhost'){
        $_local = 'local';
    }
    $server_api_path = '/home/u861463653/domains/ffcrystal.com/public_html/nibel/public';
    if($_local == 'local'){
        $server_api_path = '/ifrit/www/ffcrystal/nibel/public';
    }

    $lastCount = 0;
    foreach($resultado as $k => $data){
      $findCategory = $app->Db()->prepare("SELECT id FROM games_licenses_categories WHERE title LIKE ? LIMIT 0,1");
      $findCategory->execute([$data['categoria']]);
      $categoryId = $findCategory->fetchAll(\PDO::FETCH_ASSOC);
      $category = (isset($categoryId[0]) ? $categoryId[0]['id'] : null);

      if(empty($category)){
        $sql_in = "INSERT INTO `games_licenses_categories`(`games_id`, `title`, `created_at`, `updated_at`) 
              VALUES (?, ?, NOW(), NOW())";
        $up  = $app->Db()->prepare($sql_in);
        $up->execute([$game, $data['categoria']]);

        $lastCategory = $app->Db()->query("SELECT id FROM games_licenses_categories ORDER BY id DESC LIMIT 0,1");
        $lastCategoryID = $lastCategory->fetchAll(\PDO::FETCH_ASSOC);
        $category = $lastCategoryID[0]['id'];
      }

      $sql_in = "INSERT INTO `games_licenses`(`games_id`, `games_licenses_categories_id`, `title`, `lp`, `boards`, `unlock`, `created_at`, `updated_at`) 
                      VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";
      $up  = $app->Db()->prepare($sql_in);
      $up->execute([$game, $category, $data['name'], $data['lp'], $data['boards'], $data['unlocks']]);
    }
    echo 'executado para game ' . $game . ' - ' . date("Y/m/d H:i:s");