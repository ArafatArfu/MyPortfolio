<?php

/**
 * Database Setup Script
 * Run this script to create all required tables
 */

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;

$capsule->addConnection([
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'port' => 3306,
    'database' => 'portfolio',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

echo "Creating database tables...\n";

try {
    $schema = Capsule::schema();
    
    // Create users table if not exists
    if (!$schema->hasTable('users')) {
        $schema->create('users', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
        echo "✓ users table created\n";
    } else {
        echo "✓ users table already exists\n";
    }

    // Create profiles table
    if (!$schema->hasTable('profiles')) {
        $schema->create('profiles', function ($table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('title')->nullable();
            $table->text('bio')->nullable();
            $table->string('profile_image')->nullable();
            $table->string('cv_file')->nullable();
            $table->string('phone')->nullable();
            $table->string('location')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });
        echo "✓ profiles table created\n";
    } else {
        echo "✓ profiles table already exists\n";
    }

    // Create skills table
    if (!$schema->hasTable('skills')) {
        $schema->create('skills', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('category')->default('technical');
            $table->integer('level')->default(0);
            $table->string('icon')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
        echo "✓ skills table created\n";
    } else {
        echo "✓ skills table already exists\n";
    }

    // Create projects table
    if (!$schema->hasTable('projects')) {
        $schema->create('projects', function ($table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('project_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('technologies')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
        echo "✓ projects table created\n";
    } else {
        echo "✓ projects table already exists\n";
    }

    // Create education table
    if (!$schema->hasTable('education')) {
        $schema->create('education', function ($table) {
            $table->id();
            $table->string('institution');
            $table->string('degree');
            $table->string('field')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
        echo "✓ education table created\n";
    } else {
        echo "✓ education table already exists\n";
    }

    // Create experiences table
    if (!$schema->hasTable('experiences')) {
        $schema->create('experiences', function ($table) {
            $table->id();
            $table->string('company');
            $table->string('position');
            $table->string('location')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_current')->default(false);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
        echo "✓ experiences table created\n";
    } else {
        echo "✓ experiences table already exists\n";
    }

    // Create trainings table
    if (!$schema->hasTable('trainings')) {
        $schema->create('trainings', function ($table) {
            $table->id();
            $table->string('title');
            $table->string('institution');
            $table->string('certificate')->nullable();
            $table->date('completion_date')->nullable();
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
        echo "✓ trainings table created\n";
    } else {
        echo "✓ trainings table already exists\n";
    }

    // Create contact_messages table
    if (!$schema->hasTable('contact_messages')) {
        $schema->create('contact_messages', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('status')->default('unread');
            $table->timestamps();
        });
        echo "✓ contact_messages table created\n";
    } else {
        echo "✓ contact_messages table already exists\n";
    }

    // Create social_links table
    if (!$schema->hasTable('social_links')) {
        $schema->create('social_links', function ($table) {
            $table->id();
            $table->string('platform');
            $table->string('url');
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
        echo "✓ social_links table created\n";
    } else {
        echo "✓ social_links table already exists\n";
    }

    echo "\n✓ All tables created successfully!\n";
    echo "\nNow run: php artisan db:seed\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
