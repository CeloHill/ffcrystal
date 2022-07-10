<?php 
    $url = explode('/', $_SERVER['REQUEST_URI']);
    ob_start("ob_gzhandler");
    $css = array(
                //  'bootstrap5/bootstrap.min.css',
                 'bootstrap5/bootstrap-reboot.min.css',
                //  'bootstrap5/bootstrap-utilities.min.css',
                 'bootstrap5/bootstrap-grid.min.css',
                 'bootstrap-icons.min.css',
                //  'jquery.qtip.min.css',
                //  'ion.rangeSlider.skinFlat.css',
                //  'ion.rangeSlider.css',
                //  '../js/cropper/cropper.min.css',
                //  'rangeslider.css',
                 'timeline.min.css',
                //  'game_icons.css',
                //  'shadowbox.css',
                //  'conf_editor.css',
                //  '../js/percircle/css/percircle.css',
                //  '../js/icheck/icheck-bootstrap.css',
                 'glider.min.css',
                //  'solid.min.css',
                //  'fontawesome.min.css',
                 (isset($_GET['area']) && $_GET['area'] == 'games_profile') ? 'game-icons.css' : '',
                 'vue-ctk-date-time-picker.css',
                 'vue-multiselect.min.css',
                //  'jquery.mCustomScrollbar.min.css',
                //  'jquery.mentiony.css',
                //  'conf-cor-light.css',
                //  'conf-forum.css'
                'conf.min.css',
            );
    if((isset($_GET['m']) && $_GET['m'] == 't')){
        $css[] = 'leaflet.min.css';
        $css[] = 'MarkerCluster.css';
        $css[] = 'MarkerCluster.Default.css';
    }
    // print_r($css);
    // echo '------------------------';
    /*** set the content type header ***/
    $data = '';

    if(file_exists('CrystalV-' . $_GET['v'] . (isset($_GET['area']) ? $_GET['area'] : '') . '.css')){
        $data .= file_get_contents('CrystalV-' . $_GET['v'] . (isset($_GET['area']) ? $_GET['area'] : '') . '.css');
    }else{
        foreach ($css as $k => $include){
            if (!empty($include)) {
                $data .= PHP_EOL . PHP_EOL . '/******************* ' . $include . ' *******************/ ' . PHP_EOL . PHP_EOL ; 
                $data .= file_get_contents($include);
            }
        }
        file_put_contents('CrystalV-' . $_GET['v'] . (isset($_GET['area']) ? $_GET['area'] : '') . '.css', $data);
    }
    
    
	$etag = '"'.md5($data).'"';
	header('Etag: '.$etag);
 
    header("Content-type: text/css");
 
	header('Cache-Control: max-age=300, must-revalidate'); //output the cache-control header
	$offset = 60 * 60;
	$expires = 'Expires: ' . gmdate('D, d M Y H:i:s',time() + $offset) . ' GMT'; // set the expires header to be 1 hour in the future
	header($expires); // output the expires header
 
	// check the Etag the browser already has for the file and only serve the file if it is different
	if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && $etag == $_SERVER['HTTP_IF_NONE_MATCH']) {
		header('HTTP/1.1 304 Not Modified');
		header('Content-Length: 0');
	} else {
		echo $data;
    }    
    ob_flush();