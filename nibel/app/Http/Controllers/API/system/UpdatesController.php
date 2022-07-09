<?php
namespace App\Http\Controllers\API\system;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use App\Updates;
use App\News;
use App\Http\Controllers\API\FormController;

class UpdatesController extends Controller
{

    public function addAfterSave($data, $params){
        $check = new Updates();
        $form  = new FormController();

        if($params[0] == 'news'){
            $update = $check->getByFKData($params[0], $data->id);
            if($update->count() == 0){
                $check->updates_templates_id = 9;
                $check->users_id = 0;
                $check->vars = json_encode([$data->id]);
                $check->link = '/noticias/' . $form->url_slug($data->title) . '/' . $data->id . '/';
                $check->icon = 'bi bi-newspaper';
                $check->fk_table = $params[0];
                $check->fk = $data->id;
                $check->save();
            }
        }elseif($params[0] == 'games'){
            $update = $check->getByFKData($params[0], $data->id);
            if($update->count() == 0){
                $check->updates_templates_id = 1;
                $check->users_id = 0;
                $check->vars = json_encode([$data->id]);
                $check->link = '/games/' . $data->url . '/';
                $check->icon = 'bi bi-controller';
                $check->fk_table = $params[0];
                $check->fk = $data->id;
                $check->save();
            }
        }
    }

}