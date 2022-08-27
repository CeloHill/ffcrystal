<?php     

    // $ch = curl_init();
	// $timeout = 15;
	// // $proxy = '127.0.0.1:8080';
    // // the url to fetch
	// curl_setopt($ch, CURLOPT_URL, 'https://www.cavesofnarshe.com/ff9/weapons.php?type=thief+sword');
    // curl_setopt($ch, CURLOPT_USERAGENT,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/74.0.3729.169 Safari/537.36');
    // curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
    // curl_setopt($ch, CURLOPT_AUTOREFERER, true); 
    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    // curl_setopt($ch, CURLOPT_HTTPPROXYTUNNEL, 0);
    // // curl_setopt($ch, CURLOPT_PROXY, '177.220.173.58:8080');
    // curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    // curl_setopt($ch, CURLOPT_VERBOSE, 1);
    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
	// curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
	// curl_setopt($ch, CURLOPT_HEADER, TRUE);
	// // curl_setopt($ch, CURLOPT_HTTPHEADER, array("REMOTE_ADDR: 52.1.153.236", "HTTP_X_FORWARDED_FOR: 52.1.153.236"));
	// // curl_setopt($ch, CURLOPT_PROXY, $proxy);
	// // curl_setopt($ch, CURLOPT_PROXYTYPE, 7);
    // $data = curl_exec($ch);

    // // if(curl_exec($ch) === false)
    // // {
    // //     echo 'Curl error: ' . curl_error($ch);
    // // }else{
    // //     echo 'Operation completed without any errors';
    // // }
    // curl_close($ch);

	// echo $data; die();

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
    // header("Content-Type: text/plain");
    // <img1 title="Platinum" src="/lib/img/icons/40-platinum.png" />
    // <img1 title="Bronze" src="/lib/img/icons/40-bronze.png" />
    // <img1 title="Silver" src="/lib/img/icons/40-silver.png" />
    // <img1 title="Gold" src="/lib/img/icons/40-gold.png" />
