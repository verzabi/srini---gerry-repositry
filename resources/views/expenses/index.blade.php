@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header bg-pink text-white">
            <h3 class="mb-0">Expense Tracker List</h3>
        </div>

        <div class="card-body">
            @php $totalAmount = 0; @endphp

            <div class="d-flex justify-content-between align-items-center mb-3">
                <!-- Left: Filters -->
                {{-- <form class="d-flex align-items-center gap-2">
                    <input type="text" name="daterange" class="form-control w-auto" id="daterange" />

                    <select name="frequency" class="form-select w-auto">
                        <option value="">Set Frequency</option>
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                    </select>

                    <button type="button" class="btn btn-outline-dark btn-sm filterbutton">Filter</button>
                </form> --}}

                <!-- Right: Add New Expense Button -->
                <a href="{{ route('expenses.create') }}" class="btn btn-dark" id="addExpenseBtn">Add New Expense</a>
            </div>

            @if(session('success'))
            <div id="success-alert" class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        

            <table class="table table-striped table-bordered expensestablelist">
                <thead class="table-dark">
                    <tr>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($expenses as $expense)
                        <tr>
                           

                            <td>{{ $expense->category }}</td>
                            <td>{{ number_format($expense->amount, 2) }}</td>
                            <td>{{ $expense->expense_date }}</td>
                            <td>
                                <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-lightpink btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            
                                <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-pink btn-sm" onclick="return confirm('Are you sure?')" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                            
                        </tr>

                        @php $totalAmount += $expense->amount; @endphp
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No expenses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="text-start mb-3">
                @if ($expenses->count())
                <h4>Total amount: 2000</h4>
                    <h4>Expense: {{ number_format($totalAmount, 2) }}</h4>
                    <h4 id="balanceamount">Balance Amount: {{ number_format(2000 - $totalAmount, 2) }}</h4>
                @endif
            </div>
           

        </div>
    </div>
@endsection

<!-- Daterangepicker CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Moment.js -->
<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

<!-- Daterangepicker JS -->
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="{{ asset('assets/js/plugins/sweetalert.min.js') }}"></script>


<script>
    $(function () {
        $('#daterange').daterangepicker({
            startDate: moment().startOf('year'),
            endDate: moment(),
            locale: {
                format: 'MMMM D, YYYY'
            }
        });

//         $(".filterbutton").on("click", function () {
//     // Get the value of the daterange input
//     // var dateRange = $('#daterange').val();
//     var dateRange = $('#daterange').val();
// var dates = dateRange.split(' - '); // splits the string into an array
// var startDate = dates[0];
// var endDate = dates[1];

// alert("Start Date:", startDate);
// alert(" Date:", endDate);

//     // Get the selected value from the frequency select dropdown
//     var frequency = $('select[name="frequency"]').val();

//     // Optional: Show alerts for confirmation
//     alert('Date Range: ' + dateRange);
//     alert('Frequency: ' + frequency);

//     // AJAX call
//     $.ajax({
//         url: '/filteratepicker', // Replace with your actual route
//         type: 'GET', // or 'POST' if you are submitting form data
//         data: {
//             daterange: dateRange,
//             frequency: frequency
//         },
//         success: function (response) {
//             // Handle success, update the DOM or show results
//             console.log(response);
//             // Example: $('#resultContainer').html(response);
//         },
//         error: function (xhr, status, error) {
//             // Handle error
//             console.error('AJAX Error:', error);
//         }
//     });
// });





    
        let balanceText = $('#balanceamount').text(); // e.g., "Balance Amount: 0.00"
        let balanceValue = parseFloat(balanceText.replace(/[^\d.-]/g, ''));

        if (balanceValue <= 0) {
            swal({
                title: "Limit Exceeded!",
                text: "You have crossed your daily expense limit.",
                icon: "error",
                button: "OK",
            });
        }
    });
</script>

<script>
    // Hide success message after 3 seconds
    setTimeout(function () {
        let alert = document.getElementById('success-alert');
        if (alert) {
            alert.style.transition = "opacity 0.5s ease-out";
            alert.style.opacity = 0;
            setTimeout(() => alert.remove(), 500); // Remove from DOM after fade out
        }
    }, 3000); // 3 seconds
</script>




