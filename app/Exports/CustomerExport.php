<?php

namespace App\Exports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CustomerExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $data = Customer::get();

        $exportData = collect();

        foreach ($data as $customer) {
            $exportData->push([
                'Name'        => $customer->name,
                'Contact'     => $customer->contact,
                'Contact2'     => $customer->contact2,
                'Country'     => $customer->billing_country,
                'State'       => $customer->billing_state,
                'City'        => $customer->billing_city,
                'Address'     => $customer->billing_address,
            ]);
        }

        return $exportData;
    }

    public function headings(): array
    {
        return [
            "Name",
            "Contact",
            "Contact2",
            "Country",
            "State",
            "City",
            "Address",
        ];
    }
}
