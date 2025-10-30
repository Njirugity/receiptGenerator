<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller{

    public function showForm(){
        return view('receipt.e2Form');
    }
    public function generatePdf(Request $request){
        $validData = $request->validate([
            'description' => 'required|string|max:500',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'transaction_code' => 'required|string|max:50',
            'apartment_name' => 'required|string|max:100',
            'house_number' => 'required|string|max:100',
            'recipient_name' => 'nullable|string|max:100',
            'acc_amount' => 'required|numeric|min:.01',
            
            // 'signature' => 'required|string|max:100',
        ]);

        $balance = (float) $validData['acc_amount'] -(float)$validData['amount'];
        $pdfData = [
            'description' => $validData['description'],
            'amount' => number_format($validData['amount'], 2),
            'date' => \Carbon\Carbon::parse($validData['date'])->format('F j, Y'),
            'code' => $validData['transaction_code'],
            'apartment' => $validData['apartment_name'],
            'house_number' =>$validData['house_number'] ?? null,
            'recipient' => $validData['recipient_name'] ?? null,
            'acc_amount' => $validData['acc_amount'],
            'balance' => number_format($balance, 2),
        ];
        $pdf = Pdf::loadview('receipt.pdf',$pdfData);
        $filenameDate = \Carbon\Carbon::parse($validData['date'])->format('mdY');
        $filename = $validData['house_number'] . '-' . $filenameDate . '.pdf';
        return $pdf->download($filename);

    }
}