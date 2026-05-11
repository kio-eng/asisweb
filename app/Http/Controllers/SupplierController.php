<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        return response()->json(Supplier::all());
    }

    public function store(Request $request)
    {
        $supplier = Supplier::create($request->all());

        return response()->json($supplier, 201);
    }

    public function show(string $id)
    {
        return response()->json(
            Supplier::findOrFail($id)
        );
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);

        $supplier->update($request->all());

        return response()->json($supplier);
    }

    public function destroy(string $id)
    {
        Supplier::destroy($id);

        return response()->json([
            'message' => 'Supplier deleted'
        ]);
    }
}