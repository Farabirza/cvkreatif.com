<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use File;
use ZipArchive;
use Response;
use DB;

class AdminController extends Controller
{
    public function overview()
    {
        $thisMonth = date('m', strtotime('this month'));
        $thisYear = date('Y', strtotime('this year'));
        return view('admin.overview', [ 
            'page_header' => '<i class="bx bxs-dashboard me-3"></i><span><b>Admin Dashboard</b> | Overview</span>',
            'thisMonth' => $thisMonth, 'thisYear' => $thisYear,
            'users' => User::get(),
        ]);
    }
    public function ajax_admin(Request $request)
    {
        switch($request->action) {
            //
        }
    }
}