$str = <<<EOD
<table class="zebra">
    <tbody>
        <tr></tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/93-endwalker" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/93Sece48a.png, https://i.psnprofiles.com/games/10c1f3/trophies/93M944011.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/93Sece48a.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/93-endwalker">Endwalker</a><br />
                Complete the main scenario quest "Endwalker."
            </td>

            <td>
                <span class="separator right" <center=""> <span class="typo-top">0/37860</span><br /> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity rare" src="/lib/img/layout/spacer.png" />19.3%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">38.06%</span><br />
                    <span class="typo-bottom"><nobr>Uncommon</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Silver
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/94-the-art-of-war-v" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/94Se41443.png, https://i.psnprofiles.com/games/10c1f3/trophies/94M264365.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/94Se41443.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/94-the-art-of-war-v">The Art of War V</a><br />
                Reach level 90 with any Disciple of War or Magic.
            </td>

            <td>
                <span class="separator right" <center=""> <span class="typo-top">0/90</span><br /> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity rare" src="/lib/img/layout/spacer.png" />21.6%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">41.34%</span><br />
                    <span class="typo-bottom"><nobr>Uncommon</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/95-youve-got-the-touch-v" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/95S2bb596.png, https://i.psnprofiles.com/games/10c1f3/trophies/95Mbdfb44.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/95S2bb596.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/95-youve-got-the-touch-v">You've Got the Touch V</a><br />
                Reach level 90 with any Disciple of the Hand.
            </td>

            <td>
                <span class="separator right" <center=""> <span class="typo-top">0/90</span><br /> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity very-rare" src="/lib/img/layout/spacer.png" />9.5%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Very Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">19.22%</span><br />
                    <span class="typo-bottom"><nobr>Rare</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/96-green-thumb-v" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/96Sf98b5a.png, https://i.psnprofiles.com/games/10c1f3/trophies/96Mf540dc.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/96Sf98b5a.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/96-green-thumb-v">Green Thumb V</a><br />
                Reach level 90 with any Disciple of the Land.
            </td>

            <td>
                <span class="separator right" <center=""> <span class="typo-top">0/90</span><br /> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity very-rare" src="/lib/img/layout/spacer.png" />9.9%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Very Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">21.49%</span><br />
                    <span class="typo-bottom"><nobr>Uncommon</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/97-bound-by-hope" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/97Sbc4f2e.png, https://i.psnprofiles.com/games/10c1f3/trophies/97M2ce2e9.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/97Sbc4f2e.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/97-bound-by-hope">Bound by Hope</a><br />
                Achieve trust level 90 with the avatars for Alphinaud, Alisaie, Thancred, Urianger, Y'shtola, G'raha Tia, and Estinien.
            </td>

            <td>
                <span class="separator" <="" span=""> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity ultra-rare" src="/lib/img/layout/spacer.png" />0.5%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">2.21%</span><br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Silver
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/98-take-your-s-game-further" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/98Se94032.png, https://i.psnprofiles.com/games/10c1f3/trophies/98Mc2c57f.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/98Se94032.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/98-take-your-s-game-further">Take Your S Game Further</a><br />
                Slay 30 rank S elite marks in Endwalker regions.
            </td>

            <td>
                <span class="separator right" <center=""> <span class="typo-top">0/30</span><br /> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity ultra-rare" src="/lib/img/layout/spacer.png" />0.4%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">3.38%</span><br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/99-take-your-a-game-further" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/99Sf1cf27.png, https://i.psnprofiles.com/games/10c1f3/trophies/99Ma8f36f.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/99Sf1cf27.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/99-take-your-a-game-further">Take Your A Game Further</a><br />
                Slay 100 rank A elite marks in Endwalker regions.
            </td>

            <td>
                <span class="separator right" <center=""> <span class="typo-top">0/100</span><br /> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity ultra-rare" src="/lib/img/layout/spacer.png" />1.5%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">6.09%</span><br />
                    <span class="typo-bottom"><nobr>Very Rare</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/100-dont-go-into-the-light" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/100S603ba9.png, https://i.psnprofiles.com/games/10c1f3/trophies/100Ma9e07e.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/100S603ba9.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/100-dont-go-into-the-light">Don't Go Into the Light</a><br />
                Successfully complete the FATE "Devout Pilgrims vs. Daivadipa" with the highest rating possible.
            </td>

            <td>
                <span class="separator" <="" span=""> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity very-rare" src="/lib/img/layout/spacer.png" />5.2%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Very Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">13.90%</span><br />
                    <span class="typo-bottom"><nobr>Rare</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/101-prototypical" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/101Sce860d.png, https://i.psnprofiles.com/games/10c1f3/trophies/101Meecf8c.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/101Sce860d.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/101-prototypical">Prototypical</a><br />
                Successfully complete the FATE "Omicron Recall: Killing Order" with the highest rating possible.
            </td>

            <td>
                <span class="separator" <="" span=""> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity very-rare" src="/lib/img/layout/spacer.png" />6.2%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Very Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">15.85%</span><br />
                    <span class="typo-bottom"><nobr>Rare</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/102-end-in-sight" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/102S0c0878.png, https://i.psnprofiles.com/games/10c1f3/trophies/102M4f80ab.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/102S0c0878.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/102-end-in-sight">End in Sight</a><br />
                Complete entries 1-46 in your Endwalker sightseeing log.
            </td>

            <td>
                <span class="separator right" <center=""> <span class="typo-top">0/46</span><br /> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity ultra-rare" src="/lib/img/layout/spacer.png" />0.9%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">7.49%</span><br />
                    <span class="typo-bottom"><nobr>Very Rare</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/103-triple-decker" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/103Sb5543b.png, https://i.psnprofiles.com/games/10c1f3/trophies/103M900ce9.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/103Sb5543b.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/103-triple-decker">Triple-decker</a><br />
                Obtain 344 unique Triple Triad cards.
            </td>

            <td>
                <span class="separator right" <center=""> <span class="typo-top">0/344</span><br /> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity ultra-rare" src="/lib/img/layout/spacer.png" />0.1%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">0.70%</span><br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/104-bat-out-of-hell" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/104Sfa4e85.png, https://i.psnprofiles.com/games/10c1f3/trophies/104M357ed5.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/104Sfa4e85.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/104-bat-out-of-hell">Bat Out of Hell</a><br />
                Complete Asphodelos.
            </td>

            <td>
                <span class="separator" <="" span=""> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity very-rare" src="/lib/img/layout/spacer.png" />13.8%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Very Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">27.01%</span><br />
                    <span class="typo-bottom"><nobr>Uncommon</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/105-savage-bat-out-of-hell" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/105Sff0bc7.png, https://i.psnprofiles.com/games/10c1f3/trophies/105Mdb0844.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/105Sff0bc7.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/105-savage-bat-out-of-hell">Savage Bat Out of Hell</a><br />
                Complete Asphodelos (Savage).
            </td>

            <td>
                <span class="separator" <="" span=""> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity ultra-rare" src="/lib/img/layout/spacer.png" />1.5%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">2.34%</span><br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Silver
                </span>
            </td>
        </tr>

        <tr class="">
            <td>
                <a href="/trophy/12696-final-fantasy-xiv/106-milk-those-ways" class="dlc-icon">
                    <picture class="trophy unearned unowned">
                        <source srcset="https://i.psnprofiles.com/games/10c1f3/trophies/106S945c1a.png, https://i.psnprofiles.com/games/10c1f3/trophies/106M09dcf5.png 1.1x" />
                        <img src="https://i.psnprofiles.com/games/10c1f3/trophies/106S945c1a.png" />
                    </picture>
                </a>
            </td>
            <td style="width: 100%;">
                <a class="title" href="/trophy/12696-final-fantasy-xiv/106-milk-those-ways">Milk Those Ways</a><br />
                Raid the Excitatron.
            </td>

            <td>
                <span class="separator" <="" span=""> </span>
            </td>

            <td class="hover-show">
                <span class="separator rarity">
                    <span class="typo-top">
                        <nobr><img class="icon-sprite rarity ultra-rare" src="/lib/img/layout/spacer.png" />3.9%</nobr>
                    </span>
                    <br />
                    <span class="typo-bottom"><nobr>Ultra Rare</nobr></span>
                </span>
            </td>

            <td class="hover-hide">
                <span class="separator rarity">
                    <span class="typo-top">8.02%</span><br />
                    <span class="typo-bottom"><nobr>Very Rare</nobr></span>
                </span>
            </td>

            <td style="padding-right: 10px;">
                <span class="separator left">
                    Bronze
                </span>
            </td>
        </tr>
    </tbody>
