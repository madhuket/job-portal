<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobListing;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Fixed demo logins for your README
        User::factory()->create([
            'name' => 'Admin', 'email' => 'admin@example.com', 'role' => 'admin',
        ]);
        $employer = User::factory()->create([
            'name' => 'Demo Employer', 'email' => 'employer@example.com', 'role' => 'employer',
        ]);
        $candidate = User::factory()->create([
            'name' => 'Demo Candidate', 'email' => 'candidate@example.com', 'role' => 'candidate',
        ]);

        $categories = collect(['Backend', 'Frontend', 'Full Stack', 'DevOps', 'QA', 'Data'])
            ->map(fn ($name) => Category::create(['name' => $name, 'slug' => Str::slug($name)]));

        $skills = collect(['PHP', 'Laravel', 'MySQL', 'JavaScript', 'React', 'Vue', 'Docker', 'Git', 'REST API', 'Redis'])
            ->map(fn ($name) => Skill::create(['name' => $name]));

        $company = Company::factory()->create(['user_id' => $employer->id, 'name' => 'Demo Tech Pvt Ltd', 'slug' => 'demo-tech']);
        $companies = Company::factory(5)->create()->push($company);

        JobListing::factory(30)
            ->recycle($companies)
            ->recycle($categories)
            ->create()
            ->each(fn ($job) => $job->skills()->attach($skills->random(rand(2, 5))->pluck('id')));

        Application::factory()->create([
            'job_listing_id' => JobListing::first()->id,
            'user_id' => $candidate->id,
        ]);
    }
}
