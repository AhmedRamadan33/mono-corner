@extends('layouts.admin')
@section('page-title')
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('product-category.index') }}">{{ __('الشركات') }}</a></li>
    <li class="breadcrumb-item">{{ __('فواتير ' . $categoryName) }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('رقم الفاتورة') }}</th>
                                    <th>{{ __('العميل') }}</th>
                                    <th>{{ __('التاريخ') }}</th>
                                    <th>{{ __('الإجمالي') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($invoiceProduct as $invoice)
                                    <tr>
                                        <td>{{ $invoice->invoice_id ? sprintf('invoice%d', $invoice->invoice_id) : '-' }}
                                        </td>
                                        <td>{{ $invoice->invoice->customer->name ?? '-' }}</td>
                                        <td>{{ $invoice->shipping_date ?? '-' }}</td>
                                        <td>{{ number_format($invoice->price ?? 0, 2) }} ج.م</td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
