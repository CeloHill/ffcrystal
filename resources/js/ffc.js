/**
 * JS RESPONSÁVEL PELO FUNCIONAMENTO DO PORTAL
 * CRIADO POR MARCELO HILLESHEIM
 */

// início do crystal js. Substituto do JQuery

(function(window){
    var cjs = function( selector ){
        var option = {
            on( event, fn ){                
                if(fn === undefined){
                    if(event === 'keydown' || event === 'keyup' || event === 'keypress'){
                        if(typeof selector === 'object'){
                            if(selector.length == undefined){
                                selector.dispatchEvent(new KeyboardEvent(event,{'key':'a'}));
                            }else{
                                selector.forEach(function(item){
                                    item.dispatchEvent(new KeyboardEvent(event,{'key':'a'}));
                                })
                            }        
                        }else{
                            const list = document.querySelectorAll(selector);
                            list.forEach(v => {
                                v.dispatchEvent(new KeyboardEvent(event,{'key':'a'}));
                            });
                        }
                    }else if(event === 'click'){
                        if(typeof selector === 'object'){
                            if(selector.length == undefined){
                                selector.click();
                            }else{
                                selector.forEach(function(item){
                                    item.click();
                                })
                            }        
                        }else{
                            document.querySelector(selector).click();
                        }
                    }
                }else{
                    if(typeof selector === 'object'){
                        if(selector.length === undefined || selector.length == 0){
                            selector.addEventListener(event, fn);
                            selector.replaceWith(selector.cloneNode(true));
                        }else{
                            if(Object.is(window, selector)){
                                selector.addEventListener(event, fn);
                            }else{    
                                selector.forEach(function(item){
                                    item.addEventListener(event, fn);
                                    item.replaceWith(selector.cloneNode(true));
                                })
                            }
                        }        
                    }else{
                        const list = document.querySelectorAll(selector);
                        list.forEach(v => {
                            v.addEventListener(event, fn)
                        });
                    }
                }
            },

            trigger ( name ) {
                // var event = document.createEvent('Event');
                // event.initEvent(name, true, true); //can bubble, and is cancellable
                // selector.dispatchEvent(event);
            },

            off( event, fn ){                
                if(typeof selector === 'object'){
                    if(selector.length == undefined){
                        selector.addEventListener(event, fn);
                    }else{
                        selector.forEach(function(item){
                            item.removeEventListener(event, fn);
                        })
                    }        
                }else{
                    const list = document.querySelectorAll(selector);
                    list.forEach(v => {
                        v.removeEventListener(event, fn);
                    });
                }
            },
            
            css(name, value){
                const matched = [];
                if(typeof selector === 'object'){
                    if(value !== undefined){
                        selector.style[name] = value;
                    }else{
                        return selector.style[name];
                    }
                }else{
                    const list = document.querySelectorAll(selector);
                    list.forEach(v => {
                        if(value !== undefined){
                            v.style[name] = value;
                        }else{
                            if(typeof name === 'object'){
                                for(var key in name) {
                                    v.style[key] = name[key];
                                }
                            }else{
                                matched.push( v.style[name] );
                            }
                        }
                    });
                }
                return matched.length > 1 ? matched : matched[0];                
            },

            removeAttr( attr ){
                if(typeof selector === 'object'){
                    selector.removeAttribute(attr);
                    if(selector.length == undefined){
                        selector.removeAttribute(attr);
                    }else{
                        selector.forEach(function(item){
                            item.removeAttribute(attr);
                        })
                    }        

                }else{
                    const list = document.querySelectorAll(selector);
                    list.forEach(v => {
                        v.removeAttribute(attr)
                    });
                }
            },

            attr(name, value){
                const matched = [];
                if(typeof selector === 'object'){
                    if(value !== undefined){
                        if(selector.length == undefined){
                            selector.setAttribute(name, value);
                        }else{
                            selector.forEach(function(item){
                                item.setAttribute(name, value);
                            })
                        }
                    }else{
                        return (selector.length == 1) ? selector[0].getAttribute(name) : selector.getAttribute(name);
                    }
                }else{
                    const list = document.querySelectorAll(selector);
                    list.forEach(v => {
                        if(value !== undefined){
                            v.setAttribute(name, value);
                        }else{
                            if(typeof name === 'object'){
                                for(var key in name) {
                                    v.setAttribute(key, name[key]);
                                }
                            }else{
                                matched.push( v.getAttribute(name) );
                            }
                        }
                    });
                }
                return matched.length > 1 ? matched : matched[0];                
            },

            show(){
                if(typeof selector === 'object'){
                    if(selector.length == undefined){
                        selector.style.display = "block";
                    }else{
                        selector.forEach(function(item){
                            item.style.display = "block";
                        })
                    }
                }else{
                    const list = document.querySelectorAll(selector);
                    list.forEach(v => {
                        v.style.display = "block";
                    });
                }

            },

            all(){
                if(typeof selector === 'object'){
                    return selector;
                }else{
                    const list = document.querySelectorAll(selector);
                    return (list.length > 1) ? list : list.length == 0 ? undefined : list;
                }
            },

            remove(){
                if(typeof selector === 'object'){
                    if(selector.length == undefined){
                        selector.remove();
                    }else{
                        selector.forEach(function(item){
                            item.remove();
                        })
                    }
                }else{
                    document.querySelectorAll(selector)
                    .forEach(function(container) {
                        if (!container.innerHTML) { container.remove(); }
                    });
                }
            },

            hide(){
                if(typeof selector === 'object'){
                    if(selector.length == undefined){
                        selector.style.display = "none";
                    }else{
                        selector.forEach(function(item){
                            item.style.display = "none";
                        })
                    }
                }else{
                    const list = document.querySelectorAll(selector);
                    list.forEach(v => {
                        v.style.display = "none";
                    });
                }
            },

            hasClass( className ){
                if(typeof selector === 'object'){
                    if(selector.length == undefined){
                        return selector.classList.contains(className);
                    }else{
                        selector.forEach(function(item){
                            return selector[0].classList.contains(className);
                        })
                    }
                }else{
                    return document.querySelector(selector).classList.contains(className);
                }
            },

            addClass( className ){
                if(typeof selector === 'object'){
                    if(selector.length == undefined){
                        selector.classList.add(className);
                    }else{
                        selector.forEach(function(item){
                            item.classList.add(className);
                        })
                    }
                }else{
                    const list = document.querySelectorAll(selector);
                    list.forEach(v => {
                        v.classList.add(className);
                    });
                }
            },

            removeClass( className ){
                if(typeof selector === 'object'){
                    if(selector.length == undefined){
                        selector.classList.remove(className);
                    }else{
                        selector.forEach(function(item){
                            item.classList.remove(className);
                        })
                    }
                }else{
                    const list = document.querySelectorAll(selector);
                    list.forEach(v => {
                        v.classList.remove(className);
                    });
                }
            },

            text( text ){
                if(text == undefined) {
                    if(typeof selector === 'object'){
                        return selector.textContent;
                    }else{
                        return document.querySelector(selector).textContent;
                    }
                }else{
                    if(typeof selector === 'object'){
                        selector.textContent = text;
                    }else{
                        document.querySelector(selector).textContent = text;
                    }
                }
            },

            focus(){
                if(typeof selector === 'object'){
                    selector.focus();
                }else{
                    document.querySelector(selector).focus();
                }
            },

            val( input ){
                const matched = [];
                if(typeof selector === 'object'){
                    if( input != undefined){
                        selector.value = input;
                    }else{
                        return selector.value;
                    }
                }else{
                    // document.querySelector(selector).value = input;
                    const list = document.querySelectorAll(selector);
                    list.forEach(v => {
                        if(input !== undefined){
                            v.value = input;
                        }else{
                            matched.push( v.value );
                        }
                    });
                }
                return matched.length > 1 ? matched : matched[0];
            },

            // focus(){
            //     document.querySelector(selector).focus();
            // },

            html( code ){
                if(typeof selector === 'object'){
                    if(code == undefined){
                        return (selector.innerHTML == '') ? undefined : selector.innerHTML;
                    }else{
                        selector.innerHTML = code;
                    }
                }else{
                    if(code == undefined){
                        return document.querySelector(selector) !== null ? document.querySelector(selector).innerHTML == '' ? undefined : document.querySelector(selector).innerHTML : null;
                    }else{
                        document.querySelector(selector) !== null ? document.querySelector(selector).innerHTML = code : null;
                    }
                }
            },

            append( html ) {
                var appendCode = html;
                // console.log(appendCode);
                if(typeof appendCode == 'string'){
                    var parser = new DOMParser();
                    var doc = parser.parseFromString(appendCode, 'text/html');
                    appendCode = doc.body;
                }

                if(typeof selector === 'object'){
                    return selector.appendChild( appendCode );
                }else{
                    const list = document.querySelectorAll(selector);
                    list.forEach(v => {
                        v.appendChild( appendCode );
                    });
                }
            },
        
            prepend() {
                // return domManip( this, arguments, function( elem ) {
                //     if ( this.nodeType === 1 || this.nodeType === 11 || this.nodeType === 9 ) {
                //         var target = manipulationTarget( this, elem );
                //         target.insertBefore( elem, target.firstChild );
                //     }
                // } );
            },
        
            before() {
                // return domManip( this, arguments, function( elem ) {
                //     if ( this.parentNode ) {
                //         this.parentNode.insertBefore( elem, this );
                //     }
                // } );
            },
        
            after() {
                // return domManip( this, arguments, function( elem ) {
                //     if ( this.parentNode ) {
                //         this.parentNode.insertBefore( elem, this.nextSibling );
                //     }
                // } );
            },
        
            empty() {
                // var elem,
                //     i = 0;
        
                // for ( ; ( elem = this[ i ] ) != null; i++ ) {
                //     if ( elem.nodeType === 1 ) {
        
                //         // Prevent memory leaks
                //         jQuery.cleanData( getAll( elem, false ) );
        
                //         // Remove any remaining nodes
                //         elem.textContent = "";
                //     }
                // }
        
                // return this;
            },
        
            clone( ) {
                
            },          

            find( find_selector ) {
                var found_elements = [];
                var outers;

                if(typeof selector == 'object'){
                    outers = selector;
                }else{
                    outers = document.querySelectorAll(selector);
                }

                if(selector.length != undefined){
                    for(var i=0; i<outers.length; i++) {
                        var elements_in_outer = outers[i].querySelectorAll(find_selector);
                            elements_in_outer = Array.prototype.slice.call(elements_in_outer);
                        found_elements = found_elements.concat(elements_in_outer);
                    }
                }else{
                    // console.log('outers', outers);
                    found_elements = outers.querySelectorAll(find_selector);
                }

                return found_elements;
            },

            scrollLeft( val ){
                if(Object.is(window, selector)){
                    return window.pageXOffset;
                }
            },

            parents(){
                // não revisado
                var elm = document.getElementById("target");
                var parents = getParents(elm);
                
                console.log('parents', Array.prototype.map.call(
                  parents,
                  function(e) {
                    return e.nodeName + (e.id ? "#" + e.id : "");
                  }
                ).join(", "));
                
                function getParents(e) {
                  var result = [];
                  for (var p = e && e.parentElement; p; p = p.parentElement) {
                    result.push(p);
                  }
                  return result;
                }
            },

            width( nWidth ){
                if(typeof selector === 'object'){
                    if(selector.length == undefined){
                        if(nWidth == undefined){
                            return selector.getBoundingClientRect().width;
                        }else{
                            selector.style.width = nWidth+"px";
                        }
                    }else{
                        selector.forEach(function(item){
                            if(nWidth == undefined){
                                return item.getBoundingClientRect().width;
                            }else{
                                item.style.width = nWidth+"px";
                            }
                        })
                    }
                }else{
                    const list = document.querySelectorAll(selector);
                    const matched = [];
                    
                    if(nWidth == undefined){
                        list.forEach(v => {
                            matched.push( v.getBoundingClientRect().width );
                        });
                        return matched.length > 1 ? matched : matched[0];
                    }else{
                        list.forEach(v => {
                            v.style.width = nWidth+"px";
                        });
                    }
                }
            },

            height( nHeight ){
                if(typeof selector === 'object'){
                    if(selector.length == undefined){
                        if(nHeight == undefined){
                            return selector.getBoundingClientRect().height;
                        }else{
                            selector.style.height = nHeight+"px";
                        }
                    }else{
                        selector.forEach(function(item){
                            if(nHeight == undefined){
                                return item.getBoundingClientRect().height;
                            }else{
                                item.style.height = nHeight+"px";
                            }
                        })
                    }
                }else{
                    const list = document.querySelectorAll(selector);
                    const matched = [];
                    
                    if(nHeight == undefined){
                        list.forEach(v => {
                            matched.push( v.getBoundingClientRect().height );
                        });
                        return matched.length > 1 ? matched : matched[0];
                    }else{
                        list.forEach(v => {
                            v.style.height = nHeight+"px";
                        });
                    }
                }
            },

            recParent( node, parent_selector ){
                if(node.matches( parent_selector )){
                    return node;
                }else{
                    if(document.body !== node){
                        return this.recParent(node.parentNode, parent_selector);
                    }else{
                        console.log('recParent não encontrou elemento')
                    }
                }
            },

            parent( parent_selector ){
                if(typeof selector === 'object'){
                    if( parent_selector == undefined ){
                        return selector.parentNode;
                    }else{
                        return this.recParent( selector.parentNode, parent_selector );
                    }
                }else{
                    const list = document.querySelectorAll(selector);
                    const matched = [];
                    if( parent_selector == undefined ){
                        list.forEach(v => {
                            matched.push( v.closest(selector).parentNode );
                        });
                    }else{
                        list.forEach(v => {
                            matched.push( cj(selector).parent( v.closest(selector).parentNode ));
                        });
                    }
                    return matched.length > 1 ? matched : matched[0];
                }
            },

            scrollTop( val ){
                if(Object.is(window, selector)){
                    return window.pageYOffset;
                }
            }
        }
        return option
    }
    window.cjs = cjs;
})(window);

