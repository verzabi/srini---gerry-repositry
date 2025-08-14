<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;


class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::all();
        return view('expenses.index', compact('expenses'));


    }

//     public function filterdatepicker(Request $request)
//     {
//         $daterange = $request->daterange;
//         $frequency = $request->frequency;

//         //  $expenses = Expense::all();

//         // Example format: "2025-04-01 to 2025-04-14"
//         [$startdate, $enddate] = explode(' to ', $daterange);

//         $start = Carbon::parse($startdate);
//         $end = Carbon::parse($enddate);

//         // Get expenses between the given dates
//         $expenses = Expense::whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
//             ->orderBy('expense_date')
//             ->get();

// //   // Apply date range filter if provided
// //   if ($startDate && $endDate) {
// //     $query->whereBetween('sales_invoices.invoice_date', [$startDate, $endDate]);
// // }

// // // Execute the query and get the results
// // $all_sale_invoices = $query->get();


//         return view('expenses.index', compact('expenses'))->render();
//     }



    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'amount' => 'required|numeric',
            'expense_date' => 'required|date',
            'category' => 'required' // Make daily_limit optional for the form
        ]);
    
        // Create the expense record
        $expense = Expense::create($request->all());
    
        // Pass the expense record back to the view to show the daily_limit value if it exists
        return redirect()->route('expenses.index')
                         ->with('success', 'Expense added successfully!')
                         ->with('expense', $expense); // Passing the expense to the view
    }
    

    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([

            'amount' => 'required|numeric',
            'expense_date' => 'required|date',
            'category' => 'required'
        ]);

        $expense->update($request->all());

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully!');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully!');
    }



}
