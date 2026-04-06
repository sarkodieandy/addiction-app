<?php

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Support\SchoolRoles;
use Spatie\Permission\Models\Role;

test('authenticated users can open search center', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('search.index'));

    $response->assertOk()->assertSee('Global Search');
});

test('admin search returns matching student records', function () {
    Role::findOrCreate(SchoolRoles::ADMIN, 'web');

    $admin = User::factory()->create([
        'role' => SchoolRoles::ADMIN,
    ]);
    $admin->assignRole(SchoolRoles::ADMIN);

    $class = SchoolClass::create([
        'name' => 'P3',
        'level' => 'Primary',
    ]);

    $studentUser = User::factory()->create([
        'name' => 'Kwame Mensah',
        'email' => 'kwame.student@example.test',
        'role' => SchoolRoles::STUDENT,
    ]);

    Student::create([
        'user_id' => $studentUser->id,
        'admission_no' => 'ADM-0009',
        'class_id' => $class->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($admin)->get(route('search.index', ['q' => 'Kwame']));

    $response->assertOk()->assertSee('Kwame Mensah');
});

