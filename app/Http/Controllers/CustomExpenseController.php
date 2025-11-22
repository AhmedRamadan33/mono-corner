<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Traits\LogsActivity;
use Illuminate\Support\Facades\DB;

class CustomExpenseController extends Controller
{
    use LogsActivity;
    public function index()
    {
        $expenses = Expense::orderBy('date', 'desc')->get();
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $bank_accounts = BankAccount::get();
        return view('expenses.create', compact('bank_accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'bank_account_id' => 'required|exists:bank_accounts,id',
        ]);

        Expense::create($validated);


        // خصم المبلغ من الحساب البنكي
        $bankAccount = BankAccount::find($validated['bank_account_id']);
        $bankAccount->opening_balance -= $validated['amount'];

        $bankAccount->save();

            $this->log_activity('created', $bankAccount, ' تم اضافة مصروف جديد');

        return redirect()->route('custom-expense.index')->with('success', 'تمت إضافة المصروف بنجاح');
    }

    public function edit($id)
    {
        $customExpense = Expense::findOrFail($id);
        $bank_accounts = BankAccount::get();

        return view('expenses.edit', compact('customExpense', 'bank_accounts'));
    }

    public function update(Request $request, Expense $customExpense)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'bank_account_id' => 'required|exists:bank_accounts,id',
        ]);

        DB::transaction(function () use ($validated, $customExpense) {

            // استرجاع الرصيد القديم إلى الحساب البنكي القديم
            $oldBankAccount = BankAccount::find($customExpense->bank_account_id);
            $oldBankAccount->opening_balance += $customExpense->amount;
            $oldBankAccount->save();

            // خصم المبلغ الجديد من الحساب البنكي الجديد
            $newBankAccount = BankAccount::find($validated['bank_account_id']);
            $newBankAccount->opening_balance -= $validated['amount'];
            $newBankAccount->save();

            // تحديث بيانات المصروف
            $customExpense->update($validated);
        });
            $this->log_activity('updated', $customExpense, '  تم تحديث المصروف وتعديل الحساب البنكي' . $customExpense->name);

        return redirect()->route('custom-expense.index')->with('success', 'تم تحديث المصروف وتعديل الحساب البنكي بنجاح');
    }




    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);

        DB::transaction(function () use ($expense) {
            // إعادة المبلغ إلى الحساب البنكي
            $bankAccount = BankAccount::find($expense->bank_account_id);
            $bankAccount->opening_balance += $expense->amount;
            $bankAccount->save();
            $this->log_activity('deleted', $expense, ' تم حذف مصروف ' . $expense->name);

            // حذف المصروف
            $expense->delete();
        });

        return redirect()->route('custom-expense.index')->with('success', 'تم حذف المصروف وإعادة المبلغ إلى الحساب البنكي بنجاح');
    }
}
