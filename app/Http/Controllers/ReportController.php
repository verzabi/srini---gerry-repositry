<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $expenses = Expense::when($startDate, function ($query) use ($startDate) {
            $query->whereDate('expense_date', '>=', $startDate);
        })->when($endDate, function ($query) use ($endDate) {
            $query->whereDate('expense_date', '<=', $endDate);
        })->get();

        $totalAmount = $expenses->sum('amount');

        return view('reports.index', compact('expenses', 'totalAmount'));
    }
}
