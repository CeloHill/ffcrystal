<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class People extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'people';
    protected $fillable = ['id', 'people_occupations_id', 'games_companies_id', 'name', 'biography', 'birthday', 'birthplace', 'height', 'views', 'active'];

    public function getPeopleForTable(){

        return $this::orderby('name', 'asc')->get(array('id as code', 'name as label'));

    }

    public function getPeopleById($id = 0){

        if($id > 0){
            return $this::where('id', $id)
                        ->get(array('id as code', 'name as label'));
        }

    }

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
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
