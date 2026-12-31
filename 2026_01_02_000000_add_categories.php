<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained();
            $table->text('description')->nullable();
        });

        // Put the existing products into starting categories
        $groups = ['Bags' => ['bag'], 'Home decor' => ['mat', 'rug', 'hanging'], 'Storage and utility' => ['basket', 'rope']];

        foreach ($groups as $category => $words) {
            $id = DB::table('categories')->insertGetId(['name' => $category]);
            foreach ($words as $word) {
                DB::table('products')->where('name', 'like', "%$word%")->update(['category_id' => $id]);
            }
        }

        DB::table('products')->update(['description' => "Made from natural jute\nEco friendly and reusable\nStrong and long lasting"]);
    }
};
