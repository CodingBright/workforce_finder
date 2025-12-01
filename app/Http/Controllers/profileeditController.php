<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfileImage;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class ProfileEditController extends Controller
{
    public function profilestore(Request $request)
    {
        try {
            // ✅ Validate uploaded file
            $request->validate([
                'profile_image' => 'required|image|mimes:jpg,jpeg,png|max:512',
            ], [
                'profile_image.required' => 'Please select a profile image.',
                'profile_image.image' => 'The file must be an image.',
                'profile_image.mimes' => 'Only JPG, JPEG, and PNG files are allowed.',
                'profile_image.max' => 'Image size must be less than 500KB.',
            ]);

            // ✅ Get user_id from session
            $user_id = Session::get('user_id');
            if (!$user_id) {
                return back()->withErrors(['profile_image' => 'User not found. Please log in again.']);
            }

            // ✅ Create user-specific folder
            $folderPath = public_path("uploads/profile_images/{$user_id}");
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }

            // ✅ Prepare new filename format: time_userid.extension
            $file = $request->file('profile_image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . $user_id . '.' . $extension;

            // ✅ Move file to destination folder
            $file->move($folderPath, $filename);

            // ✅ Save or update DB record
            ProfileImage::updateOrCreate(
                ['user_id' => $user_id],
                ['profileimage' => "uploads/profile_images/{$user_id}/{$filename}"]
            );

            // ✅ Log success
            Log::info('Profile image uploaded successfully', [
                'user_id' => $user_id,
                'filename' => $filename,
            ]);

            return back()->with('success', 'Profile image uploaded successfully!');

        } catch (\Exception $e) {
            // 🧯 Log error for debugging
            Log::error('Profile image upload failed', [
                'error_message' => $e->getMessage(),
                'user_id' => Session::get('user_id'),
                'file' => $request->file('profile_image')->getClientOriginalName() ?? 'No file',
            ]);

            // 🧩 Show friendly error to user
            return back()->withErrors(['profile_image' => 'Something went wrong while uploading. Please try again.']);
        }
    }
    //Update user Indormation
    public function userInformation(Request $request)
        {
            // ✅ Get user_id from session
            $user_id = Session::get('user_id');

            if (!$user_id) {
                Log::error('User ID not found in session for User Information');
                return back()->with('error', 'User not found. Please log in again.');
            }

            Log::info('Function to store user information', [
                'user_id' => $user_id,
            ]);

            // ✅ Validate input
            $request->validate([
                'username' => 'required|string|max:255',
                'address' => 'required',
            ]);

            // ✅ Update user info
            $updated = User::where('user_id', $user_id)->update([
                'name' => $request->username,
                'city' => $request->address,
            ]);

            if ($updated) {
                Log::info('User information updated successfully', ['user_id' => $user_id]);
                return back()->with('success', 'User information updated successfully.');
            } else {
                Log::warning('Failed to update user information', ['user_id' => $user_id]);
                return back()->with('error', 'Failed to update user information.');
            }
        }

}
