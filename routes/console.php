<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('site:admin {email} {--local-init}', function (): int {
    $email = $this->argument('email');
    Validator::validate(compact('email'), ['email' => 'required|email|max:254']);
    $user = User::firstOrNew(['email' => $email]);
    if ($this->option('local-init')) {
        if (! app()->isLocal() || $user->exists) {
            return 1;
        }
        $password = bin2hex(random_bytes(32));
    } else {
        $password = $this->secret('Password (minimum 14 characters)');
        if (strlen((string) $password) < 14 || $this->secret('Repeat password') !== $password) {
            $this->error('Password invalid or mismatch');

            return 1;
        }
    }
    $user->name = 'Eduardo Lima';
    $user->password = $password;
    $user->is_admin = true;
    $user->save();
    $this->info('Administrator saved');

    return 0;
})->purpose('Create an administrator or reset their password');
