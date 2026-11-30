<?php

namespace App\Http\Controllers;

use App\Http\Requests\Loans\StoreLoansRequest;
use App\Http\Requests\Loans\UpdateLoansRequest;
use App\Models\Loans;
use Illuminate\Http\Request;

class LoansController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Loans::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLoansRequest $request)
    {
        $loan = $request->user()->loans()->create($request->validated());
        return response()->json($loan, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        return response()->json($this->findOwnedLoan($request, $id));
    }

    public function update(UpdateLoansRequest $request, $id)
    {
        $loan = $this->findOwnedLoan($request, $id);
        $loan->update($request->only(['book_id', 'tanggal_pinjam', 'tanggal_kembali', 'status']));
        return response()->json($loan);
    }

    public function destroy(Request $request, $id)
    {
        $this->findOwnedLoan($request, $id)->delete();
        return response()->json(['message' => 'Loan berhasil dihapus']);
    }

    private function findLoan($id) 
    { 
        $loan = Loans::find($id); 
        if (!$loan) {
            abort(404, 'Loan tidak ditemukan'); 
        } 
        return $loan; 
    }

    private function findOwnedLoan(Request $request, $id) 
    { 
        $loan = $this->findLoan($id); 
        if ($loan->user_id != $request->user()->id) { 
            abort(403, 'Anda tidak memiliki izin untuk mengubah loan ini'); 
        } 
        return $loan; 
    } 
}