</table>


EOD;
    // echo $str; die();
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML($str);
    
    $xpath  = new DOMXPath($dom);
    $nodes  = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' title ')]");
    $nodes2 = $xpath->query("//td");
    // $_img   = $xpath->query("//img/@src")[0]->value;

    $counter = 0;
    $zCounter = 0;
    foreach ($nodes2 as $key => $element) {
        if(!empty(trim($element->nodeValue))){
            $subCounter = 0;
            if(strstr($element->nodeValue, PHP_EOL)){
                $sub = explode(PHP_EOL, $element->nodeValue);
                if(count($sub) > 0){
                    foreach($sub as $info){
                        // $info = preg_replace('/[\000-\031\200-\377]/', '', $info);
                        if(!empty(trim($info))){

                            // if($zCounter != 2){
                                $trophies[$counter][$subCounter] = trim($info);
                            // }

                            if($subCounter == 5){
                                $subCounter = 0;
                            }else{
                                $subCounter++;
                            }
                        }

                    }
                    if(!empty($trophies[$counter])){
                        $counter++;
                        if($zCounter == 3){
                            $zCounter = 0;
                        }else{
                            $zCounter++;
                        }
                    }
                }
            }
        }
    }

    // print_r($trophies); die();
    
    $counter = 0;
    foreach ($trophies as $key => $element) {
        if($key != 2 && $key != 6 && $key != 10 && $key != 14 && $key != 18 && $key != 22 && $key != 26 && $key != 30 && $key != 34 && $key != 38 && $key != 42 && $key != 46 && $key != 50 && $key != 54 && $key != 58 && $key != 62 && $key != 66 && $key != 70 && $key != 74 && $key != 78 && $key != 82 && $key != 86 && $key != 90 && $key != 94 && $key != 98 && $key != 102 && $key != 106 && $key != 110 && $key != 114 && $key != 118 && $key != 122 && $key != 126 && $key != 130 && $key != 134 && $key != 138 && $key != 142 && $key != 146 && $key != 150 && $key != 154 && $key != 158 && $key != 162 && $key != 166 && $key != 170 && $key != 174 && $key != 178 && $key != 182 && $key != 186 && $key != 190 && $key != 194 && $key != 198 && $key != 202 && $key != 206 && $key != 210 && $key != 214 && $key != 218 && $key != 222 && $key != 226 && $key != 230 && $key != 234 && $key != 238 && $key != 242 && $key != 246 && $key != 250 && $key != 254 && $key != 258 && $key != 262 && $key != 266 && $key != 270 && $key != 274 && $key != 278 && $key != 282 && $key != 286 && $key != 290 && $key != 294 && $key != 298){
            $new_trophies[] = $element;
            $counter++;
        }else{
            // $new_trophies[] = $element;
            $counter = 0;
        }
    } 

    // print_r($new_trophies); die();

    $counter = 0;
    $subCounter = 0;
    foreach ($new_trophies as $key => $element) {
        // foreach($element as $el){
        //     $new_new_trophies[$counter] = $element;
        // }
        // if($subCounter < 2){
            if(!isset($new_new_trophies[$counter][0])){
                $new_new_trophies[$counter] = $element;
            }elseif(!isset($new_new_trophies[$counter][2])){
                $new_new_trophies[$counter][2] = $element[0];
            }elseif(!isset($new_new_trophies[$counter][3])){
                $new_new_trophies[$counter][3] = $element[0];
                $counter++;    
            }

        //     $subCounter++;
        // }else{
        //     $counter++;
        //     $subCounter = 0;
        // }
    } 

    require 'app/init/init.php';
    header('Content-Type: text/html; charset=utf-8');
    ini_set('default_charset', 'UTF-8');
    print_r($new_new_trophies); die();


    $game = 11721; //get correct gameId
    $lang = 'en';

    // $lang = 'ptbr';
    $type = '0';
    foreach($new_new_trophies as $k => $data){
        if($data[3] == 'Bronze'){
            $type = 1;
        }elseif($data[3] == 'Silver'){
            $type = 2;
        }elseif($data[3] == 'Ouro'){
            $type = 3;
        }elseif($data[3] == 'Platina'){
            $type = 4;
        }
        $rarity = rtrim((!empty($data[2]) ? $data[2] : 0), "%");
        // echo $rarity . '|';
        if($lang == 'en'){
            $sql_in = "INSERT INTO `trophies`(`games_id`, `name_$lang`, `requirement_$lang`, `trophies_types_id`, `rarity`, `order`) 
                            VALUES ($game, '" . addslashes($data[0]) ."', '" . addslashes($data[1]) ."', '" . $type ."', '" . $rarity ."', " . ($k+1) .")";
        }else{
            $sql_in = "UPDATE `trophies` SET `name_$lang` = '" . addslashes(utf8_decode($data[0])) ."', `requirement_$lang` = '" . addslashes(utf8_decode($data[1])) ."' WHERE games_id = $game AND `order` = " . ($k+1);
        }
        $up  = $app->Db()->prepare($sql_in);
        $up->execute();
            
    
        // }
        // $in->execute(); 
    }
    echo 'executado para game ' . $game . ' - ' . date("Y/m/d H:i:s");