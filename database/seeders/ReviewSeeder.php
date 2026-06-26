<?php
// database/seeders/ReviewSeeder.php
namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() === 0 || Product::count() === 0) {
            $this->command->warn('Jalankan UserSeeder dan ProductSeeder terlebih dahulu!');
            return;
        }

        $this->command->info('Membuat 300 review...');

        $created = 0;
        $attempts = 0;

        while ($created < 300 && $attempts < 1000) {
            $attempts++;
            $userId    = User::inRandomOrder()->value('id');
            $productId = Product::inRandomOrder()->value('id');

            // Hindari duplikat (unique constraint user_id + product_id)
            $exists = Review::where('user_id', $userId)
                ->where('product_id', $productId)
                ->exists();

            if (!$exists) {
                Review::factory()->create([
                    'user_id'    => $userId,
                    'product_id' => $productId,
                ]);
                $created++;
            }
        }

        $this->command->info("✅ {$created} review berhasil dibuat.");
    }
}
