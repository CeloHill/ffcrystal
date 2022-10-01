/**
 * JS RESPONSÁVEL PELO FUNCIONAMENTO DO PORTAL
 * CRIADO POR MARCELO HILLESHEIM
 */

// início do crystal js. Substituto do JQuery

function ativarNota(){
    //circulos de analises
    var notas = cj('.nota-analise').all();
    console.log(notas);
    if(notas !== undefined){
        notas.forEach(function(nota){
            var score = cj(nota).attr('data-score');
            new CircleProgress(nota, {
                max: 10,
                value: score,
                textFormat: 'value',
            });                
        });
    }
}

docReady(function() {
    //setup before functions

    var conteudoSelect = cj('.order-block.select-list .selecionado').all();
    console.log(conteudoSelect, 'conteudoSelect')
    if(conteudoSelect != undefined){
        var placeholder    = cj(conteudoSelect).attr('placeholder');
        var selecionado    = cj('.select-list ul li.selected').html();
        
        if(cj(conteudoSelect).html() == undefined || cj(conteudoSelect).html() == placeholder){
            if(selecionado !== undefined && selecionado !== '' && selecionado !== null){
                cj('.order-block.select-list .selecionado').html(selecionado);
            }else{
                cj('.order-block.select-list .selecionado').html(placeholder);
            }
        }

        cj('.select-list ul li').on('click', function(){
            var opt    = cj(this).attr('value').split(":");
            var titulo = cj(this).html();
            var url    = '';
            var lista  = cj('.select-list ul li').all();
            lista.forEach(function(item, i){
                console.log(item);
                cj(item).removeClass('selected');
            });
            cj(this).addClass('selected');
            // if(opt == 'updated:DESC'){}
            cj(conteudoSelect).html(titulo);
            if(opt[0] == 'added'){
                window.location.href = site_url() + 'games/';
            } else {
                window.location.href = site_url() + 'games/order/' + opt[0] + '/' + opt[1] + '/';
            }
        });
    }

    cj('[data-lista]').on('click', function(){
        if(cj('#' + cj(this).attr('data-lista')).hasClass('open')){
            cj('#' + cj(this).attr('data-lista')).removeClass('open');
        }else{
            cj('#' + cj(this).attr('data-lista')).addClass('open');
        }
    });

    ativarNota();

});