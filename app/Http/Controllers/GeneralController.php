<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Certificate_training;
use App\Models\Work_history;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Portfolio;
use App\Models\Config;
use App\Models\Preference;
use App\Models\Theme;
use App\Models\Feedback;
use App\Models\Log_visit;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Response;

class GeneralController extends Controller
{
    public function test()
    {
        return view('page.test', [
        ]);
    }
    public function create_username()
    {
        $user = User::where('id', Auth::user()->id)->first();
        return view('user.create_username', [ 'user' => $user ]);
    }
    public function home()
    {
        // $users = User::has('config')->get();
        $users = User::whereHas('profile')->whereHas('config', function (Builder $query) {
            $query->where('access', '=', 'public')->orwhere('access', '=', 'registered');
        })->get();
        // dd($users);
        return view('index', [ 'users' => $users, ]);
    }
    // Show start ============================================================================================
    public function show($username)
    {
        $user = User::where('username', $username)->first();
        if(!$user) {
            return redirect('/')->with('error', 'Halaman CV dengan username tersebut tidak ditemukan');
        } else {
            if(!$user->profile) {
                return redirect('/')->with('error', 'Halaman CV yang anda tuju belum selesai dibuat');
            } if(!$user->config) {
                return redirect('/')->with('error', 'Halaman CV yang anda tuju belum selesai dibuat');
            }
            $theme = Theme::where('id', $user->config->theme_id)->first();

            // log visit
            $ip_address = $_SERVER['REMOTE_ADDR'];
            $visitor_id = (Auth::check()) ? $visitor_id = Auth::user()->id : 0;
            if(Auth::check()) {
                if(Auth::user()->id != $user->id) {
                    $log_visit_exist = Log_visit::where('visitor_id', Auth::user()->id)
                                    ->whereDate('created_at', date('Y-m-d', time()))
                                    ->first();
                    if(!$log_visit_exist) {
                        Log_visit::create([ 'ip_address' => $ip_address, 'user_id' => $user->id, 'visitor_id' => $visitor_id ]);
                    }
                }
            } else {
                $log_visit_exist = Log_visit::where('ip_address', $ip_address)
                                    ->where('visitor_id', 0)
                                    ->whereDate('created_at', date('Y-m-d', time()))
                                    ->first();
                if(!$log_visit_exist) {
                    Log_visit::create([ 'ip_address' => $ip_address, 'user_id' => $user->id, 'visitor_id' => $visitor_id ]);
                }
            }

            $preference = Preference::where('user_id', $user->id)->first();
            $hero_layer = (object)[];
            $hero_layer->r = ($preference->hero_layer_r) ? $hero_layer->r = $preference->hero_layer_r : 0;
            $hero_layer->g = ($preference->hero_layer_g) ? $hero_layer->g = $preference->hero_layer_g : 0;
            $hero_layer->b = ($preference->hero_layer_b) ? $hero_layer->b = $preference->hero_layer_b : 0;
            $hero_layer->a = ($preference->hero_layer_a) ? $hero_layer->a = $preference->hero_layer_a : 0;

            return view('cv.themes.'.$theme->file_name, [
                'user' => $user,
                'educations' => Education::where('user_id', $user->id)->orderBy('year_start')->get(),
                'certifs_training' => Certificate_training::where('user_id', $user->id)->get(),
                'certifs_training_categories' => Certificate_training::where('user_id', $user->id)->select('category')->groupBy('category')->get(),
                'work_histories' => Work_history::where('user_id', $user->id)->orderByDesc('year_start')->get(),
                'experiences' => Experience::where('user_id', $user->id)->get(),
                'skills' => Skill::where('user_id', $user->id)->get(),
                'portfolios' => Portfolio::where('user_id', $user->id)->get(),
                'portfolio_categories' => Portfolio::where('user_id', $user->id)->select('category')->groupBy('category')->get(),
                'config' => $user->config,
                'hero_layer' => $hero_layer,
            ]);
        }
    }
    // Show end ============================================================================================
    public function new_feedback(Request $request)
    {
        $username = ($request->anonymous == true) ? $username = 'user' : $request->feedback_username;
        $create = Feedback::create([
            'user_id' => Auth::user()->id,
            'score' => $request->score,
            'username' => $username,
            'review' => $request->review,
        ]);
        return back()->with('success', 'Terimakasih atas masukan anda :)');
    }
}
