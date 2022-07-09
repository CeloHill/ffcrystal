<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SystemAccess extends Model
{
   
    protected $table = 'system_access';

    public function getTotalViews()
    {

        return $this::select(DB::raw('COUNT(id) as views'))->get(['total']);

    }

    public function getTotalViewsNoBot()
    {

        return $this::select(DB::raw('COUNT(id) as views'))->where('agent', 'NOT LIKE', '%BOT%')->get(['total']);

    }

    public function getMoreAccessedPage()
    {
        return $this::select('page', DB::raw('COUNT(id) as count'))
                    ->where('agent', 'NOT LIKE', '%BOT%')
                    ->where('page', 'NOT LIKE', '%/crystal/%')
                    ->groupBy('page')
                    ->orderBy('count', 'DESC')
                    ->limit(10)
                    ->get(['page', 'count']);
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
