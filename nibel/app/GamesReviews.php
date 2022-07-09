<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesReviews extends Model
{
    protected $table = 'games_reviews';
    protected $fillable = ['games_reviews.id', 'games_reviews.users_id', 'games_reviews.games_id', 'games_reviews.games_consoles_id', 'games_reviews.title', 'games_reviews.cover_img', 'games_reviews.featured_img', 'games_reviews.featured_img_small', 'games_reviews.score', 'games_reviews.score_description', 'games_reviews.description', 'games_reviews.conclusion', 'games_reviews.review', 'games_reviews.good', 'games_reviews.bad', 'games_reviews.views', 'games_reviews.active'];
    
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
