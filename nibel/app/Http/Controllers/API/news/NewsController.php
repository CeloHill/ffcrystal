<?php

namespace App\Http\Controllers\API\news;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\FileModel;
use App\FilesGames;
use App\FilesGamesCharacters;
use App\FilesGamesEnemies;
use App\FilesGamesLocations;
use App\FilesGamesWeapons;
use App\News;
use App\Games;
use App\GamesCharacters;
use App\GamesLocations;
use App\NewsCategories;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;
use App\NewsGames;

class NewsController extends Controller
{

    private $imgDefaulW = 250;
    private $imgDefaulH = 250;
    

    public function index(Request $request)
    {   
        // DB::enableQueryLog();
        $table       = 'news';
        $filtro      = request('filter');
        $campos      = ['news.id', 'news.title', 'news.active', 'news.views'];

        $listagem    = new ListagemController($table);        
        $listagem->setFields    ($campos);
        $listagem->setGroup     ($table . '.id');
        $listagem->setListFields('id', 'Id', 'id', true, '6%');
        $listagem->setListFields('title', 'Título', 'title', true, false, false, false, 'main-data');
        $listagem->setListFields('active', 'Ativo', 'active', true, '110px');
        $listagem->setListFields('views', 'Views', 'views', true, '110px');
        $listagem->setListFields('nibelActions', '<i class="fab fa-buffer"></i>', ['edit', 'delete'], false, '100px');
        if(!empty($filtro)){
            $where = [];
            if(isset($filtro['search'])){
                $where['search'] = [
                                    ['where'    => [$table . '.title', 'LIKE', $filtro['search'] . '%']]
                                ];
            }
            $listagem->setWhere($where);
        }


        $retorno  = $listagem->listagem(request('page'), request('pageSize'), request('orderBy'), request('order'));
        // $queries = DB::getQueryLog();
        // return dd($queries);
        return response()->json($retorno);
    }

    public function form($id = 0)
    {
        $mTable     = new News();
        $table      = $mTable->getTable();

        $game       = new Games();
        $formulario = new FormController();
        $categorias = new NewsCategories();
        $chars      = new GamesCharacters();
        $locations  = new GamesLocations();
        $formulario->builder(true);
        $info       = $formulario->getFieldsTable($id, $table, $mTable);
        // $info->games = $game->getByNews($id);
        // print_r($formulario->getFieldsTable($id, $table, $mTable));
        // $formulario->createRow();  

        $formulario->setFields($table . '.title', 'Título', 'text', $info->title, 12, true);
        $formulario->setMaxLength(100);  
        $formulario->createRow();  

        $formulario->setFields($table . '.img_small', 'Imagem Pequena', 'files', [$info->img_small], 6, true);
        $formulario->setAspectRatio(250, 150);
        $formulario->setHint("A imagem precisa ter pelo menos 250x150 pixels.");
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/noticias/materia/' . $id . '/');    
        }else{
            $formulario->setPath('/noticias/materia/{id}/');  
        }

        $formulario->setFields($table . '.img_feature', 'Imagem Destaque', 'files', [$info->img_feature], 6);
        $formulario->setAspectRatio(1920, 600);
        $formulario->setHint("A imagem precisa ter pelo menos 1920x600 pixels.");
        $formulario->setMax(1);
        if($id > 0){
            $formulario->setPath('/noticias/materia/' . $id . '/');    
        }else{
            $formulario->setPath('/noticias/materia/{id}/');  
        }

        $formulario->createRow();  

        $formulario->setFields($table . '.description', 'Descrição', 'textarea', $info->description, 12, true);
        $formulario->setMaxLength(500);  
        $formulario->createRow();  

        $formulario->setFields('news_categories_list.news_categories_id', 'Categoria', 'multiple', $categorias->getCategoriesByNews($id), 6, true);
        $formulario->setList($categorias->getCategoriesForTable());
        $formulario->setMicropanel('news_categories');

        $formulario->setFields($table . '.tags', 'Tags', 'text', $info->tags, 6);
        $formulario->setMaxLength(500);  
        $formulario->createRow(); 

        $formulario->setFields('news_games.games_id', 'Games Relacionados', 'multiple', $game->getByNews($id, true), 6);
        $formulario->setSource('api/games/autocomplete');

        $formulario->setFields('news_games_characters.games_characters_id', 'Personagens', 'multiple', $chars->getGamesCharactersByNews($id, true), 6);
        $formulario->setSource('api/gamesCharacters/autocomplete');
        $formulario->setHint("Personagens mencionados nesta matéria.");
        $formulario->createRow(); 

