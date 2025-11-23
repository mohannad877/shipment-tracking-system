<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\View\View;

class ReportsController extends Controller
{
    public function discrepancyReport($invoiceNumber): View
    {
        $invoice = Invoice::with(['party1Entry', 'party2Entry', 'comparison'])
            ->where('invoice_number', $invoiceNumber)
            ->firstOrFail();

        return view('reports.discrepancy', compact('invoice'));
    }
}
