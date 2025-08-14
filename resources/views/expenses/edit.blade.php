@extends('layouts.app')

@section('content')
<style>
    .bg-pink {
        background-color: #f06292; /* Dark Pink */
    }

    .btn-pink {
        background-color: #f06292; 
        border: none;
        color: #fff;
    }

    .btn-lightpink {
        background-color: #f8bbd0; /* Light Pink */
        border: none;
        color: #5c5c5c;
    }

    .table-dark {
        background-color: #f06292;
        color: #fff;
    }
</style>

<div class="card">
    <div class="card-header bg-pink text-white">
        <h3 class="mb-0">Edit Expense</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="amount" class="form-label">Amount:</label>
                <input type="number" name="amount" step="0.01" class="form-control" id="updateamountInput" value="{{ $expense->amount }}" required>
            </div>

            <div class="mb-3">
                <label for="expense_date" class="form-label">Date:</label>
                <input type="date" name="expense_date" class="form-control" value="{{ $expense->expense_date }}" required>
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">Category:</label>
                <input type="text" name="category" class="form-control" value="{{ $expense->category }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description:</label>
                <textarea name="description" class="form-control">{{ $expense->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-pink">Update Expense</button>
            <a href="{{ route('expenses.index') }}" class="btn btn-lightpink">Cancel</a>
        </form>
    </div>
</div>


<script>
    document.getElementById("updateamountInput").addEventListener("input", function () {
      const value = parseFloat(this.value);
      if (value > 2000) {
        alert("Amount should not be greater than 2000!");
        this.value = ''; // optional: reset the input
      }
    });
  </script>

@endsection
