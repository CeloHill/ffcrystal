<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesReviewsExternos extends Model
{
    protected $table = 'games_reviews_externos';
    protected $fillable = ['id', 'users_id', 'games_id', 'games_consoles_id', 'games_reviews_sites_id', 'score', 'original_score', 'title', 'description', 'url', 'date_review'];
    
    public function getReview($id){

        return $this::where('id', $id)->select($this->fillable)->first();

    }
        
    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

    public function getFillable()
    {
        return $this->fillable;   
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

    public function getData($id){
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

}
