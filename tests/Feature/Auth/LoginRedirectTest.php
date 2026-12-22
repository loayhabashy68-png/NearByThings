<?php

use App\Models\User;

// المشرف يتحول إلى لوحة التحكم بعد تسجيل الدخول
test('admin is redirected to the dashboard after login', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect(route('admin.dashboard'));
});

// المستخدم العادي يذهب إلى ملفه الشخصي
test('normal user is redirected to the profile after login', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('profile.show'));
});