// fim do crystal js. Substituto do JQuery

function site_url(){
    var getUrl = window.location;
    var baseUrl = getUrl.protocol + "//" + getUrl.host + "/";
    if(baseUrl === 'http://localhost/'){
        return '/ffcrystal/';
    }else{
        return '/';
    }
}

function crystalApi(){
    var getUrl = window.location;
    var baseUrl = getUrl.protocol + "//" + getUrl.host + "/";
    if(baseUrl === 'http://localhost/'){
        return 'http://localhost/ffcrystal/';
    }else{
        return baseUrl;
    }
}

function searchSelectArea(area){
    cj('#selected-area').html(area)
    cj('#selected-area').attr('data-area', area)
    cj('#selected-area-mobile').html(area)
    cj('#selected-area-mobile').attr('data-area', area)
    var search = cj('.bloco-pesquisa .bloco input').val();
    var searchMobile = cj('.side-search-mobile .top-opts .search-bar input').val();
    if(search.trim().length > 0){
        reloadSearch(search.trim(), false)
    } else if(searchMobile){
        reloadSearch(searchMobile.trim(), true)
    }
}

function contextSearch(url, fn, params){
    cj('#context-search').on('keyup', function(e){
        var query = { 'q': cj(this).val() };
        digitacao(function(){
            // var area  = $('.dd3-procurar .select .opt-selecionado').attr('data-pesquisa');
            cj('.game-lista, .context-search-results').html('<div class="box-table-loader"><div class="loader"></div></div>');
            cj('.paginacao-bloco .total .num-total').html('...');
            cj('#paginacao-mostrar').hide();

            const info = fetch(url, {
                method:'POST',
                body: JSON.stringify( (params !== undefined) ? {...query, ...params} : query ) 
            })
            .then((response) => response.json())
            .then((info) => {
                return info;
            });
            
            const build = async () => {
                const _json = await info;
                await fn(_json, query);
            };
            
            build();
        }, 500 );
    });
}

function bannerLoader(local){
    var params = {
        local: local,
    }
    var el = cj("#" + local).all();
    if(el !== null){
        const info = fetch(site_url() + 'crystal/loadBanner/', {
            method:'POST',
            body: JSON.stringify( params ) 
        }).then((response) => response.json())
        .then((info) => {
            return info;
        });
        
        const build = async () => {
            const _json = await info;
            cj("#" + local).html( _json.html );
        };
        
        build();
    }
}

