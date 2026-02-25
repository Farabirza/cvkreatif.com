<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Certificate_training;
use App\Models\Portfolio;
use App\Models\Portfolio_image;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Response;

class PortfolioController extends Controller
{
    public function show_portfolio($portfolio_id)
    {
        $portfolio = Portfolio::where('id', $portfolio_id)->with('user')->first();
        if(!$portfolio) { return redirect('/')->with('error', 'Halaman portofolio yang anda tuju tidak ditemukan'); }
        $portfolio_images = Portfolio_image::where('portfolio_id', $portfolio_id)->get();
        return view('cv.portfolio', [
            'page_title' => $portfolio->title,
            'portfolio' => $portfolio,
            'portfolio_gallery' => $portfolio_images,
        ]);
    }
    public function edit_portfolio()
    {
        $user_id = Auth::user()->id;
        return view('dashboard.edit_portfolio', [
            'dashboard_header' => '<i class="bx bx-file me-3"></i><span>Portofolio</span>',
            'portfolios' => Portfolio::where('user_id', $user_id)->get(),
            'portfolio_categories' => Portfolio::where('user_id', $user_id)->select('category')->groupBy('category')->get(),
        ]);
    }
    public function add_portfolio(Request $request)
    {
        $category = ($request['portfolio-category'] != null) ? $request['portfolio-category'] : 'general';
        $image = $request['portfolio-image-base64'];
        if($image) {
            $image_parts = explode(";base64,", $image);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            $image_name = 'portfolio-'.Auth::user()->username.'-'.time().'.png';
            $file = public_path('img/portfolios/'.$image_name);
            file_put_contents($file, $image_base64);
        } else {
            $image_name = 'noimage.jpg';
        }
        Portfolio::create([
            'user_id' => Auth::user()->id,
            'image' => $image_name,
            'title' => $request['portfolio-title'],
            'category' => $category,
            'description' => $request['portfolio-description'],
        ]);
        $message = "Portofolio berhasil ditambahkan";
        return back()->with('success', $message);
    }
    public function update_portfolio(Request $request)
    {
        $portfolio_id = $request['portfolio-id'];
        $portfolio = Portfolio::where('id', $portfolio_id)->first();
        $category = ($request['portfolio-category'] != null) ? $request['portfolio-category'] : 'general';
        // $old_image = ($portfolio->image != 'noimage.jpg') ? $portfolio->image : null;
        // $image = $request['portfolio-image-base64'];
        // if($image) {
        //     $image_parts = explode(";base64,", $image);
        //     $image_type_aux = explode("image/", $image_parts[0]);
        //     $image_type = $image_type_aux[1];
        //     $image_base64 = base64_decode($image_parts[1]);
        //     $image_name = 'portfolio-'.Auth::user()->username.'-'.time().'.png';
        //     $file = public_path('img/portfolios/'.$image_name);
        //     file_put_contents($file, $image_base64);
        //     if($old_image) {
        //         unlink(public_path('img/portfolios/'.$old_image));
        //     }
        //     $portfolio->update([ 'image' => $image_name, ]);
        // }
        $portfolio->update([
            'title' => $request['portfolio-title'],
            'category' => $category,
            'description' => $request['portfolio-description'],
        ]);
        $message = "Portofolio berhasil diperbaharui";
        return back()->with('success', $message);
    }
    public function delete_portfolio($portfolio_id)
    {
        $portfolio = Portfolio::where('id', $portfolio_id)->first();
        if($portfolio->user_id != Auth::user()->id) {
            return back()->with('error', 'Anda tidak memiliki wewenang untuk melakukan fungsi ini!');
        }
        if($portfolio->image != 'noimage.jpg') {
            unlink(public_path('img/portfolios/'.$portfolio->image));
        }
        $portfolio->delete();
        return back()->with('success', 'Portofolio berhasil dihapus!');
    }
    public function ajax_portfolio(Request $request)
    {
        switch ($request->action) {
            case 'get_portfolio':
                $portfolio = Portfolio::where('id', $request->portfolio_id)->first();
                return Response::json([
                    'portfolio' => $portfolio,
                ]);
            break;
            case 'add_portfolio':
                try {
                    $category = ($request['portfolio-category'] != null) ? $request['portfolio-category'] : 'general';
                    Portfolio::create([
                        'user_id' => Auth::user()->id,
                        'image' => 'noimage.jpg',
                        'title' => $request['portfolio-title'],
                        'category' => $category,
                        'description' => $request->portfolio_description,
                    ]);
                    $error = false;
                    $message = "Portofolio berhasil ditambahkan";
                } catch (\Throwable $th) {
                    $error = true;
                    $message = $th;
                }
                return Response::json([
                    'error' => $error,
                    'message' => $message,
                ]);
            break;
            case 'update_portfolio_image':
                $portfolio = Portfolio::where('id', $request->portfolio_id)->first();
                $old_image = ($portfolio->image != 'noimage.jpg') ? $portfolio->image : null;
                $image = $request->portfolio_image_base64;
                if($image) {
                    try {
                        $image_parts = explode(";base64,", $image);
                        $image_type_aux = explode("image/", $image_parts[0]);
                        $image_type = $image_type_aux[1];
                        $image_base64 = base64_decode($image_parts[1]);
                        $image_name = 'portfolio-'.Auth::user()->username.'-'.time().'.png';
                        $file = public_path('img/portfolios/'.$image_name);
                        file_put_contents($file, $image_base64);
                        if($old_image) {
                            unlink(public_path('img/portfolios/'.$old_image));
                        }
                        $portfolio->update([ 'image' => $image_name, ]);
                        $error = false;
                        $message = 'Foto profil anda berhasil diperbaharui';
                    } catch (\Throwable $th) { 
                        $error = true;
                        $message = $th;
                    }
                } else {
                    $error = true;
                    $message = 'Foto profil anda gagal diperbaharui';
                }
                return Response::json([
                    'error' => $error, 
                    'message' => $message,
                ]);
                // $user_id = Auth::user()->id; $user_gender = Auth::user()->profile->gender;
                // $profile = Profile::where('user_id',$user_id)->first(); $img_old = $profile->image;
                // $profile_img = $request->profile_img;
        
                // processing image
                // $img_parts = explode(";base64,", $profile_img);
                // $img_type_aux = explode("image/", $img_parts[0]);
                // $img_type = $img_type_aux[1];
                // $img_base64 = base64_decode($img_parts[1]);
                // $img_name = Auth::user()->username.'_'.time().'.png';
                // $file = public_path('img/profiles/'.$img_name);
                // file_put_contents($file, $img_base64);
            
                // update profile
                // $profile_update = $profile->update(['image' => $img_name]);

                // unlink
                // $default_img = array("male.png", "female.png");
                // if(!in_array($img_old, $default_img)) {
                //     $unlink = unlink(public_path('img/profiles/'.$img_old));
                // }
        
                // return Response::json([
                //     'success' => true, 
                //     'message' => 'Foto profil anda berhasil diperbaharui',
                // ]);
            break;
            case 'get_portfolio_gallery':
                $gallery = Portfolio_image::where('portfolio_id', $request->portfolio_id)->get();
                return Response::json([
                    'gallery' => $gallery,
                ]);
                break;
            case 'add_portfolio_gallery':
                $caption = ($request->caption) ? $request->caption : "Portfolio image";
                $image = $request->file('portfolio-gallery');
                try {
                    request()->validate([
                        'portfolio-gallery'  => 'required|mimes:png,jpeg,jpg,gif|max:2048',
                    ]);
                    $image_name = 'gallery-'.Auth::user()->username.'-'.time().'.'.$image->getClientOriginalExtension();
                    $image->move('img/portfolios/'.$request->portfolio_id, $image_name);
                    Portfolio_image::create([
                        'portfolio_id' => $request->portfolio_id,
                        'caption' => $caption,
                        'image' => $image_name,
                    ]);
                    $error = false;
                    $message = "Galeri portofolio berhasil ditambahkan";
                } catch (\Throwable $th) { 
                    $error = true;
                    $message = $th;
                }
                return Response::json([
                    'error' => $error,
                    'message' => $message,
                ]);
            break;
            case 'update_portfolio_gallery':
                $caption = ($request['caption-edit']) ? $request['caption-edit'] : "Portfolio image";
                $item_id = $request['gallery-id'];
                try {
                    $update = Portfolio_image::where('id', $item_id)->update([
                        'caption' => $caption
                    ]);
                    $error = false;
                    $message = "Galeri portofolio berhasil diperbaharui";
                } catch (\Throwable $th) { 
                    $error = true;
                    $message = $th;
                }
                return Response::json([
                    'error' => $error,
                    'message' => $message,
                ]);
            break;
            case 'delete_portfolio_gallery':
                $item_id = $request->item_id;
                $item = Portfolio_image::where('id', $item_id)->first();
                try {
                    $unlink = unlink(public_path('/img/portfolios/'.$item->portfolio_id.'/'.$item->image)); 
                    $item->delete();
                    $error = false;
                    $message = "Galeri portofolio berhasil dihapus";
                } catch (\Throwable $th) { 
                    $error = true;
                    $message = $item->caption." Tidak berhasil dihapus";
                }
                return Response::json([
                    'portfolio_id' => $item->portfolio_id,
                    'error' => $error,
                    'message' => $message,
                ]);
            break;
        }
    }
}
