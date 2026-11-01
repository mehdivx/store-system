<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $customerRole = Role::query()
            ->where('slug', 'customer')
            ->first();

        if (! $customerRole) {
            $this->command->error(
                'دور customer غير موجود. شغّل RoleSeeder أولاً.'
            );

            return;
        }

        $firstNames = [
            'محمد', 'علي', 'حسين', 'حسن', 'مصطفى',
            'أحمد', 'عباس', 'حيدر', 'كرار', 'منتظر',
            'مهدي', 'مرتضى', 'جعفر', 'رضا', 'سجاد',
            'زينب', 'فاطمة', 'مريم', 'نور', 'آية',
            'زهراء', 'سارة', 'رقية', 'شهد', 'دنيا',
        ];

        $lastNames = [
            'التميمي', 'العبيدي', 'الأسدي', 'المالكي',
            'الموسوي', 'الشمري', 'الجبوري', 'الحسيني',
            'الكعبي', 'اللامي', 'الربيعي', 'الدليمي',
            'الخفاجي', 'العامري', 'الساعدي', 'الحميداوي',
            'البهادلي', 'السامرائي', 'النجفي', 'البصري',
        ];

        $password = Hash::make('Demo@123456');
        $now = now();

        $created = 0;
        $assigned = 0;

        for ($i = 1; $i <= 500; $i++) {
            $email = sprintf(
                'demo.customer.%03d@example.test',
                $i
            );

            $user = User::query()
                ->where('email', $email)
                ->first();

            if (! $user) {
                $firstName = $firstNames[
                    ($i - 1) % count($firstNames)
                ];

                $lastName = $lastNames[
                    (int) floor(
                        ($i - 1) / count($firstNames)
                    ) % count($lastNames)
                ];

                $user = new User();

                $user->forceFill([
                    'name' => $firstName . ' ' . $lastName,
                    'email' => $email,
                    'phone' => null,
                    'email_verified_at' => $now,
                    'password' => $password,
                    'remember_token' => str()->random(60),
                    'remember_expires_at' => $now->copy()->addDays(30),
                    'remember_token_rotated_at' => $now,
                ]);

                $user->save();

                $created++;
            }

            // إسناد دور customer دون حذف أي أدوار أخرى.
            if (! $user->hasRole('customer')) {
                $user->roles()->syncWithoutDetaching([
                    $customerRole->getKey(),
                ]);

                $assigned++;
            }
        }

        $this->command->info(
            "المستخدمون الجدد: {$created}"
        );

        $this->command->info(
            "الأدوار المسندة: {$assigned}"
        );

        $this->command->info(
            'كلمة المرور التجريبية: Demo@123456'
        );
    }
}
