<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Office;
use App\Models\Supplier;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OfficeController extends Controller
{
    use LogsActivity;
    public function index()
    {
        $offices = Office::with('account')->latest()->get();

        return view('offices.index', compact('offices'));
    }



    public function create()
    {
        $bank_accounts  = BankAccount::get();
        $suppliers = Supplier::pluck('name', 'id');

        return view('offices.create', compact('bank_accounts', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'supplier_id' => 'required',
            'date' => 'required|date',
            'amount' => 'required|numeric',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            // خصم المبلغ من الحساب البنكي
            $bank = BankAccount::find($validated['bank_account_id']);
            $bank->opening_balance -= $validated['amount'];
            $bank->save();

            // إنشاء المكتب
            Office::create($validated);
        });

        // $this->log_activity('created', 'Office', 'تم إضافة مكتب جديد');

        return redirect()->route('offices.index')->with('success', 'تمت إضافة المشتريات بنجاح');
    }

    public function edit($id)
    {
        $office = Office::findOrFail($id);
        $bank_accounts = BankAccount::pluck('bank_name', 'id');
        $suppliers = Supplier::pluck('name', 'id');

        return view('offices.edit', compact('office', 'bank_accounts', 'suppliers'));
    }

    public function update(Request $request, $id)
    {
        $office = Office::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'supplier_id' => 'required',
            'date' => 'required|date',
            'amount' => 'required|numeric',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($office, $validated) {
            $amountDifference = $validated['amount'] - $office->amount;

            $bank = BankAccount::find($validated['bank_account_id']);

            if ($office->bank_account_id != $validated['bank_account_id']) {
                $oldBank = BankAccount::find($office->bank_account_id);
                $oldBank->opening_balance += $office->amount;
                $oldBank->save();

                $bank->opening_balance -= $validated['amount'];
            } else {
                $bank->opening_balance -= $amountDifference;
            }
            $bank->save();

            // حدث بيانات المكتب
            $office->update($validated);
        });
        // $this->log_activity('updated', 'Office', 'تم تعديل مكتب ' . $office->name);

        return redirect()->route('offices.index')->with('success', 'تم تحديث المشتريات بنجاح');
    }

    public function destroy($id)
    {
        $office = Office::findOrFail($id);

        DB::transaction(function () use ($office) {
            $bank = BankAccount::find($office->bank_account_id);
            $bank->opening_balance += $office->amount;
            $bank->save();
            // $this->log_activity('deleted', 'Office', 'تم حذف مكتب ' . $office->name);

            $office->delete();
        });

        return redirect()->route('offices.index')->with('success', 'تم حذف المشتريات بنجاح');
    }
}
