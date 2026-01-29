<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        return view('admin.profile.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = Profile::firstOrNew([]);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'profile_image' => 'nullable|string|max:500',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile_image_file') && $request->file('profile_image_file')->isValid()) {
            $request->validate([
                'profile_image_file' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            // Delete old image if exists
            if ($profile->profile_image && file_exists(public_path($profile->profile_image))) {
                @unlink(public_path($profile->profile_image));
            }

            // Upload new image
            $image = $request->file('profile_image_file');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/profiles'), $imageName);
            $validated['profile_image'] = '/uploads/profiles/' . $imageName;
        }

        // Handle resume/CV upload
        if ($request->hasFile('cv_file') && $request->file('cv_file')->isValid()) {
            $request->validate([
                'cv_file' => 'file|mimes:pdf,doc,docx|max:5120',
            ]);

            if ($profile->cv_file && file_exists(public_path($profile->cv_file))) {
                @unlink(public_path($profile->cv_file));
            }

            $cv = $request->file('cv_file');
            $cvName = time() . '_cv.' . $cv->getClientOriginalExtension();
            $cv->move(public_path('uploads/cvs'), $cvName);
            $validated['cv_file'] = '/uploads/cvs/' . $cvName;
        }

        $profile->fill($validated);
        $profile->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}
