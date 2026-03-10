<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ChangeUserRole extends Command
{
    protected $signature = 'user:change-role {email} {role}';
    protected $description = 'Зміна ролі користувача (admin / client)';

    public function handle()
    {
        $email = $this->argument('email');
        $role = $this->argument('role');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("Користувача з email {$email} не знайдено.");
            return;
        }

        if (!in_array($role, ['admin', 'client'])) {
            $this->error("Роль має бути admin або client.");
            return;
        }

        $user->role = $role;
        $user->save();

        $this->info("Роль користувача {$email} успішно змінена на {$role}.");
    }
}
