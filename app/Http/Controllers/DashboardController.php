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
use App\Models\Log_visit;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Facades\Validator;
// use Illuminate\Support\Facades\Storage;
// use File;
// use ZipArchive;
use Response;
// use DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','verified']);
    }
    public function overview()
    {
        $thisMonth = date('m', strtotime('this month'));
        $thisYear = date('Y', strtotime('this year'));
        $count_visit_today_auth = Log_visit::where('visitor_id', '!=', 0)
            ->whereDate('created_at', date('Y-m-d', time()))->count();
        $count_visit_today_guest = Log_visit::where('visitor_id', 0)
            ->whereDate('created_at', date('Y-m-d', time()))->count();
        $count_visit_thisMonth_auth = Log_visit::where('visitor_id', '!=', 0)
            ->whereYear('created_at', $thisYear)
            ->whereMonth('created_at', $thisMonth)->count();
        $count_visit_thisMonth_guest = Log_visit::where('visitor_id', 0)
            ->whereYear('created_at', $thisYear)
            ->whereMonth('created_at', $thisMonth)->count();

        return view('dashboard.overview', [ 
            'dashboard_header' => '<i class="bx bxs-dashboard me-3"></i><span>Overview</span>',
            'user' => Auth::user(), 
            'count_visit_today_auth' => $count_visit_today_auth,
            'count_visit_today_guest' => $count_visit_today_guest,
            'count_visit_thisMonth_auth' => $count_visit_thisMonth_auth,
            'count_visit_thisMonth_guest' => $count_visit_thisMonth_guest,
        ]);
    }
    public function analytics()
    {
        // define number of days in spesific month
        $last_day_month = date('d', strtotime('last day of this month')); $thisMonth = date('m', strtotime('this month'));
        $thisMonth_days = [];
        for($i = 1; $i <= $last_day_month; $i++) {
            if($i < 10) { $thisMonth_days[] = $i; } else { $thisMonth_days[] = $i; }
        }

        // generate array of number of visitor
        $guest_visitor = [];
        foreach($thisMonth_days as $key) { 
            $guest_visitor[] = Log_visit::where('visitor_id', 0)
                ->whereMonth('created_at','>=',$thisMonth)
                ->whereMonth('created_at','<',$thisMonth+1)
                ->whereDay('created_at','=',$key)->count();
        }
        $auth_visitor = [];
        foreach($thisMonth_days as $key) { 
            $auth_visitor[] = Log_visit::where('visitor_id', '!=', 0)
                ->whereMonth('created_at','>=',$thisMonth)
                ->whereMonth('created_at','<',$thisMonth+1)
                ->whereDay('created_at','=',$key)->count();
        }
        $total_visitor = array_map(function () {
            return array_sum(func_get_args());
        }, $auth_visitor, $guest_visitor);

        // get visitor's username
        $visitors = Log_visit::where('user_id', Auth::user()->id)->get();
        foreach($visitors as $item) {
            if($item->visitor_id != 0) {
                $item->username = User::where('id', $item->visitor_id)->first()->username;
            } else {
                $item->username = 'guest';
            }
        }

        return view('dashboard.analytics', [ 
            'dashboard_header' => '<i class="bx bxs-bar-chart-alt-2 me-3"></i><span>Analytics</span>',
            'user' => Auth::user(), 
            'thisMonth_days' => json_encode($thisMonth_days,JSON_NUMERIC_CHECK),
            'guest_visitor' => json_encode($guest_visitor,JSON_NUMERIC_CHECK),
            'auth_visitor' => json_encode($auth_visitor,JSON_NUMERIC_CHECK),
            'total_visitor' => json_encode($total_visitor,JSON_NUMERIC_CHECK),
            'visitors' => $visitors,
        ]);
    }
    public function config() 
    {
        $preference = Preference::where('user_id', Auth::user()->id)->first();
        $hero_layer = (object)[];
        $hero_layer->r = ($preference->hero_layer_r) ? $hero_layer->r = $preference->hero_layer_r : 0;
        $hero_layer->g = ($preference->hero_layer_g) ? $hero_layer->g = $preference->hero_layer_g : 0;
        $hero_layer->b = ($preference->hero_layer_b) ? $hero_layer->b = $preference->hero_layer_b : 0;
        $hero_layer->a = ($preference->hero_layer_a) ? $hero_layer->a = $preference->hero_layer_a : 0;
        return view('dashboard.config', [ 
            'dashboard_header' => '<i class="bx bx-cog me-3"></i><span>Configs</span>',
            'config' => Config::where('user_id', Auth::user()->id)->first(),
            'hero_layer' => $hero_layer,
        ]);
    }

    public function update_background_layer(Request $request)
    {
        $preference = Preference::where('user_id', Auth::user()->id)->first();
        $preference->update([
            'hero_layer_r' => $request->hero_layer_r,
            'hero_layer_g' => $request->hero_layer_g,
            'hero_layer_b' => $request->hero_layer_b,
            'hero_layer_a' => $request->hero_layer_a,
        ]);
        return back()->with('success', 'Background layer berhasil diperbaharui');
    }
    public function edit_profile()
    {
        return view('dashboard.edit_profile', [
            'dashboard_header' => '<i class="bx bx-edit-alt me-3"></i><span>Edit Data</span>',
            'profile' => Profile::where('user_id', Auth::user()->id)->first(),
        ]);
    }
    public function update_profile(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $update_profile = $profile->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'profession' => $request->profession,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'address_city' => $request->address_city,
            'address_province' => $request->address_province,
            'address_zip' => $request->address_zip,
            'biodata' => $request->biodata,
        ]);
        return back()->with('success', 'Data profil berhasil diperbaharui');
    }
    public function update_social_media(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $update_profile = $profile->update([
            'prof_email' => $request->prof_email,
            'li_username' => $request->li_username,
            'li_url' => $request->li_url,
            'tw_username' => $request->tw_username,
            'tw_url' => $request->tw_url,
            'ig_username' => $request->ig_username,
            'ig_url' => $request->ig_url,
            'fb_username' => $request->fb_username,
            'fb_url' => $request->fb_url,
            'web_name' => $request->web_name,
            'web_url' => $request->web_url,
        ]);
        return back()->with('success', 'Data media sosial berhasil diperbaharui');
    }
    public function edit_education()
    {
        $user_id = Auth::user()->id;
        $education = Education::where('user_id', $user_id)->first();
        $certificates = (Certificate_training::where('user_id', $user_id)->first()) ? Certificate_training::where('user_id', $user_id)->get() : null;
        return view('dashboard.edit_education', [
            'dashboard_header' => '<i class="bx bx-edit-alt me-3"></i><span>Edit Data</span>',
            'educations' => Education::where('user_id', $user_id)->orderBy('year_start')->get(),
            'certificates' => $certificates,
        ]);
    }
    public function add_education(Request $request)
    {
        Education::create([
            'user_id' => Auth::user()->id,
            'year_start' => $request['add-year_start'], 
            'year_end' => $request['add-year_end'],
            'institution' => $request['add-institution'],
            'major' => $request['add-major'],
        ]);
        return back()->with('success', 'Riwayat pendidikan berhasil ditambahkan');
    }
    public function delete_education($education_id)
    {
        $education = Education::where('id', $education_id)->first();
        if($education->user_id != Auth::user()->id) { 
            return back()->with('error', "Anda tidak memiliki otoritas untuk melakukan ini"); 
        } else {
            $education->delete();
        }
        return back()->with('success', 'Riwayat pendidikan berhasil dihapus');
    }
    public function update_education(Request $request)
    {
        $education = Education::where('id', $request['edit-education_id'])->first();
        $education->update([
            'year_start' => $request['edit-year_start'],
            'year_end' => $request['edit-year_end'],
            'institution' => $request['edit-institution'],
            'major' => $request['edit-major'],
        ]);
        return back()->with('success', 'Riwayat pendidikan berhasil diperbaharui');
    }
    public function edit_experience()
    {
        return view('dashboard.edit_experience', [
            'dashboard_header' => '<i class="bx bx-edit-alt me-3"></i><span>Edit Data</span>',
            'experiences' => Experience::where('user_id', Auth::user()->id)->orderBy('year_start')->get(),
            'work_histories' => Work_history::where('user_id', Auth::user()->id)->orderBy('year_start')->get(),
        ]);
    }
    public function add_work_history(Request $request)
    {
        Work_history::create([
            'user_id' => Auth::user()->id,
            'year_start' => $request['add-year_start'], 
            'year_end' => $request['add-year_end'],
            'month_start' => $request['add-month_start'], 
            'month_end' => $request['add-month_end'],
            'work_place' => $request['add-work_place'],
            'employment' => $request['add-employment'],
            'role' => $request['add-role'],
            'description' => $request['add-description'],
        ]);
        return back()->with('success', 'Riwayat pekerjaan berhasil ditambahkan');
    }
    public function delete_work_history($wh_id)
    {
        $work_history = Work_history::where('id', $wh_id)->first();
        if($work_history->user_id != Auth::user()->id) { 
            return back()->with('error', "Anda tidak memiliki otoritas untuk melakukan ini"); 
        } else {
            $work_history->delete();
        }
        return back()->with('success', 'Riwayat pekerjaan berhasil dihapus');
    }
    public function update_work_history(Request $request)
    {
        $work_history = Work_history::where('id', $request['edit-wh_id'])->first();
        $update = $work_history->update([
            'year_start' => $request['edit-year_start'], 
            'year_end' => $request['edit-year_end'],
            'month_start' => $request['edit-month_start'], 
            'month_end' => $request['edit-month_end'],
            'work_place' => $request['edit-work_place'],
            'employment' => $request['edit-employment'],
            'role' => $request['edit-role'],
            'description' => $request['edit-description'],
        ]);
        return back()->with('success', 'Riwayat pekerjaan berhasil diperbaharui');
    }
    public function add_experience(Request $request)
    {
        Experience::create([
            'user_id' => Auth::user()->id,
            'year_start' => $request['add-exp-year_start'], 
            'year_end' => $request['add-exp-year_end'],
            'month_start' => $request['add-exp-month_start'], 
            'month_end' => $request['add-exp-month_end'],
            'title' => $request['add-exp-title'],
            'description' => $request['add-exp-description'],
        ]);
        return back()->with('success', 'Pengalaman berhasil ditambahkan');
    }
    public function delete_experience($exp_id)
    {
        $experience = Experience::where('id', $exp_id)->first();
        if($experience->user_id != Auth::user()->id) { 
            return back()->with('error', "Anda tidak memiliki otoritas untuk melakukan ini"); 
        } else {
            $experience->delete();
        }
        return back()->with('success', 'Pengalaman berhasil dihapus');
    }
    public function update_experience(Request $request)
    {
        $experience = Experience::where('id', $request['edit-exp_id'])->first();
        $update = $experience->update([
            'year_start' => $request['edit-exp-year_start'], 
            'year_end' => $request['edit-exp-year_end'],
            'month_start' => $request['edit-exp-month_start'], 
            'month_end' => $request['edit-exp-month_end'],
            'title' => $request['edit-exp-title'],
            'description' => $request['edit-exp-description'],
        ]);
        return back()->with('success', 'Pengalaman berhasil diperbaharui');
    }
    public function edit_skill()
    {
        $user_id = Auth::user()->id;
        return view('dashboard.edit_skill', [
            'dashboard_header' => '<i class="bx bx-edit-alt me-3"></i><span>Edit Data</span>',
            'skills' => Skill::where('user_id', $user_id)->get(),
        ]);
    }
    public function add_skill(Request $request)
    {
        $user_id = Auth::user()->id;
        $skill = Skill::create([
            'user_id' => $user_id,
            'name' => $request['add-name'],
            'proficiency' => $request['add-proficiency'],
        ]);
        return back()->with('success', 'Keterampilan baru berhasil ditambahkan');
    }
    public function delete_skill($skill_id)
    {
        $skill = Skill::where('id', $skill_id)->first();
        if($skill->user_id != Auth::user()->id) { 
            return back()->with('error', "Anda tidak memiliki otoritas untuk melakukan ini"); 
        } else {
            $skill->delete();
        }
        return back()->with('success', 'Data keterampilan berhasil dihapus');
    }
    public function update_skill(Request $request)
    {
        $skill = Skill::where('id', $request['edit-skill_id'])->first();
        $update = $skill->update([
            'skill' => $request['edit-skill'],
            'proficiency' => $request['edit-proficiency'],
        ]);
        return back()->with('success', 'Keterampilan berhasil diperbaharui');
    }
    public function ajax_dashboard(Request $request)
    {
        switch ($request->action) {
            case 'edit_education':
                $education = Education::where('id', $request->education_id)->first();
                return Response::json(['education' => $education]);
            break;
            case 'edit_certif_training':
                $certif_id = $request->certif_id;
                $certificate = Certificate_training::where('id', $certif_id)->first();
                return Response::json(['success' => true, 'certificate' => $certificate]); 
            break;
            case 'edit_work_history':
                $work_history = Work_history::where('id', $request->wh_id)->first();
                return Response::json(['work_history' => $work_history]);
            break;
            case 'edit_experience':
                $experience = Experience::where('id', $request->exp_id)->first();
                return Response::json(['experience' => $experience]);
            break;
            case 'edit_skill':
                $skill = Skill::where('id', $request->skill_id)->first();
                return Response::json(['skill' => $skill]);
            break;
            case 'password_reset':
                $password = $request->password; $password_confirmation = $request->password_confirmation;
                $messages = [];
                if(strlen($password) < 6) {
                    $error = true;
                    $messages[] = "Minimal terdiri dari 6 karakter";
                } if($password != $password_confirmation) {
                    $error = true;
                    $messages[] = "Konfirmasi password harus sama";
                } else {
                    User::where('id', Auth::user()->id)->update([
                        'password' => bcrypt($password),
                    ]);
                    $error = false;
                    $messages[] = "Reset password berhasil";
                }
                return Response::json([
                    'error' => $error,
                    'messages' => $messages,
                ]);
            break;
            case 'update_meta':
                $messages = [];
                try {
                    Config::where('user_id', Auth::user()->id)->update([
                        'meta_title' => $request['meta-title'],
                        'meta_description' => $request['meta-description'],
                        'meta_keywords' => $request['meta-keywords'],
                    ]);
                    $error = false;
                    $messages[] = "Meta data berhasil diperbaharui";
                } catch (\Throwable $th) {
                    $error = true;
                    $messages[] = $th;
                }
                return Response::json([
                    'error' => $error,
                    'messages' => $messages,
                ]);
            break;
            case 'update_access':
                $update = Config::where('user_id', Auth::user()->id)->first()->update([
                    'access' => $request->access
                ]);
                return Response::json(['success' => true, 'message' => 'Aksesibilitas berhasil diperbaharui']);
            break;
        }
    }
}
