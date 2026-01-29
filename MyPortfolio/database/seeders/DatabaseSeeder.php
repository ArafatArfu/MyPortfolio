<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Training;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User only if not exists
        if (!User::where('email', 'arafatulislamtc@gmail.com')->exists()) {
            User::create([
                'name' => 'Arafatul Islam',
                'email' => 'arafatulislamtc@gmail.com',
                'password' => bcrypt('admin123'),
                'email_verified_at' => now(),
            ]);
            echo "✓ Admin user created\n";
        } else {
            echo "✓ Admin user already exists\n";
        }

        // Create Profile only if not exists
        if (!Profile::exists()) {
            Profile::create([
                'name' => 'Arafatul Islam',
                'title' => 'Junior PHP Laravel Developer',
                'bio' => 'I am Arafatul Islam, a passionate and dedicated Junior PHP Laravel Developer with a strong foundation in web development. I specialize in building robust, scalable, and efficient web applications using modern technologies and best practices. My journey in web development started with curiosity and has evolved into a professional pursuit.',
                'email' => 'arafatulislamtc@gmail.com',
                'phone' => '+880 1XXX-XXXXXX',
                'location' => 'Bangladesh',
            ]);
            echo "✓ Profile created\n";
        } else {
            echo "✓ Profile already exists\n";
        }

        // Create Technical Skills
        if (Skill::count() < 8) {
            Skill::truncate();
            $technicalSkills = [
                ['name' => 'PHP', 'percentage' => 90, 'type' => 'technical'],
                ['name' => 'Laravel', 'percentage' => 85, 'type' => 'technical'],
                ['name' => 'JavaScript', 'percentage' => 80, 'type' => 'technical'],
                ['name' => 'MySQL', 'percentage' => 85, 'type' => 'technical'],
                ['name' => 'HTML/CSS', 'percentage' => 90, 'type' => 'technical'],
                ['name' => 'Bootstrap', 'percentage' => 85, 'type' => 'technical'],
                ['name' => 'REST API', 'percentage' => 75, 'type' => 'technical'],
                ['name' => 'Git', 'percentage' => 80, 'type' => 'technical'],
            ];

            foreach ($technicalSkills as $skill) {
                Skill::create($skill);
            }
            echo "✓ Technical skills created\n";
        } else {
            echo "✓ Technical skills already exist\n";
        }

        // Create Tool Skills
        if (Skill::count() < 16) {
            $toolSkills = [
                ['name' => 'VS Code', 'percentage' => 95, 'type' => 'tool'],
                ['name' => 'GitHub', 'percentage' => 85, 'type' => 'tool'],
                ['name' => 'Docker', 'percentage' => 60, 'type' => 'tool'],
                ['name' => 'XAMPP', 'percentage' => 90, 'type' => 'tool'],
                ['name' => 'Postman', 'percentage' => 80, 'type' => 'tool'],
                ['name' => 'Composer', 'percentage' => 75, 'type' => 'tool'],
                ['name' => 'npm', 'percentage' => 70, 'type' => 'tool'],
                ['name' => 'Figma', 'percentage' => 65, 'type' => 'tool'],
            ];

            foreach ($toolSkills as $skill) {
                Skill::create($skill);
            }
            echo "✓ Tool skills created\n";
        } else {
            echo "✓ Tool skills already exist\n";
        }

        // Create Projects only if none exist
        if (!Project::exists()) {
            $projects = [
                [
                    'title' => 'E-Commerce Platform',
                    'description' => 'A full-featured e-commerce platform with cart functionality, checkout process, and payment integration using Stripe.',
                    'technologies' => json_encode(['Laravel', 'MySQL', 'Bootstrap', 'Stripe API']),
                    'live_url' => '#',
                    'is_featured' => true,
                ],
                [
                    'title' => 'Task Management System',
                    'description' => 'A collaborative task management application with real-time updates, team collaboration, and project tracking.',
                    'technologies' => json_encode(['Laravel', 'Vue.js', 'Pusher', 'MySQL']),
                    'live_url' => '#',
                    'is_featured' => true,
                ],
                [
                    'title' => 'Blog Application',
                    'description' => 'A modern blog with categories, tags, comments, rich text editor, and admin panel for content management.',
                    'technologies' => json_encode(['Laravel', 'Tailwind CSS', 'CKEditor']),
                    'live_url' => '#',
                    'is_featured' => false,
                ],
                [
                    'title' => 'Portfolio Website',
                    'description' => 'A personal portfolio website showcasing projects, skills, and experience with a modern responsive design.',
                    'technologies' => json_encode(['Laravel', 'Tailwind CSS', 'JavaScript']),
                    'live_url' => '#',
                    'is_featured' => true,
                ],
                [
                    'title' => 'Employee Management System',
                    'description' => 'An HR management system for tracking employee information, attendance, leaves, and payroll.',
                    'technologies' => json_encode(['Laravel', 'MySQL', 'Bootstrap']),
                    'live_url' => '#',
                    'is_featured' => false,
                ],
                [
                    'title' => 'Online Quiz System',
                    'description' => 'An interactive quiz platform with multiple question types, timers, and instant results.',
                    'technologies' => json_encode(['PHP', 'MySQL', 'JavaScript', 'CSS3']),
                    'live_url' => '#',
                    'is_featured' => false,
                ],
            ];

            foreach ($projects as $project) {
                Project::create($project);
            }
            echo "✓ Projects created\n";
        } else {
            echo "✓ Projects already exist\n";
        }

        // Create Education using DB directly
        $educationCount = DB::table('educations')->count();
        if ($educationCount == 0) {
            $educations = [
                [
                    'institution' => 'University Name',
                    'degree' => 'Bachelor of Science in Computer Science',
                    'field' => 'Computer Science',
                    'start_date' => '2020-01-01',
                    'end_date' => null,
                    'is_current' => true,
                    'description' => 'Focusing on software engineering, algorithms, and web development technologies.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'institution' => 'College Name',
                    'degree' => 'Higher Secondary Certificate',
                    'field' => 'Science',
                    'start_date' => '2018-01-01',
                    'end_date' => '2019-12-31',
                    'is_current' => false,
                    'description' => 'Completed with emphasis on Mathematics and Physics.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ];

            DB::table('educations')->insert($educations);
            echo "✓ Education created\n";
        } else {
            echo "✓ Education already exists\n";
        }

        // Create Experience using DB directly
        $experienceCount = DB::table('experiences')->count();
        if ($experienceCount == 0) {
            $experiences = [
                [
                    'company' => 'Tech Company Name',
                    'position' => 'Junior PHP Laravel Developer',
                    'location' => 'Remote',
                    'start_date' => '2023-01-01',
                    'end_date' => null,
                    'is_current' => true,
                    'description' => 'Developing and maintaining web applications using Laravel, MySQL, and modern frontend technologies. Working on both front-end and back-end development.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'company' => 'Startup Name',
                    'position' => 'Web Developer Intern',
                    'location' => 'Dhaka, Bangladesh',
                    'start_date' => '2022-06-01',
                    'end_date' => '2022-12-31',
                    'is_current' => false,
                    'description' => 'Learned and implemented web development best practices while working on real projects. Gained experience with PHP, MySQL, and JavaScript.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ];

            DB::table('experiences')->insert($experiences);
            echo "✓ Experience created\n";
        } else {
            echo "✓ Experience already exists\n";
        }

        // Create Training using DB directly
        $trainingCount = DB::table('trainings')->count();
        if ($trainingCount == 0) {
            $trainings = [
                [
                    'title' => 'Complete Web Development Bootcamp',
                    'institution' => 'Programming Hero',
                    'certificate_url' => null,
                    'completion_date' => '2022-12-01',
                    'description' => 'Comprehensive web development course covering HTML, CSS, JavaScript, PHP, and Laravel framework.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Laravel Framework Mastery',
                    'institution' => 'Laravel Daily',
                    'certificate_url' => null,
                    'completion_date' => '2023-03-01',
                    'description' => 'Advanced Laravel course covering MVC architecture, database migrations, API development, and best practices.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Database Design & Management',
                    'institution' => 'Coursera',
                    'certificate_url' => null,
                    'completion_date' => '2023-01-01',
                    'description' => 'Learn database design principles, SQL optimization, and data modeling for scalable applications.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ];

            DB::table('trainings')->insert($trainings);
            echo "✓ Training created\n";
        } else {
            echo "✓ Training already exists\n";
        }

        // Create Social Links only if none exist
        if (!SocialLink::exists()) {
            $socialLinks = [
                ['platform' => 'GitHub', 'url' => '#', 'icon' => 'fab fa-github'],
                ['platform' => 'LinkedIn', 'url' => '#', 'icon' => 'fab fa-linkedin-in'],
                ['platform' => 'Twitter', 'url' => '#', 'icon' => 'fab fa-twitter'],
                ['platform' => 'Facebook', 'url' => '#', 'icon' => 'fab fa-facebook-f'],
                ['platform' => 'Instagram', 'url' => '#', 'icon' => 'fab fa-instagram'],
                ['platform' => 'YouTube', 'url' => '#', 'icon' => 'fab fa-youtube'],
            ];

            foreach ($socialLinks as $link) {
                SocialLink::create($link);
            }
            echo "✓ Social links created\n";
        } else {
            echo "✓ Social links already exist\n";
        }

        echo "\n✓ Database seeding completed!\n";
    }
}
