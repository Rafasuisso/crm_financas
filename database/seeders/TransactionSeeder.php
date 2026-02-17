<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TransactionSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::where('email', 'test@example.com')->first();
        $userId = $user ? $user->id : null;

        $categories = Category::take(4)->get();

        $items = [
            ['value' => 2500.00, 'date' => Carbon::today()->subDays(10), 'description' => 'Monthly salary'],
            ['value' => 450.50, 'date' => Carbon::today()->subDays(8), 'description' => 'Website freelance'],
            ['value' => 120.75, 'date' => Carbon::today()->subDays(5), 'description' => 'Grocery shopping'],
            ['value' => 85.20, 'date' => Carbon::today()->subDays(2), 'description' => 'Electricity bill'],
        ];

        foreach ($items as $index => $data) {
            $category = $categories->get($index) ?? $categories->first();
            Transaction::create([
                'category_id' => $category ? $category->id : null,
                'user_id' => $userId,
                'value' => $data['value'],
                'date' => $data['date'],
                'description' => $data['description'],
            ]);
        }
    }
}
