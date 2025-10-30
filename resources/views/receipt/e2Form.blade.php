<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt Generator</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <style>
        body {
            background-color: #fef6f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2c2c54;
        }

        .container {
            max-width: 800px;
            margin-top: 50px;
        }

        .card {
            background: #ffffff;
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 2rem;
        }

        .form-label {
            font-weight: 600;
            color: #2c2c54;
        }

        input, textarea {
            background-color: #fff8f8 !important;
            border: 1px solid #e0c6c6 !important;
            color: #2c2c54;
        }

        input:focus, textarea:focus {
            box-shadow: 0 0 0 0.2rem rgba(78, 86, 192, 0.2);
            border-color: #4E56C0 !important;
        }

        .btn-primary {
            background-color: #4E56C0;
            border: none;
            color: #fff;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #3f46a8;
            transform: translateY(-1px);
        }

        .logo {
            display: block;
            margin: 0 auto 15px;
        }

        .title {
            text-align: center;
            color: #4E56C0;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .alert ul {
            margin: 0;
            padding-left: 20px;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            font-size: 13px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="/">
        <img src="{{ asset('images/logo.jpeg') }}" alt="Company Logo" class="logo" width="100">
    </a>
    <h2 class="title">Weasman Holdings Limited</h2>
    
    <div class="card">
        <h5 class="mb-4 fw-bold">Kindly fill in the required details</h5>

        <form method="POST" action="{{ route('receipt.e2Generate') }}" enctype="multipart/form-data">
            @csrf

            {{-- Display Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Date --}}
            <div class="ms-auto mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" 
                       class="form-control @error('date') is-invalid @enderror"
                       id="date" name="date"
                       value="{{ old('date', now()->toDateString()) }}" required>
                @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Apartment Info --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="apartment_name" class="form-label">Apartment Name</label>
                    <input type="text" class="form-control @error('apartment_name') is-invalid @enderror"
                           id="apartment_name" name="apartment_name" value="{{ old('apartment_name') }}" required>
                    @error('apartment_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="house_number" class="form-label">House Number</label>
                    <input type="text" class="form-control @error('house_number') is-invalid @enderror"
                           id="house_number" name="house_number" value="{{ old('house_number') }}" required>
                    @error('house_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="recipient_name" class="form-label">Received From (Optional)</label>
                    <input type="text" class="form-control @error('recipient_name') is-invalid @enderror"
                           id="recipient_name" name="recipient_name" value="{{ old('recipient_name') }}">
                    @error('recipient_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Amount Info --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="acc_amount" class="form-label">Amount Due (Ksh)</label>
                    <input type="number" step="0.01" 
                           class="form-control @error('acc_amount') is-invalid @enderror"
                           id="acc_amount" name="acc_amount" value="{{ old('acc_amount') }}" required>
                    @error('acc_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="amount" class="form-label">Amount Paid (Ksh)</label>
                    <input type="number" step="0.01" 
                           class="form-control @error('amount') is-invalid @enderror"
                           id="amount" name="amount" value="{{ old('amount') }}" required>
                    @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="transaction_code" class="form-label">Transaction Number</label>
                    <input type="text" 
                           class="form-control @error('transaction_code') is-invalid @enderror"
                           id="transaction_code" name="transaction_code" 
                           value="{{ old('transaction_code') }}" required>
                    @error('transaction_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Description --}}
            <div class="mb-4">
                <label for="description" class="form-label">Being payment for</label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                          id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Submit --}}
            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-lg w-50 rounded-pill">
                    <i class="fas fa-file-pdf me-2"></i> Generate & Download Receipt
                </button>
            </div>
        </form>
    </div>

    <footer class="mt-5">
        <p>&copy; {{ date('Y') }} Weasman Holdings Limited. All rights reserved.</p>
    </footer>
</div>

</body>
</html>
