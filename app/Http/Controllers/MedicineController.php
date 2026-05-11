<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;

class MedicineController extends Controller
{
    public function index()
    {
        return response()->json(
            Medicine::with('supplier')->get()
        );
    }

    public function store(Request $request)
    {
        $medicine = Medicine::create($request->all());

        return response()->json($medicine, 201);
    }

    public function show(string $id)
    {
        return response()->json(
            Medicine::with('supplier')->findOrFail($id)
        );
    }

    public function update(Request $request, string $id)
    {
        $medicine = Medicine::findOrFail($id);

        $medicine->update($request->all());

        return response()->json($medicine);
    }

    public function destroy(string $id)
    {
        Medicine::destroy($id);

        return response()->json([
            'message' => 'Medicine deleted'
        ]);
    }
}