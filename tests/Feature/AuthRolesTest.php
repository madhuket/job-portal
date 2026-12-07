<?php

use App\Enums\UserRole;
use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('registers a user with the chosen role', function () {
    $this->post('/register', [
        'name' => 'Test Employer',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'employer',
    ])->assertRedirect();

    expect(User::where('email', 'test@example.com')->first()->role)
        ->toBe(UserRole::Employer);
});

it('does not allow registering as admin', function () {
    $this->post('/register', [
        'name' => 'Sneaky',
        'email' => 'sneaky@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin',
    ])->assertSessionHasErrors('role');

    expect(User::where('email', 'sneaky@example.com')->exists())->toBeFalse();
});

it('blocks a candidate from the employer dashboard', function () {
    $candidate = User::factory()->create(['role' => 'candidate']);

    $this->actingAs($candidate)->get('/employer/dashboard')->assertForbidden();
});

it('lets an employer open their own dashboard', function () {
    $employer = User::factory()->create(['role' => 'employer']);

    $this->actingAs($employer)->get('/employer/dashboard')->assertOk();
});

it('lets only the owning employer update a job', function () {
    $job = JobListing::factory()->create();
    $owner = $job->company->owner;
    $otherEmployer = User::factory()->create(['role' => 'employer']);

    expect($owner->can('update', $job))->toBeTrue()
        ->and($otherEmployer->can('update', $job))->toBeFalse();
});

it('stops a candidate from applying twice', function () {
    $job = JobListing::factory()->create();
    $candidate = User::factory()->create(['role' => 'candidate']);

    expect($candidate->can('create', [Application::class, $job]))->toBeTrue();

    Application::factory()->create([
        'job_listing_id' => $job->id,
        'user_id' => $candidate->id,
    ]);

    expect($candidate->can('create', [Application::class, $job]))->toBeFalse();
});
