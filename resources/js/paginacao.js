/*!
 * Menu Flyer JavaScript Library v0.0.0
 *
 * Copyright Marcelo Hillesheim
 * Released under the MIT license
 *
 * Date: 2020-04-17
 */

if (typeof jQuery === 'undefined') { throw new Error('É necessário a utilização do jQuery.') }

(function(window){

    var elemento;
    var qtdTotal;
    var selecionado;
    var qtdNumeros        = 5;
    var qtdPorPagina      = 20;
    var disable           = false;
    var link              = false;
    var loader            = '<div  class="lds-ripple loader-paginacao"><div></div><div></div></div>';
    var disableWithLoader = false;


    var values = function( config ){

        if (typeof config !== 'undefined'){

            for (let [key, value] of Object.entries(config)) {
                // console.log(key, value);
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
        
                    if( !$('.pagination').hasClass('disabled') ){
        
                        $('.pagination').addClass('disabled');

                        if( disableWithLoader ){

                            $('.pagination').prepend( loader );

                        }
        
                    }
        
                } else {
        
                    $('.pagination').removeClass('disabled');

                    if( disableWithLoader ){

                        $('.pagination .loader-paginacao').remove();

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
                console.log('link', _link);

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
                var max_pag           = parseInt( parseInt( qtdTotal / qtdPorPagina ) + 1 );

                if( parseInt(selecionado - nc) <= 0 ){

                    inicio = 1;

                }else{

                    inicio = parseInt(selecionado - nc);

                }

                if( parseInt(selecionado + nc) < qtdNumeros ){

                    fim = qtdNumeros;

                }else{

                    if( parseInt(selecionado + nc) <= parseInt(qtdTotal / qtdPorPagina) ){
                        
                        fim = parseInt(selecionado + nc);

                    }else{

                        inicio = parseInt( ( max_pag - parseInt( qtdNumeros ) + 1 ) );
                        fim    = max_pag;

                    }

                }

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
                
                if(link){
                    html += `<li class="pag-left ` + classSetaE + `"> 
                        <span><i class="fas fa-angle-left"></i></span> 
                    </li>`; 

                }else{
                    html += `<li class="pag-left ` + classSetaE + `"> 
                        <span><i class="fas fa-angle-left"></i></span> 
                    </li>`; 

                }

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
                if(link){
                    html += `<li class="pag-right ` + classSetaD + `"> 
                                <span><i class="fas fa-angle-right"></i></span> 
                            </li>`; 
                }else{
                    html += `<li class="pag-right ` + classSetaD + `"> 
                                <span><i class="fas fa-angle-right"></i></span> 
                            </li>`;                     
                }
                html += `</ul>`;

                $(elemento).html( html );

                $( document ).ready(function() {
                
                    $('.pagination li').click(function(e){
            
                        if( !$( this ).hasClass('inactive') ){
            
                            var selecionado = parseInt($(this).text());
            
                            if( $( this ).hasClass('pag-left') ){
                                
                                selecionado = parseInt( parseInt($('.paginacao_listagem .pagination li.active').text()) - 1 );
            
                            }

                            if( $( this ).hasClass('pag-right') ){
                                
                                selecionado = parseInt( parseInt($('.paginacao_listagem .pagination li.active').text()) + 1 );
            
                            }
                            
                            paginacao.init({
                                selecionado: selecionado
                            });
            
                        }else{
                            e.stopPropagation();
                            return false;

                        }                
            
                    }).attr('unselectable', 'on')
                    .css('user-select', 'none')
                    .on('selectstart', false);
            
                });
                    
            }
        }
    }

    window.paginacao = paginacao;

})(window);