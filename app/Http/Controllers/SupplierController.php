<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // عرض قائمة الموردين
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('suppliers.index', compact('suppliers'));
    }

    // عرض نموذج الإضافة
    public function create()
    {
        return view('suppliers.create');
    }

    // تخزين مورد جديد
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'balance' => 'nullable|numeric',
        ]);

        Supplier::create($request->all());

        return redirect()->route('suppliers.index')->with('success', 'تم إضافة المورد بنجاح');
    }

    // عرض نموذج التعديل
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    // تحديث بيانات المورد
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'balance' => 'nullable|numeric',
        ]);

        $supplier->update($request->all());

        return redirect()->route('suppliers.index')->with('success', 'تم تحديث بيانات المورد بنجاح');
    }

    // حذف مورد
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'تم حذف المورد بنجاح');
    }
}
