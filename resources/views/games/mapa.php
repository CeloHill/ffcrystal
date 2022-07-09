<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    Mapa
                    <span class="subtitulo">Mapa de <?=$game['title']?></span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div id="map">
                        </div>
                    </div>
                </div>
            </section>
            <aside class="col-lg-4">
                <section class="bloco-lateral">
                    <h3>
                        Locais
                        <span class="subtitulo">Menu lateral do mapa</span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico menu-contexto menu-mapa">
                                <?php foreach($locais['list'] as $local){if($local['map_left'] > 0 && $local['map_top'] > 0){?>
                                    <div data-crystal-select="<?=$local['id']?>" title="<?=$local['title']?>" class="bloco-menu">
                                        <div class="interno">
                                            <span class="menu-lateral-icone game-icon"><i class="bi bi-geo-alt-fill"></i></span>
                                            <span class="menu-lateral-texto"><?=$local['title']?></span>
                                            <span class="menu-lateral-total"><i class="bi bi-chevron-down"></i></span>
                                        </div>
                                    </div>
                                    <?php if(isset($local['weapons_buy'])){?>
                                        <div class="bloco-submenu weapons-store"  data-crystal-submenu="<?=$local['id']?>">
                                            <div class="categoria-titulo">
                                                Loja de Armas 
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder">
                                                <?php foreach($local['weapons_buy'] as $weapon){?>
                                                    <div class="bloco-linha">
                                                        <a href="#">
                                                            <img alt="<?=$weapon['title']?>" class="icone" src="<?=$weapon['icone']?>">
                                                            <?=$weapon['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $weapon['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if(isset($local['armors_buy'])){?>
                                        <div class="bloco-submenu armors-store"  data-crystal-submenu="<?=$local['id']?>">
                                            <div class="categoria-titulo">
                                                Loja de Equipamentos
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder">
                                                <?php foreach($local['armors_buy'] as $armor){?>
                                                    <div class="bloco-linha">
                                                        <a href="#">
                                                            <img alt="<?=$armor['title']?>" class="icone" src="<?=$armor['icone']?>">
                                                            <?=$armor['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $armor['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if(isset($local['items_buy'])){?>
                                        <div class="bloco-submenu itens-store"  data-crystal-submenu="<?=$local['id']?>">
                                            <div class="categoria-titulo">
                                                Loja de Itens
                                                <span class="texto-lateral">Preço</span>
                                                <span class="icone-lateral">
                                                    <i class="bi bi-chevron-down"></i>
                                                </span>
                                            </div>
                                            <div class="bloco-holder">
                                                <?php foreach($local['items_buy'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="#">
                                                            <img alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>">
                                                            <?=$item['title']?>
                                                            <span class="price-label">
                                                                <?php
                                                                    if($config['currency_symbol_position'] == 1){
                                                                        echo $config['currency'] . ' '; 
                                                                    }
                                                                    echo $item['price']; 
                                                                    if($config['currency_symbol_position'] == 2){
                                                                        echo  ' ' . $config['currency']; 
                                                                    }          
                                                                ?>                                                  
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php }?>
                                            </div>
                                        </div>
                                    <?php }?>
                                    <?php if(isset($local['items_find']) || isset($local['weapons_find']) || isset($local['armors_find'])){?>
                                        <div class="bloco-submenu tesouros"  data-crystal-submenu="<?=$local['id']?>">
                                            <div class="categoria-titulo">
                                                Tesouros
                                            </div>
                                            <div class="bloco-holder">
                                                <?php if(isset($local['items_find'])){?>
                                                    <div class="categoria-subtitulo">
                                                        Item
                                                    </div>
                                                    <?php foreach($local['items_find'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="#">
                                                            <img alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>">
                                                            <?=$item['title']?>
                                                        </a>
                                                    </div>
                                                <?php }}?>
                                                <?php if(isset($local['weapons_find'])){?>
                                                    <div class="categoria-subtitulo">
                                                        Arma
                                                    </div>
                                                    <?php foreach($local['weapons_find'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="#">
                                                            <img alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>">
                                                            <?=$item['title']?>
                                                        </a>
                                                    </div>
                                                <?php }}?>     
                                                <?php if(isset($local['armors_find'])){?>
                                                    <div class="categoria-subtitulo">
                                                        Equipamentos
                                                    </div>
                                                    <?php foreach($local['armors_find'] as $item){?>
                                                    <div class="bloco-linha">
                                                        <a href="#">
                                                            <img alt="<?=$item['title']?>" class="icone" src="<?=$item['icone']?>">
                                                            <?=$item['title']?>
                                                        </a>
                                                    </div>
                                                <?php }}?>                               
                                            </div>
                                        </div>
                                    <?php }?>
                                <?php }}?>
                            </div>
                        </div>
                    </div>                    
                </section>                       
            </aside>
        </div>
    </div>
</section>
<script>
    function crystalMap(){
        window.map = L.map('map', {
            crs: L.CRS.Simple,
            minZoom: -0.51,
            maxZoom: 3,
            maxBoundsViscosity: 1,
        });
        // [1273, 1080]

        var bounds = [[0,0], [995,1173]];
        map.setMaxBounds(bounds);
        map.setMaxZoom(3);
        map.on('drag', function() {
            map.panInsideBounds(bounds, { animate: false });
        });        
        var image = L.imageOverlay('<?=$config['mapa']?>', bounds).addTo(map);
            map.fitBounds(bounds);

        var locationIcon = L.icon({
                iconUrl: '<?=$this->getSite('url')?>resources/images/mapas/marker-icon.png',
                iconSize: [40, 40],
                iconAnchor: [20, 37],
                popupAnchor: [0, -23]
            });

        var enemyIcon = L.icon({
                iconUrl: '<?=$this->getSite('url')?>resources/images/mapas/images/icone-weapons.png',
                iconSize: [21, 22],
                iconAnchor: [10.5, 22],
                popupAnchor: [0, -23]
            });

        var weaponStoreIcon = L.icon({
                iconUrl: '<?=$this->getSite('url')?>resources/images/mapas/images/icone-weapons.png',
                iconSize: [40, 40],
                iconAnchor: [20, 37],
                popupAnchor: [0, -23]
            });

        var armorStoreIcon = L.icon({
                iconUrl: '<?=$this->getSite('url')?>resources/images/mapas/images/icone-armors.png',
                iconSize: [40, 40],
                iconAnchor: [20, 37],
                popupAnchor: [0, -23]
            });

        var itemsStoreIcon = L.icon({
                iconUrl: '<?=$this->getSite('url')?>resources/images/mapas/images/icone-itens.png',
                iconSize: [40, 40],
                iconAnchor: [20, 37],
                popupAnchor: [0, -23]
            });

        var chestIcon = L.icon({
                iconUrl: '<?=$this->getSite('url')?>resources/images/mapas/images/icone-bau.png',
                iconSize: [40, 40],
                iconAnchor: [20, 37],
                popupAnchor: [0, -23]
            });

        var layerLocations = L.layerGroup([])
        var layerEnemies   = L.layerGroup([])
        var layerItens     = L.layerGroup([])
        var layerWeapons   = L.layerGroup([])
        var layerArmors    = L.layerGroup([])

        map.addLayer(layerLocations)
        map.addLayer(layerEnemies)    
        map.addLayer(layerItens)    
        map.addLayer(layerWeapons)    
        map.addLayer(layerArmors)    
        
        L.control.layers({}, {
            'Locais'  : layerLocations,
            'Inimigos': layerEnemies,
            'Itens'   : layerItens,
            'Weapons' : layerWeapons,
            'Armors'  : layerArmors
        }).addTo(map)
        
        window.markers = {
            location: [],
            weaponBuy:[],
            weaponsFind:[],
            armorsBuy:[],
            armorsFind:[],
            itensBuy:[],
            itensFind:[],
        }
        <?php $count = 0; 
            foreach($locais['list'] as $local){                
                if($local['map_top'] > 0 && $local['map_left'] > 0){
                    ?>
                    markers.location[<?=$count?>] = { top: <?=$local['map_top']?>, left: <?=$local['map_left']?>, crystal: <?=$local['id']?>, name: "<?=$local['title']?>", type: locationIcon, layer: layerLocations };
                    <?php if(isset($local['weapons_buy'])){?>
                        markers.weaponBuy[<?=$count?>] = { top: <?=$local['map_top']?>, left: <?=$local['map_left']?>, crystal:  <?=$local['id']?>, name: "Loja de Armas", type: weaponStoreIcon, layer: layerWeapons };
                    <?php }?>
                    <?php if(isset($local['armors_buy'])){?>
                        markers.armorsBuy[<?=$count?>] = { top: <?=$local['map_top']?>, left: <?=$local['map_left']?>, crystal:  <?=$local['id']?>, name: "Loja de Equipamentos", type: armorStoreIcon, layer: layerArmors };
                    <?php }?>
                    <?php if(isset($local['items_buy'])){?>
                        markers.itensBuy[<?=$count?>] = { top: <?=$local['map_top']?>, left: <?=$local['map_left']?>, crystal:  <?=$local['id']?>, name: "Loja de Itens", type: itemsStoreIcon, layer: layerItens };
                    <?php }?>
                    <?php if(isset($local['items_find'])){
                        $countIF = 0;?>
                        markers.itensFind[<?=$count?>] = [];
                        <?php foreach($local['items_find'] as $item){?>
                            markers.itensFind[<?=$count?>][<?=$countIF?>] = { top: <?=$local['map_top']?>, left: <?=$local['map_left']?>, crystal:  <?=$local['id']?>, name: "<b>Item: </b> <?=$item['title']?>", type: chestIcon, layer: layerItens };
                    <?php $countIF++;}
                    }?>
                    <?php if(isset($local['weapons_find'])){
                        $countIF = 0;?>
                        markers.weaponsFind[<?=$count?>] = [];
                        <?php foreach($local['weapons_find'] as $weapon){?>
                            markers.weaponsFind[<?=$count?>][<?=$countIF?>] = { top: <?=$local['map_top']?>, left: <?=$local['map_left']?>, crystal:  <?=$local['id']?>, name: "<b>Arma: </b> <?=$weapon['title']?>", type: chestIcon, layer: layerItens };
                    <?php $countIF++;}
                    }?>
                    <?php if(isset($local['armors_find'])){
                        $countIF = 0;?>
                        markers.armorsFind[<?=$count?>] = [];
                        <?php foreach($local['armors_find'] as $armor){?>
                            markers.armorsFind[<?=$count?>][<?=$countIF?>] = { top: <?=$local['map_top']?>, left: <?=$local['map_left']?>, crystal:  <?=$local['id']?>, name: "<b>Equipamento: </b> <?=$armor['title']?>", type: chestIcon, layer: layerItens };
                    <?php $countIF++;}
                    }?>
            <?php $count++;}
        }?>
        markers.location.forEach(function(mark, index) {
            let thisMarker = L.marker([mark.top, mark.left], {icon: mark.type, riseOnHover:true, draggable:true});
            if(markers.weaponBuy[index] == undefined && markers.armorsBuy[index] == undefined && markers.itensBuy[index] == undefined && markers.itensFind[index] == undefined && markers.weaponsFind[index] == undefined && markers.armorsFind[index] == undefined){
                thisMarker.addTo(mark.layer);
            }else{
                var markersGroup = L.markerClusterGroup({
                    spiderfyOnMaxZoom: true,
                    zoomToBoundsOnClick:false,
                    showCoverageOnHover:true,
                    animateAddingMarkers:false,
                    animate:true,		
                    singleMarkerMode: false,
                    disableClusteringAtZoom: null,
                    spiderLegPolylineOptions: { weight: 1, color: '#ecb520', opacity: 0.2 }
                }); 
            }

            //START DEVELOPER CHEAT...
            thisMarker.on("dragend",function(){
                console.log('top', this._latlng.lat, 'left', this._latlng.lng);
            });
            //END DEVELOPER CHEAT...

            thisMarker.bindPopup(mark.name, {closeButton: false, className: "crystal-popup"});

            if(mark.type == locationIcon){
                $(thisMarker._icon).attr('data-crystal-click-id', mark.crystal);
                thisMarker.on('mouseover', function (e) {
                    this.openPopup();
                });
            }else{
                thisMarker.on('mouseover', function (e) {
                    this.openPopup();
                    $('.crystalblock').fadeOut();
                });
            }

            thisMarker.on('click', function (e) {
                $('[data-crystal-select]').each(function(index, item){
                    $(this).removeClass('selecionado')
                });
                
                $('[data-crystal-select="' + mark.crystal + '"]').click();
                $('html, body').animate({scrollTop:$('[data-crystal-select="' + mark.crystal + '"]').position().top}, 'fast');
            });

            $('[data-crystal-select="' + mark.crystal + '"]').on('click', function(){
                map.closePopup();
                thisMarker.bindPopup(mark.name, {closeButton: false, className: "crystal-popup"});
                thisMarker.openPopup();
                $('[data-crystal-select]').each(function(index, item){
                    $(this).removeClass('selecionado')
                });
                // $(this).addClass('selecionado');
                map.setView( [mark.top, mark.left], 1);
            });

            if(markers.weaponBuy[index] !== undefined){
                let weaponBuyMarker = L.marker([markers.weaponBuy[index].top, markers.weaponBuy[index].left], {icon: markers.weaponBuy[index].type, riseOnHover:true, draggable:false});
                weaponBuyMarker.bindPopup(markers.weaponBuy[index].name, {closeButton: false, className: "crystal-popup"});
                $(weaponBuyMarker._icon).attr('data-crystal-click-id', mark.crystal);
                weaponBuyMarker.on('mouseover', function (e) {
                    this.openPopup();
                }).on('click', function(){
                    $('[data-crystal-select="' + mark.crystal + '"]').click();
                    $('html, body').animate({scrollTop:$('[data-crystal-select="' + mark.crystal + '"]').position().top}, 'slow');
                    $('.weapons-store[data-crystal-submenu="' + markers.weaponBuy[index].crystal + '"]').click();
                });;
                
                markersGroup.addLayer(weaponBuyMarker);
                // markersGroup.on('clusterclick', function (a) {
                //     // map.addLayer(L.polygon(a.layer.getConvexHull()));
                // });
                map.addLayer(markersGroup);
            }

            if(markers.armorsBuy[index] !== undefined){
                let armorsBuyMarker = L.marker([markers.armorsBuy[index].top, markers.armorsBuy[index].left], {icon: markers.armorsBuy[index].type, riseOnHover:true, draggable:false});
                armorsBuyMarker.bindPopup(markers.armorsBuy[index].name, {closeButton: false, className: "crystal-popup"});
                $(armorsBuyMarker._icon).attr('data-crystal-click-id', mark.crystal);
                armorsBuyMarker.on('mouseover', function (e) {
                    this.openPopup();
                }).on('click', function(){
                    $('[data-crystal-select="' + mark.crystal + '"]').click();
                    $('html, body').animate({scrollTop:$('[data-crystal-select="' + mark.crystal + '"]').position().top}, 'slow');
                    $('.armors-store[data-crystal-submenu="' + markers.armorsBuy[index].crystal + '"]').click();
                });
                markersGroup.addLayer(armorsBuyMarker);
            }

            if(markers.itensBuy[index] !== undefined){
                let itensBuyMarker = L.marker([markers.itensBuy[index].top, markers.itensBuy[index].left], {icon: markers.itensBuy[index].type, riseOnHover:true, draggable:false});
                itensBuyMarker.bindPopup(markers.itensBuy[index].name, {closeButton: false, className: "crystal-popup"});
                $(itensBuyMarker._icon).attr('data-crystal-click-id', mark.crystal);
                itensBuyMarker.on('mouseover', function (e) {
                    this.openPopup();
                }).on('click', function(){
                    $('[data-crystal-select="' + mark.crystal + '"]').click();
                    $('html, body').animate({scrollTop:$('[data-crystal-select="' + mark.crystal + '"]').position().top}, 'slow');
                    $('.itens-store[data-crystal-submenu="' + markers.itensBuy[index].crystal + '"]').click();
                });
                markersGroup.addLayer(itensBuyMarker);
            }

            if(markers.itensFind[index] !== undefined){
                markers.itensFind[index].forEach(function(itemFind, indexIF){
                    let itensFindMarker = L.marker([itemFind.top, itemFind.left], {icon: itemFind.type, riseOnHover:true, draggable:false});
                    itensFindMarker.bindPopup(itemFind.name, {closeButton: false, className: "crystal-popup"});
                    $(itensFindMarker._icon).attr('data-crystal-click-id', mark.crystal);
                    itensFindMarker.on('mouseover', function (e) {
                        this.openPopup();
                    }).on('click', function(){
                        $('[data-crystal-select="' + mark.crystal + '"]').click();
                        $('html, body').animate({scrollTop:$('[data-crystal-select="' + mark.crystal + '"]').position().top}, 'slow');
                        $('.itens-store[data-crystal-submenu="' + itemFind.crystal + '"]').click();
                    });
                    markersGroup.addLayer(itensFindMarker);
                });
            }

            if(markers.weaponsFind[index] !== undefined){
                markers.weaponsFind[index].forEach(function(weaponFind, indexIF){
                    let weaponsFindMarker = L.marker([weaponFind.top, weaponFind.left], {icon: weaponFind.type, riseOnHover:true, draggable:false});
                    weaponsFindMarker.bindPopup(weaponFind.name, {closeButton: false, className: "crystal-popup"});
                    $(weaponsFindMarker._icon).attr('data-crystal-click-id', mark.crystal);
                    weaponsFindMarker.on('mouseover', function (e) {
                        this.openPopup();
                    }).on('click', function(){
                        $('[data-crystal-select="' + mark.crystal + '"]').click();
                        $('html, body').animate({scrollTop:$('[data-crystal-select="' + mark.crystal + '"]').position().top}, 'slow');
                        $('.itens-store[data-crystal-submenu="' + itemFind.crystal + '"]').click();
                    });
                    markersGroup.addLayer(weaponsFindMarker);
                });
            }

            if(markers.armorsFind[index] !== undefined){
                markers.armorsFind[index].forEach(function(armorFind, indexIF){
                    let armorsFindMarker = L.marker([armorFind.top, armorFind.left], {icon: armorFind.type, riseOnHover:true, draggable:false});
                    armorsFindMarker.bindPopup(armorFind.name, {closeButton: false, className: "crystal-popup"});
                    $(armorsFindMarker._icon).attr('data-crystal-click-id', mark.crystal);
                    armorsFindMarker.on('mouseover', function (e) {
                        this.openPopup();
                    }).on('click', function(){
                        $('[data-crystal-select="' + mark.crystal + '"]').click();
                        $('html, body').animate({scrollTop:$('[data-crystal-select="' + mark.crystal + '"]').position().top}, 'slow');
                        $('.itens-store[data-crystal-submenu="' + itemFind.crystal + '"]').click();
                    });
                    markersGroup.addLayer(armorsFindMarker);
                });
            }

            if(markers.weaponBuy[index] !== undefined || markers.armorsBuy[index] !== undefined || markers.itensBuy[index] !== undefined || markers.itensFind[index] !== undefined || markers.weaponsFind[index] !== undefined || markers.armorsFind[index] !== undefined){               
                var clickedMarker = "";

                map.on('zoomend', function() {
                    if (clickedMarker !== "" && map.getZoom() == map.options.maxZoom) {
                        clickedMarker.__parent.spiderfy();
                        clickedMarker="";
                    }
                });    

                markersGroup.on('clusterclick', function (a) {
                    $('[data-crystal-select="' + mark.crystal + '"]').click();
                    $('html, body').animate({scrollTop:$('[data-crystal-select="' + mark.crystal + '"]').position().top}, 'slow');

                    if (a.layer._childCount > 0) {
                        var clusterMarkers = a.layer.getAllChildMarkers();
                        clickedMarker  = clusterMarkers[0];
                    }
                    
                    map.on('zoomend', function() {
                        if (map.getZoom() == map.options.maxZoom) {
                            console.log(map.getZoom(), map.options.maxZoom);
                            a.layer.spiderfy();
                        }
                    });

                    // if (map.getZoom() == map.options.maxZoom) {
                    //     a.layer.spiderfy();
                    // }else{
                    //     a.layer.unspiderfy();
                    // }
                }).on('clustermouseover', function(a){
                    console.log($(this)[0]);
                });             
                // var featureCollection = [{
                //     "type": "Feature",
                //     "properties": {
                //     "title": "Feature One"
                //     },
                //     "geometry": {
                //         "type": "Point",
                //         "coordinates": [-104.99, 39.73]
                //     }
                // },{
                //     "type": "Feature",
                //     "properties": {
                //     "title": "Feature Two"
                //     },
                //     "geometry": {
                //         "type": "Point",
                //         "coordinates": [-104.96, 39.73]
                //     }
                // }];
                // var geoJsonLayer = L.geoJson(featureCollection, {
                //     onEachFeature: function (feature, layer) {
                //         layer.bindPopup(feature.properties.title);
                //         layer.on("mouseover", function () {
                //             layer.openPopup();
                //         });
                //         layer.on("mouseout", function () {
                //             layer.closePopup();
                //         });
                //     }
                // }).addTo(map);                
                
                markersGroup.addLayer(thisMarker,{chunkedLoading:true});
                map.addLayer(markersGroup);
            }
        });
    }
    docReady(function() {
        crystalMap();
        $('.menu-contexto .bloco-submenu').on('click', function(){
            if($(this).find('.bloco-holder').hasClass('open')){
                $(this).find('.bloco-holder').removeClass('open');
                $(this).find('.categoria-titulo').removeClass('open');
            }else{
                $(this).find('.bloco-holder').addClass('open');
                $(this).find('.categoria-titulo').addClass('open');
            }
        });
        $('.menu-contexto .bloco-menu').on('click', function(){
            if($(this).hasClass('selecionado')){
                $(this).removeClass('selecionado');
                $(this).find('.bloco-submenu').removeClass('open');
                $(this).find('.bloco-holder').removeClass('open');
                $(this).find('.categoria-titulo').removeClass('open');
            }else{
                $('.bloco-submenu').removeClass('open');
                $('.bloco-holder').removeClass('open');
                $('.categoria-titulo').removeClass('open');

                $(this).addClass('selecionado');
                $("[data-crystal-submenu='" + $(this).attr('data-crystal-select') + "']").addClass('open');
            }
        });
        var scrollTop     = $(window).scrollTop(),
            elementOffset = $('#map').offset().top,
            distance      = ((elementOffset) - 10); 

        $(window).scroll(function(e){ 
            var $el = $('#map'); 
            var isPositionFixed = ($el.hasClass('mapAlwaysOnTop'));

            console.log(distance);

            if ($(this).scrollTop() > distance && !isPositionFixed){ 
                $el.css('width', $el.width());
                $el.addClass('mapAlwaysOnTop');                 
            }

            if ($(this).scrollTop() < distance && isPositionFixed){
                $el.css('width', '');
                $el.removeClass('mapAlwaysOnTop'); 
            } 
        });
        // map.setView( [70, 120], 1);
    });     
</script>
