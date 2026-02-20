<?php

namespace App\Http\Controllers;

use App\Models\Employee_evaluation;
use App\Models\Employees_resume;
use App\Models\Notification_alert;
use App\Models\User;
use App\Models\Users_detail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class MyProfileController extends Controller
{
    public function index()
    {
        if((session('status'))){
            $entry = new Notification_alert();
            $entry->user_id = Auth::user()->id;
            $entry->message = "An email to reset your password has been sent!";
            $entry->importance = 1;
            $entry->save();
        }
        $user_info = User::find(Auth::id());
        $file = asset('/cv_storage/'.$user_info->users_detail->cv);

        $filePath = public_path('cv_storage/' . $user_info->users_detail->cv);
        $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);

        if ($fileExtension === 'docx') {
            $file = false;
        }

        return view('profile.myprofile',['user_info' => $user_info, 'file' => $file]);
    }

    public function upload_cv(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'cv' => 'required|file|mimes:pdf,docx,xlsx,xls,doc',
            'preferred_roles' => 'required',
            'experiences' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('failed', $validator->errors());
        }

        $employeeId = $user->users_detail->employee_id;
        $cvFile = $request->file('cv');

        $cvFileName = $employeeId . "_cv." . $cvFile->getClientOriginalExtension();
        $cvStoragePath = public_path('cv_storage');

        // Remove old CV file if it exists
        $oldCvPath = $cvStoragePath . '/' . $cvFileName;
        if (file_exists($oldCvPath)) {
            unlink($oldCvPath);
        }

        // Move new CV file to storage
        $cvFile->move($cvStoragePath, $cvFileName);

        // Update user details with the new CV file
        $userDetail = Users_detail::where('user_id', $id)->first();
        $userDetail->cv = $cvFileName;
        $userDetail->save();

        $uniqueId = hexdec(substr(uniqid(), 0, 8));

        while (Employees_resume::where('id', $uniqueId)->exists()) {
            $uniqueId = hexdec(substr(uniqid(), 0, 8));
        }
        // Update or create the employee resume
        Employees_resume::updateOrCreate([
            'user_id' => $user->id,
        ], [
            'id' => $uniqueId,
            'preferred_role' => $request->preferred_roles,
            'years_of_experiences' => $request->experiences,
            'filename' => $cvFileName,
            'filepath' => 'cv_storage/' . $cvFileName,
        ]);

        return redirect()->back()->with('success', "Your CV has been uploaded successfully.");
    }

    public function upload_picture(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'picture' => 'required|file|mimes:png,jpg,jpeg'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('failed', $validator->errors());
        }

        $employeeId = $user->users_detail->employee_id;
        $pictureFile = $request->file('picture');

        $pictureFileName = $employeeId . "_picture." . $pictureFile->getClientOriginalExtension();
        $pictureStoragePath = public_path('images_storage');

        // Remove old CV file if it exists
        $oldpicturePath = $pictureStoragePath . '/' . $pictureFileName;
        if (file_exists($oldpicturePath)) {
            unlink($oldpicturePath);
        }

        // Move new CV file to storage
        $pictureFile->move($pictureStoragePath, $pictureFileName);

        // Update user details with the new CV file
        $userDetail = Users_detail::where('user_id', $id)->first();
        $userDetail->profile_pic = $pictureFileName;
        $userDetail->save();

        return redirect()->back()->with('success', "Your profile pic has been uploaded successfully.");
    }

    public function reset_password(Request $request)
    {
        // Validate the request
        $request->validate([
            'password_reset' => 'required|string|min:8', // Add confirmed for password confirmation
        ]);

        // Hash the new password
        $hash_pwd = Hash::make($request->password_reset);

        // Get the authenticated user
        $userId = Auth::id();
        $user = User::find($userId);

        // Update the password
        $user->password = $hash_pwd;
        $user->save();

        // Log the user out
        Auth::logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate the token to prevent session fixation
        $request->session()->regenerateToken();

        // Redirect to the login page with a success message
        return redirect('/login')->with('success', 'Password has been reset! Please log in with your new password.');
    }
}
