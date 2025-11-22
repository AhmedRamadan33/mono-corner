<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Utility;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class ImportController extends Controller
{
    public function getTableWiseFields($table)
    {
        $error = '';
        switch ($table) {
            case 'attendance_employees':
                $extraFields = ['id', 'status', 'late', 'early_leaving', 'overtime', 'total_rest', 'created_by', 'created_at', 'updated_at'];
                // $tableFields = Utility::getTableFields(AttendanceEmployee::class, $extraFields);
                $tableFields = Utility::getTableFields($table, $extraFields);
                if ($tableFields['status']) {
                    if (($key = array_search('employee_id', $tableFields['data'])) !== false) {
                        $tableFields['data'][$key] = 'employee_email';
                    }
                    $route = "attendance.import.data";
                }
                break;
            case 'customers':
                $extraFields = ['id', 'tax_number', 'password', 'avatar', 'is_active', 'email_verified_at', 'lang', 'remember_token', 'created_by', 'created_at', 'updated_at'];
                // $tableFields = Utility::getTableFields(AttendanceEmployee::class, $extraFields);
                $tableFields = Utility::getTableFields($table, $extraFields);
                if ($tableFields['status']) {
                    // if (($key = array_search('employee_id', $tableFields['data'])) !== false) {
                    //     $tableFields['data'][$key] = 'employee_email';
                    // }
                    $route = "customer.import.data";
                }
                break;
            case 'venders':
                $extraFields = ['id', 'tax_number', 'password',  'is_active', 'email_verified_at', 'lang', 'remember_token', 'created_by', 'created_at', 'updated_at'];
                // $tableFields = Utility::getTableFields(AttendanceEmployee::class, $extraFields);
                $tableFields = Utility::getTableFields($table, $extraFields);
                if ($tableFields['status']) {
                    // if (($key = array_search('employee_id', $tableFields['data'])) !== false) {
                    //     $tableFields['data'][$key] = 'employee_email';
                    // }
                    $route = "vender.import.data";
                }
                break;

            case 'leads':
                $extraFields = ['id', 'sources', 'products',  'notes', 'labels', 'order', 'is_converted', 'created_by', 'created_at', 'updated_at', 'is_active', 'date'];
                // $tableFields = Utility::getTableFields(AttendanceEmployee::class, $extraFields);
                $tableFields = Utility::getTableFields($table, $extraFields);
                if ($tableFields['status']) {
                    if (($key = array_search('user_id', $tableFields['data'])) !== false) {
                        $tableFields['data'][$key] = 'user';
                    }
                    $route = "lead.import.data";
                }
                break;
            //===============================================================================
            // Name,SKU,Sale_Price,Purchase_Price,Quantity,Tax,Category,Unit,Type,Description

            case 'product_services':
                $extraFields = ['id', 'sale_chartaccount_id', 'expense_chartaccount_id', 'pro_image', 'created_by', 'created_at', 'updated_at'];
                // $tableFields = Utility::getTableFields(AttendanceEmployee::class, $extraFields);
                $tableFields = Utility::getTableFields($table, $extraFields);
                if ($tableFields['status']) {
                    // if (($key = array_search('user_id', $tableFields['data'])) !== false) {
                    //     $tableFields['data'][$key] = 'user';
                    // }
                    $route = "productservice.import.data";
                }
                break;

            //==========================================================

            default:
                $error = 'Something went wrong!';
                $tableFields['status'] = false;
                break;
        }

        if ($tableFields['status']) {
            $fields = $tableFields['data'];
        } else {
            $error = $tableFields['message'];
        }
        return [
            'route' => $route,
            'fields' => $fields,
            'error' => $error,
        ];
    }

    public function fileImport(Request $request)
    {
        session_start();

        $error = '';

        $html = '';

        $fields = [];
        $route = '';

        if ($request->file->getClientOriginalName() != '') {
            $file_array = explode(".", $request->file->getClientOriginalName());

            $extension = end($file_array);
            if ($extension == 'csv') {
                $file_data = fopen($request->file->getRealPath(), 'r');
                $file_header = fgetcsv($file_data);

                $tableFields = $this->getTableWiseFields($request->table);
                if ($tableFields['error'] != '') {
                    $error = $tableFields['error'];
                } else {
                    $fields = $tableFields['fields'];
                }

                $limit = 0;
                while (($row = fgetcsv($file_data)) !== false) {
                    $limit++;
                    $html .= '<tr>';
                    for ($count = 0; $count < count($row); $count++) {
                        $html .= '<td>' . $row[$count] . '</td>';
                    }
                    $html .= '</tr>';
                    $temp_data[] = $row;
                }

                $_SESSION['file_data'] = $temp_data;
            } else {
                $error = 'Only <b>.csv</b> file allowed';
            }
        } else {

            $error = 'Please Select CSV File';
        }
        $output = array(
            'error' => $error,
            'output' => $html,
            'fields' => $fields,
        );

        return json_encode($output);
    }



    public function fileImportAndStore(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $path = $request->file('file')->getRealPath();

        $data = Excel::toArray([], $request->file('file'));

        $rows = $data[0]; // First sheet

        $inserted = 0;
        $skipped = 0;

        foreach ($rows as $index => $row) {
            if ($index == 0) continue; // skip header

            // Example: assume [name, email]
            if (isset($row[0]) && isset($row[1])) {
                Customer::create([
                    'customer_id' => null,
                    'name' => $row[0],
                    'email' => null,
                    'tax_number' => null,
                    'contact' => $row[1],
                    'contact2' => $row[2],
                    'avatar' => 0,
                    'created_by' => 0,
                    'is_active' => 1,
                    'email_verified_at' => null,
                    'billing_country' => $row[3],
                    'billing_state' => $row[4],
                    'billing_city' => $row[5],
                    'billing_zip' => null,
                    'billing_address' => $row[6],
                    'lang' => 'en',
                    'balance' => 0.00,
                    'credit_balance' => 0.00,
                ]);
                $inserted++;
            } else {
                $skipped++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "تم استيراد {$inserted} سجل وتخطي {$skipped} سطر.",
        ]);
    }


    public function fileImportModal(Request $request)
    {
        $fields = [];
        $route  = '';
        $tableFields = $this->getTableWiseFields($request->table);
        if ($tableFields['error'] != '') {
            $error = $tableFields['error'];
        } else {
            $fields = json_encode($tableFields['fields']);
            $route = $tableFields['route'];
        }

        return view('import.import_modal', compact('fields', 'route'));
    }
}
