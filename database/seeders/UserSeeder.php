<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // المستخدم الرئيسي (المدير)
        User::create([
            'name' => 'المدير العام',
            'email' => 'admin@system.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // الطرف الأول (المشتريات)
        User::create([
            'name' => 'قسم المشتريات',
            'email' => 'party1@system.com',
            'password' => Hash::make('party1123'),
            'role' => 'party1',
        ]);

        // الطرف الثاني (حارس المصنع)
        User::create([
            'name' => 'حارس المصنع',
            'email' => 'party2@system.com',
            'password' => Hash::make('party2123'),
            'role' => 'party2',
        ]);

        // مستخدمين إضافيين للاختبار
        User::create([
            'name' => 'أحمد المشتريات',
            'email' => 'purchase@system.com',
            'password' => Hash::make('purchase123'),
            'role' => 'party1',
        ]);

        User::create([
            'name' => 'محمد الحارس',
            'email' => 'gate@system.com',
            'password' => Hash::make('gate123'),
            'role' => 'party2',
        ]);

        $this->command->info('✅ تم إنشاء 5 مستخدمين تجريبين');
        $this->command->info('👤 المدير: admin@system.com / admin123');
        $this->command->info('👤 الطرف الأول: party1@system.com / party1123');
        $this->command->info('👤 الطرف الثاني: party2@system.com / party2123');
    }
}