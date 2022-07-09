<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GamesCompanies extends Model
{
    //

    protected $table = 'games_companies';
    protected $fillable = ['id', 'title', 'website', 'description','img_top', 'logo', 'active'];

    public function getGamesCompanies($query){

        return $this::where('title', 'LIKE',  '%' . $query . '%')->orWhere('title', 'LIKE', $query . '%')->limit(30)->get(array('id as code', 'title as label'));

    }

    public function getProducersByGame($id){

        if($id > 0){
            return $this::join('games_companies_producers', 'games_companies_producers.games_companies_id', '=', 'games_companies.id')
                        ->where('games_companies_producers.games_id', $id)
                        ->get(array('games_companies.id as code', 'games_companies.title as label'));
        }

    }

    public function getPublishersByGame($id, $region, $release_date = null){

        if($id > 0 && $region > 0){
            if($release_date == null){
                return $this::join('games_companies_publishers', 'games_companies_publishers.games_companies_id', '=', 'games_companies.id')
                            ->where('games_companies_publishers.games_id', $id)
                            ->where('games_companies_publishers.games_regions_id', $region)
                            ->get(array('games_companies.id as code', 'games_companies.title as label'));
            }else{
                // echo $id . ' | ' . $region . ' | ' . $release_date;
                return $this::join('games_companies_publishers', 'games_companies_publishers.games_companies_id', '=', 'games_companies.id')
                            ->where('games_companies_publishers.games_id', $id)
                            ->where('games_companies_publishers.games_regions_id', $region)
                            ->where('games_companies_publishers.games_release_dates_id', $release_date)
                            ->get(array('games_companies.id as code', 'games_companies.title as label'));
            }
        }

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

    public function getData($id)
    {
        return $this->select($this->fillable)
                    ->where('id', $id)
                    ->first();
    }

}
