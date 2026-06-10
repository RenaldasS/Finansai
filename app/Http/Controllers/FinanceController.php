<?php

namespace App\Http\Controllers;

use Barryvdh\Dompdf\Facade\Pdf;
use App\Models\Finance;
use App\Models\Category;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    // Rodo visus finansų įrašus + likutį
    public function index()
    {
        $finances = Finance::all();

        // Pajamų suma
        $totalIncome = Finance::where('type', 'income')->sum('amount');

        // Išlaidų suma
        $totalExpense = Finance::where('type', 'expense')->sum('amount');

        // Likutis
        $balance = $totalIncome - $totalExpense;

        return view('finances.index', compact('finances', 'totalIncome', 'totalExpense', 'balance'));
    }

    // Rodo formą naujam įrašui
    public function create()
    {
        $categories = Category::all();
        return view('finances.create', compact('categories'));
    }

    // Išsaugo naują įrašą DB
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'category_id' => 'required'
        ]);

        Finance::create([
            'user_id' => auth()->id(),
            'type' => $request->type,
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'date' => $request->date,
            'note' => $request->note,
        ]);

        return redirect()->route('finances.index');
    }

    // Rodo formą redagavimui
    public function edit(Finance $finance)
    {
        $categories = Category::all();
        return view('finances.edit', compact('finance', 'categories'));
    }

    // Atnaujina įrašą
    public function update(Request $request, Finance $finance)
    {
        $request->validate([
            'type' => 'required',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'category_id' => 'required'
        ]);

        $finance->update([
            'type' => $request->type,
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'date' => $request->date,
            'note' => $request->note,
        ]);

        return redirect()->route('finances.index');
    }

    // Ištrina įrašą
    public function destroy(Finance $finance)
    {
        $finance->delete();
        return redirect()->route('finances.index');
    }
       // Generuoja ir atsisiunčia PDF ataskaitą
   public function exportPdf()
{
    $finances = Finance::all();
    $totalIncome = Finance::where('type', 'income')->sum('amount');
    $totalExpense = Finance::where('type', 'expense')->sum('amount');
    $balance = $totalIncome - $totalExpense;

    // Tiesiog atiduodame vaizdą naršyklei
    return view('finances.pdf', compact('finances', 'totalIncome', 'totalExpense', 'balance'));
}

}