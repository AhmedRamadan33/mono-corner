<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InvoiceExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $data = Invoice::get();

        $exportData = collect();

        foreach ($data as $invoice) {
            $exportData->push([
                'issue_date'  => $invoice->issue_date,
                'customer'     => $invoice->customer->name,
                'total_price'     => $invoice->total_price,
                'total_discount'     => $invoice->total_discount,
                'total_wholesale'       => $invoice->total_wholesale,
                'shipping_cost'        => $invoice->shipping_cost,
                'final_total'        => $invoice->total_amount,
                'net'     => $invoice->net,
                'collected'     => $invoice->collected == 1 ? 'collected' : 'Not Collected',
                'returned'     => $invoice->returned == 1 ? 'returned' : 'Not Returned',
            ]);
        }

        return $exportData;
    }

    public function headings(): array
    {
        return [
            'issue_date',
            'customer',
            'total_price',
            'total_discount',
            'total_wholesale',
            'shipping_cost',
            'final_total',
            'net',
            'collected',
            'returned',
        ];
    }
}
