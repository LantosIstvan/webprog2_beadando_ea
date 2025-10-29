<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;

class MessagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vendég üzenet
        Message::create([
            'user_id' => null,
            'name' => 'Vendég',
            'email' => 'guest@example.com',
            'phone' => '+36761234567',
            'subject' => 'Teszt üzenet',
            'message' => 'Ez egy seedelt tesztüzenet.',
        ]);

        // Üzenet User1-től
        $user1 = User::find(2);
        Message::create([
            'user_id' => $user1->id,
            'name' => $user1->name,
            'email' => $user1->email,
            'phone' => '06761234567',
            'subject' => 'Kérés a fiókkal kapcsolatban',
            'message' => 'Szia, szeretnék információt a fiókom beállításairól.',
        ]);

        // Üzenet Admin-tól
        $admin = User::find(1);
        Message::create([
            'user_id' => $admin->id,
            'name' => $admin->name,
            'email' => $admin->email,
            'phone' => '06769876543',
            'subject' => 'Rendszer üzenet',
            'message' => 'Ez egy adminisztratív üzenet a rendszer állapotáról.',
        ]);
    }
}
