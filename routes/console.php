<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('users:make-admin {email}', function (): int {
    $user = User::query()->where('email', strtolower(trim($this->argument('email'))))->first();

    if (! $user) {
        $this->error('No registered user has that email address.');

        return 1;
    }

    $user->role = User::ROLE_ADMIN;
    $user->save();
    $this->info('Administrator access granted to '.$user->email.'.');

    return 0;
})->purpose('Grant administrator access to an existing SecureScope account');
