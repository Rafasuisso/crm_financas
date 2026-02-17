<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Http\Response;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();
        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        }
        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:income,expense',
            'supplier' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
        ]);

        if ($request->user()) {
            $data['user_id'] = $request->user()->id;
        }

        $category = Category::create($data);
        return response()->json($category, Response::HTTP_CREATED);
    }

    public function show(Category $category)
    {
        return response()->json($category);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'type' => 'sometimes|in:income,expense',
            'supplier' => 'nullable|string|max:255',
            'name' => 'sometimes|string|max:255',
        ]);

        $category->update($data);
        return response()->json($category);
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return response()->noContent();
    }
}
