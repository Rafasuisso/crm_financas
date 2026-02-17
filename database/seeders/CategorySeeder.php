<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::where('email', 'test@example.com')->first();
        $userId = $user ? $user->id : null;

        $items = [
            ['type' => 'income', 'supplier' => 'PagSeguro', 'name' => 'Salario'],
            ['type' => 'income', 'supplier' => 'Lauro e Tamara', 'name' => 'Aulas de francês'],
            ['type' => 'expense', 'supplier' => 'Banco Inter', 'name' => 'Cartão de crédito'],
            ['type' => 'expense', 'supplier' => 'Banco C6', 'name' => 'Cartão de crédito'],
        ];

        foreach ($items as $data) {
            Category::create(array_merge($data, ['user_id' => $userId]));
        }
    }
}