        $formulario->setFields('news_games_locations.games_locations_id', 'Locais', 'multiple', $locations->getGamesLocationsByNews($id, true), 6);
        $formulario->setSource('api/gamesLocations/autocomplete');
        $formulario->setHint("Locais mencionados nesta matéria.");

        $formulario->setFields('news_spoilers.games_id', 'Spoilers', 'multiple', $game->getSpoilersByNews($id, true), 6);
        $formulario->setSource('api/games/autocomplete');
        $formulario->setHint("Lista de games que possuem Spoilers nesta matéria.");
        $formulario->createRow(); 

        $formulario->setFields($table . '.body', 'Matéria', 'editor', $info->body, 12, true);
        $formulario->createRow();  

        $formulario->setFields($table . '.source_name', 'Fonte', 'text', $info->source_name, 6);
        $formulario->setMaxLength(200);  
        $formulario->setFields($table . '.source_url', 'URL da Fonte', 'text', $info->source_url, 6);
        $formulario->setMaxLength(1000);  
        $formulario->createRow();  

        $formulario->setFields($table . '.feature', 'Destaque', 'bool', $info->feature, 2);
        $formulario->setWidth(90);
        $formulario->createRow();
        $formulario->setFields($table . '.active', '', 'bool', $info->active, 2);
        $formulario->setWidth(90);
        $formulario->createRow();

        $formulario->createPanel('Matéria');
        $formulario->afterSave('Http\Controllers\API\system\UpdatesController', 'addAfterSave', ['news']);
        
