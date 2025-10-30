<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- 1. Load Bootstrap CSS via CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">
          
    {{-- Optional: Font Awesome for the PDF icon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>Receipt Generator</title>
</head>
<body>
    <div class="container py-5">
    <h2 class="mb-4">Payment Receipt</h2>
    
    {{-- Form action points to the generatePdf method in the controller --}}
    <form method="POST" action="{{ route('receipt.generate') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="card p-4 shadow-sm">
            
            {{-- Branding Details --}}
            <h6 class="mb-3 text-primary">Kindly fill in the required details</h6>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="apartement_name" class="form-label">Apartment Name</label>
                    <input type="text" class="form-control @error('apartement_name') is-invalid @enderror" id="apartement_name" name="apartement_name" value="{{ old('apartement_name') }}" required>
                    @error('apartement_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="house_number" class="form-label">House Number</label>
                    <input type="text" class="form-control @error('house_number') is-invalid @enderror" id="house_number" name="house_number" value="{{ old('house_number') }}" required>
                    @error('house_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <!-- <div class="col-md-6">
                    <label for="apartment_logo" class="form-label">apartment Logo (PNG/JPG)</label>
                    <input type="file" class="form-control @error('apartment_logo') is-invalid @enderror" id="apartment_logo" name="apartment_logo">
                    @error('apartment_logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div> -->
            </div>
            
            <div class="mb-4">
                <label for="apartment_address" class="form-label">Apartment Address (Optional)</label>
                <textarea class="form-control @error('apartment_address') is-invalid @enderror" id="apartment_address" name="apartment_address" rows="2">{{ old('apartment_address') }}</textarea>
                @error('apartment_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Transaction Details --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', now()->toDateString()) }}" required>
                    @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="amount" class="form-label">Amount (Ksh)</label>
                    <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" required>
                    @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="acc_amount" class="form-label">Accrued Amount (Ksh)</label>
                    <input type="number" step="0.01" class="form-control @error('acc_amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('acc_amount') }}" required>
                    @error('acc_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-4">
                    <label for="transaction_code" class="form-label">Transaction/Reference Code</label>
                    <input type="text" class="form-control @error('transaction_code') is-invalid @enderror" id="transaction_code" name="transaction_code" value="{{ old('transaction_code') }}" required>
                    @error('transaction_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description of Service/Item</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="mb-4">
                <label for="recipient_name" class="form-label">Recipient Name (Optional)</label>
                <input type="text" class="form-control @error('recipient_name') is-invalid @enderror" id="recipient_name" name="recipient_name" value="{{ old('recipient_name') }}">
                @error('recipient_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-success btn-lg mt-4">
                <i class="fas fa-file-pdf"></i> Generate & Download Receipt
            </button>
        </div>
    </form>
</div>
</body>
</html>