function Crystalize(){
    cj('[data-crystal-id], .leaflet-marker-icon').on('mouseenter', function(){
        var rect = this.getBoundingClientRect(),
            scrollLeft = window.pageXOffset || document.documentElement.scrollLeft,
            scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        var left = rect.left + scrollLeft;
        var top = rect.top + scrollTop;
        var cId = cj(this).attr('data-crystal-id');
        if(cId !== undefined){
            var find = false;
            var checkContent = false;
            cj('.crystalblock').css({
                'left': left + 'px', 
                'top': top + 'px', 
            });

            window.crystal.forEach(function(item, index){
                if(cId == item.Id){
                    find = true;
                    cj('.crystalblock .crystal-body .capa').css("background-image", "url('" + crystal[index].Image + "')");
                    cj('.crystalblock .crystal-body .info h4').html(crystal[index].Name);
                    cj('.crystalblock .crystal-body .info .body').html(crystal[index].Body);
                    cj('.crystalblock .crystal-body .info').scrollTop(0);
                    if(crystal[index].Body.length > 0){
                        checkContent = true;
                    }
                }
            });
            
            if(!find){
                const info = fetch(site_url() + 'crystal/location/' + cId + '/', {
                    method:'POST'
                }).then((response) => response.json())
                .then((info) => {
                    return info;
                });
                
                const build = async () => {
                    const _json = await info;
                    cj('.crystalblock .crystal-body .capa').css("background-image", "url('" + _json.Image + "')");
                    cj('.crystalblock .crystal-body .info h4').html(_json.Name);
                    cj('.crystalblock .crystal-body .info .body').html(_json.Body);
                    cj('.crystalblock .crystal-body .info').scrollTop(0);
                    window.crystal.push(_json);
                    if(_json.Body.length > 0){
                        checkContent = true;
                    }
                };
                
                build();

            }
            if(checkContent){
                cj('.crystalblock').show();
            }
        }
    });
}

function tooltipUp(){
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl, {
        trigger : 'hover'
    }))
}

function tooltipForceHide() {
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach((tooltip) => {
        const instance = bootstrap.Tooltip.getInstance(tooltip);
        console.log(instance)
        instance.hide();
    })
}

var digitacao = (function(){
    var timer = 0;
    return function(callback, ms){
        clearTimeout (timer);
        timer = setTimeout(callback, ms);
    };
})();

function reloadSearch(val, mobile){
    if(mobile){
        cj('.side-search-mobile .top-opts .search-bar input').focus();
        cj('.side-search-mobile .top-opts .search-bar input').val(val);
        cj('.side-search-mobile .top-opts .search-bar input').on('keyup');
        // setTimeout(function(){
        //     cj('.bloco-pesquisa').addClass('on');
        //     cj('.bloco-pesquisa .bloco').addClass('focus');
        // },300);
        // cj('.resposta-pesquisa .lista-termo-pesquisa .input-term').text(val);
    }else{
        cj('.bloco-pesquisa .bloco input').focus();
        cj('.bloco-pesquisa .bloco input').val(val);
        cj('.bloco-pesquisa .bloco input').on('keyup');
        setTimeout(function(){
            cj('.bloco-pesquisa').addClass('on');
            cj('.bloco-pesquisa .bloco').addClass('focus');
        },300);
        cj('.resposta-pesquisa .lista-termo-pesquisa .input-term').text(val);
    }
}

function pegaLocal(pos){
    var theItemValue = localStorage.getItem("pesquisas");
    if(theItemValue !== null){
        return theItemValue;
    }else{
        return false;
    }
}

function salvarPesquisaLocal(value){
    var pesquisa = pegaLocal('pesquisas');

    if(pesquisa != false && pesquisa != null){

        var _json = JSON.parse(pesquisa);
        if(_json.pesquisas.length < 10){
            var index = _json.pesquisas.indexOf(value);
            
            if (index > -1) {
                _json.pesquisas.splice(index, 1);
            }

            _json.pesquisas.unshift(value);

        }else if (_json.pesquisas.length == 10){
            _json.pesquisas.unshift(value);
            _json.pesquisas.pop();
        }

        localStorage.setItem('pesquisas', JSON.stringify(_json));
    }else{
        var obj = {'pesquisas': [value]};
        localStorage.setItem('pesquisas', JSON.stringify(obj));
    }
    
    carregaPesquisasLocais();
}

function carregaPesquisasLocais(){
    var lista = pegaLocal('pesquisas');
    var html  = '';
    lista = JSON.parse(lista);
    var _lista = lista.pesquisas;
    
    if(_lista !== undefined){
        Object.keys(_lista).forEach(function(item) {
            html += '<span class="reload-search" onclick="reloadSearch(\'' + _lista[item] + '\')"><i class="bi bi-box-arrow-up"></i>' + _lista[item] + '</span>';
        });

        cj('.resposta-pesquisa .lista-ultimos-termos').html(html);
    }
}

function getListaGaleriaAtual(){
    var lista = [];
    var els   = cj('a[rel]').all();
    els.forEach(function(el, index){
        lista.push(cj(el).attr('href'));
    });
    return lista;
}

function sideSearchMobile(action)
{
    if(action == 'open'){
        cj('#search-input').focus();
        cj('.side-search-mobile').css('right', 0);
    }else{
        cj('.side-search-mobile').css('right', '-100%');
    }
}

function sideMenuMobile(action)
{
    if(action == 'open'){
        cj('.side-menu-mobile').css('left', 0);
    }else{
        cj('.side-menu-mobile').css('left', '-100%');
    }
}

var googleUser = {};
var startApp = function() {
    gapi.load('auth2', function(){
        // Retrieve the singleton for the GoogleAuth library and set up the client.
        auth2 = gapi.auth2.init({
        client_id: '945021511640-bed13v15tssu49dvvv7ffd8sl46gkfue.apps.googleusercontent.com',
        cookiepolicy: 'single_host_origin',
        // Request scopes in addition to 'profile' and 'email'
        // scope: 'additional_scope'
        });
        attachSignin(document.getElementById('custom-bt-login'));
    });
};

function attachSignin(element) {
    auth2.attachClickHandler(element, {},
        function(googleUser) {
            var params = {
                name: googleUser.getBasicProfile().getName(),
                avatar: googleUser.getBasicProfile().getImageUrl(),
                email: googleUser.getBasicProfile().getEmail(),
                id: googleUser.getBasicProfile().getId()
            }
            window.gData = params;
            cj('#login-screen').hide();

            const info = fetch(site_url() + 'crystal/login/google/', {
                method:'POST',
                body: JSON.stringify( params ) 
            }).then((response) => response.json())
            .then((info) => {
                return info;
            });
            
            const build = async () => {
                const _json = await info;
                let html  = ''; 
                if(_json.status == true){
                    let actualUrl = document.location;
                    if(actualUrl.pathname.includes('/login')){
                        window.location.href = site_url()
                    }else{
                        document.location.reload(true);
                    }
                }else if(_json.status == 'noUsername'){
                    cj('#login-screen, #register-screen').hide();
                    let el = cj('#username-screen').all();
                    if(el !== undefined && el.length > 0){
                        cj('#username-screen').show();
                    }else{
                        window.location.href = site_url() + 'login/usuario/';
                    }
                }
            };
            
            build();

        }, function(error) {
            // alert(JSON.stringify(error, undefined, 2));
        });
}

startApp();

function getUserToken(){
    if(localStorage.getItem('userToken') == null){
        const info = fetch(site_url() + 'crystal/generateUserToken/')
        .then((response) => response.json())
        .then((info) => {
            return info;
        });
        
        const build = async () => {
            const _json = await info;
            localStorage.setItem('userToken', _json.userToken);
        };
        
        build();
    }else{
        return localStorage.getItem('userToken');
    }
}

function getReaction(area, id){
    if(area !== null && id > 0){
        return localStorage.getItem(area + '-reaction-' + id);
    }else{
        return false;
    }
}

