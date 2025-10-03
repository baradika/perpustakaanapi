<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function index()
    {
        try {
            $penerbit = Penerbit::all();
            return response()->json([
                'status' => true,
                'data' => $penerbit
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'kodePenerbit' => 'required|string|max:25',
                'penerbit' => 'required|string|max:50'
            ]);
            
            $penerbit = new Penerbit();
            $penerbit->kodePenerbit = $request->kodePenerbit;
            $penerbit->penerbit = $request->penerbit;
            $penerbit->save();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil disimpan',
                'data' => $penerbit
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $penerbit = Penerbit::findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data' => $penerbit
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $penerbit = Penerbit::findOrFail($id);
            
            $penerbit->kodePenerbit = $request->input('kodePenerbit');
            $penerbit->penerbit = $request->input('penerbit');
            $penerbit->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diupdate',
                'data' => $penerbit->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $penerbit = Penerbit::findOrFail($id);
        $penerbit->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Data penerbit berhasil dihapus'
        ]);
    }
}
