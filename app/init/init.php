<?php
namespace App\Init;

use App\Files;
use App\GamesConfigs;
use App\Trophies;
use App\controllers\UsersController;
use App\controllers\GamesEnemiesController;
use App\Games;
use App\Users;

class Init
{
    private $db     = [];
    private $site   = [];
    private $server = [];
    private $load   = [];
    private $bread  = [];

    private $imgDefaulW = 250;
    private $imgDefaulH = 250;

    public function __construct($local = 'local') {
        setlocale(LC_ALL, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');

        $this->setSite('logo_background', rand (1, 20));
        $this->setSite('layout_padrao', 'light');

        $_local = 'online';
        if($_SERVER['HTTP_HOST'] == 'localhost'){
            $_local = 'local';
        }

        $useragent=(isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '');
        if(!empty($useragent) && preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4))){
            $this->setSite('mobile', true);
        }else{
            $this->setSite('mobile', false);
        }


        if($_local == 'local'){
            $this->setSite('url', 'http://localhost/ffcrystal/');
            $this->setSite('url_api', 'http://localhost:8000');
            $this->setSite('backstage', 'http://localhost:8080');
            
            $this->setServer('folder', '/ffcrystal');
            $this->setServer('path', '/ifrit/www/ffcrystal/');
            $this->setServer('path_api', '/ifrit/www/ffcrystal/nibel');
            $this->setServer('path_api_public', '/ifrit/www/ffcrystal/nibel/public');
            
            $this->setDB('localhost', 'localhost');
            $this->setDB('usuario', 'root');
            $this->setDB('password', 'NWYeX9x.I@-Y2ImX');
            $this->setDB('db_name', 'nibel_api');
        }else{
            $this->setSite('url', 'https://www.savecrystal.com.br/');
            $this->setSite('url_api', 'https://api.savecrystal.com.br');
            $this->setSite('backstage', 'https://backstage.savecrystal.com.br/');
            
            $this->setServer('folder', '/ffcrystal');
            $this->setServer('path', '/home/u861463653/domains/ffcrystal.com/public_html/');
            $this->setServer('path_api', '/home/u861463653/domains/ffcrystal.com/public_html/nibel');
            $this->setServer('path_api_public', '/home/u861463653/domains/ffcrystal.com/public_html/nibel/public');
            
            $this->setDB('localhost', 'localhost');
            $this->setDB('usuario', 'u861463653_crystal');
            $this->setDB('password', 'D9ZT2J12:3~n');
            $this->setDB('db_name', 'u861463653_crystal');

        }
    }

    public function corpo($variables = [])
    {
        $site   = $this->getSite(true);
        $server = $this->getServer(true);
        $body   = $variables['body'];
        $exeUpdate = false; 
        $priceLastUpdate = $this->checkPriceLastUpdate()['created_at'];

        $timefromdatabase = strtotime($priceLastUpdate);

        $dif = time() - $timefromdatabase;

        // if ($dif > 21600) {
        if ($dif > 21600) {
            $exeUpdate = true;
            if (isset($_SESSION['users_id']) && $_SESSION['users_id'] == 1) {
                $api = $this->nibelAPI('updatePricing', 'GET');
                // echo $api; die();
            }
        }

        return $this->view('corpo', compact('body', 'site', 'server', 'priceLastUpdate', 'exeUpdate'));
    }

    public function getSite($data)
    {
        if($data === true){
            return $this->site;
        }else{
            return $this->site[$data];
        }
    }

    public function setSite($data, $info)
    {
        return $this->site[$data] = $info;
    }

    public function gainExp($exp)
    {   
        $user = new UsersController;
        $user->gainExp($exp);
    }

    public function htmlEditor($content, $game_url = '')
    {
        $content = str_replace(['<iframe', '</iframe>'], ['<div class="embed-responsive embed-responsive-16by9"><iframe', '</iframe></div>'], $content);

        $trophies = new Trophies();
        
        preg_match_all('/(<div class="trophy-block-out mceNonEditable" data-trophy=".*?">)(.*?)(<\/div>)/', $content, $matches);
        if(isset($matches[0])){
            foreach ($matches[0] as $value) {
                preg_match('/{{Trophy:([0-9]+)}/', $value, $matches);
                $row = $trophies->getData($matches[1]);
                $html  = '<a href="https://www.savecrystal.com.br/games/' . $row['url'] . '/trofeus/' . $this->url_slug($row['name_en']) . '/' . $row['id'] . '/">';
                $html .= '  <div class="trophy-block">';
                $html .= '      <img class="main-image" src="' . $row['img'] . '">';
                $html .= '      <div class="t-type"><img title="' . $row['type'] . '" src="' . $this->getSite('url') . '/resources/images/psn-trophies/' . $row['type'] . '.png"></div>';
                $html .= '      <div class="t-title">' . (!empty($row['name_ptbr']) ? $row['name_ptbr'] : $row['name_en']) . '</div>';
                $html .= '      <div class="t-description">' . (!empty($row['requirement_ptbr']) ? $row['requirement_ptbr'] : $row['requirement_en']) . '</div>';
                $html .= '  </div>';
                $html .= '</a>';
                $content = str_replace($value, $html, $content);
            }
        }

        preg_match_all('/(<div class="enemy-block-out mceNonEditable" data-enemy=".*?">)(.*?)(<\/div>)/', $content, $matches_e);
        if(isset($matches_e[0])){
            foreach ($matches_e[0] as $value) {
                preg_match('/{{Enemy:([0-9]+):([0-9]+)}/', $value, $enemy);        
                $_pm_game = $enemy[1];
                $_pm_enemy = $enemy[2];
                $enemies    = new GamesEnemiesController();
                $_itens     = $enemies->buildList($game_url, $_pm_game, null, null,null,null, null, 1, $_pm_enemy);
                $itens      = $_itens['fullList'];
                $html = '';
                foreach($itens['list'] as $item){
                    $configs             = new GamesConfigs();
                    $config              = $configs->getConfigsByGame($_pm_game);
                    $config['json_list'] = $config['json_enemies_list'];
                    $html  = '<div class="enemy-block"><div class="container proto-table">';
                    $html .= $this->damnTable($item, $config, 'json_list', 'finalfantasyvii');
                    $html .= '</div></div>';
                }
                $content = str_replace($value, $html, $content);
            }
        }
        
        return $this->TextToImage($content);
    }

    public function getServer($data)
    {
        if($data === true){
            return $this->server;
        }else{
            return $this->server[$data];
        }
    }

    public function setServer($data, $info)
    {
        return $this->server[$data] = $info;
    }

    public function getDB($data)
    {
        return $this->db[$data];
    }

    public function setDB($data, $info)
    {
        return $this->db[$data] = $info;
    }

    public function getLoad()
    {
        return $this->load;
    }

    public function setLoad($info)
    {
        return $this->load[] = $info;
    }

    public function getBreadcrumbs()
    {

        return $this->bread;
        // return [['title' => 'teste de breads', 'url' => 'home'],['title' => 'Gerar Breadcrumbs...', 'url' => '#']];
    }

    public function setBreadcrumbs($crumbs)
    {
        $this->bread[] = $crumbs;
    }

    public function geraBreadcrumbs()
    {
        $breads = $this->getBreadcrumbs();
        return $breads;
    }

    public function processKeysAsHashtags($keys)
    {
        $_keys = explode(' ', $keys);
        $_keys = implode('', $_keys);
        $_keys = explode(',', $_keys);
        return implode(' #', $_keys);
    }

    public function autoload()
    {
        spl_autoload_register(function($class){

            // $prefix = 'Foo\\Bar\\';
            $prefix = 'App\\';

            // base directory for the namespace prefix
            $base_dir = $this->getServer('path') . 'app/';

            // does the class use the namespace prefix?
            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) {
                // no, move to the next registered autoloader
                return;
            }

            // get the relative class name
            $relative_class = substr($class, $len);

            // replace the namespace prefix with the base directory, replace namespace
            // separators with directory separators in the relative class name, append
            // with .php
            $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

            // if the file exists, require it
            // echo $file . '<br>';
            if (file_exists($file)) {
                require_once( $file );
            }else{
                echo $file;
            }
            // if(file_exists($this->getServer('path') . 'app/Controllers/' . $name . '.php')){
            //     require $this->getServer('path') . 'app/Controllers/' . $name . '.php';
            // }else{
            //    echo 'The class ' . $this->getServer('path') . 'app/Controllers/' . $name . '.php'.' could not be found'; die();
            // }
    
        });
    }

    public function load($file, $variables = array())
    {
        // echo print_r($variables);
        // die();
        $this->setLoad($this->view($file, $variables));
    }

    public function url_slug($str, $options = array()) {
        // Make sure string is in UTF-8 and strip invalid UTF-8 characters
        // $str = mb_convert_encoding((string)$str, 'UTF-8', mb_list_encodings());
        
        $defaults = array(
            'delimiter' => '-',
            'limit' => null,
            'lowercase' => true,
            'replacements' => array(),
            'transliterate' => false,
        );
        
        // Merge options
        $options = array_merge($defaults, $options);
        
        $char_map = array(
            // Latin
            'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A', 'Æ' => 'AE', 'Ç' => 'C', 
            'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I', 
            'Ð' => 'D', 'Ñ' => 'N', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O', 'Ő' => 'O', 
            'Ø' => 'O', 'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ű' => 'U', 'Ý' => 'Y', 'Þ' => 'TH', 
            'ß' => 'ss', 
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'æ' => 'ae', 'ç' => 'c', 
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i', 
            'ð' => 'd', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ő' => 'o', 
            'ø' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ű' => 'u', 'ý' => 'y', 'þ' => 'th', 
            'ÿ' => 'y',
    
            // Latin symbols
            '©' => '(c)',
    
            // Greek
            'Α' => 'A', 'Β' => 'B', 'Γ' => 'G', 'Δ' => 'D', 'Ε' => 'E', 'Ζ' => 'Z', 'Η' => 'H', 'Θ' => '8',
            'Ι' => 'I', 'Κ' => 'K', 'Λ' => 'L', 'Μ' => 'M', 'Ν' => 'N', 'Ξ' => '3', 'Ο' => 'O', 'Π' => 'P',
            'Ρ' => 'R', 'Σ' => 'S', 'Τ' => 'T', 'Υ' => 'Y', 'Φ' => 'F', 'Χ' => 'X', 'Ψ' => 'PS', 'Ω' => 'W',
            'Ά' => 'A', 'Έ' => 'E', 'Ί' => 'I', 'Ό' => 'O', 'Ύ' => 'Y', 'Ή' => 'H', 'Ώ' => 'W', 'Ϊ' => 'I',
            'Ϋ' => 'Y',
            'α' => 'a', 'β' => 'b', 'γ' => 'g', 'δ' => 'd', 'ε' => 'e', 'ζ' => 'z', 'η' => 'h', 'θ' => '8',
            'ι' => 'i', 'κ' => 'k', 'λ' => 'l', 'μ' => 'm', 'ν' => 'n', 'ξ' => '3', 'ο' => 'o', 'π' => 'p',
            'ρ' => 'r', 'σ' => 's', 'τ' => 't', 'υ' => 'y', 'φ' => 'f', 'χ' => 'x', 'ψ' => 'ps', 'ω' => 'w',
            'ά' => 'a', 'έ' => 'e', 'ί' => 'i', 'ό' => 'o', 'ύ' => 'y', 'ή' => 'h', 'ώ' => 'w', 'ς' => 's',
            'ϊ' => 'i', 'ΰ' => 'y', 'ϋ' => 'y', 'ΐ' => 'i',
    
            // Turkish
            'Ş' => 'S', 'İ' => 'I', 'Ç' => 'C', 'Ü' => 'U', 'Ö' => 'O', 'Ğ' => 'G',
            'ş' => 's', 'ı' => 'i', 'ç' => 'c', 'ü' => 'u', 'ö' => 'o', 'ğ' => 'g', 
    
            // Russian
            'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D', 'Е' => 'E', 'Ё' => 'Yo', 'Ж' => 'Zh',
            'З' => 'Z', 'И' => 'I', 'Й' => 'J', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N', 'О' => 'O',
            'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T', 'У' => 'U', 'Ф' => 'F', 'Х' => 'H', 'Ц' => 'C',
            'Ч' => 'Ch', 'Ш' => 'Sh', 'Щ' => 'Sh', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '', 'Э' => 'E', 'Ю' => 'Yu',
            'Я' => 'Ya',
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo', 'ж' => 'zh',
            'з' => 'z', 'и' => 'i', 'й' => 'j', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o',
            'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c',
            'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sh', 'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu',
            'я' => 'ya',
    
            // Ukrainian
            'Є' => 'Ye', 'І' => 'I', 'Ї' => 'Yi', 'Ґ' => 'G',
            'є' => 'ye', 'і' => 'i', 'ї' => 'yi', 'ґ' => 'g',
    
            // Czech
            'Č' => 'C', 'Ď' => 'D', 'Ě' => 'E', 'Ň' => 'N', 'Ř' => 'R', 'Š' => 'S', 'Ť' => 'T', 'Ů' => 'U', 
            'Ž' => 'Z', 
            'č' => 'c', 'ď' => 'd', 'ě' => 'e', 'ň' => 'n', 'ř' => 'r', 'š' => 's', 'ť' => 't', 'ů' => 'u',
            'ž' => 'z', 
    
            // Polish
            'Ą' => 'A', 'Ć' => 'C', 'Ę' => 'e', 'Ł' => 'L', 'Ń' => 'N', 'Ó' => 'o', 'Ś' => 'S', 'Ź' => 'Z', 
            'Ż' => 'Z', 
            'ą' => 'a', 'ć' => 'c', 'ę' => 'e', 'ł' => 'l', 'ń' => 'n', 'ó' => 'o', 'ś' => 's', 'ź' => 'z',
            'ż' => 'z',
    
            // Latvian
            'Ā' => 'A', 'Č' => 'C', 'Ē' => 'E', 'Ģ' => 'G', 'Ī' => 'i', 'Ķ' => 'k', 'Ļ' => 'L', 'Ņ' => 'N', 
            'Š' => 'S', 'Ū' => 'u', 'Ž' => 'Z',
            'ā' => 'a', 'č' => 'c', 'ē' => 'e', 'ģ' => 'g', 'ī' => 'i', 'ķ' => 'k', 'ļ' => 'l', 'ņ' => 'n',
            'š' => 's', 'ū' => 'u', 'ž' => 'z'
        );
        
        // Make custom replacements
        $str = preg_replace(array_keys($options['replacements']), $options['replacements'], $str);
        
        // Transliterate characters to ASCII
        if ($options['transliterate']) {
            $str = str_replace(array_keys($char_map), $char_map, $str);
        }
        
        // Replace non-alphanumeric characters with our delimiter
        $str = preg_replace('/[^\p{L}\p{Nd}]+/u', $options['delimiter'], $str);
        
        // Remove duplicate delimiters
        $str = preg_replace('/(' . preg_quote($options['delimiter'], '/') . '){2,}/', '$1', $str);
        
        // Truncate slug to max. characters
        $str = mb_substr($str, 0, ($options['limit'] ? $options['limit'] : mb_strlen($str, 'UTF-8')), 'UTF-8');
        
        // Remove delimiter from ends
        $str = trim($str, $options['delimiter']);
        
        return $options['lowercase'] ? mb_strtolower($str, 'UTF-8') : $str;
    }

    public function view($file, $variables = array())
    {
        extract($variables);
        // echo print_r($variables);
        ob_start();

        if(file_exists($this->getServer('path') . 'resources/views/' . $file . '.php')){
            require $this->getServer('path') . 'resources/views/' . $file . '.php';
        }else{
           echo 'The class ' . $this->getServer('path') . 'resources/views/<b>' . $file . '.php</b>'.' could not be found';
           die();
        }

        $str = ob_get_contents();
        ob_end_clean();

        return $str;
    }

    public function Db()
    {
        $dsn  = 'mysql:dbname=' . $this->getDB('db_name') . ';host='.$this->getDB('localhost');
        // echo $dsn; die();
        try {
            $db = new \PDO($dsn, $this->getDB('usuario'), $this->getDB('password')); // also allows an extra parameter of configuration
            $db->exec("set names utf8mb4");
        } catch(\PDOException $e) {
            die('Estamos passando com problemas. Tente novamente em alguns segundos:<br/>' . $e);
        }
    
        $db = new \PDO($dsn, $this->getDB('usuario'), $this->getDB('password'), array (
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
        ));
    
        $db->exec("set names utf8mb4");

        return $db;
    }

    public function FileInfo($id){
        $files = new Files();
        $file  = $files->getDataById($id, 'title, folder');
        
        return $file;
    }

    public function TextToLink($texto, $game_url){
        global $db;
        
        //Botões PlayStation
        if(empty($texto)){
            return;
        }
        if (preg_match_all("~\{\{\s*(.*?)\s*\}\}~", $texto, $arr)){
            foreach($arr[1] as $_var){
                // echo print_r($_var); die();
                $_in = explode(':', $_var);
                if($_in[0] == 'IMGELEMENT'){
                    $texto = str_replace('{{' . $_var . '}}','<a href="' . $this->getSite('url') . 'games/' . $game_url . '/insearch/' . strtolower($_in[0]) . '/' . $_in[1] . '/"><img  data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . trim($_in[1]) . '" class="icon-element" src="' . $this->getSite('url') . '/resources/images/elements/' . trim(strtolower($_in[1])) . '.png"></a>', $texto); 
                }else{
                    $texto = str_replace('{{' . $_var . '}}','<a href="' . $this->getSite('url') . 'games/' . $game_url . '/insearch/' . strtolower($_in[0]) . '/' . trim($_in[1]) . '/">' . trim($_in[1]) . '</a>', $texto); 
                }
            }
        }else{

        }
        // $_texto_formatado = str_replace('{{PS:x}}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-x.png">', $texto);

        return $this->TextToImage($texto);
    }

    public function commentaries($texto)
    {
        $texto = str_replace('[citar]', '<span class="comment-quote">', $texto);
        $texto = str_replace('[/citar]', '</span>', $texto);

        //check @mentions
        $pattern = "/\@(\w+)/";
        preg_match_all($pattern,$texto,$matches);

        if($matches){   
            $users = new Users();
            $rows = $users->checkUserMention($matches[1]);

            foreach($rows as $i=>$u){
                $texto = preg_replace("/@".$u['username']."\b/", "<a href='" . $this->getSite('url') . "membros/{$u['username']}/' title='{$u['username']}'>@{$u['username']}</a> ", $texto);
            }

        }

        return $texto;
    }

    public function displayReadTime($conteudo) {
        $count_words = str_word_count( strip_tags( $conteudo ) );
        $read_time = ceil($count_words / 250);
        $read_time_output = $read_time . ' min.';
    
        return $read_time_output;
    }

    public function TextToImage($texto){
        global $db;
        $_texto_formatado = '';
        
        //Botões PlayStation
        $_texto_formatado = str_replace('{PS:x}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-x.png">', $texto);
        $_texto_formatado = str_replace('{PS:quadrado}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-quadrado.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:bola}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-bola.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:triangulo}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-triangulo.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:r1}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-r1.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:r2}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-r2.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:l1}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-l1.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:l2}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-l2.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:start}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-start.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:select}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-select.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:cima}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-cima.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:baixo}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-baixo.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:esquerda}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-esquerda.png">', $_texto_formatado);
        $_texto_formatado = str_replace('{PS:direita}','<img src="' . $this->getSite('url') . 'resources/images/guias/icone-ps-direita.png">', $_texto_formatado);
        
        //Botões PC
        $_texto_formatado = str_replace('{PC:Cancel}','<span class="bt-pc">Cancel</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:Switch}','<span class="bt-pc">Switch</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:Page Up}','<span class="bt-pc">Page Up</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:Menu}','<span class="bt-pc">Menu</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:OK}','<span class="bt-pc">OK</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:Insert}','<span class="bt-pc">Insert</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:Delete}','<span class="bt-pc">Delete</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:+}','<span class="bt-pc">+</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:9}','<span class="bt-pc">9</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:c}','<span class="bt-pc">c</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:v}','<span class="bt-pc">v</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:x}','<span class="bt-pc">x</span>', $_texto_formatado);
        $_texto_formatado = str_replace('{PC:Enter}','<span class="bt-pc">Enter</span>', $_texto_formatado);
        
        //ESPECÍFICO GAME: FINAL FANTASY VIII
        $_texto_formatado = str_replace('{junction:berserk}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-berserk.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Berserk">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:beserk}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-berserk.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Berserk">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:confuse}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-confuse.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Confuso (Confuse)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:curse}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-curse.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Maldição (Curse)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:blind}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-blind.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Cegueira (Blind)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:darkness}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-darkness.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Escuridão (Darkness)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:drain}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-drain.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Drenar (Drain)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:death}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-death.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Morte (Death)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:earth}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-earth.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Terra (Earth)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:fire}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-fire.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Fire (Fogo)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:holy}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-holy.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Sagrado (Holy)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:ice}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-ice.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Gelo (Ice)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:petrify}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-petrify.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Petrificação (Petrify)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:poison}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-poison.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Veneno (Poison)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:silence}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-silence.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Silêncio (Silence)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:sleep}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-sleep.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Dormir (Sleep)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:slow}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-slow.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Lento (Slow)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:stop}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-stop.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Parado (Stop)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:lightning}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-thunder.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Trovão (Thunder)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:water}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-water.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Água (Water)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:wind}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-wind.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Vento (Wind)">', $_texto_formatado);
        $_texto_formatado = str_replace('{junction:zombie}','<img src="' . $this->getSite('url') . 'resources/images/guias/icon-zombie.gif" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Zumbi (Zombie)">', $_texto_formatado);
        return $_texto_formatado;
    }

    public function cm2feet($cm)
    {
        $inches = $cm/2.54;
        $feet   = intval($inches/12);
        $inches = $inches%12;
        return sprintf('%d\' %d"', $feet, $inches);
    }

    
    private function isJson($string)
    {
        $retorno = false;

        if (is_array($string)) {
            $retorno = false;
        } else {
            json_decode($string);
            switch (json_last_error()) {
                case JSON_ERROR_NONE:
                    $retorno = true;
                    break;
                case JSON_ERROR_DEPTH:
                    $retorno = 'Maximum stack depth exceeded';
                    break;
                case JSON_ERROR_STATE_MISMATCH:
                    $retorno = 'Underflow or the modes mismatch';
                    break;
                case JSON_ERROR_CTRL_CHAR:
                    $retorno = 'Unexpected control character found';
                    break;
                case JSON_ERROR_SYNTAX:
                    $retorno = 'Syntax error, malformed JSON';
                    break;
                case JSON_ERROR_UTF8:
                    $retorno = 'Malformed UTF-8 characters, possibly incorrectly encoded';
                    break;
                default:
                    $retorno = 'Erro desconhecido';
                    break;
            }
        }

        return $retorno;
    }    

    public function access(){
        if(!isset($_SERVER['HTTP_REFERER'])) {
            $_SERVER['HTTP_REFERER'] = '';
        }
        if(!isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $_SERVER['HTTP_X_FORWARDED_FOR'] = '';
        }
        $sql = "INSERT INTO system_access(`users_id`, `page`, `last_page`, `ip`, `ip2`, `agent`, `created_at`) VALUES ('0', 'https://". $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] . "', '" . $_SERVER['HTTP_REFERER'] . "', '" . $_SERVER['REMOTE_ADDR'] . "', '" . $_SERVER['HTTP_X_FORWARDED_FOR'] . "', '" . (isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '') . "', NOW())";
        $up  = $this->Db()->prepare($sql);
        $up->execute();
    }

    public function nibelAPI($api, $request, $dados = '', $erro = array())
    {
        $url_api = $this->getSite('url_api'). '/api/' . $api;
        $parsedUrl = parse_url($url_api);
        $port = (string) $parsedUrl['port'];
        $host = $parsedUrl['host'];
        // $sessionToken = $this->getRequest()->getSession()->read('Token.API');
        $sessionToken = '';
        $body         = '';

        if (!empty($dados)) {

            if ($this->isJson($dados) === true) {
                $header[] = "Content-Type: application/json";
                $header[] = "Content-Length: " . strlen($dados);
                $body     = $dados;
            } else {

                if (isset($dados['tmp_name'])) {
                    $header[] = "Content-Type: multipart/form-data";

                    if (is_array($dados['tmp_name'])) {

                        $body = array('file' => new \CURLFILE($dados['tmp_name'][0], $dados['type'][0], $dados['name'][0]));
                    } else {

                        $body = array('file' => new \CURLFILE($dados['tmp_name'], $dados['type'], $dados['name']));
                    }
                } else {

                    $header[] = "Content-Type: application/json";
                    $body     = $dados;
                }
            }
        } else {
            $header[] = "Content-Type: application/json";
            $header[] = "Content-Length: 0";
        }

        if (!empty($sessionToken)) {

            $header[] = "Authorization: Bearer " . $sessionToken;
        }

        $cPropriedades[CURLOPT_SSL_VERIFYPEER] = 0;
        $cPropriedades[CURLOPT_URL]            = $url_api;
        $cPropriedades[CURLOPT_RETURNTRANSFER] = true;
        $cPropriedades[CURLOPT_ENCODING]       = "";
        $cPropriedades[CURLOPT_MAXREDIRS]      = 10;
        $cPropriedades[CURLOPT_TIMEOUT]        = 0;
        $cPropriedades[CURLOPT_FOLLOWLOCATION] = true;
        $cPropriedades[CURLOPT_HTTP_VERSION]   = CURL_HTTP_VERSION_1_1;
        $cPropriedades[CURLOPT_CUSTOMREQUEST]  = $request;
        $cPropriedades[CURLOPT_HTTPHEADER]     = $header;
        // $cPropriedades[CURLOPT_NOBODY]         = true;
        // curl_setopt($ch, CURLOPT_USERPWD, "".$username.":".$password."");
        // curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        $cPropriedades[CURLOPT_FAILONERROR]    = true;
        if ($port) {
            $cPropriedades[CURLOPT_PORT]           = 8000;
            // $cPropriedades[CURLOPT_IPRESOLVE]  = CURL_IPRESOLVE_V4;
            // $cPropriedades[CURLOPT_PROXY]      = $_SERVER['SERVER_ADDR'] . ':8000';
        }

        // var_dump($dados);
        // die();

        if (!empty($body)) {
            // $cPropriedades[CURLOPT_POST]       = true;
            $cPropriedades[CURLOPT_POSTFIELDS]     = $body;
        }

        $curl = curl_init();
        curl_setopt_array($curl, $cPropriedades);
        $response = curl_exec($curl);

        if (!curl_errno($curl)) {
            $info = curl_getinfo($curl);
            // print_r($info); die();
            $retorno['http_code']     = $info['http_code'];
            // $retorno['http_code']     = 400;
            $retorno['mensagem_erro'] = '';

            if ($retorno['http_code'] == 401) {
                echo 'não autorizado...';
            } elseif ($retorno['http_code'] == 403) {
                $retorno['mensagem_erro'] = 'Você não tem permissão para esta ação.';
            } elseif ($retorno['http_code'] == 400) {
                $retorno['mensagem_erro'] = 'Erro de validação. ';
            }
        } else {
            $retorno['http_code'] = 400;
            $retorno['mensagem_erro'] = ['curl_errno' => curl_errno($curl), 'message' => curl_error($curl), 'props' => $cPropriedades];
            // $retorno['mensagem_erro'] .= var_dump($cPropriedades);
        }

        $retorno['retorno'] = $response;
        curl_close($curl);
        // print_r($url_api); die();
        if($retorno['http_code'] == 200){
            return $retorno['retorno'];
        }else{
            return $retorno;
        }
    }

    public function redirect($url)
    {
        header("Location: " . $url, TRUE, 301);
        exit();
    }

    public function dateFormat($date, $format = null, $time = true)
    {
        if($date == null){
            return '';
        }
        if($format == null){
            $format = 'd/m/Y';
        }
        if($format == 'extenso'){
            // date("F d Y", strtotime($date)
            return ucfirst( utf8_encode( @strftime("%d de %B de %Y", strtotime($date) ) ) );
        }else{
            if(@strpos($date, ':') !== false && $time){
                return (new \DateTime($date))->format($format . ' H:i');
            }else{
                return (new \DateTime($date))->format($format);
            }
        }
    }

    public function timeElapsed($datetime, $full = false) {
        $now = new \DateTime;
        $ago = new \DateTime($datetime);
        $diff = $now->diff($ago);
    
        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;
    
        $string = array(
            'y' => 'ano',
            'm' => 'mês',
            'w' => 'semana',
            'd' => 'dia',
            'h' => 'hora',
            'i' => 'minuto',
            's' => 'segundo',
        );

        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . ($diff->$k > 1 ? (($k == 'm') ? 'meses': $v . 's') : $v); 
            } else {
                unset($string[$k]);
            }
        }
    
        if (!$full) $string = array_slice($string, 0, 1);
        
        return $string ? implode(', ', $string) . ' atrás' : 'agora';
    }
    
    function file_exists_api($url) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
        if ($code == 200) {
            $status = true;
        } else {
            $status = false;
        }
        curl_close($ch);
        return $status;
    }

    public function checkPriceLastUpdate() 
    {
        $games = new Games();
        $retorno = $games->checkPriceLastUpdate();

        return $retorno;
    }

    public function miniatura($id, $width = false, $height = false, $recortar = true, $forcar_geracao = false, $efeito = false)
    {
        $files = new Files();
        $file  = $files->getDataById($id);
        if(isset($file['title'])){
            $_img  = explode ('.', $file['title']);
            $height = (!$height) ? $this->imgDefaulH : $height;
            $width  = (!$width) ? $this->imgDefaulW : $width;
            $img    = $_img[0] . '_' . $width . 'x' . $height . '.' . end($_img);

            if(!file_exists($this->getServer('path_api_public') . $file['folder'] . $img)){
                //do connection with api and create the image
                // $sufixo = $this->RedimensionarImagem($file, $recortar, true, $width, $height, '', $efeito);
                // DIE('HOLY MOLY SHIIIIE');
                $__img = $this->nibelAPI('miniatura/' . $id . '/' . $width . '/' . $height, 'GET');
            }elseif($forcar_geracao === true){
                @unlink($this->getServer('path_api_public') . $file->folder . $img);
                $__img = $this->nibelAPI('miniatura/' . $id . '/' . $width . '/' . $height, 'GET');
            }
            
            if(!empty($sufixo)){
                $img = $_img[0] . $sufixo . '.' . end($_img);
            }

            // echo $__img;
            // if(class_exists('Imagick')){
            //     $this->optimize($file->folder . $img, 85);
            // }        
            
            if(!empty($__img)){
                if (isset($__img['http_code'])) {
                    return print_r($__img);
                } else {
                    return $__img;
                }
            }else{
                return $this->getSite('url_api') . $file['folder'] . $img;
            }
        }

    }

    public function DTCondition($lista, $td){
        if(!isset($td->hide)){
            // print_r($column);
            return true;
        }else{
            $campo    = $lista[$td->hide->campo];
            $operador = $td->hide->operador;
            $valor    = $td->hide->valor;
            // echo $campo;
            // print_r($td);
            // print_r($lista); die();
            if($operador == 'IN'){
                if(in_array($campo, $valor)){
                    return false;
                }else{
                    return true;
                }
            }elseif($operador == 'NOT IN'){
                if(!in_array($campo, $valor)){
                    return false;
                }else{
                    return true;
                }
            }else{
                return true;
            }
        }
    }

    public function checkColumn($table, $column)
    {
        $result = $this->Db()->query("SHOW COLUMNS FROM $table LIKE '$column'");
        $retorno = $result->fetchAll(\PDO::FETCH_ASSOC);
        $exists = (count($retorno) > 0) ? TRUE : FALSE;

        return $exists;
    }

    private function createCondition($obj, $data)
    {
        if (is_object($obj)){
            // echo print_r($obj->if);
            // die();
            if(isset($obj->if)){
                if($obj->if->condicao->regra == "==") {
                    if($data[$obj->if->condicao->campo] == $obj->if->condicao->valor){
                        return $obj->if->true;
                    }else{
                        return $obj->if->false;
                    }
                }
                
                if($obj->if->condicao->regra == "===") {
                    if($data[$obj->if->condicao->campo] === $obj->if->condicao->valor){
                        return $obj->if->true;
                    }else{
                        return $obj->if->false;
                    }
                }
                
                if($obj->if->condicao->regra == "!==") {
                    if($data[$obj->if->condicao->campo] !== $obj->if->condicao->valor){
                        return $obj->if->true;
                    }else{
                        return $obj->if->false;
                    }
                }

                if($obj->if->condicao->regra == "!=") {
                    if($data[$obj->if->condicao->campo] != $obj->if->condicao->valor){
                        return $obj->if->true;
                    }else{
                        return $obj->if->false;
                    }
                }
                
                if($obj->if->condicao->regra == ">") {
                    if($data[$obj->if->condicao->campo] > $obj->if->condicao->valor){
                        return $obj->if->true;
                    }else{
                        return $obj->if->false;
                    }
                }
                
                if($obj->if->condicao->regra == "<") {
                    if($data[$obj->if->condicao->campo] < $obj->if->condicao->valor){
                        return $obj->if->true;
                    }else{
                        return $obj->if->false;
                    }
                }
                
                if($obj->if->condicao->regra == ">=") {
                    if($data[$obj->if->condicao->campo] >= $obj->if->condicao->valor){
                        return $obj->if->true;
                    }else{
                        return $obj->if->false;
                    }
                }
                
                if($obj->if->condicao->regra == "<=") {
                    if($data[$obj->if->condicao->campo] <= $obj->if->condicao->valor){
                        return $obj->if->true;
                    }else{
                        return $obj->if->false;
                    }
                }
            }
        }else{
            return $obj;
        }
    }

    public function damnTable($lista, $config, $json, $game_url, $game_id = 0, $base_url = null)
    {
        $c=0; 
        // echo print_r($json);
        $titulo_principal_check = false;
        if(empty($config)){
            $configs = new GamesConfigs();
            $config  = $configs->getConfigsByGame($game_id);
        }
        $estrutura_tabela = json_decode($config[$json]);

        if($base_url){
            $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$base_url";
        }else{
            $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        }

        if(strpos($actual_link, 'pagina') !== false){
            $actual_link = explode('pagina', $actual_link)[0];
        }
        $_css_order       = '';
        if(defined('ORDER')){
            $_css_order = ORDER;
        }
        if(empty($estrutura_tabela)){
            echo 'Configuração da tabela não foi definida';
            return;
        }

        ob_start();

        foreach($estrutura_tabela as $table){ 
            foreach($table as $row){ ?>
            <div class="row">
                <?php foreach($row as $column){?>
                    <div class="<?=$column->css?>">
                        <?php if(isset($column->group)){?>
                            <div class="bloco-tr row grupo-cabecalho">
                                <div class="bloco-td col-md-12">
                                    <div class="cabecalho">
                                        <?=$column->group?>
                                    </div>
                                </div>
                            </div>
                        <?php }
                        if(isset($column->foreach) && $column->foreach){
                            foreach($column->linhas as $tr){
                                $cr = 0;
                                if(!empty($lista[$column->groupField])){
                                    foreach($lista[$column->groupField] as $keyFe => $fe){?>
                                        <div class="bloco-tr row">
                                            <?php foreach($tr as $td){?>
                                                <div class="<?=$this->createCondition($td->css, $lista)?> <?=(isset($td->destaque) && $td->destaque == '>0' && $lista[$td->campo] > 0) ? 'destaque' :''?>">
                                                    <?php if(isset($td->titulo) && $cr == 0){?>
                                                        <div class="header">
                                                            <?=$this->createCondition($td->titulo, $lista)?>
                                                        </div>
                                                    <?php }?>
                                                    <div class="conteudo <?php if($cr > 0){echo 'no-header';}?>">
                                                        <?php
                                                            if(isset($fe[$td->campo]) && !is_array($fe[$td->campo])){
                                                                if(isset($td->empty) && empty($fe[$td->campo])){
                                                                    echo '<span class="empty-val">' . $td->empty . '</span>';
                                                                }else{
                                                                    echo (isset($td->prefixo) ? $td->prefixo : '');
                                                                    echo $this->TextToLink($fe[$td->campo], $game_url);
                                                                    echo (isset($td->sufixo) ? $td->sufixo : '');
                                                                }
                                                            }else{
                                                                if(isset($fe[$td->campo])){
                                                                    $conteudo = '';
                                                                    foreach($fe[$td->campo] as $item){
                                                                        if(isset($item['url'])){
                                                                            $conteudo .= '<a href="#">' . $item['title'] . '</a>, ';
                                                                        }else{
                                                                            $conteudo .= $item['title'] . ', ';
                                                                        }
                                                                    }
                                                                    echo substr($conteudo, 0, -2);
                                                                }else{
                                                                    if(isset($td->empty)){
                                                                        echo '<span class="empty-val">' . $td->empty . '</span>';
                                                                    }
                                                                }
                                                            }
                                                        ?>                                            
                                                    </div>
                                                </div>
                                            <?php }?>
                                        </div>
                                    <?php $cr++;}
                                }
                            }
                        }else{
                            $titulo_principal_tr = false;

                            foreach($column->linhas as $tr){?>
                                <div class="bloco-tr row <?php 
                                if($c == 0 && $tr[0]->campo !== 'url_image'){
                                    echo 'primeira-linha';
                                    $titulo_principal_tr = true;
                                }elseif($c == 1 && $titulo_principal_tr ==  false){
                                    echo 'primeira-linha';
                                }
                                ?>">
                                    
                                    <?php 
                                    foreach($tr as $td){
                                        // echo $this->DTCondition($lista, $td);
                                        if($this->DTCondition($lista, $td)){
                                            $_css_order_by = '';
                                            if(defined('ORDERBY')){
                                                if(isset($td->order)){
                                                    if($td->order->var == ORDERBY){
                                                        $_css_order_by = 'orderby-destaque';
                                                    }
                                                }
                                            }
                                    ?>
                                    <div class="<?=$this->createCondition($td->css, $lista)?> <?=(isset($td->destaque) && $td->destaque == '>0' && $lista[$td->campo] > 0) ? 'destaque' :''?> <?=$_css_order_by?>">
                                        <?php if(isset($td->titulo)){?>
                                            <div class="header">
                                                <?=$this->createCondition($td->titulo, $lista)?>
                                                <?php if(isset($td->order)){?>
                                                <a href="<?=(!empty($_css_order_by) && $_css_order == 'desc') ? explode('order/', $actual_link)[0] : explode('order/', $actual_link)[0] . 'order/' . $td->order->var . '/desc'?>">
                                                    <i class="bi bi-caret-down-fill set-order <?=(!empty($_css_order_by) && $_css_order == 'desc') ? 'order-destaque' : ''?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?=$td->order->title?> (do maior para o menor)"></i>
                                                </a>
                                                <a href="<?=(!empty($_css_order_by) && $_css_order == 'asc') ? explode('order/', $actual_link)[0] : explode('order/', $actual_link)[0] . 'order/' . $td->order->var . '/asc'?>">
                                                    <i class="bi bi-caret-up-fill set-order <?=(!empty($_css_order_by) && $_css_order == 'asc') ? 'order-destaque' : ''?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?=$td->order->title?> (do menor para o maior)"></i>
                                                </a>
                                                <?php }?>
                                            </div>
                                        <?php }?>
                                        <div class="conteudo <?php 
                                        if($c == 0 && $td->campo !== 'url_image'){
                                            echo 'titulo-principal'; 
                                            $titulo_principal_check = true;
                                        }elseif($c == 1 && $titulo_principal_tr ==  false){
                                            echo 'titulo-principal';
                                        } if($td->campo == 'url_image'){
                                            echo 'no-header';
                                        }?>">
                                            <?php if(isset($td->link)){
                                                // url_icon
                                                ?>
                                                    <?php if(isset($td->icone) && !empty($lista[$td->icone])){
                                                        if(is_array($td->campo) ){?>
                                                            <a href="<?=$lista['link']?>">
                                                                <img class="tabela-icone" src="<?=$lista[$td->icone]?>" <?=(isset($config['icon_max_width']) && $config['icon_max_width'] > 0 ? 'style="max-width:' . $config['icon_max_width'] . 'px"':'')?>>
                                                            </a>
                                                        <?php }else{?>
                                                            <a href="<?=$lista['link'];?>">
                                                                <img class="tabela-icone" src="<?=$lista[$td->icone]?>" <?=(isset($config['icon_max_width']) && $config['icon_max_width'] > 0 ? 'style="max-width:' . $config['icon_max_width'] . 'px"':'')?>>
                                                            </a>
                                                        <?php }}?>
                                                    <?php
                                                        if(is_array($td->campo)){
                                                            echo '<div class="conteudo-segundo"><a href="'. $lista['link'] . '">' . $lista[$td->campo[0]] . '</a>';
                                                            if(is_array($lista[$td->campo[1]])){
                                                                $str_itens = '';
                                                                foreach($lista['types'] as $item){
                                                                    $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/inimigos/classe/' . $this->url_slug($item['name']) . '/' . $item['id'] . '/">' . $item['name'] . '</a>, ';
                                                                }
                                                                echo '<br><span class="descricao">' . substr($str_itens, 0, -2) . '</span></div>';
                                                            }else{ 
                                                                echo '<br><span class="descricao">' . $this->TextToLink($lista[$td->campo[1]], $game_url) . '</span></div>';
                                                            }
                                                        }else{
                                                            echo '<a href="'. $lista['link'] . '">' . $this->TextToLink($lista[$td->campo], $game_url) . '</a>';
                                                        }
                                                    ?>
                                                
                                            <?php }else{
                                                if(is_array($td->campo)){
                                                    if((!empty($lista[$td->campo[0]]) || !empty($lista[$td->campo[1]]))){
                                                        if($td->campo[0] == 'buy_locations' || $td->campo[1] == 'buy_locations'){
                                                                $str_locais = '';
                                                                foreach($lista['buy_locations'] as $location){
                                                                    $str_locais .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/locais/' . $this->url_slug($location['title']) . '/' . $location['id'] . '/" data-crystal-id="' . $location['id'] . '" data-crystal-type="local">' . $location['title'] . '</a>, ';
                                                                }
                                                                echo (count($lista['buy_locations']) > 0) ? substr($str_locais, 0, -2) . '<br>' : '';
                                                                echo ($td->campo[0] == 'buy_locations') ? $this->TextToLink($lista[$td->campo[1]], $game_url) : $this->TextToLink($lista[$td->campo[0]], $game_url);
                                                        }elseif($td->campo[0] == 'find_locations' || $td->campo[1] == 'find_locations'){
                                                            $str_itens = '';
                                                            foreach($lista['find_locations'] as $item){
                                                                $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/locais/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/" data-crystal-id="' . $item['id'] . '" data-crystal-type="local">' . $item['title'] . '</a>, ';
                                                            }
                                                            echo (count($lista['find_locations']) > 0) ? substr($str_itens, 0, -2) . '<br>' : '';
                                                            echo ($td->campo[0] == 'find_locations') ? $this->TextToLink($lista[$td->campo[1]], $game_url) : $this->TextToLink($lista[$td->campo[0]], $game_url);
                                                        }elseif($td->campo[0] == 'types' || $td->campo[1] == 'types'){
                                                            $str_itens = '';
                                                            foreach($lista['types'] as $item){
                                                                $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/classe/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/">' . $item['name'] . '</a>, ';
                                                            }
                                                            echo (count($lista['types']) > 0) ? substr($str_itens, 0, -2) . '<br>' : '';
                                                            echo ($td->campo[0] == 'types') ? $this->TextToLink($lista[$td->campo[1]], $game_url) : $this->TextToLink($lista[$td->campo[0]], $game_url);
                                                        }elseif($td->campo[0] == 'itens_required' || $td->campo[1] == 'itens_required'){
                                                            $str_itens = '';
                                                            foreach($lista['itens_required'] as $item){
                                                                $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/itens/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/">' . $item['title'] . '</a>, ';
                                                            }
                                                            echo substr($str_itens, 0, -2);
                                                        }elseif($td->campo[0] == 'magics_list' || $td->campo[1] == 'magics_list'){
                                                            $str_itens = '';
                                                            foreach($lista['magics_list'] as $item){

                                                                $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/magias/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/">';
                                                                if(isset($item['url_icon'])){
                                                                    $str_itens .= '<img class="icone-skill" data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-html="true" title="<b class=titulo >' . $item['category'] . ':</b> ' . $item['title'] . '" src="' . $item['url_icon'] . '">';
                                                                }
                                                                $str_itens .= $item['title'] . '</a>, ';
                                                            }
                                                            echo substr($str_itens, 0, -2);
                                                        }elseif($td->campo[0] == 'skill_list' || $td->campo[1] == 'skill_list'){
                                                            $str_itens = '';
                                                            foreach($lista['skill_list'] as $item){

                                                                $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/habilidades/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/">';
                                                                if(isset($item['url_icon'])){
                                                                    $str_itens .= '<img class="icone-skill" data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-html="true" data-bs-title="' . $item['title'] . '" src="' . $item['url_icon'] . '">';
                                                                }
                                                                $str_itens .= $item['title'] . '</a>, ';
                                                            }
                                                            echo substr($str_itens, 0, -2);
                                                        }elseif($td->campo[0] == 'price' || $td->campo[1] == 'price' || $td->campo[1] == 'price_buy' || $td->campo[1] == 'price_sell'){
                                                            if($config['currency_symbol_position'] == 1){
                                                                echo $config['currency'] . ' '; 
                                                            }
                                                            echo $lista[$td->campo]; 
                                                            if($config['currency_symbol_position'] == 2){
                                                                echo  ' ' . $config['currency']; 
                                                            }
                                                        }elseif($td->campo[0] == 'materia_slots' || $td->campo[1] == 'materia_slots'){
                                                            $_materias = explode(',', $lista['materia_slots']);
                                                            foreach($_materias as $slot){
                                                                echo '<img src="' . $this->getSite('url') . 'resources/images/lista-materia-' . $slot . '.png" style="margin-right:3px;float: left;margin-top: 2px;">';
                                                            }
                                                        }elseif($td->campo[0] == 'compatibility_list' || $td->campo[1] == 'compatibility_list'){
                                                            foreach($lista['compatibility_list'] as $characters){
                                                                if(!empty($slot)){
                                                                    echo '<a href="' . $characters['url_char'] . '"><img src="' . $characters['url_avatar'] . '" class="char-lista" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . $characters['name'] . '"></a>';
                                                                }
                                                            }
                                                        }elseif($td->campo[0] == 'starters_list' || $td->campo[1] == 'starters_list'){
                                                            foreach($lista['starters_list'] as $characters){
                                                                if(!empty($slot)){
                                                                    echo '<a href="' . $characters['url_char'] . '"><img src="' . $characters['url_avatar'] . '" class="char-lista" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . $characters['name'] . '"></a>';
                                                                }
                                                            }
                                                        }elseif($td->campo[0] == 'sphere_grid' || $td->campo[1] == 'sphere_grid'){
                                                            foreach($lista['sphere_grid'] as $characters){
                                                                if(!empty($slot)){
                                                                    echo '<a href="' . $characters['url_char'] . '"><img src="' . $characters['url_avatar'] . '" class="char-lista" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . $characters['name'] . '"></a>';
                                                                }
                                                            }
                                                        }else{
                                                            echo $this->TextToLink($lista[$td->campo[0]], $game_url) . ' <br> ' . $this->TextToLink($lista[$td->campo[1]], $game_url);
                                                        }
                                                    }else{
                                                        if(isset($td->empty)){
                                                            echo '<span class="empty-val">' . $td->empty . '</span>';
                                                        }
                                                    }

                                                }else{
                                                    if($td->campo == 'buy_locations'){
                                                        $str_locais = '';
                                                        foreach($lista['buy_locations'] as $location){
                                                            $str_locais .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/itens/' . $this->url_slug($location['title']) . '/' . $location['id'] . '/" data-crystal-id="' . $location['id'] . '" data-crystal-type="local">' . $location['title'] . '</a>, ';
                                                        }
                                                        echo substr($str_locais, 0, -2);
                                                    }elseif($td->campo == 'find_locations'){
                                                        $str_itens = '';
                                                        foreach($lista['find_locations'] as $item){
                                                            $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/locais/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/" data-crystal-id="' . $item['id'] . '" data-crystal-type="local">' . $item['title'] . '</a>, ';
                                                        }
                                                        echo substr($str_itens, 0, -2);
                                                    }elseif($td->campo == 'types'){
                                                        $str_itens = '';
                                                        foreach($lista['types'] as $item){
                                                            $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/inimigos/classe/' . $this->url_slug($item['name']) . '/' . $item['id'] . '/">' . $item['name'] . '</a>, ';
                                                        }
                                                        echo substr($str_itens, 0, -2);
                                                    }elseif($td->campo == 'itens_drop' || $td->campo == 'itens_steal' || $td->campo == 'itens_morph'){
                                                        $str_itens = '';
                                                        if(isset($td->empty) && empty($lista[$td->campo])){
                                                            echo '<span class="empty-val">' . $td->empty . '</span>';
                                                        }else{
                                                            // $title_item = false;
                                                            // $title_weapon = false;
                                                            // $title_item = false;
                                                            // $title_item = false;
                                                            foreach($lista[$td->campo] as $key => $lists){
                                                                // if($key == 'item'){
                                                                //     $str_itens
                                                                // }
                                                                foreach($lists as $item){
                                                                    $str_itens .= '<a data-type="' . $key . '" href="' . $item['url'] . '">' . $item['title'] . '</a>, ';
                                                                }
                                                                
                                                            }
                                                            echo substr($str_itens, 0, -2);
                                                        }
                                                    }elseif($td->campo == 'enemy_drop' || $td->campo == 'steal_from' || $td->campo == 'morph_from'){
                                                        if(isset($td->empty) && empty($lista[$td->campo])){
                                                            echo '<span class="empty-val">' . $td->empty . '</span>';
                                                        }else{
                                                            $str_itens = '';
                                                            foreach($lista[$td->campo] as $item){
                                                                $cssClass = '';

                                                                if($item['games_enemies_types_id'] == 2){
                                                                    $cssClass = 'boss';
                                                                }
                                                                    
                                                                $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/inimigos/' . $this->url_slug($item['name']) . '/' . $item['id'] . '/" data-type="' . $cssClass . '">' . $item['name'] . '</a>, ';
                                                            }
                                                            echo substr($str_itens, 0, -2);
                                                        }
                                                    }elseif($td->campo == 'itens_required'){
                                                        $str_itens = '';
                                                        foreach($lista['itens_required'] as $item){
                                                            $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/itens/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/">' . $item['title'] . '</a>, ';
                                                        }
                                                        echo substr($str_itens, 0, -2);
                                                    }elseif($td->campo == 'magics_list'){
                                                        $str_itens = '';
                                                        foreach($lista['magics_list'] as $item){

                                                            $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/magias/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/">';
                                                            if(isset($item['url_icon'])){
                                                                $str_itens .= '<img class="icone-skill" data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-html="true" data-bs-title="<b class=titulo >' . $item['category'] . ':</b> ' . $item['title'] . '" src="' . $item['url_icon'] . '">';
                                                            }
                                                            $str_itens .= $item['title'] . '</a>, ';

                                                        }
                                                        if(!empty($str_itens)){
                                                            echo substr($str_itens, 0, -2);
                                                        }elseif(isset($td->empty)){
                                                            echo '<span class="empty-val">' . $td->empty . '</span>';
                                                        }
                                                    }elseif($td->campo == 'skill_list'){
                                                        $str_itens = '';
                                                        foreach($lista['skill_list'] as $item){

                                                            $str_itens .= '<a href="' . $this->getSite('url') . 'games/' . $game_url . '/habilidades/' . $this->url_slug($item['title']) . '/' . $item['id'] . '/">';
                                                            if(isset($item['url_icon'])){
                                                                $str_itens .= '<img class="icone-skill" data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-html="true" data-bs-title="' . $item['title'] . '" src="' . $item['url_icon'] . '">';
                                                            }
                                                            $str_itens .= $item['title'] . '</a>, ';

                                                        }
                                                        if(!empty($str_itens)){
                                                            echo substr($str_itens, 0, -2);
                                                        }elseif(isset($td->empty)){
                                                            echo '<span class="empty-val">' . $td->empty . '</span>';
                                                        }
                                                    }elseif($td->campo == 'price' || $td->campo == 'price_buy' || $td->campo == 'price_sell'){
                                                        if($config['currency_symbol_position'] == 1){
                                                            echo $config['currency'] . ' '; 
                                                        }
                                                        echo $lista[$td->campo]; 
                                                        if($config['currency_symbol_position'] == 2){
                                                            echo  ' ' . $config['currency']; 
                                                        }
                                                    }elseif($td->campo == 'materia_slots'){
                                                        $_materias = explode(',', $lista['materia_slots']);
                                                        foreach($_materias as $slot){
                                                            if(!empty($slot)){
                                                                echo '<img src="' . $this->getSite('url') . 'resources/images/lista-materia-' . $slot . '.png" style="margin-right:3px;float: left;margin-top: 2px;">';
                                                            }
                                                        }
                                                    }elseif($td->campo == 'compatibility_list'){
                                                        foreach($lista['compatibility_list'] as $characters){
                                                            echo '<a href="' . $characters['url_char'] . '"><img src="' . $characters['url_avatar'] . '" class="char-lista" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . $characters['name'] . '"></a>';
                                                        }
                                                    }elseif($td->campo == 'url_image' && !empty($lista['url_image'])){
                                                        $imgTable = '';
                                                        if(isset($lista['link'])){
                                                            $imgTable .= '<a title="" href="' . $lista['link'] . '">';
                                                        }

                                                        $imgTable .= '<div class="table-img">
                                                                         <img alt="" src="' . $lista['url_image'] . '">
                                                                      </div>';
                                                        if(isset($lista['link'])){
                                                            $imgTable .= '</a>';
                                                        }
                                                        echo $imgTable;
                                                    }elseif($td->campo == 'starters_list'){
                                                        if(isset($td->empty) && empty($lista[$td->campo])){
                                                            echo '<span class="empty-val">' . $td->empty . '</span>';
                                                        }else{
                                                            foreach($lista['starters_list'] as $characters){
                                                                echo '<a href="' . $characters['url_char'] . '"><img src="' . $characters['url_avatar'] . '" class="char-lista" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . $characters['name'] . '"></a>';
                                                            }
                                                        }
                                                    }else{
                                                        if(isset($td->empty) && empty($lista[$td->campo])){
                                                            echo '<span class="empty-val">' . $td->empty . '</span>';
                                                        }else{
                                                            echo (isset($td->prefixo) ? $td->prefixo : '');
                                                            echo $this->TextToLink($lista[$td->campo], $game_url);
                                                            echo (isset($td->sufixo) ? $td->sufixo : '');
                                                        }
                                                    }
                                                }
                                                
                                            }?>
                                        </div>
                                    </div>
                                    <?php $c++;}}?>
                                </div>
                        <?php }}?>
                    </div>
                <?php }?>
            </div>
            <?php }?>
        <?php }
        $resultado = ob_get_contents();
        ob_end_clean();
        return $resultado;
    }

}
if(!isset($_SESSION)){
    $_SESSION['starter'] = true;
}
$_local = 'online';
if($_SERVER['HTTP_HOST'] == 'localhost'){
    $_local = 'local';
}
$app = new Init($_local);
$app->access();