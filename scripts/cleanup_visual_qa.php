<?php

// Remove only the disposable account created by visual_homepage_check.cjs.
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = $argv[1] ?? '';
$query = App\Models\User::query()->where('name', 'Design Review')->where('email', 'like', 'visual-qa-%@example.test');
if ($email === '--list') {
    echo $query->pluck('email')->implode(PHP_EOL).PHP_EOL;
    exit;
}
if (!preg_match('/^visual-qa-[0-9]{13}@example\.test$/', $email)) {
    throw new InvalidArgumentException('Supply the exact temporary visual QA email.');
}
$user = $query->where('email', $email)->first();
if ($user) {
    if ($user->scans()->exists()) {
        throw new RuntimeException('Refusing to remove an account that has scan data.');
    }
    Illuminate\Support\Facades\DB::transaction(function () use ($user) {
        $user->securityEvents()->delete();
        Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $user->id)->delete();
        $user->delete();
    });
    echo "Temporary visual QA account removed.".PHP_EOL;
}