function removeReaction(area, id){
    if(getReaction(area, id) !== false && getReaction(area, id) !== null){
        updateReactionCounter(getReaction(area, id), 'remove');
    }
    localStorage.removeItem(area + '-reaction-' + id);
    var userToken = getUserToken();
    var params = {
        area: area,
        id: id,
        userToken: userToken
    };

    const info = fetch(site_url() + 'crystal/removeReaction/', {
        method:'POST',
        body: JSON.stringify({ params }) 
    }).then((response) => response.json())
    .then((info) => {
        return info;
    });
    
    const build = async () => {
        const _json = await info;
    };
    
    build();
}

function setReaction(reaction, area, id, force){
    if(getReaction(area, id) == false || getReaction(area, id) == null){
        //total
        var total = parseInt(cj('.reaction-box .react-total').attr('data-total'));
        cj('.reaction-box .react-total').attr('data-total', parseInt(total+1));
        cj('.reaction-box .react-total').html(parseInt(total+1));
        cj('.reaction-box .react-total').show();
    }else{
        updateReactionCounter(getReaction(area, id), 'remove');
    }
    updateReactionCounter(reaction, 'add');
    if(area !== null && id > 0){
        localStorage.setItem(area + '-reaction-' + id, reaction);
    }
    if(force){
        var userToken = getUserToken();
        var params = {
            reaction: reaction,
            area: area,
            id: id,
            userToken: userToken
        };

        const info = fetch(site_url() + 'crystal/reaction/', {
            method:'POST',
            body: JSON.stringify({ params }) 
        }).then((response) => response.json())
        .then((info) => {
            return info;
        });
        
        const build = async () => {
            const _json = await info;
        };
        
        build();
    
    }
}

function updateReactionCounter(reaction, action){
    var newValue = cj('.reaction-box .reacoes-counter .block-inside .opt[data-vote-reaction="' + reaction + '"]').attr('data-votes');
    if(action == 'add'){
        newValue = parseInt(parseInt(newValue) + 1);
    }else{
        if(newValue > 0){
            newValue = parseInt(parseInt(newValue) - 1);
        }
    }
    cj('.reaction-box .reacoes-counter .block-inside .opt[data-vote-reaction="' + reaction + '"]').attr('data-votes', newValue)
    var find  = cj('.reaction-box .reacoes-counter .block-inside .opt[data-vote-reaction="' + reaction + '"]').find('.counter');
    cj(find).html(newValue);
    controlReactionCounter();
}

function controlReactionCounter(){
    cj('.reaction-box .reacoes-counter .block-inside .opt').css('display', 'block');
    cj('.reaction-box .reacoes-counter .block-inside .opt[data-votes="0"]').css('display', 'none');
}

function ScrollTopoSite(){
    var header = cj(".top-main");
    var main   = cj("main");
    var scroll = cj(window).scrollTop();
    
    if (scroll >= 235) {
        header.addClass("menu-reduzido");
        main.addClass("menu-reduzido");
    }else{
        header.removeClass("menu-reduzido");
        main.removeClass("menu-reduzido");
    }
}

 // paginação
 (function(window){
    var elemento;
    var qtdTotal;
    var selecionado;
    var qtdNumeros        = 5;
    var qtdPorPagina      = 20;
    var disable           = false;
    var link              = false;
    var callBack          = false;
    var loader            = '<div  class="lds-ripple loader-paginacao"><div></div><div></div></div>';
    var disableWithLoader = false;

    var values = function( config ){
        if (typeof config !== 'undefined'){
            for (let [key, value] of Object.entries(config)) {
                if( key == 'elemento'){
                    elemento = value;
                }
                
                if( key == 'qtdTotal'){
                    qtdTotal = value;
                }
                
                if( key == 'selecionado'){
                    selecionado = value;
                }
                
                if( key == 'qtdNumeros'){
                    qtdNumeros = value;
                }
                
                if( key == 'link'){
                    link = value;
                }
                
                if( key == 'callBack'){
                    callBack = value;
                }
                
                if( key == 'qtdPorPagina'){
                    qtdPorPagina = value;
                }
                
                if( key == 'disableWithLoader'){
                    disableWithLoader = value;
                }
            }
        }
    };

    var paginacao = {
        disable : function(  bool ){
            if (typeof bool !== 'undefined'){
                if( bool ){
                    if( !cj('.pagination').hasClass('disabled') ){
                        cj('.pagination').addClass('disabled');
                        if( disableWithLoader ){
                            cj('.pagination').prepend( loader );
                        }
                    }
                } else {
                    cj('.pagination').removeClass('disabled');
                    if( disableWithLoader ){
                        cj('.pagination .loader-paginacao').remove();
                    }
                }
                disable = bool;
            }
            return disable;
        },

        init: function( config ){
            var _url         = window.location.href.split('/');
            var pagIndex  = _url.findIndex(element => element == 'pagina');
            var _link        = '';
            if(pagIndex > -1){
                _url.splice(pagIndex, 3);
                _link = _url.join('/');
            }else{
                _url.splice(pagIndex, 1);
                _link = _url.join('/');

            }

            if( !this.disable() ){
                values( config );
                var html              = `<ul class="pagination pagination-sm">`;
                var inicio            = 1;
                var fim               = '';
                var nc                = Math.floor( (parseInt(qtdNumeros - 1)/2) );
                var className         = '';
                var classSetaE        = '';
                var classSetaD        = '';
                var max_pag           = ( parseInt( qtdTotal - qtdPorPagina ) == 0 ? parseInt( qtdTotal / qtdPorPagina ) : parseInt( parseInt( qtdTotal / qtdPorPagina ) + 1 ));

                if( parseInt(selecionado - nc) <= 0 ){
                    inicio = 1;
                }else{
                    inicio = parseInt(selecionado - nc);
                }

                if( parseInt(parseInt(selecionado) + parseInt(nc)) < qtdNumeros ){
                    fim = qtdNumeros;
                }else{
                    if( parseInt(parseInt(selecionado) + parseInt(nc)) <= parseInt(qtdTotal / qtdPorPagina) ){
                        fim = parseInt(parseInt(selecionado) + parseInt(nc));
                    }else{
                        inicio = parseInt( ( max_pag - parseInt( qtdNumeros ) + 1 ) );
                        fim    = max_pag;
                    }
                }
                console.log('inicio/fim/qtdNumeros/parseInt(selecionado + nc)', inicio, fim, qtdNumeros, parseInt(selecionado + nc))

                if(inicio <= 0){
                    inicio = 1;
                }

                if(fim > max_pag){
                    fim = max_pag;
                }

                if( selecionado == max_pag ){
                    classSetaD = 'inactive';
                }

                if( selecionado == 1 ){
                    classSetaE = 'inactive';
                }
                
                html += `<li class="pag-left ` + classSetaE + `"> 
                    <span><i class="bi bi-chevron-left"></i></span> 
                </li>`; 
                console.log('inicio', inicio, fim, qtdPorPagina, qtdTotal)
                for (var i = inicio; i <= fim; i++) {
                    className = '';
                    if(i == selecionado){
                        className = 'active';
                    }

                    // html += `<li class="` + className + `"> 
                    //             <a href="#">` + i + `</a>
                    //         </li>`;
                    if(link){
                        html += `<li class="` + className + `"> 
                                    <a href="` + _link + `/pagina/` + i + `/">` + i + `</a>
                                </li>`;
                    }else{
                        html += `<li class="` + className + `"> 
                                    <span>` + i + `</span>
                                </li>`;
                    }
                }
                html += `<li class="pag-right ` + classSetaD + `"> 
                            <span><i class="bi bi-chevron-right"></i></span> 
                        </li>`;                     
                html += `</ul>`;

                cj(elemento).html( html );

                docReady(function() {
                    cj('.pagination li').on('click', function(e){
                        if( !cj( this ).hasClass('inactive') ){
                            var selecionado = parseInt(cj(this).text().trim());
                            if( cj( this ).hasClass('pag-left') ){
                                selecionado = parseInt( parseInt(cj('.pagination li.active').text().trim()) - 1 );
                            }

                            if( cj( this ).hasClass('pag-right') ){
                                selecionado = parseInt( parseInt(cj('.pagination li.active').text().trim()) + 1 );
                            }
                            
                            // paginacao.init({
                            //     selecionado: selecionado,
                            //     qtdTotal:  qtdTotal,
                            //     qtdNumeros: 5
                            // });
                        }else{
                            e.stopPropagation();
                            return false;
                        }
                    })
                    cj('.pagination li').attr('unselectable', 'on');
                    cj('.pagination li').css('user-select', 'none');
                    // cj('.pagination li').on('selectstart', false);

                    cj('.pagination > li span').on('click', function(){
                        var el = cj(this).parent();
                        if(!cj(el).hasClass('inactive')){
                            var url = window.location.href.split('/');
                            var selecionado = cj(el).text().trim();
                            var paginaIndex = url.findIndex(element => element == 'pagina');
                
                            if( cj(el).hasClass('pag-left') ){
                                selecionado = parseInt( parseInt(cj('.pagination li.active').text().trim()) - 1 );
                            }
                
                            if( cj(el).hasClass('pag-right') ){
                                selecionado = parseInt( parseInt(cj('.pagination li.active').text().trim()) + 1 );
                            }
                            if(link){
                                if(paginaIndex > -1){
                                    url[parseInt(paginaIndex + 1)] = selecionado;
                                    window.location.href = url.join('/');
                                }else{
                                    window.location.href = window.location.href + 'pagina/' + selecionado + '/';
                                }
                            }else{
                                callBack(selecionado)
                            }
                        }
                    });                    
                });
            }
        }
    }

    window.paginacao = paginacao;

})(window);

