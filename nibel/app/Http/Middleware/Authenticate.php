<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Closure;
use App\User; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request; 
use App\Http\Controllers\Controller; 

class Authenticate extends Middleware
{
    // /**
    //  * Get the path the user should be redirected to when they are not authenticated.
    //  *
    //  * @param  \Illuminate\Http\Request  $request
    //  * @return string|null
    //  */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            // print_r($request->expectsJson()); die();
            return route('login');
        }
    }
    
    // public function handle($request, Closure $next, ...$guards)
    // {
    //     if (Auth::guest()) {
    //         return response()->json(['message' => 'you shall not pass'], 401);
    //     }
    
    //     return parent::handle($request, $next, $guards);
    // }

    // public function handle($request, Closure $next)
    // {
    //     // if(!empty(trim($request->input('api_token')))){
    //     //     echo 'just got payed';
    //     //     die();
        
    //         $is_exists = User::where('id' , Auth::guard('api')->id())->exists();
    //         if($is_exists){
    //             return $next($request);
    //         }
    //     // }
    //     return response()->json('Invalid Token', 401);
    // }
}
