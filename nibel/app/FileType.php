<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FileType extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'file_type';
    protected $fillable = ['users_id', 'files_types_id', 'title', 'original_title', 'folder', 'description', 'extension', 'active'];

}
