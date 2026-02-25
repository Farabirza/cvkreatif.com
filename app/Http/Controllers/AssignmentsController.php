<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\User;
use App\Models\Group;
use App\Models\Subject;
use App\Models\Reference;
use App\Models\Assignment;
use App\Models\Attachment;
use App\Models\Submission;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use File;
use ZipArchive;
use Response;
use DB;

class AssignmentsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $assignments = Assignment::where('group_id', Auth::user()->group_id)->orderByDesc('date_end')->get();
        $data = []; $i = 0;
        foreach($assignments as $item) {
            if($item->date_end > date('Y-m-d', strtotime('1 week ago'))) {
                $data[$i]['active'] = true;
            } else {
                $data[$i]['active'] = false;
            }
            if($item->subject_id == 0) {
                $data[$i]['subject_title'] = 'General';
            } else {
                $data[$i]['subject_title'] = ucfirst(Subject::where('id', $item->subject_id)->first()->title);
            }
            $data[$i]['admin_id'] = $item->user_id;
            $admin = User::where('id', $item->user_id)->first();
            if(!$admin) {
                $admin = User::where('role', 'superadmin')->first(); // if the account no longer exist
            }
            $data[$i]['admin_img'] = $admin->profile->image;
            $data[$i]['admin_name'] = $admin->profile->first_name.' '.$admin->profile->last_name;
            $date_start = date('d F Y', strtotime($item->date_start)); $date_end = date('d F Y', strtotime($item->date_end));
            $time_start = date('h:i a', strtotime($item->time_start)); $time_end = date('h:i a', strtotime($item->time_end));
            $data[$i]['assignment_id'] = $item->id;
            $data[$i]['title'] = $item->title;
            $data[$i]['description'] = $item->description;
            $data[$i]['timelimit'] = $date_start.' - '.$date_end.' | '.$time_start.' - '.$time_end;

            $attachment_exist = Attachment::where('assignment_id', $item->id)->first();
            if($attachment_exist) {
                $data[$i]['attachment_exist'] = 1;
                $attachments = Attachment::where('assignment_id', $item->id)->get();
                $j = 0;
                foreach($attachments as $attachment) {
                    $data[$i]['attachments'][$j]['id'] = $attachment->id;
                    $data[$i]['attachments'][$j]['name'] = $attachment->name;
                    $data[$i]['attachments'][$j]['description'] = $attachment->description;
                    $j++;
                }
            } else {
                $data[$i]['attachment_exist'] = 0;
                $data[$i]['attachments'][0]['id'] = null;
                $data[$i]['attachments'][0]['name'] = null;
            }

            $submission = Submission::where('user_id', Auth::user()->id)->where('assignment_id', $item->id)->first();
            if($submission) {
                $data[$i]['submission_id'] = $submission->id;
                $submitted_at = date('l, d M Y | h:i a', strtotime($submission->created_at));
                if($submission->name != null) {
                    $data[$i]['submission_file'] = $submission->name;
                } else {
                    $data[$i]['submission_file'] = null;
                }
                if($submission->message != null) {
                    $data[$i]['message'] = $submission->message;
                } else {
                    $data[$i]['message'] = null;
                }
                $data[$i]['submitted'] = 1;
                $data[$i]['confirmed'] = $submission->confirmed;
                if($submission->confirmed == 1) {
                    $data[$i]['status'] = 'confirmed';
                } else {
                    if($submission->name != null) {
                        $data[$i]['status'] = 'submitted';
                    } else {
                        $data[$i]['status'] = 'open';
                    }
                }
                $data[$i]['submitted_at'] = $submitted_at;
            } else {
                $data[$i]['status'] = 'open';
                $current_date = date('Ymd', time()); $current_time = date('Hi', time());
                $start_date = date('Ymd', strtotime($item->date_start)); $end_date = date('Ymd', strtotime($item->date_end));
                $start_time = date('Hi', strtotime($item->time_start)); $end_time = date('Hi', strtotime($item->time_end));
                if(($current_date < $start_date) || ($current_date <= $end_date && $current_time < $start_time) || ($current_date < $end_date && $current_time > $end_time)) {
                    $data[$i]['status'] = 'closed';
                } if($current_date == $end_date && $current_time < $end_time) {
                    $data[$i]['status'] = 'warning';
                } if(($current_date == $end_date && $current_time > $end_time) || $current_date > $end_date) {
                    $data[$i]['status'] = 'deadline';
                }
                $data[$i]['submission_id'] = 0;
                $data[$i]['submission_file'] = null;
                $data[$i]['message'] = null;
                $data[$i]['submitted'] = 0;
                $data[$i]['confirmed'] = 0;
                $data[$i]['submitted_at'] = null;
            }
            
            $evaluation = Evaluation::where('user_id', Auth::user()->id)->where('assignment_id', $item->id)->first();
            if($evaluation) {
                if($evaluation->file_name != null) {
                    $data[$i]['response_file'] = $evaluation->file_name;
                } else {
                    $data[$i]['response_file'] = null;
                }
                if($evaluation->score != null) {
                    $data[$i]['score'] = $evaluation->score;
                } else {
                    $data[$i]['score'] = null;
                }
                if($evaluation->comment != null) {
                    $data[$i]['comment'] = $evaluation->comment;
                } else {
                    $data[$i]['comment'] = null;
                }
            } else {
                $data[$i]['response_file'] = null;
                $data[$i]['score'] = null;
                $data[$i]['comment'] = null;
            }

            $i++;
            $references = Reference::where('group_id', Auth::user()->group_id)->get();
        }
        return view('assignment.assignment',[
            'data' => $data, 'references' => $references,
        ]);
    }
    public function new_subject(Request $request)
    {
        $validateData = $request->validate([
            "title" => 'required|unique:subjects|max:45',
        ]);
        $new_subject = Subject::create([
            'title' => $request['title'],
            'description' => $request['description'],
        ]);
        return back()->with('success',"A new subject has been added successfully!");
    }
    public function update_subject(Request $request)
    {
        if($request->title == '' || $request->title == $request->old_title) {
            Subject::where('id', $request->subject_id)->update([
                'description' => $request->description,
            ]);
        } else {
            $validateData = $request->validate([
                "title" => 'required|unique:subjects|max:255',
            ]);
            Subject::where('id', $request->subject_id)->update([
                'title' => $request->title, 'description' => $request->description,
            ]);
        }
        return back()->with('success', 'Subject title updated successfully');
    }
    public function delete_subject($subject_id)
    {
        if(Auth::user()->role == 'user'){ return redirect('/')->with('error', 'You are not an admin!'); }
        $assignment_exist = Assignment::where('subject_id', $subject_id)->first();
        if($assignment_exist) {
            return back()->with('error', 'You need to delete any assignment in this subject first!');
            // $update_assignment = Assignment::where('subject_id', $subject_id)->update(['subject_id' => 0]);
        };
        $delete_subject = Subject::where('id', $subject_id)->delete();
        return back()->with('success', 'Subject deleted successfully');
    }
    public function new_assignment(Request $request)
    {
        if(($request->assignment_date_start > $request->assignment_date_end) || ($request->assignment_time_start > $request->assignment_time_end)) {
            return back()->with('error', 'Time limit is invalid!');
        } if($request->subject_id == null) {
            return back()->with('error', 'Select subject!');
        } if($request->assignment_group == null) {
            return back()->with('error', 'Select target group!');
        }
        $group_id = Group::where('name', $request->assignment_group)->first()->id;
        $validator = Validator::make($request->all(), [
            'title' => 'required|unique:assignments|max:255',
        ]);
        $new_assignment = Assignment::create([
            'title' => $request->assignment_title,
            'date_start' => $request->assignment_date_start,
            'date_end' => $request->assignment_date_end,
            'time_start' => $request->assignment_time_start,
            'time_end' => $request->assignment_time_end,
            'user_id' => Auth::user()->id,
            'group_id' => $group_id,
            'subject_id' => $request->subject_id,
            'description' => $request->assignment_description,
        ]);
        return redirect('/dashboard')->with('success','New assignment created successfully');
    }
    public function submit_file(Request $request)
    {
        $assignment_id = $request->assignment_id;
        $assignment = Assignment::where('id', $assignment_id)->first();
        $user_id = Auth::user()->id;
        $username = Auth::user()->profile->first_name.' '.Auth::user()->profile->last_name;
        $file = $request->file('file');
        $fileName = $assignment_id.'_'.$assignment->title.'-'.$user_id.'_'.$username.'.'.$file->getClientOriginalExtension();
        $validation = request()->validate([ 'file'  => 'required|max:51200', ]);
        if($file) {
            $submission_exist = Submission::where('assignment_id', $assignment_id)->where('user_id', $user_id)->first();
            if($submission_exist) {
                Submission::where('assignment_id', $assignment_id)->where('user_id', $user_id)->update(['name' => $fileName]);
            } else {
                Submission::create([
                    'name' => $fileName,
                    'confirmed' => 0,
                    'user_id' => $user_id,
                    'assignment_id' => $assignment_id,
                    'group_id' => $assignment->group_id,
                ]);
            }
            $file->move('assignment/'.$assignment->group_id.'/'.$assignment_id, $fileName);
            return back()->with('success', 'File uploaded successfully');
        } return back()->with('error', 'Unable to upload submission file');
    }
    public function submit_assignment(Request $request)
    {
        $file = $request->file('file');
        $user_id = Auth::user()->id;
        $username = Auth::user()->profile->first_name .' '. Auth::user()->profile->last_name;
        $group_id = Auth::user()->group->id; $user_id = Auth::user()->id;
        $assignment_id = $request->assignment_id;
        $assignment_title = Assignment::where('id', $assignment_id)->first()->title;
        $date = date('Y-m-d', time());
        $file_name = $assignment_id.'_'.$assignment_title.'-'.$user_id.'_'.$username.'.'.$file->getClientOriginalExtension();
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:png,jpg,jpeg,pdf|max:10240',
        ]);
        if($file) {
            $submission = Submission::where('assignment_id', $assignment_id)->where('user_id', $user_id);
            if($submission->first()) {
                $old_file = $submission->first()->name;
                $unlink = unlink(public_path('assignment/'.$group_id.'/'.$assignment_id.'/'.$old_file));
                $submission_update = $submission->update([
                    'name' => $file_name,
                    'confirmed' => false,
                ]);
            } else {
                $submission_create = Submission::create([
                    'name' => $file_name,
                    'confirmed' => false,
                    'user_id' => $user_id,
                    'assignment_id' => $assignment_id,
                    'group_id' => $group_id,
                ]);
            }
            $file->move('assignment/'.$group_id.'/'.$assignment_id, $file_name);
            return Response::json([ 'msg' => 'success']);
        } else { return false; }
    }
    public function submit_message(Request $request, $assignment_id)
    {
        $assignment = Assignment::where('id', $assignment_id)->first();
        $submission = Submission::where('assignment_id', $assignment_id)->where('user_id', Auth::user()->id)->first();
        if($submission) {
            $submission->update(['message' => $request->message]);
        } else {
            Submission::create([
                'message' => $request->message, 
                'user_id' => Auth::user()->id, 
                'assignment_id' => $assignment_id,
                'group_id' => $assignment->group_id
            ]);
        }
        return redirect('/assignments')->with('success', 'Message sent');
    }
    public function update_assignment(Request $request)
    {
        $assignment = Assignment::where('id', $request->id)->first();
        $validate = Validator::make($request->all(), [
            'title' => 'required|unique:assignments|max:45',
            'description' => 'max:455',
        ]);
        if(($request->date_start > $request->date_end) || ($request->time_start > $request->time_end)) {
            return redirect('/dashboard')->with('error', 'Time limit is invalid!');
        }
        $update_assignment = $assignment->update([
            'title' => $request->title,
            'date_start' => $request->date_start,
            'date_end' => $request->date_end,
            'time_start' => $request->time_start,
            'time_end' => $request->time_end,
            'description' => $request->description,
        ]);
        return redirect('/dashboard')->with('success', 'Assignment updated successfully');
    }
    public function delete_submission($id)
    {
        if(Auth::user()->role == 'user'){ return redirect('/')->with('error', 'You are not an admin!'); }
        $submission = Submission::where('id',$id)->first();
        $assignment = Assignment::where('id', $submission->assignment_id)->first();
        $evaluation = Evaluation::where('assignment_id', $assignment->id)->first();
        if($evaluation) {
            $evaluation->update(['score' => null]);
        }
        $group_id = $submission->group_id;
        $unlink = unlink(public_path('assignment/'.$group_id.'/'.$assignment->id.'/'.$submission->name));
        $submission->delete();
        return redirect('/dashboard')->with('success','Submission deleted successfully');
    }
    public function delete_assignment($assignment_id)
    {
        if(Auth::user()->role == 'user'){ return redirect('/')->with('error', 'You are not an admin!'); }
        $assignment = Assignment::where('id', $assignment_id)->first();
        $assignment_title = $assignment->title;

        $attachment_exist = Attachment::where('assignment_id', $assignment->id)->first();
        if($attachment_exist) {
            File::deleteDirectory(public_path('attachment/'.$assignment->id));
            $delete_attachments = Attachment::where('assignment_id', $assignment->id)->delete();
        }

        $eval_exist = Evaluation::where('assignment_id', $assignment->id)->first();
        if($eval_exist) {
            $path = public_path('personal attachment/'.$assignment->id);
            if(File::isDirectory($path)) {
                File::deleteDirectory($path);
            }
            $delete_eval = Evaluation::where('assignment_id', $assignment->id)->delete();
        }

        $submission_exist = Submission::where('assignment_id', $assignment_id)->first();
        if($submission_exist) {
            $group_id = $assignment->group_id;
            $path = public_path('assignment/'.$group_id.'/'.$assignment_id);
            if(File::exists($path)) {
                File::deleteDirectory($path);
            }
            $delete_submission = Submission::where('assignment_id', $assignment_id)->delete();
        }
        $delete_assignment = Assignment::where('id',$assignment_id)->delete();
        return redirect('/dashboard')->with('success', 'Assignment deleted successfully');
    }
    public function download_submission($id)
    {
        $submission = Submission::where('id',$id)->first();
        $assignment = Assignment::where('id', $submission->assignment_id)->first();
        $group_id = $submission->group_id; $file_name = $submission->name;
        $file = public_path('assignment/'.$group_id.'/'.$assignment->id.'/'.$file_name);
        
        $explode = explode('.', $file); $file_ext = array_reverse($explode);
        $preview_ext = array('jpg', 'jpeg', 'png', 'gif', 'pdf');
        if(in_array(strtolower($file_ext[0]), $preview_ext, TRUE)) {
            return response()->file($file);
        }
        if(File::exists($file)) {
            return response()->download($file);
        }
        return back()->with('error', 'No submission file found');
    }
    public function download_submissions($id)
    {
        $assignment = Assignment::where('id', $id)->first();
        $group = Group::where('id', $assignment->group_id)->first();
        $submission = Submission::where('assignment_id', $assignment->id)->where('name', '!=', null)->first();
        if(!$submission) {
            return redirect('/dashboard')->with('error', 'No submission file found');
        }
        $zip = new ZipArchive;
        $fileName = 'Submissions'.'.zip';
        $path = public_path($fileName);
        if(File::exists($path)) {
            unlink(public_path($fileName));
        }
        if($zip->open(public_path($fileName), ZipArchive::CREATE) === TRUE) {
            $files = File::files(public_path('assignment/'.$group->id.'/'.$assignment->id));
            foreach ($files as $key => $value) {
                $relativeNameInZipFile = basename($value);
                $zip->addFile($value, $relativeNameInZipFile);
            }
            $zip->close();
        }
        return response()->download(public_path($fileName));
    }
    public function download_attachment($id)
    {
        $attachment = Attachment::where('id', $id)->first();
        $assignment = Assignment::where('id', $attachment->assignment_id)->first();
        $file = public_path('attachment/'.$assignment->id.'/'.$attachment->name);
        $explode = explode('.', $file); $file_ext = array_reverse($explode);
        $preview_ext = array('jpg', 'jpeg', 'png', 'gif', 'pdf');
        if(in_array(strtolower($file_ext[0]), $preview_ext, TRUE)) {
            return response()->file($file);
        }
        return response()->download($file);
    }
    public function delete_attachment($id)
    {
        if(Auth::user()->role == 'user'){ return redirect('/')->with('error', 'You are not an admin!'); }
        $attachment = Attachment::where('id', $id)->first();
        $assignment = Assignment::where('id', $attachment->assignment_id)->first();
        $unlink = unlink(public_path('attachment/'.$assignment->id.'/'.$attachment->name));
        $delete_attachment = $attachment->delete();
        return redirect('/dashboard')->with('success','Attachment deleted successfully');
    }
    public function download_personalAttachment($assignment_id, $user_id)
    {
        $evaluation = Evaluation::where('assignment_id', $assignment_id)->where('user_id', $user_id)->first();
        $file = public_path('personal attachment/'.$evaluation->assignment_id.'/'.$evaluation->file_name);
        $explode = explode('.', $file); $file_ext = array_reverse($explode);
        $preview_ext = array('jpg', 'jpeg', 'png', 'gif', 'pdf');
        if(in_array(strtolower($file_ext[0]), $preview_ext, TRUE)) {
            return response()->file($file);
        }
        return response()->download($file);
    }
    public function assignment_ajax(Request $request)
    {
        switch ($request->action) {
            case 'show_assignment':
            $id = $request->assignment_id;
            $assignment = Assignment::where('id', $id)->first();
            $submission = Submission::where('assignment_id', $id)->where('user_id', Auth::user()->id)->first();
            $attachment = Attachment::where('assignment_id', $id)->get();
            $arr_assignment = [];
            $current_date = date('Y-m-d', time()); $current_time = date('Hi', time());
            $date_start = date('Y-m-d', strtotime($assignment->date_start)); $date_end = date('Y-m-d', strtotime($assignment->date_end));
            $time_start = date('Hi', strtotime($assignment->time_start)); $time_end = date('Hi', strtotime($assignment->time_end));
            if($submission) {
                $arr_assignment['status'] = 'submitted';
                $arr_assignment['submitted'] = true;
            } else { 
                if($current_date >= $date_start && $current_date <= $date_end) {
                    $arr_assignment['status'] = 'open';
                    if($current_time < $time_start || $current_time > $time_end) {
                        $arr_assignment['status'] = 'closed';
                    } 
                } 
                if($current_date == $date_end && $current_time >= $time_start && $current_time <= $time_end) {
                    $arr_assignment['status'] = "warning";
                }
                if(($current_date == $date_end && $current_time > $time_end) || $current_date > $date_end) {
                    $arr_assignment['status'] = "deadline";
                }
                $arr_assignment['submitted'] = false; 
            }
            $arr_assignment['time_limit'] = date('l, d F Y', strtotime($assignment->date_start)).' - '.date('l, d F Y', strtotime($assignment->date_end)). ' | '.date('h:i a', strtotime($assignment->time_start)).' - '.date('h:i a', strtotime($assignment->time_end));
            return Response::json([
                'assignment' => json_encode($assignment, JSON_OBJECT_AS_ARRAY),
                'attachment' => json_encode($attachment, JSON_OBJECT_AS_ARRAY),
                'arr_assignment' => json_encode($arr_assignment, JSON_OBJECT_AS_ARRAY),
            ]);
            break;
            case 'new_personalAttachment':
                $user_id = $request->user_id; $assignment_id = $request->assignment_id;
                $assignment = Assignment::where('id', $assignment_id)->first();
                $name = $request->name; $file = $request->file('file');
                $validation = request()->validate([ 'file'  => 'required|max:51200', ]);
                if($name === "Default") {
                    $get_date = date('ymd_hi', time()); 
                    $fileName = $file->getClientOriginalName();
                } else {
                    $fileName = $name.'.'.$file->getClientOriginalExtension();
                }
                if($file) {
                    $path = public_path('personal attachment/'.$assignment_id.'/'.$fileName);
                    if(File::exists($path)) {
                        return Response::json([ 'status' => 'fail', 'message' => 'File with this name already exist!' ]);
                    }
                    $file = $request->file->move('personal attachment/'.$assignment_id.'/', $fileName);
                    $evaluation = Evaluation::where('assignment_id', $assignment_id)->where('user_id', $user_id)->first();
                    if($evaluation) {
                        if($evaluation->file_name != null) {
                            $unlink = unlink(public_path('personal attachment/'.$assignment_id.'/'.$evaluation->file_name));
                        }
                        Evaluation::where('assignment_id', $assignment_id)->where('user_id', $user_id)->update([
                            'file_name' => $fileName,
                        ]);
                    } else {
                        Evaluation::create([
                            'file_name' => $fileName,
                            'assignment_id' => $assignment_id,
                            'user_id' => $user_id,
                        ]);
                    }
                    return Response::json([
                        'status' => 'success',
                    ]);
                }
            return false;
            break;
        }
    }
}
