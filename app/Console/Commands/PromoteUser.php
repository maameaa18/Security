<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class PromoteUser extends Command
{
    protected $signature = 'securescope:promote-user {email : Email of an existing registered user}';

    protected $description = 'Grant the admin role to an existing active user';

    public function handle(): int
    {
        $user = User::where('email', Str::lower(trim($this->argument('email'))))->first();
        if (! $user || ! $user->is_active) {
            $this->error('An active registered account with that email is required.');
            return self::FAILURE;
        }

        $user->role = 'admin';
        $user->save();
        $this->info('Administrator role granted to '.$user->email.'.');

        return self::SUCCESS;
    }
}
