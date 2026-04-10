<?php

namespace App\Exports;

use App\Models\Accounting\Expense;
use App\Models\Inventory\InvoiceMaster;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TaxFilingExport implements WithMultipleSheets
{
    use Exportable;

    public $startDate;
    public $endDate;
    public $filingStatus;

    // Constructor to accept date range
    public function __construct($startDate, $endDate,$filingStatus)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->filingStatus = $filingStatus;
    }

    // This method returns the individual sheets
    public function sheets(): array
    {
        return [
            'Purchase Invoices' => new PurchaseInvoiceSheet($this->startDate, $this->endDate,$this->filingStatus ,"Purchase Invoice"),
            'Sale Invoices' => new SaleInvoiceSheet($this->startDate, $this->endDate,$this->filingStatus , 'Sale Invoices'),
            'Expenses' => new ExpenseSheet($this->startDate, $this->endDate,$this->filingStatus , 'Expenses'),
        ];
    }
}

// PurchaseInvoiceSheet Class
class PurchaseInvoiceSheet implements FromCollection, WithHeadings, WithTitle
{
    public $startDate;
    public $endDate;
    public $sheetName;
    public $filingStatus;

    public function __construct($startDate, $endDate,$filingStatus,$sheetName)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->filingStatus = $filingStatus;
        $this->sheetName = $sheetName;
    }
    public function title(): string
    {
        return $this->sheetName;
    }

    public function collection()
    {
        $purchaseInvoices = InvoiceMaster::where('type', 'PI')
            ->when($this->filingStatus != null, function($query) {
                return $query->where('is_tax_filed', $this->filingStatus);
            })
            ->whereBetween('date', [$this->startDate, $this->endDate])
            ->get([
                'date',
                'invoice_no',
                'supplier_id',
                'total_net_amount',
                'total_tax_amount',
                'grand_total',
                'is_tax_filed'
            ]);

        $data = collect();

        foreach ($purchaseInvoices as $row) {
            $data->push([
                'Date' => $row->date,
                'Invoice No' => $row->invoice_no,
                'Supplier' => $row->supplier->business_name ?? 'N/A',
                'Net Amount' => $row->total_net_amount,
                'Tax Amount' => $row->total_tax_amount,
                'Grand Total' => $row->grand_total,
                'Tax Filing' => ($row->is_tax_filed == 1) ? 'filed' : 'unfiled',
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Date',
            'Invoice No',
            'Supplier',
            'Net Amount',
            'Tax Amount',
            'Grand Total',
            'Tax Filing',
        ];
    }
}

// SaleInvoiceSheet Class
class SaleInvoiceSheet implements FromCollection, WithHeadings, WithTitle
{
    public $startDate;
    public $endDate;
    public $sheetName;
    public $filingStatus;

    public function __construct($startDate, $endDate,$filingStatus,$sheetName)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->filingStatus = $filingStatus;
        $this->sheetName = $sheetName;
    }
    public function title(): string
    {
        return $this->sheetName;
    }

    public function collection()
    {
        $saleInvoices = InvoiceMaster::where('type', 'SI')
            ->when($this->filingStatus != null, function($query) {
                return $query->where('is_tax_filed', $this->filingStatus);
            })
            ->whereBetween('date', [$this->startDate, $this->endDate])
            ->get([
                'date',
                'invoice_no',
                'customer_id',
                'total_net_amount',
                'total_tax_amount',
                'grand_total',
                'is_tax_filed'
            ]);

        $data = collect();

        foreach ($saleInvoices as $row) {
            $data->push([
                'Date' => $row->date,
                'Invoice No' => $row->invoice_no,
                'Customer' => $row->customer->business_name ?? 'N/A',
                'Net Amount' => $row->total_net_amount,
                'Tax Amount' => $row->total_tax_amount,
                'Grand Total' => $row->grand_total,
                'Tax Filing' => ($row->is_tax_filed == 1) ? 'filed' : 'unfiled',
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Date',
            'Invoice No',
            'Customer',
            'Net Amount',
            'Tax Amount',
            'Grand Total',
            'Tax Filing',
        ];
    }
}

// ExpenseSheet Class
class ExpenseSheet implements FromCollection, WithHeadings, WithTitle
{
    public $startDate;
    public $endDate;
    public $sheetName;
    public $filingStatus;

    public function __construct($startDate, $endDate,$filingStatus,$sheetName)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->filingStatus = $filingStatus;
        $this->sheetName = $sheetName;
    }
    public function title(): string
    {
        return $this->sheetName;
    }
    public function collection()
    {
        $expenses = Expense::where('calculated_tax_amount', '>', 0)
            ->when($this->filingStatus != null, function($query) {
                return $query->where('is_tax_filed', $this->filingStatus);
            })
            ->whereBetween('date', [$this->startDate, $this->endDate])
            ->get([
                'date',
                'expense_no',
                'party_id', 
                'amount_exclusive_tax',
                'calculated_tax_amount',
                'amount_inclusive_tax',
                'is_tax_filed'
            ]);

        $data = collect();

        foreach ($expenses as $row) {
            $data->push([
                'Date' => $row->date,
                'Invoice No' => $row->expense_no ?? 'N/A',
                'Supplier/Customer' => $row->party->business_name ?? 'N/A',
                'Net Amount' => $row->amount_exclusive_tax,
                'Tax Amount' => $row->calculated_tax_amount,
                'Grand Total' => $row->amount_inclusive_tax,
                'Tax Filing' => ($row->is_tax_filed == 1) ? 'filed' : 'unfiled',
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Date',
            'Invoice No',
            'Supplier/Customer',
            'Net Amount',
            'Tax Amount',
            'Grand Total',
            'Tax Filing',
        ];
    }
}