        return response()->json($formulario->getJson());
    }

    public function miniatura($id, $width = false, $height = false, $recortar = true, $forcar_geracao = false, $efeito = false){
        $files = new FileModel();
        $file  = $files->getFileById($id);
        
        $_img  = explode ('.', $file->title);
        $height = (!$height) ? $this->imgDefaulH : $height;
        $width  = (!$width) ? $this->imgDefaulW : $width;
        $img   = $_img[0] . '_' . $width . 'x' . $height . '.' . end($_img);

        if(!file_exists(public_path() . $file->folder . $img)){
            $sufixo = $this->RedimensionarImagem($file, $recortar, true, $width, $height, '', $efeito);
        }elseif($forcar_geracao === true){
            @unlink(public_path() . $file->folder . $img);
            $sufixo = $this->RedimensionarImagem($file, $recortar, true, $width, $height, '', $efeito);
        }
        
        if(!empty($sufixo)){
            $img = $_img[0] . $sufixo . '.' . end($_img);
        }

        // if(class_exists('Imagick')){
        //     $this->optimize($file->folder . $img, 85);
        // }        

        return url('/') . $file->folder . $img;   
    }

    public function Crop($file, $width_novo, $height_novo, $pos_x2, $pos_y2, $miniatura = false, $recortar = false, $recorte_w = false, $recorte_h = false, $sufixo = '', $qualidade = 90, $efeito = false){
        global $db;
        $rs_image = false;

        $nome_arquivo = explode('.', $file->title);
        $ext = strtolower(end($nome_arquivo));
        $img = $nome_arquivo[0].$sufixo.".".end($nome_arquivo);
//        echo public_path() . $file->folder.$img;
//        echo ' ['.$width_novo . ' |' . $height_novo . ' |' . $recorte_w . ' | ' . $recorte_h . '] ';
        if(!file_exists(public_path() . $file->folder . $file->title)){
            return;
        }
        
        list($or_w, $or_h) = @getimagesize(public_path() . $file->folder . $file->title);
        
        if($miniatura){
            $width_destino  = $or_w;
            $height_destino = $or_h;
        }else{
            $width_destino  = $width_novo;
            $height_destino = $height_novo;            
        }
        
        if($recortar){
            $corta_w = $recorte_w;
            $corta_h = $recorte_h;
//            $pos_x1  = (round($corta_w/2) - $corta_w);
            $pos_x1  = 0;
        }else{
            $corta_w = $width_novo;
            $corta_h = $height_novo;            
            $pos_x1  = 0;
        }
        
        switch($ext){
            case "gif":
                $or_image = imagecreatefromgif(public_path() . $file->folder . $file->title);
                $rs_image = imagecreatetruecolor($corta_w, $corta_h);
                imagecopyresampled($rs_image, $or_image, $pos_x1, 0, $pos_x2, $pos_y2, $width_novo, $height_novo, $width_destino, $height_destino);

                imagegif($rs_image, public_path() . $file->folder.$img);
            break;
            case "jpg":
            case "jpeg":
                $or_image = @imagecreatefromjpeg(public_path() . $file->folder . $file->title);
                if($or_image !== false){
                    $rs_image = imagecreatetruecolor($corta_w, $corta_h);
                    imagecopyresampled($rs_image, $or_image, $pos_x1, 0, $pos_x2, $pos_y2, $width_novo, $height_novo, $width_destino, $height_destino);

                    if(is_array($efeito) && $efeito[0] == 'blur' && $efeito[1] > 0){
                        // for ($x=1; $x <=40; $x++){
                            imagefilter($or_image, IMG_FILTER_GAUSSIAN_BLUR, $efeito[1]);
                        // } 
                    
                        imagefilter($or_image, IMG_FILTER_SMOOTH,99);
                        imagefilter($or_image, IMG_FILTER_BRIGHTNESS, 10);
                        
                        // $img = 'blur_' . $efeito[1] . $img;
                    }

                    imagejpeg($rs_image, public_path() . $file->folder.$img, $qualidade);
                }
            break;
            case "png":
                $or_image = @imagecreatefrompng(public_path() . $file->folder . $file->title);
                imagealphablending($or_image, true);
                
                $rs_image = imagecreatetruecolor($corta_w, $corta_h);
                imagealphablending($rs_image, false);
                imagesavealpha($rs_image, true);  

                if(is_array($efeito) && $efeito[0] == 'blur' && $efeito[1] > 0){
                    // for ($x=1; $x <=40; $x++){
                        imagefilter($or_image, IMG_FILTER_GAUSSIAN_BLUR, $efeito[1]);
                    // } 
                
                    imagefilter($or_image, IMG_FILTER_SMOOTH,99);
                    imagefilter($or_image, IMG_FILTER_BRIGHTNESS, 10); 
                    
                    // $img = 'blur_' . $efeito[1] . $img;
                }

                imagecopyresampled($rs_image, $or_image, $pos_x1, 0, $pos_x2, $pos_y2, $width_novo, $height_novo, $width_destino, $height_destino);

                imagepng($rs_image, public_path() . $file->folder.$img);         
            break;
            case "bmp":
                $img = $nome_arquivo[0].$sufixo.".jpg";
                //$or_image = imagecreatefromjpeg($this->ImageCreateFromBMP(public_path() . $file->folder . $file->title));
                $rs_image = $this->ImageCreateFromBMP(public_path() . $file->folder . $file->title);
                //imagecopyresampled($rs_image, $or_image, $pos_x1, 0, $pos_x2, $pos_y2, $width_novo, $height_novo, $width_destino, $height_destino);

                imagejpeg($rs_image, public_path() . $file->folder.$img, $qualidade);
                
                $sql='UPDATE arquivo SET arq_extensao = \'jpg\', arq_nome = \'' . $img . '\' WHERE id_arquivo = ' . $imagem['id_arquivo'];
                $up = $db->prepare($sql);
                $up->execute();
            break;
        }    
        if(!empty($rs_image)){
            imagedestroy($rs_image);
        }
    }    

    private function ImageCreateFromBMP($filename){
           if (! $f1 = fopen($filename,"rb")) return FALSE;

           $FILE = unpack("vfile_type/Vfile_size/Vreserved/Vbitmap_offset", fread($f1,14));
           if ($FILE['file_type'] != 19778) return FALSE;

           $BMP = unpack('Vheader_size/Vwidth/Vheight/vplanes/vbits_per_pixel'.
                         '/Vcompression/Vsize_bitmap/Vhoriz_resolution'.
                         '/Vvert_resolution/Vcolors_used/Vcolors_important', fread($f1,40));
           $BMP['colors'] = pow(2,$BMP['bits_per_pixel']);
           if ($BMP['size_bitmap'] == 0){
               $BMP['size_bitmap'] = $FILE['file_size'] - $FILE['bitmap_offset'];
           }
           $BMP['bytes_per_pixel'] = $BMP['bits_per_pixel']/8;
           $BMP['bytes_per_pixel2'] = ceil($BMP['bytes_per_pixel']);
           $BMP['decal'] = ($BMP['width']*$BMP['bytes_per_pixel']/4);
           $BMP['decal'] -= floor($BMP['width']*$BMP['bytes_per_pixel']/4);
           $BMP['decal'] = 4-(4*$BMP['decal']);
           if ($BMP['decal'] == 4){
               $BMP['decal'] = 0;
           }

           $PALETTE = array();
           if ($BMP['colors'] < 16777216){
                $PALETTE = unpack('V'.$BMP['colors'], fread($f1,$BMP['colors']*4));
           }

           $IMG = fread($f1,$BMP['size_bitmap']);
           $VIDE = chr(0);

           $res = imagecreatetruecolor($BMP['width'],$BMP['height']);
           $P = 0;
           $Y = $BMP['height']-1;
           while ($Y >= 0)
           {
            $X=0;
            while ($X < $BMP['width'])
            {
             if ($BMP['bits_per_pixel'] == 24)
                $COLOR = unpack("V",substr($IMG,$P,3).$VIDE);
             elseif ($BMP['bits_per_pixel'] == 16)
             {  
                $COLOR = unpack("n",substr($IMG,$P,2));
                $COLOR[1] = $PALETTE[$COLOR[1]+1];
             }
             elseif ($BMP['bits_per_pixel'] == 8)
             {  
                $COLOR = unpack("n",$VIDE.substr($IMG,$P,1));
                $COLOR[1] = $PALETTE[$COLOR[1]+1];
             }
             elseif ($BMP['bits_per_pixel'] == 4)
             {
                $COLOR = unpack("n",$VIDE.substr($IMG,floor($P),1));
                if (($P*2)%2 == 0) $COLOR[1] = ($COLOR[1] >> 4) ; else $COLOR[1] = ($COLOR[1] & 0x0F);
                $COLOR[1] = $PALETTE[$COLOR[1]+1];
             }
             elseif ($BMP['bits_per_pixel'] == 1)
             {
                $COLOR = unpack("n",$VIDE.substr($IMG,floor($P),1));
                if     (($P*8)%8 == 0) $COLOR[1] =  $COLOR[1]        >>7;
                elseif (($P*8)%8 == 1) $COLOR[1] = ($COLOR[1] & 0x40)>>6;
                elseif (($P*8)%8 == 2) $COLOR[1] = ($COLOR[1] & 0x20)>>5;
                elseif (($P*8)%8 == 3) $COLOR[1] = ($COLOR[1] & 0x10)>>4;
                elseif (($P*8)%8 == 4) $COLOR[1] = ($COLOR[1] & 0x8)>>3;
                elseif (($P*8)%8 == 5) $COLOR[1] = ($COLOR[1] & 0x4)>>2;
                elseif (($P*8)%8 == 6) $COLOR[1] = ($COLOR[1] & 0x2)>>1;
                elseif (($P*8)%8 == 7) $COLOR[1] = ($COLOR[1] & 0x1);
                $COLOR[1] = $PALETTE[$COLOR[1]+1];
             }
             else
                return FALSE;
             imagesetpixel($res,$X,$Y,$COLOR[1]);
             $X++;
             $P += $BMP['bytes_per_pixel'];
            }
            $Y--;
            $P+=$BMP['decal'];
           }

        //Fermeture du fichier
           fclose($f1);

        return $res;
    }

    public function RedimensionarImagem($file, $recortar = false, $miniatura = false, $th_w = false, $th_h = false, $sufixo = '', $efeito = false){
        
        list($or_w, $or_h, $or_t) = @getimagesize(public_path() . $file->folder . $file->title);
        $nome_arquivo = explode('.', $file->title);
        $ext = end($nome_arquivo);
        
        if(!file_exists(public_path() . $file->folder . $file->title)){
            return;
        }
        
        if($recortar){
            if($th_h === false){
                $th_h = $this->imgDefaulH;
            }

            if($th_w === false){
                $th_w = $this->imgDefaulW;
            }        
            $percentual = ($th_w*100)/$or_w;
            $percentual = explode(".", $percentual);
            $percentual = $percentual[0]+1;

            $novo_h = ($or_h*$percentual)/100;
            $novo_h = explode(".", $novo_h);
            $novo_h = $novo_h[0]+1;

            $percentual = ($th_h*100)/$or_h;
            $percentual = explode(".", $percentual);
            $percentual = $percentual[0]+1;

            $novo_w = ($or_w*$percentual)/100;
            $novo_w = explode(".", $novo_w);
            $novo_w = $novo_w[0]+1;

            if($novo_h < $th_h){
                    $novo_h = $th_h;
            }
            if($novo_w < $th_w){
                    $novo_w = $th_w;
            }
        }else{
            $novo_w = $th_w;
            $novo_h = $th_h;
        }
        
        if($th_h === false){
            $percentual = ($th_w*100)/$or_w;
            $percentual = explode(".", $percentual);
            $percentual = $percentual[0]+1;

            $novo_h = ($or_h*$percentual)/100;
            $novo_h = explode(".", $novo_h);
            $novo_h = $novo_h[0]+1;
        }
        
        if($th_w === false){
            $percentual = ($th_h*100)/$or_h;
            $percentual = explode(".", $percentual);
            $percentual = $percentual[0]+1;

            $novo_w = ($or_w*$percentual)/100;
            $novo_w = explode(".", $novo_w);
            $novo_w = $novo_w[0]+1;
        }
        
        if($miniatura){
            if($th_h === false && $th_w !== false){
                $sufixo = '_' . $th_w . 'x' . $novo_h;
            }else if($th_h === false && $th_w === false){
                $sufixo = '_' . $novo_w . 'x' . $novo_h;
            }else if($th_h !== false && $th_w === false){
                $sufixo = '_' . $novo_w . 'x' . $th_h;
            }else{
                $sufixo = '_' . $th_w . 'x' . $th_h;
            }
        }
        if($th_h === false && $th_w !== false){
            $this->Crop($file, $novo_w, $novo_h, 0, 0, $miniatura, $recortar, $th_w, $novo_h, $sufixo, 80, $efeito);
        }else if($th_h === false && $th_w === false){
            $this->Crop($file, $novo_w, $novo_h, 0, 0, $miniatura, $recortar, $novo_w, $novo_h, $sufixo, 80, $efeito);
        }else if($th_h !== false && $th_w === false){
            $this->Crop($file, $novo_w, $novo_h, 0, 0, $miniatura, $recortar, $novo_w, $th_h, $sufixo, 80, $efeito);
        }else{
            $this->Crop($file, $novo_w, $novo_h, 0, 0, $miniatura, $recortar, $th_w, $th_h, $sufixo, 80, $efeito);
        }
        
        return $sufixo;
        
    }

    public function library($game = 0)
    {
        $files   = new FileModel();
        $list    = $files->getNewsFiles($game);
        $retorno = [];
        foreach($list as $file){
            $retorno[] = ['active' => $file->active,
                          'description' => $file->description,
                          'extension' => $file->extension,
                          'files_types_id' => $file->files_types_id,
                          'folder' => $file->folder,
                          'fullUrl' => $file->fullUrl,
                          'id' => $file->id,
                          'mini' => $this->miniatura($file->id, 250, 150),
                          'original_title' => $file->original_title,
                          'title' => $file->title,
                          'users_id' => $file->users_id,
                          'checkbox' => ['list' => [['label' => '', 'value' => $file->id, 'checked' => false]]]
                        ];
        }
        return response()->json($retorno);
    }

    public function newsImageUpload($path, $game, Request $images)
    {
        $files = new FileModel();
        return response()->json($files->getNewsFiles());
    }

    public function delete($image = 0, Request $images)
    {
        if($image > 0){
            $files                = new FileModel();
            $image_public = $files->getFileById($image);
            $filesGames           = new FilesGames();
            $filesGamesCharacters = new FilesGamesCharacters();
            $filesGamesEnemies    = new FilesGamesEnemies();
            $filesGamesLocations  = new FilesGamesLocations();
            $filesGamesWeapons    = new FilesGamesWeapons();

            if(File::exists(public_path() . $image_public->folder . $image_public->title)) {
                File::delete(public_path() . $image_public->folder . $image_public->title);
                // echo public_path() . $image_public->folder . $image_public->title;
            }else{
                echo 'image not found';
            }

            $files->deleteById($image);
            $filesGames->deleteByFile($image);
            $filesGamesCharacters->deleteByFile($image);
            $filesGamesEnemies->deleteByFile($image);
            $filesGamesLocations->deleteByFile($image);
            $filesGamesWeapons->deleteByFile($image);
        }else{
            $images = request('images');
            foreach($images as $image){
                $files                = new FileModel();
                $image_public         = $files->getFileById($image);
                $filesGames           = new FilesGames();
                $filesGamesCharacters = new FilesGamesCharacters();
                $filesGamesEnemies    = new FilesGamesEnemies();
                $filesGamesLocations  = new FilesGamesLocations();
                $filesGamesWeapons    = new FilesGamesWeapons();

                if(File::exists(public_path() . $image_public->folder . $image_public->title)) {
                    File::delete(public_path() . $image_public->folder . $image_public->title);
                    // echo public_path() . $image_public->folder . $image_public->title;
                }else{
                    echo 'image not found';
                }

                $files->deleteById($image);
                $filesGames->deleteByFile($image);
                $filesGamesCharacters->deleteByFile($image);
                $filesGamesEnemies->deleteByFile($image);
                $filesGamesLocations->deleteByFile($image);
                $filesGamesWeapons->deleteByFile($image);
            }
        }
    }
}
