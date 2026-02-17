<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Response;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('category');
        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        }
        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'value' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        if ($request->user()) {
            $data['user_id'] = $request->user()->id;
        }

        $transaction = Transaction::create($data);
        return response()->json($transaction, Response::HTTP_CREATED);
    }

    public function show(Transaction $transaction)
    {
        return response()->json($transaction->load('category'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'value' => 'sometimes|numeric',
            'date' => 'sometimes|date',
            'description' => 'nullable|string',
        ]);

        $transaction->update($data);
        return response()->json($transaction->load('category'));
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->noContent();
    }
}
