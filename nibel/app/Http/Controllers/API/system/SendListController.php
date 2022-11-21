<?php

namespace App\Http\Controllers\API\system;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use App\SendList;
use App\SendListStatus;
use App\Http\Controllers\API\ListagemController;
use App\Http\Controllers\API\FormController;
use App\Http\Controllers\API\news\NewsController;


class SendListController extends Controller
{
        /** 
     * login api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function add(Request $request)
    { 
      $this->validate($request, [
          'user_id' => 'required',
          'username' => 'required',
          'email' => 'required',
          'subject' => 'required',
          'body' => 'required'
      ]);
      $array = request(['user', 'email', 'subject', 'body']);
      $array['send_list_status_id'] = 1;
      $added = SendList::create($array);
      
      return response()->json($added);
    }

}
