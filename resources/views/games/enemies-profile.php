<section class="sec-principal corpo-conteudo">
    <div class="container">
        <div class="row">
            <section class="col-md-8 col-principal">
                <h3 class="margin-neutro">
                    <?=$itens['list'][0]['name']?>
                    <span class="subtitulo">Inimigo em <?=$game['title']?> </span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div id="damnList" class="context-search-results">
                            <?php foreach($itens['list'] as $item){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($item, $config, 'json_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                            <?php }?>
                        </div>
                    </div>
                </div>
                <h3 class="margin-neutro">
                    Gráfico Status
                    <span class="subtitulo">O gráfico se baseia nas estatísticas direta de <?=$itens['list'][0]['name']?>.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <canvas id="myChart" width="100%" height="400"></canvas>
                    </div>
                </div>
                <?php if(count($_enemies_next) > 0){?>
                <h3 class="margin-neutro">
                    Inimigos Próximos
                    <span class="subtitulo">Inimigos na mesma área que <?=$itens['list'][0]['name']?>.</span>
                </h3>
                <div class="row">
                    <div class="col-md-12">
                        <div id="damnList" class="context-search-results">
                            <?php foreach($_enemies_next['fullList']['list'] as $item){?>
                            <div class="container proto-table">
                                <?=$this->damnTable($item, $config, 'json_list', $game['url']); ?>
                            </div>
                            <div class="divisor-line"></div>
                            <?php }?>
                        </div>
                    </div>
                </div>
                <?php }?>
            </section>
            <aside class="col-lg-4">
                <?php foreach($dc as $content){?>
                <section class="bloco-lateral">
                    <h3>
                        <?=$content['title']?>
                        <span class="subtitulo"><?=$content['subtitle']?></span>
                    </h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bloco-conteudo-dinamico  text-format">
                                <?=$content['content']?>
                            </div>
                        </div>
                    </div>
                </section>                       
                <?php }?>
            </aside>
        </div>
    </div>
</section>
<script>
    const data = {
        labels: [<?php
            foreach($values as $k => $labels){
                echo "'" . $k . "', ";
            }
        ?>],
        // datasets: [{
        //     label: 'Status Máximos',
        //     data: [<?php
        //         foreach($maxValues as $k => $labels){
        //             echo "'" . $labels . "', ";
        //         }
        //     ?>],
        //     fill: true,
        //     backgroundColor: 'rgba(54, 162, 235, 0.2)',
        //     borderColor: 'rgb(54, 162, 235)',
        //     pointBackgroundColor: 'rgb(54, 162, 235)',
        //     pointBorderColor: '#fff',
        //     pointHoverBackgroundColor: '#fff',
        //     pointHoverBorderColor: 'rgb(54, 162, 235)'
        // }, 
        // {
        //     label: '<?=$itens['list'][0]['name']?>',
        //     data: [<?php
        //         foreach($values as $k => $labels){
        //             echo "'" . $labels . "', ";
        //         }
        //     ?>],
        //     fill: true,
        //     backgroundColor: 'rgba(54, 162, 235, 0.2)',
        //     borderColor: 'rgb(54, 162, 235)',
        //     pointBackgroundColor: 'rgb(54, 162, 235)',
        //     pointBorderColor: '#fff',
        //     pointHoverBackgroundColor: '#fff',
        //     pointHoverBorderColor: 'rgb(54, 162, 235)'
        // }]
        datasets: [{
            label: '<?=$itens['list'][0]['name']?>',
            data: [<?php
                foreach($values as $k => $labels){
                    echo "'" . $labels . "', ";
                }
            ?>],
            fill: true,
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgb(54, 162, 235)',
            pointBackgroundColor: 'rgb(54, 162, 235)',
            pointBorderColor: '#fff',
            pointHoverBackgroundColor: '#fff',
            pointHoverBorderColor: 'rgb(54, 162, 235)'
        }]        
    };

    const config = {
        type: 'radar',
        data: data,
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Chart.js Radar Chart'
                }
            }
        },
    };
    
    var ctx = document.getElementById('myChart');
    const myChart = new Chart(ctx, config);

    docReady(function() {
        //setup before functions

    });  

</script>
