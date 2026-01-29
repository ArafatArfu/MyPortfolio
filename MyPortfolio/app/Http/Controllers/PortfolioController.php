<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Training;
use App\Models\SocialLink;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $skills = Skill::all();
        // Get first 8 skills as technical, rest as tools
        $technicalSkills = $skills->take(8);
        $toolSkills = $skills->skip(8);
        $projects = Project::with('images')->ordered()->get();
        
        // Use try-catch for tables that might not exist yet
        $educations = collect([]);
        $experiences = collect([]);
        $trainings = collect([]);
        
        try {
            if (DB::getSchemaBuilder()->hasTable('education')) {
                $educations = Education::all();
            }
        } catch (\Exception $e) {
            // Table doesn't exist yet
        }
        
        try {
            if (DB::getSchemaBuilder()->hasTable('experience')) {
                $experiences = Experience::all();
            }
        } catch (\Exception $e) {
            // Table doesn't exist yet
        }
        
        try {
            if (DB::getSchemaBuilder()->hasTable('training')) {
                $trainings = Training::all();
            }
        } catch (\Exception $e) {
            // Table doesn't exist yet
        }
        
        $socialLinks = SocialLink::all();

        return view('portfolio.index', compact(
            'profile',
            'technicalSkills',
            'toolSkills',
            'projects',
            'educations',
            'experiences',
            'trainings',
            'socialLinks'
        ));
    }

    public function contact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create($validated);

        return redirect()->back()->with('success', 'Thank you for your message! I will get back to you soon.');
    }
}
