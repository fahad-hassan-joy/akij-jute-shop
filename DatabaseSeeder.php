<?php
namespace Database\Seeders;
use App\Models\{Product, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::forceCreate(['name' => 'Admin', 'email' => 'admin@gmail.com', 'password' => bcrypt('12345678'), 'is_admin' => true]);
        foreach ([['Jute shopping bag', 180, 50], ['Jute tote bag', 350, 30], ['Jute laptop bag', 950, 12],
            ['Jute table mat (6 pcs)', 420, 25], ['Jute floor rug', 1450, 8], ['Jute storage basket', 550, 4],
            ['Jute wall hanging', 680, 10], ['Jute rope (50 m)', 250, 0]] as [$name, $price, $stock]) {
            Product::create(compact('name', 'price', 'stock'));
        }
    }
}
