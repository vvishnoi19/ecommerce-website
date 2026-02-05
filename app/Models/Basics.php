<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class Basics extends Authenticatable
{
    public function getData(){
        $rtVal = DB::table('users')
        ->where('id', 2)
        ->value('status');
        return $rtVal;
    }

    public function updateStatusAction($status){
        $rtVal = DB::table('users')
        ->where('id', 2)
        ->update(['status' => $status]);
        return $rtVal;
    }

}