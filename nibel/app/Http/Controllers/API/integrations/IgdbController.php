<?php

namespace App\Http\Controllers\API\integrations;

use App\Http\Controllers\Controller;
use MarcReichel\IGDBLaravel\Models\Game;
use Illuminate\Http\Request;

class IgdbController extends Controller
{
    public function search(Request $request){
      $_return = [];
      // $games = Game::search($request['game'])->with(['cover' => ['url', 'image_id'], 'alternative_names', 'franchises', 'platforms', 'tags'])->get();
      $games = Game::search($request['game'])->get();
      foreach($games as $game){
        $_return[] = [$game['name'], $game['platforms']];
      }
      return response()->json($games);
    }    

}
