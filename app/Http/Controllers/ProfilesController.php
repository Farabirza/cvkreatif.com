<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Response;
use DB;

class ProfilesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function profile(Request $request)
    {
        return view('user.profile', [
            //
        ]);
    }
    public function update_profile(Request $request)
    {
        $first_name = $request['first_name'];
        $last_name = $request['last_name'];
        $id = Auth::user()->id;
        $user_update = Profile::where('user_id',$id)->update([
            "first_name" => $first_name,
            "last_name" => $last_name,
            "contact" => $request->contact,
            "school_origin" => $request->school_origin,
            "grade" => $request->grade,
            "gender" => $request->gender,
            "birth_place" => $request->birth_place,
            "birth_date" => $request->birth_date,
            "address_street" => $request->address_street,
            "address_city" => $request->address_city,
            "address_province" => $request->address_province,
            "zip" => $request->zip,
        ]);
        $gender = Auth::user()->profile->gender;
        $profile_img = Auth::user()->profile->image;
        if($gender == 'male' && $profile_img == 'female.png') {
            Profile::where('user_id', $id)->update(["image" => 'male.png' ]);
        } if($gender == 'female' && $profile_img == 'male.png') {
            Profile::where('user_id', $id)->update(["image" => 'female.png' ]);
        }
        return redirect('/profile')->with('success', 'User profile updated!');
    }
    
    public function ajax_profile(Request $request) {
        switch ($request->action) {
            case 'update_profile_img':
                $user_id = Auth::user()->id; $user_gender = Auth::user()->profile->gender;
                $profile = Profile::where('user_id',$user_id)->first(); $img_old = $profile->image;
                $profile_img = $request->profile_img;
        
                // processing image
                $img_parts = explode(";base64,", $profile_img);
                $img_type_aux = explode("image/", $img_parts[0]);
                $img_type = $img_type_aux[1];
                $img_base64 = base64_decode($img_parts[1]);
                $img_name = Auth::user()->username.'_'.time().'.png';
                $file = public_path('img/profiles/'.$img_name);
                file_put_contents($file, $img_base64);
         
                // update profile
                $profile_update = $profile->update(['image' => $img_name]);

                // unlink
                $default_img = array("male.png", "female.png");
                if(!in_array($img_old, $default_img)) {
                    $unlink = unlink(public_path('img/profiles/'.$img_old));
                }
        
                return Response::json([
                    'success' => true, 
                    'message' => 'Foto profil anda berhasil diperbaharui',
                ]);
            break;
       }
    }
}
