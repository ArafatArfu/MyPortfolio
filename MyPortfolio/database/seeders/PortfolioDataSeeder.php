<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Training;
use Illuminate\Database\Seeder;

class PortfolioDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Education Data
        $educations = [
            [
                'degree' => 'Bachelor of Science in Computer Science',
                'institution' => 'University of Dhaka',
                'field' => 'Computer Science & Engineering',
                'start_date' => '2020-01-01',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Focusing on software engineering, algorithms, and database management systems.',
            ],
            [
                'degree' => 'Higher Secondary Certificate',
                'institution' => 'Dhaka College',
                'field' => 'Science',
                'start_date' => '2018-01-01',
                'end_date' => '2019-12-31',
                'is_current' => false,
                'description' => 'Completed with focus on Mathematics and Physics.',
            ],
            [
                'degree' => 'Secondary School Certificate',
                'institution' => 'Model School & College',
                'field' => 'Science',
                'start_date' => '2016-01-01',
                'end_date' => '2017-12-31',
                'is_current' => false,
                'description' => 'Completed with excellent results in science subjects.',
            ],
        ];

        foreach ($educations as $education) {
            Education::create($education);
        }

        // Experience Data
        $experiences = [
            [
                'position' => 'Junior PHP Laravel Developer',
                'company' => 'Tech Solutions Ltd',
                'location' => 'Dhaka, Bangladesh',
                'start_date' => '2023-01-01',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Developing and maintaining web applications using Laravel, MySQL, and modern frontend technologies. Working on e-commerce platforms and CRM systems.',
            ],
            [
                'position' => 'Web Development Intern',
                'company' => 'Startup Hub',
                'location' => 'Remote',
                'start_date' => '2022-06-01',
                'end_date' => '2022-12-31',
                'is_current' => false,
                'description' => 'Learned and implemented web development best practices while working on real projects. G experience with PHP, MySQL, and JavaScript.',
            ],
            [
                'position' => 'Freelance Web Developer',
                'company' => 'Self-Employed',
                'location' => 'Remote',
                'start_date' => '2021-01-01',
                'end_date' => '2022-05-31',
                'is_current' => false,
                'description' => 'Built custom websites for small businesses using HTML, CSS, JavaScript, and PHP.',
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::create($experience);
        }

        // Training Data
        $trainings = [
            [
                'title' => 'Complete Web Development Bootcamp',
                'institution' => 'Programming Hero',
                'completion_date' => '2022-12-01',
                'duration' => 120,
                'description' => 'Comprehensive web development course covering HTML, CSS, JavaScript, PHP, and Laravel framework. Built multiple projects including e-commerce and blog applications.',
                'skills' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel', 'Bootstrap'],
                'certificate_url' => 'https://programming-hero.com/certificate',
            ],
            [
                'title' => 'Laravel Framework Mastery',
                'institution' => 'Laravel Daily',
                'completion_date' => '2023-03-01',
                'duration' => 80,
                'description' => 'Advanced Laravel course covering MVC architecture, database migrations, RESTful API development, and package development.',
                'skills' => ['Laravel', 'MVC', 'REST API', 'Composer', 'Artisan'],
                'certificate_url' => null,
            ],
            [
                'title' => 'Database Design & Management',
                'institution' => 'Coursera',
                'completion_date' => '2023-01-01',
                'duration' => 40,
                'description' => 'Learn database design principles, SQL optimization, and data modeling using MySQL and PostgreSQL.',
                'skills' => ['MySQL', 'PostgreSQL', 'SQL', 'Database Design', 'ER Diagrams'],
                'certificate_url' => 'https://coursera.org/verify',
            ],
            [
                'title' => 'JavaScript ES6+ Modern Features',
                'institution' => 'Udemy',
                'completion_date' => '2022-08-01',
                'duration' => 30,
                'description' => 'Master modern JavaScript features including arrow functions, async/await, destructuring, and modules.',
                'skills' => ['JavaScript', 'ES6', 'Async/Await', 'Modules'],
                'certificate_url' => null,
            ],
        ];

        foreach ($trainings as $training) {
            Training::create($training);
        }

        $this->command->info('Portfolio data seeded successfully!');
    }
}
