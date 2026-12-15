<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:reset-password {email=admin@agro.com}', function (string $email): int {
    $user = User::query()->where('email', $email)->first();

    if ($user === null) {
        $this->error("No user exists with the email {$email}.");

        return 1;
    }

    $password = $this->secret('New password (minimum 12 characters)');
    $confirmation = $this->secret('Confirm new password');

    if ($password !== $confirmation) {
        $this->error('The passwords do not match.');

        return 1;
    }

    $validator = Validator::make(
        ['password' => $password],
        ['password' => ['required', 'string', 'min:12']],
    );

    if ($validator->fails()) {
        $this->error($validator->errors()->first('password'));

        return 1;
    }

    $user->forceFill(['password' => $password])->save();

    $this->info("Password updated for {$email}.");

    return 0;
})->purpose('Securely reset a Filament administrator password');
