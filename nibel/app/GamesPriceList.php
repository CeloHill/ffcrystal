<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\GamesPriceListCompanies;
use Illuminate\Support\Facades\Log;

class GamesPriceList extends Model
{
    protected $table = 'games_price_list';
    protected $fillable = ['url', 'price', 'games_id', 'games_price_list_companies_id', 'games_consoles_id'];

    public function getPricesForTable()
    {
        return $this::orderby('title', 'asc')->get(array('id as code', 'url as label'));
    }

    public function getPrices($id)
    {
        if($id > 0){
            return $this::where('games_price_list.games_id', $id)
                        ->get(array('games_price_list.id', 'games_price_list.url', 'games_price_list.games_id'));
        }

    }

    public function getPricesByGame($id)
    {
        if($id > 0){
            return $this::where('games_price_list.games_id', $id)
                        ->get(array('games_price_list.id as code', 'games_price_list.url as label'));
        }

    }

    public function getPublishersByGame($id, $region)
    {
        if($id > 0 && $region > 0){
            return $this::join('games_companies_publishers', 'games_companies_publishers.games_companies_id', '=', 'games_companies.id')
                        ->where('games_companies_publishers.games_id', $id)
                        ->where('games_companies_publishers.games_regions_id', $region)
                        ->get(array('games_companies.id as code', 'games_companies.title as label'));
        }

    }

    public function captureStoreInfo($data)
    {
        if(!empty($data->url)){
            $companies = new GamesPriceListCompanies();
            $url = $data->url;
            $url_info = parse_url($url);

            $company = $companies::where('url', '=', $url_info['host'])->first();
            if(!$company){
                if(!empty($url_info['host'])){
                    $companies::create();
                    $companies->url  = $url_info['host'];
                    $companies->name = ucfirst(explode('.', $url_info['host'])[1]);
                    $companies->save();
                    
                    $data->games_price_list_companies_id = $companies->id;
                }
            }else{
                $data->games_price_list_companies_id = $company->id;
            }

            // $client  = new \GuzzleHttp\Client(['timeout'  => 2.0]);
            // $res     = $client->get($url);
            // $content = (string) $res->getBody();
            // Log::debug('HTML' . $content);

            $config = array(
                "ssl"=> array(
                    "verify_peer"=>false,
                    "verify_peer_name"=>false,
                ),
            );  
            
            $context = stream_context_create($config);
            
            $content = file_get_contents($url, false, $context);
            Log::debug('HTML' . $content);

            $data->save();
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

    public function deleteByFK($fk, $id)
    {
        return $this->where($fk, $id)->delete();
    }

}
