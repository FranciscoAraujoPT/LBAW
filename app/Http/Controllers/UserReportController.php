<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Http\Request;

class UserReportController extends Controller
{
    public function userReport(){

        if(!Auth::user()->admin()->exists()){
            abort(403, 'Unauthorized');
        }  
        
        $reports = UserReport::query()->where('report_state','Active');

        return view();

    }
}