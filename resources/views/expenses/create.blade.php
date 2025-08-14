@extends('layouts.app')

@section('content')
    <style>
        .bg-pink {
            background-color: #f06292;
        }

        .btn-pink {
            background-color: #f06292;
            border: none;
            color: #fff;
        }

        .btn-lightpink {
            background-color: #f8bbd0;
            border: none;
            color: #5c5c5c;
        }

        .table-dark {
            background-color: #f06292;
            color: #fff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fa;
        }

        .custom-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .input-group .input-group-text {
            background-color: #ff6b81;
            border: none;
            color: white;
            border-radius: 12px 0 0 12px;
        }

        .form-control,
        textarea,
        select {
            border-radius: 0 12px 12px 0 !important;
            border: 1px solid #ddd;
            height: 45px;
            transition: 0.3s;
        }

        .form-control:focus,
        textarea:focus {
            border-color: #ff6b81;
            box-shadow: 0 0 0 3px rgba(255, 107, 129, 0.2);
        }

        .btn-pink {
            background-color: #ff6b81;
            color: white;
            border-radius: 12px;
            padding: 10px 20px;
            border: none;
        }

        .btn-lightpink {
            background-color: #ffe0e6;
            color: #ff6b81;
            border-radius: 12px;
            padding: 10px 20px;
            border: none;
        }

        .row .col-md-6 {
            margin-bottom: 20px;
        }

        .custom-range {
            -webkit-appearance: none;
            width: 100%;
            height: 12px;
            border-radius: 10px;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            outline: none;
            transition: opacity 0.2s;
        }

        .custom-range::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background: #fff;
            border: 4px solid #00f2fe;
            cursor: pointer;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            margin-top: -6px;
        }

        .custom-range::-moz-range-thumb {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background: #fff;
            border: 4px solid #00f2fe;
            cursor: pointer;
        }

    </style>

    <div class="container mt-5">
        <div class="custom-card">
            <h3 class="mb-4">Add New Expense</h3>
           
            <form action="{{ route('expenses.store') }}" method="POST">
                @csrf
                <!-- Amount -->
                <div class="mb-3">
                    <label class="form-label" for="amount">Amount</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-money-bill"></i></span>
                        <input type="number" name="amount" step="0.01" id="amountInput" class="form-control" required>
                    </div>
                </div>
            
                <!-- Date -->
                <div class="mb-3">
                    <label class="form-label" for="expense_date">Date</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                        <input type="date" name="expense_date" id="expense_date" class="form-control" required>
                    </div>
                </div>
            
                <!-- Category -->
                <div class="mb-3">
                    <label class="form-label" for="category">Category</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-list"></i></span>
                        <select name="category" id="category" class="form-control" required>
                            <option value="" disabled selected>Select Category</option>
                            <option value="food">Food</option>
                            <option value="grocery">Grocery</option>
                            <option value="transportation">Transportation</option>
                            <option value="utilities">Utilities</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="healthcare">Healthcare</option>
                            <option value="education">Education</option>
                            <option value="savings">Savings</option>
                            <option value="miscellaneous">Miscellaneous</option>
                        </select>
                    </div>
                </div>
            
                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label" for="description">Description</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                        <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
            
                <!-- Submit Buttons -->
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-pink" id="saveexpenses">Save Expense</button>
                    <a href="{{ route('expenses.index') }}" class="btn btn-lightpink">Cancel</a>
                </div>
            </form>
            
            
        </div>
    </div>

    <script src="assets/js/plugins/sweetalert.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        document.getElementById("amountInput").addEventListener("input", function() {
            const value = parseFloat(this.value);
            if (value > 2000) {
                alert("Warning", "Amount should not be greater than 2000!", "warning");
                this.value = ''; // optional: reset the input
            }
        });
    </script>

   

@endsection
