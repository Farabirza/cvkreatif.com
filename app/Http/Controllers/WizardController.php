<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Certificate_training;
use App\Models\Work_history;
use App\Models\Skill;
use App\Models\Portfolio;
use App\Models\Config;
use App\Models\Preference;
use App\Models\Theme;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use File;
// use ZipArchive;
use Response;
use DB;

class WizardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','verified']);
    }

    public function wizard_profile()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        if(!$profile) {
            $profile = (object)[];
            $profile->first_name = '';
            $profile->last_name = '';
        }
        if($profile) {
            return view('cv.wizard_profile', [
                'profile' => $profile,
            ]);
        } else {
            return view('cv.wizard_profile');
        }
    }
    public function wizard_education()
    {
        $user_id = Auth::user()->id;
        $education = Education::where('user_id', $user_id)->first();
        $certificates = (Certificate_training::where('user_id', $user_id)->first()) ? Certificate_training::where('user_id', $user_id)->get() : null;
        return view('cv.wizard_education', [
            'educations' => Education::where('user_id', $user_id)->orderBy('year_start')->get(),
            'certificates' => $certificates,
        ]);
    }
    public function new_certif_training(Request $request)
    {
        $user_id = Auth::user()->id;
        $file = $request->file('certif_image');
        if($file) {
            $image = 'certificate_training-'.Auth::user()->username.'-'.time().'.'.$file->getClientOriginalExtension();
            $validation = request()->validate([ 
                'certif_image'  => 'required|max:10000', 
                'title'  => 'required|min:6|max:100', 
            ]);
            $file->move('img/certificates', $image);

            $category = ($request->category != null) ? $request->category : 'general';
            $create = Certificate_training::create([
                'user_id' => $user_id,
                'image' => $image,
                'title' => $request->title,
                'issued_by' => $request->issued_by,
                'category' => $category,
                'description' => $request->description,
            ]);
            if($create) {
                return back()->with('success', 'Sertifikat berhasil diunggah');
            }
        }
        return back()->with('error', 'Sertifikat gagal diunggah');
    }
    public function update_certif_training(Request $request)
    {
        $user_id = Auth::user()->id; $certif_id = $request['edit-certif_id'];
        $certificate = Certificate_training::where('id', $certif_id)->first();
        $certificate->update([
            'title' => $request['edit-title'],
            'issued_by' => $request['edit-issued_by'],
            'category' => $request['edit-category'],
            'description' => $request['edit-description'],
        ]);
        return back()->with('success', "Data sertifikat berhasil diperbaharui");
    }
    public function delete_certif_training($certif_id)
    {
        $certificate = Certificate_training::where('id', $certif_id)->first();
        if($certificate->user_id != Auth::user()->id) {
            return back()->with('error', "You don't have the authority to do this!");
        } else {
            $unlink = unlink(public_path('img/certificates/'.$certificate->image));
            if($unlink) { $certificate->delete(); }
            return back()->with('success', "Sertifikat berhasil dihapus");
        }
    }
    public function wizard_education_delete($education_id)
    {
        Education::where('id', $education_id)->delete();
        return back()->with('success', 'Riwayat pendidikan berhasil dihapus');
    }
    public function wizard_exp()
    {
        $user_id = Auth::user()->id;
        return view('cv.wizard_exp', [
            'work_histories' => Work_history::where('user_id', $user_id)->orderBy('year_start')->get(),
        ]);
    }
    public function wizard_wh_delete($wh_id)
    {
        Work_history::where('id', $wh_id)->delete();
        return back()->with('success', 'Riwayat pekerjaan berhasil dihapus');
    }
    public function wizard_skill()
    {
        $user_id = Auth::user()->id;
        return view('cv.wizard_skill', [
            'skills' => Skill::where('user_id', Auth::user()->id)->get(),
            'portfolios' => Portfolio::where('user_id', Auth::user()->id)->get(),
        ]);
    }
    public function wizard_skill_delete($skill_id)
    {
        Skill::where('id', $skill_id)->delete();
        return back()->with('success', 'Daftar keterampilan berhasil dihapus');
    }
    public function new_portfolio(Request $request)
    {
        $user_id = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'portfolio_image' => 'required|mimes:png,jpg,jpeg|max:10240',
        ]);
        $file = $request->file('portfolio_image');
        if($file) {
            $image = 'portfolio-'.Auth::user()->username.'-'.time().'.'.$file->getClientOriginalExtension();
            $file->move('img/portfolios', $image);

            $category = ($request->category != null) ? $request->category : 'general';
            $create = Portfolio::create([
                'user_id' => $user_id,
                'image' => $image,
                'title' => $request->title,
                'category' => $category,
                'description' => $request->description,
            ]);
            if($create) {
                return back()->with('success', 'Gambar portofolio berhasil diunggah');
            }
        }
        return back()->with('error', 'Gambar gagal diunggah');
    }
    public function update_portfolio(Request $request)
    {
        $user_id = Auth::user()->id; $portfolio_id = $request['edit-portfolio_id'];
        $portfolio = Portfolio::where('id', $portfolio_id)->first();
        $portfolio->update([
            'title' => $request['edit-title'],
            'category' => $request['edit-category'],
            'description' => $request['edit-description'],
        ]);
        return back()->with('success', "Data portpfolio berhasil diperbaharui");
    }
    public function delete_portfolio($portfolio_id)
    {
        $portfolio = Portfolio::where('id', $portfolio_id)->first();
        if($portfolio->user_id != Auth::user()->id) {
            return back()->with('error', "You don't have the authority to do this!");
        } else {
            $unlink = unlink(public_path('img/portfolios/'.$portfolio->image));
            if($unlink) { $portfolio->delete(); }
            return back()->with('success', "Gambar portofolio berhasil dihapus");
        }
    }
    public function wizard_config()
    {
        if(!Auth::user()->profile) { return redirect('/wizard/profile')->with('error', "Mohon selesaikan data profil anda terlebih dahulu"); }
        $user_id = Auth::user()->id;
        $config_exist = Config::where('user_id', $user_id)->first();
        $theme = Theme::first();
        if(!$theme) {
            Theme::create([
                'title' => 'Default',
                'file_name' => 'default',
                'preview_img' => 'default.png',
                'description' => 'Tema default dengan tampilan yang rapih dan minimalis',
            ]);
        }
        $theme_id = (Theme::where('title','default')->first()) ? $theme_id = Theme::first()->id : Theme::first()->id;
        if(!$config_exist) {
            $new_config = Config::create([
                'access' => 'public',
                'user_id' => $user_id,
                'theme_id' => $theme_id,
            ]);
        }
        if(!Preference::where('user_id', $user_id)->first()) {
            Preference::create([
                'user_id' => $user_id
            ]);
        }
        return view('cv.wizard_config', [
            'config' => Config::where('user_id', $user_id)->first(),
            'themes' => Theme::get(),
        ]);
    }
    public function upload_cover_image(Request $request)
    {
        $user_id = Auth::user()->id;
        $profile = Profile::where('user_id', $user_id)->first();
        $old_cover = ($profile->cover_image != null) ? $old_cover = $profile->cover_image : null;
        $file = $request->file('cover_image');
        if($file) {
            try {
                $file_name = 'cover-'.Auth::user()->username.'-'.time().'.'.$file->getClientOriginalExtension();
                $validation = request()->validate([ 'cover_image'  => 'required|max:2048' ]);

                if($old_cover != null) { 
                    if(file_exists(public_path('/img/covers/'.$old_cover))) {
                        $unlink = unlink(public_path('img/covers/'.$old_cover)); 
                    }
                }
                $file->move('img/covers', $file_name);

                $update = $profile->update([ 'cover_image' => $file_name ]);
            } catch (\Throwable $th) { 
                return back()->with('error', $th->getMessage());
            }
        }
        return back()->with('success', 'Gambar cover berhasil diperbaharui');
    }
    public function wizard_finish()
    {
        $user_id = Auth::user()->id;
        if(!Profile::where('user_id', $user_id)->first()) {
            return redirect('/wizard/profile?warn=profile');
        } if(!Config::where('user_id', $user_id)->first()) {
            return redirect('/wizard/config?warn=config');
        } else {
            return view('cv.wizard_finish', []);
        }
    }
    public function ajax_cv(Request $request)
    {
        switch ($request->action) {
            case 'update_profile':
                $user_id = Auth::user()->id;
                $profile = Profile::where('user_id', $user_id)->first();
                if(!$profile) {
                    $prof_img = ($request->gender == 'male') ? 'male.png' : 'female.png';
                    $create_profile = Profile::create([
                        'user_id' => $user_id,
                        'image' => $prof_img,
                        'first_name' => $request->first_name,
                        'last_name' => $request->last_name,
                        'gender' => $request->gender,
                        'birth_date' => $request->birth_date,
                        'address_city' => $request->address_city,
                        'address_province' => $request->address_province,
                        'address_zip' => $request->address_zip,
                        'profession' => $request->profession,
                        'biodata' => $request->biodata,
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
                    if($create_profile) { return Response::json(['success' => true]); } else { return Response::json(['success' => false]); }
                } else {
                    $update_profile = $profile->update([
                        'first_name' => $request->first_name,
                        'profession' => $request->profession,
                        'gender' => $request->gender,
                        'birth_date' => $request->birth_date,
                        'address_city' => $request->address_city,
                        'address_province' => $request->address_province,
                        'address_zip' => $request->address_zip,
                        'last_name' => $request->last_name,
                        'biodata' => $request->biodata,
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
                    if($update_profile) { return Response::json(['success' => true]); } else { return Response::json(['success' => false]); }
                }
            break;
            case 'update_education':
                $user_id = Auth::user()->id;
                if(!$request->education_id) {
                    $create_education = Education::create([
                        'user_id' => $user_id,
                        'year_start' => $request->year_start,
                        'year_end' => $request->year_end,
                        'institution' => $request->institution,
                        'major' => $request->major,
                    ]);
                    return Response::json(['success' => true, 'message' => 'Riwayat pendidikan anda berhasil tersimpan']); 
                    if($create_education) { 
                        return Response::json(['success' => true, 'message' => 'Riwayat pendidikan baru berhasil ditambahkan']); 
                    } else { return Response::json(['success' => false]); }
                } else {
                    $update_education = Education::where('id', $request->education_id)->update([
                        'user_id' => $user_id,
                        'year_start' => $request->year_start,
                        'year_end' => $request->year_end,
                        'institution' => $request->institution,
                        'major' => $request->major,
                    ]);
                    if($update_education) { return Response::json(['success' => true]); } else { return Response::json(['success' => false]); }
                }
            break;
            case 'edit_certif_training':
                $certif_id = $request->certif_id;
                $certificate = Certificate_training::where('id', $certif_id)->first();
                return Response::json(['success' => true, 'certificate' => $certificate]); 
            break;
            case 'update_work_history':
                $user_id = Auth::user()->id;
                if(!$request->wh_id) {
                    $create_wh = Work_history::create([
                        'user_id' => $user_id,
                        'month_start' => $request->month_start,
                        'year_start' => $request->year_start,
                        'month_end' => $request->month_end,
                        'year_end' => $request->year_end,
                        'work_place' => $request->work_place,
                        'employment' => $request->employment,
                        'role' => $request->role,
                        'description' => $request->description,
                    ]);
                    return Response::json(['success' => true, 'message' => 'Riwayat pekerjaan anda berhasil tersimpan']); 
                } else {
                    $update_wh = Work_history::where('id', $request->wh_id)->update([
                        'month_start' => $request->month_start,
                        'year_start' => $request->year_start,
                        'month_end' => $request->month_end,
                        'year_end' => $request->year_end,
                        'work_place' => $request->work_place,
                        'employment' => $request->employment,
                        'role' => $request->role,
                        'description' => $request->description,
                    ]);
                    if($update_wh) { return Response::json(['success' => true]); } else { return Response::json(['success' => false]); }
                }
            break;
            case 'update_skill':
                $user_id = Auth::user()->id;
                if($request->name != null) {
                    if(!$request->skill_id) {
                        $skill_exist = Skill::where('user_id', $user_id)->where('skill', $request->name)->first();
                        if($skill_exist) { return Response::json(['success' => true]); }
                        $create_skill = Skill::create([
                            'name' => $request->name,
                            'proficiency' => $request->proficiency,
                            'user_id' => $user_id,
                        ]);
                        if(!$create_skill) { 
                            return Response::json(['success' => false, 'message' => 'Gagal menambahkan daftar keterampilan']); 
                        }
                    } else {
                        $update_skill = Skill::where('id', $request->skill_id)->update([
                            'skill' => $request->name, 'proficiency' => $request->proficiency
                        ]);
                        if(!$update_skill) { 
                            return Response::json(['success' => false, 'message' => 'Gagal memperbaharui daftar keterampilan']); 
                        }
                    }
                }
                return Response::json(['success' => true]); 
            break;
            case 'edit_portfolio':
                $portfolio_id = $request->portfolio_id;
                $portfolio = Portfolio::where('id', $portfolio_id)->first();
                return Response::json(['success' => true, 'portfolio' => $portfolio]); 
            break;
            case 'update_config':
                $user_id = Auth::user()->id;
                $update_config = Config::where('user_id', $user_id)->update([
                    'access' => $request->access,
                ]);
                return Response::json(['success' => true]); 
            break;
            case 'upload_cover':
                // return Response::json(['success' => true, 'message' => 'Gambar cover berhasil diperbaharui']); 
                $user_id = Auth::user()->id;
                $profile = Profile::where('user_id', $user_id)->first();
                $cover_image = $request->cover_image;
                
                $image_parts = explode(";base64,", $cover_image);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);
                
                $file_name = 'cover-'.Auth::user()->username.'-'.time().'.png';
                $file = public_path('img/covers/'.$file_name);
                file_put_contents($file, $image_base64);

                if($profile->cover_image != null) {
                    $unlink = unlink(public_path('img/covers/'.$profile->cover_image));
                }
                $update = $profile->update([ 'cover_image' => $file_name, ]);
                return Response::json(['success' => true, 'message' => 'Gambar cover berhasil diperbaharui']); 
            break;
        }
    }
}
