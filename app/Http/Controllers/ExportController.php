<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InvoicesExport;

class ExportController extends Controller
{
    /**
     * Export invoices list to PDF
     */
    public function exportInvoicesPDF()
    {
        $invoices = Invoice::with(['creator', 'party1Entry', 'party2Entry', 'comparison'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('exports.invoices-pdf', compact('invoices'));

        return $pdf->download('invoices-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export invoices list to Excel
     */
    public function exportInvoicesExcel()
    {
        return Excel::download(new InvoicesExport, 'invoices-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export discrepancy report for a specific invoice to PDF
     */
    public function exportDiscrepancyReportPDF($invoiceNumber)
    {
        $invoice = Invoice::where('invoice_number', $invoiceNumber)
            ->with(['party1Entry', 'party2Entry', 'comparison'])
            ->firstOrFail();

        $pdf = Pdf::loadView('exports.discrepancy-report-pdf', compact('invoice'));

        return $pdf->download('discrepancy-report-' . $invoiceNumber . '.pdf');
    }
}
