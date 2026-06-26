<?php
// database/seeders/CouponSeeder.php
namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        // Kupon aktif
        Coupon::factory()->count(30)->active()->create();
        // Kupon kadaluarsa
        Coupon::factory()->count(20)->expired()->create();
        // Kupon tanpa batas waktu
        Coupon::factory()->count(10)->create(['expires_at' => null]);

        $this->command->info('✅ 60 kupon berhasil dibuat (30 aktif, 20 kadaluarsa, 10 tanpa batas).');
    }
}
