<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FilesPath extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'files_path';
    protected $fillable = ['id', 'title', 'path', 'created_at', 'updated_at', 'deleted_at'];

    public function getById($id){
        if($id > 0){
            return $this::where('id', $id)
                        ->select($this->fillable)
                        ->first();
        }
    }

}