//Countdown
function countdown(){
    var all = cj(".contador").all();
    if(all !== undefined){
        all.forEach(function(item){
            var date  = cj(item).attr('data-release');
            updateTimer(item, date);
        });
    }
}

function updateTimer(element, date) {
    future = Date.parse(date);
    now    = new Date();
    diff   = future - now;

    days   = Math.floor(diff / (1000 * 60 * 60 * 24));
    hours  = Math.floor(diff / (1000 * 60 * 60));
    mins   = Math.floor(diff / (1000 * 60));
    secs   = Math.floor(diff / 1000);

    d = days;
    h = hours - days * 24;
    m = mins - hours * 60;
    s = secs - mins * 60;

    cj(element).html(`<span class="release-date-title">Lançamento em</span>
    <span class="num">
        ` + d + ` 
        <span class="texto">Dias</span>
    </span>  
    <span class="num">
        ` + h + `
        <span class="texto">Horas</span>
    </span>
    <span class="num">
        ` + m + `
        <span class="texto">Min.</span>
    </span>
    <span class="num">
        ` + s + `
        <span class="texto">Seg.</span>
    </span>`);
}

docReady(function(event) {
    bannerLoader('crystal-banner-rodape');
    bannerLoader('crystal-banner-lateral');
    tooltipUp();
    ScrollTopoSite();

    cj(window).on('scroll', function() {
        ScrollTopoSite();
    });
    // console.log('fuck')
    cj('.box-search-filter .option-list span').on('click', function(){
        let area = cj(this).html()
        console.log('area', area)
        searchSelectArea(area)
    });

    getUserToken();
    var CrystalUsername = localStorage.getItem('username');
    if(CrystalUsername !== undefined && CrystalUsername != '' && CrystalUsername != null){
        cj('#inputUsername-login').val(CrystalUsername);
        cj('#inputUsername-login').attr('type', 'hidden');
        cj('.user-to-login-box').addClass('open');
        cj('.user-to-login-box .username').html(CrystalUsername);
    }

    cj('.content-login .button').on('click', function(){
        cj('.top-main .login .registro-login.login').on('click');
        // $("html, body").animate({ scrollTop: 0 }, 500);
    });

    cj('.user-to-login-box .icone-close').on('click', function(){
        localStorage.removeItem('username');
        CrystalUsername = null;
        cj('.user-to-login-box').removeClass('open');
        cj('#inputUsername-login').val('');
        cj('#inputUsername-login').attr('type', 'text');
        cj('#inputUsername-login').focus();
    });

    cj('#bt-login').on('click', function(){
        cj('#mensagem-password-log, #mensagem-username-log').hide();
        var params = {
            password: cj('#inputPassword-login').val(),
            username: cj('#inputUsername-login').val(),
        };
        if(params.username.trim().length == 0){
            cj('#mensagem-username-log').show();
            cj('#mensagem-username-log').html('Campo de Usuário é obrigatório.');
        }else if(params.password.trim().length == 0){
            cj('#mensagem-password-log').show();
            cj('#mensagem-password-log').html('Campo de Senha é obrigatório.');                
        }else{
            var urlToComeBack = window.location.href;
            
            const info = fetch(site_url() + 'crystal/login/site/', {
                method:'POST',
                body: JSON.stringify( params ) 
            }).then((response) => response.json())
            .then((info) => {
                return info;
            });
            
            const build = async () => {
                const _json = await info;
                var html  = ''; 
                if(_json.status == true){
                    localStorage.setItem('username', params.username);
                    if(urlToComeBack.includes('login/')){
                        window.location.href = site_url();
                    }else{
                        window.location.href = urlToComeBack;
                    }
                }else if(_json.status == 'insertedNoActivation'){
                    cj('#inputCodeUsername').val(params.username.trim());
                    cj('#username-screen, #username-screen, #login-screen, #register-screen').hide();
                    cj('#activation-screen').show();
                }else if(_json.status == 'invalidLoginInfo'){
                    cj('#mensagem-password-log').show();
                    cj('#mensagem-password-log').html('Informações de login inválidas.');
                }
            };
            
            build();
        }
    });

    cj('.top-main .login .registro-login.login').on('mouseenter', function(){
        cj('.bloco-registro-login.login').addClass('open');
        if(CrystalUsername !== undefined && CrystalUsername != '' && CrystalUsername != null){
            cj('#inputPassword-login').focus();
        }
    })
    cj('.top-main .login .registro-login.login').on('mouseleave', function(){
        cj('.bloco-registro-login.login').addClass('closing');
        cj('.bloco-registro-login.login').removeClass('open');
        setTimeout(function(){
            cj('.bloco-registro-login.login').removeClass('closing');
        }, 300)
    });

    cj('.top-main .login .registro-login.login').on('click', function(){
        cj('.bloco-registro-login.login').addClass('open');
        if(CrystalUsername !== undefined && CrystalUsername != '' && CrystalUsername != null){
            cj('#inputPassword-login').focus();
        }
    });

    cj("#inputPassword-login").on('keyup', function(e){
        var code = (e.keyCode ? e.keyCode : e.which);
        if(code == 13) {
            cj('#bt-login').on('click');
        }
    });

    //reações...
    cj('.reaction-box .reacoes img').on('click', function(){
        var reacao    = cj(this).attr('data-reaction');
        var area      = cj(this).attr('data-area');
        var id        = cj(this).attr('data-id');
        var reacaoUrl = cj(this).attr('src');

        cj('.reaction-box').removeClass('open');
        setReaction(reacao, area, id, true);
        cj('#selected-reaction-img').attr('src', reacaoUrl);
        if(!cj('.reaction-box').hasClass('selected')){
            cj('.reaction-box').addClass('selected');
        }
    });

    cj('.reaction-box').on('mouseenter', function(e){
        e.stopPropagation();
        var self = this;
        cj(this).addClass('open');
        setTimeout(function(){
            cj(self).addClass('mostrar');
        }, 100)
    });
    cj('.reaction-box').on('mouseleave', function(){
        cj(this).removeClass('mostrar');
        cj(this).removeClass('open');
    })

    cj('.reaction-box .react-total').on('mouseenter', function(e){
        e.stopPropagation();
        var self = this;
        var parentReactionBox = cj(this).parent('.reaction-box')
        cj(parentReactionBox).addClass('open-results');
        setTimeout(function(){
            cj(parentReactionBox).addClass('mostrar-results');
        }, 100)
    })

    cj('.reaction-box .react-total').on('mouseleave', function(){
        var el = cj(this).parent('.reaction-box');
        cj(el).removeClass('open-results');
        cj(el).removeClass('mostrar-results');
    });

    controlReactionCounter();

    cj('.reaction-box .reacoes .block-inside .opt.remove').on('click', function(e){
        e.stopPropagation();
        var area      = cj(this).attr('data-area');
        var id        = cj(this).attr('data-id');

        cj('.reaction-box').removeClass('open')
        cj('.reaction-box').removeClass('mostrar')
        cj('.reaction-box').removeClass('selected')
        var total = parseInt(cj('.reaction-box .react-total').attr('data-total'));
        if(parseInt(total-1) > 0){
            cj('.reaction-box .react-total').attr('data-total', parseInt(total-1))
            cj('.reaction-box .react-total').html(parseInt(total-1))
        }else{
            cj('.reaction-box .react-total').attr('data-total', parseInt(total-1))
            cj('.reaction-box .react-total').html(parseInt(total-1))
            cj('.reaction-box .react-total').hide();
        }
        removeReaction(area, id);
    });

    var els = cj('.reaction-box').all();
    if(els !== undefined){
        els.forEach( function(element, index) {
            var area      = cj(element).attr('data-area');
            var id        = cj(element).attr('data-id');
            var reaction  = getReaction(area, id);
            if(reaction !== false && reaction !== null){
                cj('[data-reaction="' + reaction + '"]').on('click');
            }
        });
    }

    //Pesquisa
    carregaPesquisasLocais();
    
    cj('.bloco-pesquisa .bloco input').on('focus', function(){
        cj('.bloco-pesquisa .bloco').addClass('focus');
        cj('.bloco-pesquisa').addClass('on');
        if(cj('.bloco-pesquisa .bloco input').val().trim() === ''){
            cj('.bloco-pesquisa .resposta-pesquisa').addClass('ultimos-termos');
        }
        cj('.bloco-pesquisa .resposta-pesquisa').show();
    });

    cj('.bloco-pesquisa .bloco input').on('blur', function(){
        setTimeout(function(){
            cj('.bloco-pesquisa').removeClass('on');
            cj('.bloco-pesquisa .bloco').removeClass('focus');
            cj('.bloco-pesquisa .resposta-pesquisa').removeClass('ultimos-termos');
            cj('.bloco-pesquisa .resposta-pesquisa').hide();
        },200);
    });

    cj('.topo_site .menu-logos-ff .menu-ff li.disabled a').on('click', function(){
        return false;
    });

    cj('#context-search').on("focus", function(){
        cj('.table-filter-field').addClass('focus');
    });
    cj('#context-search').on("focusout", function(){
        if(cj(this).val() == ''){
            cj('.table-filter-field').removeClass('focus');
        }
    });

    cj('.bloco-pesquisa .bloco .bt-fechar').on("click", function(){
        cj('.bloco-pesquisa .bloco input').val('');
        cj('.bloco-pesquisa .bloco input').on('keyup');
        cj('.bloco-pesquisa .resposta-pesquisa').hide();
    });

    cj('.table-filter-field .bloco-float-search .bt-fechar').on("click", function(){
        cj('#context-search').val('');
        cj('#context-search').on('keyup');
        cj('.table-filter-field').removeClass('focus');
    });

    //AREA PESQUISA
    cj('.bloco-pesquisa .bloco input').on('keyup', function(e){
        var searchQuerySite = cj(this).val().trim();
        var area = cj('#selected-area').attr('data-area');
        cj('.input-term').html(searchQuerySite);
        if(searchQuerySite === ''){
            cj('.bloco-pesquisa .resposta-pesquisa').addClass('ultimos-termos');
        }else{
            cj('.bloco-pesquisa .resposta-pesquisa').removeClass('ultimos-termos');
        }
        digitacao(function(){
            // var area  = $('.dd3-procurar .select .opt-selecionado').attr('data-pesquisa');
            if(searchQuerySite.trim() != ''){
                salvarPesquisaLocal(searchQuerySite.trim());
                const info = fetch(site_url() + 'crystal/context/search/', {
                    method:'POST',
                    body: JSON.stringify({'q': searchQuerySite, 'area': area}) 
                }).then((response) => response.json())
                .then((info) => {
                    return info;
                });
                
                const build = async () => {
                    const _json = await info;
                    var html  = ''; 
                    if(_json.length > 0){
                        _json.forEach(function(item){
                            var img_url = (item.type == 'game' ? `<img src="${site_url()}resources/images/ff-icones/${item.id}.png">` : (item.img !== null && item.img !== 'null') ? `<img src="${item.img}">` : ``);
                            html += `<a href="${item.url}">
                                        <figure class="icone-game-titulo">
                                            ${img_url}
                                        </figure> 
                                        <span class="game-titulo-block">
                                            ${item.title}
                                            <span class="type">${item.type}</span>
                                        </span>
                                    </a>`;
                        });
                    } else {
                        html += `<span class="no-results">
                                    Nenhum resultado encontrado.
                                 </span>`;
                    }
                    cj('.resposta-pesquisa .lista-resposta-pesquisa').html(html);
                    cj('.resposta-pesquisa').show();
                    cj('.bloco-pesquisa .resposta-pesquisa .bt-resposta-pesquisa').addClass('aberto');
                };
                
                build();
            }else{
                cj('.resposta-pesquisa .lista-resposta-pesquisa').html('');
                cj('.resposta-pesquisa').hide();
            }
        }, 500 );
    });

    
    cj('.side-search-mobile .top-opts .search-bar input').on('keyup', function(e){
        var searchQuery = cj(this).val().trim();
        var area = cj('#selected-area-mobile').attr('data-area');
        digitacao(function(){
            // var area  = $('.dd3-procurar .select .opt-selecionado').attr('data-pesquisa');
            if(searchQuery.trim() != ''){
                // salvarPesquisaLocal(query.trim());
                const info = fetch(site_url() + 'crystal/context/search/', {
                    method:'POST',
                    body: JSON.stringify({'q': searchQuery, 'area': area }) 
                }).then((response) => response.json())
                .then((info) => {
                    return info;
                });
                
                const build = async () => {
                    const _json = await info;
                    var html = '<ul>'; 
                    _json.forEach(function(item){
                        var img_url = (item.type == 'game' ? `<img src="${site_url()}resources/images/ff-icones/${item.id}.png">` : (item.img !== null && item.img !== 'null') ? `<img src="${item.img}">` : ``);
                        html += `<li>
                                    <a href="${item.url}">
                                        <figure class="icone-game-titulo cover">
                                            ${img_url}
                                        </figure> 
                                        <span class="game-titulo-block titulo">
                                            ${item.title}
                                            <span class="type">${item.type}</span>
                                        </span>
                                    </a>
                                </li>`;
                    });
                    html  += '</ul>';
                    cj('.side-search-mobile .menu-results').html(html);
                    cj('.side-search-mobile .menu-results').show();
                    // cj('.bloco-pesquisa .resposta-pesquisa .bt-resposta-pesquisa').addClass('aberto');
                };
                
                build();
            }else{
                cj('.side-search-mobile .menu-results').html('');
                cj('.side-search-mobile .menu-results').hide();
            }
        }, 500 );
    });

    cj('a[rel]').on('click', function(e){
        e.preventDefault();
        var _this = this;
        var lista = getListaGaleriaAtual();
        var lista_total = lista.length;
        var lista_prox;
        var lista_ant;
        var lista_atual;
        lista.forEach(function(value, key){
            if(cj(_this).attr('href') == value){
                lista_prox   = parseInt(key+1);
                lista_ant    = parseInt(key-1);
                lista_atual  = key;
            }
        });
        cj( "body" ).append( '<div class="bloqueio-galeria"><i class="bi bi-x bt-fechar-gal"></i><div class="bloco-galeria"><div class="img-bloco"><i class="bi bi-chevron-left nav"></i><i class="bi bi-chevron-right nav"></i><img id="gc-img-principal" src="' + cj(this).attr('href') + '"></div></div></div>' );
        cj( "body" ).css('overflow', 'hidden');
        if(lista_total == 1){
            cj('.bloqueio-galeria .bloco-galeria .nav.bi-chevron-right').hide();
            cj('.bloqueio-galeria .bloco-galeria .nav.bi-chevron-left').hide();            
        }
        
        cj('.bloqueio-galeria').on('click', function(e){
            e.stopPropagation();
            cj(this).remove();
            cj( "body" ).css('overflow', 'initial');
        });
        cj('.img-bloco').on('click', function(e){
            e.stopPropagation();
        });
        cj('.bloqueio-galeria .bloco-galeria .nav.bi-chevron-right').on('click', function(e){
            e.stopPropagation();
            cj('#gc-img-principal').attr('src', lista[lista_prox]);
            if(lista_prox < parseInt(lista_total-1)){
                lista_prox++;
                lista_ant++;    
                cj('.bloqueio-galeria .bloco-galeria .nav.bi-chevron-right').css('opacity', '1');
                cj('.bloqueio-galeria .bloco-galeria .nav.bi-chevron-left').css('opacity', '1');
            }else{
                cj('.bloqueio-galeria .bloco-galeria .nav.bi-chevron-right').css('opacity', '0.5');
                if(lista_prox < parseInt(lista_total-1)){
                    lista_ant++; 
                }
            }
        });
        cj('.bloqueio-galeria .bloco-galeria .nav.bi-chevron-left').on('click', function(e){
            e.stopPropagation();
            cj('#gc-img-principal').attr('src', lista[lista_ant]);
            if(lista_ant > 0){
                lista_prox--;
                lista_ant--;    
                cj('.bloqueio-galeria .bloco-galeria .nav.bi-chevron-right').css('opacity', '1');
                cj('.bloqueio-galeria .bloco-galeria .nav.bi-chevron-left').css('opacity', '1');
            }else{
                cj('.bloqueio-galeria .bloco-galeria .nav.bi-chevron-left').css('opacity', '0.5');
                lista_prox = 1;
            }
        });
        return false;
    });

});
// circle-progress
"use strict";const animator=function(easing,startValue,valueChange,dur,cb){const easeFunc="string"==typeof easing?animator.easings[easing]:easing;let tStart;const frame=function(t){tStart||(tStart=t),t-=tStart,t=Math.min(t,dur);const curVal=easeFunc(t,startValue,valueChange,dur);cb(curVal),t<dur?requestAnimationFrame(frame):cb(startValue+valueChange)};requestAnimationFrame(frame)};animator.easings={linear:function(t,b,c,d){return c*t/d+b},easeInQuad:function(t,b,c,d){return c*(t/=d)*t+b},easeOutQuad:function(t,b,c,d){return-c*(t/=d)*(t-2)+b},easeInOutQuad:function(t,b,c,d){return(t/=d/2)<1?c/2*t*t+b:-c/2*(--t*(t-2)-1)+b},easeInCubic:function(t,b,c,d){return c*(t/=d)*t*t+b},easeOutCubic:function(t,b,c,d){return t/=d,c*(--t*t*t+1)+b},easeInOutCubic:function(t,b,c,d){return(t/=d/2)<1?c/2*t*t*t+b:c/2*((t-=2)*t*t+2)+b},easeInQuart:function(t,b,c,d){return c*(t/=d)*t*t*t+b},easeOutQuart:function(t,b,c,d){return t/=d,-c*(--t*t*t*t-1)+b},easeInOutQuart:function(t,b,c,d){return(t/=d/2)<1?c/2*t*t*t*t+b:-c/2*((t-=2)*t*t*t-2)+b},easeInQuint:function(t,b,c,d){return c*(t/=d)*t*t*t*t+b},easeOutQuint:function(t,b,c,d){return t/=d,c*(--t*t*t*t*t+1)+b},easeInOutQuint:function(t,b,c,d){return(t/=d/2)<1?c/2*t*t*t*t*t+b:c/2*((t-=2)*t*t*t*t+2)+b},easeInSine:function(t,b,c,d){return-c*Math.cos(t/d*(Math.PI/2))+c+b},easeOutSine:function(t,b,c,d){return c*Math.sin(t/d*(Math.PI/2))+b},easeInOutSine:function(t,b,c,d){return-c/2*(Math.cos(Math.PI*t/d)-1)+b},easeInExpo:function(t,b,c,d){return c*Math.pow(2,10*(t/d-1))+b},easeOutExpo:function(t,b,c,d){return c*(1-Math.pow(2,-10*t/d))+b},easeInOutExpo:function(t,b,c,d){return(t/=d/2)<1?c/2*Math.pow(2,10*(t-1))+b:(t--,c/2*(2-Math.pow(2,-10*t))+b)},easeInCirc:function(t,b,c,d){return t/=d,-c*(Math.sqrt(1-t*t)-1)+b},easeOutCirc:function(t,b,c,d){return t/=d,t--,c*Math.sqrt(1-t*t)+b},easeInOutCirc:function(t,b,c,d){return(t/=d/2)<1?-c/2*(Math.sqrt(1-t*t)-1)+b:(t-=2,c/2*(Math.sqrt(1-t*t)+1)+b)}};
"use strict";var svgpaper=function(){var paper,paperproto,element,elementproto;return paper=function(container,width,height,doc){var svg,me;if(doc=doc||document,me=Object.create(paperproto),"string"==typeof container&&(container=doc.querySelector(container)),container)return(svg=doc.createElementNS("http://www.w3.org/2000/svg","svg")).setAttribute("version","1.1"),width&&svg.setAttribute("width",width),height&&svg.setAttribute("height",height),width&&height&&svg.setAttribute("viewBox","0 0 "+width+" "+height),container.appendChild(svg),me.svg=svg,me},paperproto={element:function(name,attrs,content,parent){var el;return el=element(this,name,attrs,parent),content&&(el.el.innerHTML=content),el}},element=function(paper,name,attrs,parent,doc){var attrNames,me;return doc=doc||document,(me=Object.create(elementproto)).el=doc.createElementNS("http://www.w3.org/2000/svg",name),me.attr(attrs),(parent?parent.el||parent:paper.svg).appendChild(me.el),me},elementproto={attr:function(name,value){if(void 0===name)return this;if("object"==typeof name){for(var key in name)this.attr(key,name[key]);return this}return void 0===value?this.el.getAttributeNS(null,name):(this.el.setAttribute(name,value),this)},content:function(content){return this.el.innerHTML=content,this}},paper}();
"use strict";const CircleProgress=function(){const util_math={polarToCartesian:(r,angle)=>({x:r*Math.cos(angle*Math.PI/180),y:r*Math.sin(angle*Math.PI/180)})};class CircleProgress{get value(){return this._attrs.value}set value(val){this.attr("value",val)}get min(){return this._attrs.min}set min(val){this.attr("min",val)}get max(){return this._attrs.max}set max(val){this.attr("max",val)}get startAngle(){return this._attrs.startAngle}set startAngle(val){this.attr("startAngle",val)}get clockwise(){return this._attrs.clockwise}set clockwise(val){this.attr("clockwise",val)}get constrain(){return this._attrs.constrain}set constrain(val){this.attr("constrain",val)}get indeterminateText(){return this._attrs.indeterminateText}set indeterminateText(val){this.attr("indeterminateText",val)}get textFormat(){return this._attrs.textFormat}set textFormat(val){this.attr("textFormat",val)}get animation(){return this._attrs.animation}set animation(val){this.attr("animation",val)}get animationDuration(){return this._attrs.animationDuration}set animationDuration(val){this.attr("animationDuration",val)}constructor(el,opts={},doc=document){let circleThickness;if("string"==typeof el&&(el=doc.querySelector(el)),!el)throw new Error("CircleProgress: you must pass the container element as the first argument");if(el.circleProgress)return el.circleProgress;el.circleProgress=this,this.doc=doc,el.setAttribute("role","progressbar"),this.el=el,opts={...CircleProgress.defaults,...opts},Object.defineProperty(this,"_attrs",{value:{},enumerable:!1}),circleThickness="valueOnCircle"===opts.textFormat?16:8,this.graph={paper:svgpaper(el,100,100),angle:0},this.graph.paper.svg.setAttribute("class","circle-progress"),this.graph.circle=this.graph.paper.element("circle").attr({class:"circle-progress-circle",cx:50,cy:50,r:50-circleThickness/2,fill:"none",stroke:"#ddd","stroke-width":circleThickness}),this.graph.sector=this.graph.paper.element("path").attr({d:CircleProgress._makeSectorPath(50,50,50-circleThickness/2,0,0),class:"circle-progress-value",fill:"none",stroke:"#00E699","stroke-width":circleThickness}),this.graph.text=this.graph.paper.element("text",{class:"circle-progress-text",x:50,y:50,font:"16px Arial, sans-serif","text-anchor":"middle",fill:"#999"}),this._initText(),this.attr(["indeterminateText","textFormat","startAngle","clockwise","animation","animationDuration","constrain","min","max","value"].filter(key=>key in opts).map(key=>[key,opts[key]]))}attr(attrs){if("string"==typeof attrs)return 1===arguments.length?this._attrs[attrs]:(this._set(arguments[0],arguments[1]),this._updateGraph(),this);if("object"!=typeof attrs)throw new TypeError(`Wrong argument passed to attr. Expected object, got "${typeof attrs}"`);return Array.isArray(attrs)||(attrs=Object.keys(attrs).map(key=>[key,attrs[key]])),attrs.forEach(attr=>this._set(attr[0],attr[1])),this._updateGraph(),this}_set(key,val){let ariaAttrs={value:"aria-valuenow",min:"aria-valuemin",max:"aria-valuemax"},circleThickness;if(void 0===(val=this._formatValue(key,val)))throw new TypeError(`Failed to set the ${key} property on CircleProgress: The provided value is non-finite.`);this._attrs[key]!==val&&("min"===key&&val>=this.max||"max"===key&&val<=this.min||("value"===key&&void 0!==val&&this.constrain&&(null!=this.min&&val<this.min&&(val=this.min),null!=this.max&&val>this.max&&(val=this.max)),this._attrs[key]=val,key in ariaAttrs&&(void 0!==val?this.el.setAttribute(ariaAttrs[key],val):this.el.removeAttribute(ariaAttrs[key])),-1!==["min","max","constrain"].indexOf(key)&&(this.value>this.max||this.value<this.min)&&(this.value=Math.min(this.max,Math.max(this.min,this.value))),"textFormat"===key&&(this._initText(),circleThickness="valueOnCircle"===val?16:8,this.graph.sector.attr("stroke-width",circleThickness),this.graph.circle.attr("stroke-width",circleThickness))))}_formatValue(key,val){switch(key){case"value":case"min":case"max":val=parseFloat(val),isFinite(val)||(val=void 0);break;case"startAngle":val=parseFloat(val),val=isFinite(val)?Math.max(0,Math.min(360,val)):void 0;break;case"clockwise":case"constrain":val=!!val;break;case"indeterminateText":val=""+val;break;case"textFormat":if("function"!=typeof val&&-1===["valueOnCircle","horizontal","vertical","percent","value","none"].indexOf(val))throw new Error(`Failed to set the "textFormat" property on CircleProgress: the provided value "${val}" is not a legal textFormat identifier.`);break;case"animation":if("string"!=typeof val&&"function"!=typeof val)throw new TypeError(`Failed to set "animation" property on CircleProgress: the value must be either string or function, ${typeof val} passed.`);if("string"==typeof val&&"none"!==val&&!animator.easings[val])throw new Error(`Failed to set "animation" on CircleProgress: the provided value ${val} is not a legal easing function name.`)}return val}_valToAngle(){let angle;return this._isIndeterminate()?0:0===this.max?this.value?360:0:(angle=(this.value-this.min)/(this.max-this.min)*360,angle=Math.min(360,Math.max(0,angle)),angle)}_isIndeterminate(){return!("number"==typeof this.value&&"number"==typeof this.max&&"number"==typeof this.min)}static _makeSectorPath(cx,cy,r,startAngle,angle,clockwise){angle>0&&angle<.3?angle=0:angle>359.999&&(angle=359.999);const endAngle=startAngle+angle*(2*(clockwise=!!clockwise)-1),startCoords=util_math.polarToCartesian(r,startAngle),endCoords=util_math.polarToCartesian(r,endAngle),x1=cx+startCoords.x,x2=cx+endCoords.x,y1=cy+startCoords.y,y2=cy+endCoords.y;return["M",x1,y1,"A",r,r,0,+(angle>180),+clockwise,x2,y2].join(" ")}_positionValueText(angle){const coords=util_math.polarToCartesian(this._getRadius(),angle);this.graph.textVal.attr({x:50+coords.x,y:50+coords.y})}_initText(){switch(this.graph.text.content(""),this.textFormat){case"valueOnCircle":this.graph.textVal=this.graph.paper.element("tspan",{x:0,y:0,class:"circle-progress-text-value","font-size":"12",fill:"valueOnCircle"===this.textFormat?"#fff":"#888"},"",this.graph.text),this.graph.textMax=this.graph.paper.element("tspan",{x:50,y:50,class:"circle-progress-text-max","font-size":"22","font-weight":"bold",fill:"#ddd"},"",this.graph.text),this.graph.text.el.hasAttribute("dominant-baseline")||this.graph.textMax.attr("dy","0.4em");break;case"horizontal":this.graph.textVal=this.graph.paper.element("tspan",{class:"circle-progress-text-value"},"",this.graph.text),this.graph.textSeparator=this.graph.paper.element("tspan",{class:"circle-progress-text-separator"},"/",this.graph.text),this.graph.textMax=this.graph.paper.element("tspan",{class:"circle-progress-text-max"},"",this.graph.text);break;case"vertical":this.graph.text.el.hasAttribute("dominant-baseline")&&this.graph.text.attr("dominant-baseline","text-after-edge"),this.graph.textVal=this.graph.paper.element("tspan",{class:"circle-progress-text-value",x:50,dy:"-0.2em"},"",this.graph.text),this.graph.textSeparator=this.graph.paper.element("tspan",{class:"circle-progress-text-separator",x:50,dy:"0.1em","font-family":"Arial, sans-serif"},"___",this.graph.text),this.graph.textMax=this.graph.paper.element("tspan",{class:"circle-progress-text-max",x:50,dy:"1.2em"},"",this.graph.text)}"vertical"!==this.textFormat&&(this.graph.text.el.hasAttribute("dominant-baseline")?this.graph.text.attr("dominant-baseline","central"):this.graph.text.attr("dy","0.4em"))}_updateGraph(){let startAngle=this.startAngle-90,angle,r,clockwise;this._isIndeterminate()?"valueOnCircle"===this.textFormat&&this._positionValueText(startAngle):(angle=this._valToAngle(this.value),r=this._getRadius(),clockwise=this.clockwise,this.graph.circle.attr("r",r),"none"!==this.animation&&angle!==this.graph.angle?animator(this.animation,this.graph.angle,angle-this.graph.angle,this.animationDuration,angle=>{this.graph.sector.attr("d",CircleProgress._makeSectorPath(50,50,r,startAngle,angle,clockwise))}):this.graph.sector.attr("d",CircleProgress._makeSectorPath(50,50,r,startAngle,angle,clockwise)),this.graph.angle=angle,"valueOnCircle"===this.textFormat&&this._positionValueText((2*startAngle+angle)/2)),"function"==typeof this.textFormat?this.graph.text.content(this.textFormat(this.value,this.max)):"value"===this.textFormat?this.graph.text.el.textContent=void 0!==this.value?this.value:this.indeterminateText:"percent"===this.textFormat?this.graph.text.el.textContent=(void 0!==this.value&&null!=this.max?Math.round(this.value/this.max*100):this.indeterminateText)+"%":"none"===this.textFormat?this.graph.text.el.textContent="":(this.graph.textVal.el.textContent=void 0!==this.value?this.value:this.indeterminateText,this.graph.textMax.el.textContent=void 0!==this.max?this.max:this.indeterminateText)}_getRadius(){return 50-Math.max(parseFloat(this.doc.defaultView.getComputedStyle(this.graph.circle.el,null)["stroke-width"]),parseFloat(this.doc.defaultView.getComputedStyle(this.graph.sector.el,null)["stroke-width"]))/2}}return CircleProgress.defaults={startAngle:0,min:0,max:1,constrain:!0,indeterminateText:"?",clockwise:!0,textFormat:"horizontal",animation:"easeInOutCubic",animationDuration:600},CircleProgress}();