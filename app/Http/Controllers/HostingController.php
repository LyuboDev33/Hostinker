<?php

namespace App\Http\Controllers;

use App\Models\Admin\HostingPlan;
use Illuminate\Http\Request;

class HostingController extends Controller
{
    /** Hosting plans index */
    public function index () {
        return view('Frontend.hosting.Shared', [
            'hostingPlans' => HostingPlan::get()
        ]);
    }

    /** Show the wordpress hosting page */
    public function wordpress (){
        return view('Frontend.hosting.Wordpress', [
            'hostingPlans' => HostingPlan::get()
        ]);
    }


}
