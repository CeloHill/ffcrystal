<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FileModel extends Model
{
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'files';
    protected $fillable = ['id', 'users_id', 'files_types_id', 'title', 'original_title', 'folder', 'description', 'extension', 'active'];

    public function getFilesByGame($game, $pathId)
    {
        return $this::where('files_games.games_id', $game)
                    ->where('files_games.files_path_id', $pathId)
                    ->join('files_games', 'files_games.files_id', '=', 'files.id')
                    ->orderBy('files.id', 'desc')
                    ->select(DB::raw("files.id, files.users_id, files.files_types_id, files.title, files.original_title, files.folder, files.description, files.extension, files.active, CONCAT('" . url('/') . "', folder, title) as fullUrl"))
                    ->get();
    }

    public function getNewsFiles($game = 0)
    {
        if($game == 0){
            return $this::where('folder', 'LIKE', '%/noticias/materia%')
                        ->orderBy('files.id', 'desc')
                        ->select(DB::raw("files.id, files.users_id, files.files_types_id, files.title, files.original_title, files.folder, files.description, files.extension, files.active, CONCAT('" . url('/') . "', folder, title) as fullUrl"))
                        ->limit(1000)
                        ->get();
        }else{
            return $this::where('files_games.games_id', $game)
                        ->join('files_games', 'files_games.files_id', '=', 'files.id')
                        ->orderBy('files.id', 'desc')
                        ->select(DB::raw("files.id, files.users_id, files.files_types_id, files.title, files.original_title, files.folder, files.description, files.extension, files.active, CONCAT('" . url('/') . "', folder, title) as fullUrl"))
                        ->limit(1000)
                        ->get();

        }
    }

    public function getFileById($id){
        return $this::where('id', $id)->select('id', 'users_id', 'files_types_id', 'title', 'original_title', 'folder', 'description', 'extension', 'active')->first();
    }

    public function deleteById($id)
    {
        if(is_array($id)){
            foreach($id as $registro){
                $this->where('id', $registro)->delete();
            }
            return true;
        }else{
            return $this->where('id', $id)->delete();
        }
    }
}
