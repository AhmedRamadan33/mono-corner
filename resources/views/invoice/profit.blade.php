@extends('layouts.admin')

@section('page-title')
    {{ __('Invoice Profit Summary') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('Invoice Profit Summary') }}</li>
@endsection

@push('css-page')
    <link rel="stylesheet" href="{{ asset('css/datatable/buttons.dataTables.min.css') }}">
@endpush

@push('script-page')
    <script type="text/javascript" src="{{ asset('js/html2pdf.bundle.min.js') }}"></script>
@endpush

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table datatable" id="printableArea">
                            <thead>
                                <tr>
                                    <th>{{ __('Invoice Number') }}</th>
                                    <th>{{ __('Issue Date') }}</th>
                                    <th>{{ __('العميل') }}</th>
                                    <th>{{ __('الاتصال') }}</th>
                                    <th>{{ __('المبلغ الاجمالى') }}</th>
                                    <th>{{ __('الخصم') }}</th>
                                    <th>{{ __('الاجمالى بعد الخصم') }}</th>
                                    <th>{{ __('اجمالى الشراء ') }}</th>
                                    <th>{{ __('Net Profit') }}</th>
                                    <th>{{ __('الإجراء') }}</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php
                                    $total_profit = 0;
                                @endphp

                                @foreach ($invoices as $invoice)
                                    @php
                                        $total = $invoice->total_price;
                                        $discount = $invoice->total_discount;
                                        $total_after_discount = $invoice->total_after_discount;
                                        $total_wholesale = $invoice->total_wholesale;
                                        $profit = $total_after_discount - $total_wholesale;
                                        $total_profit += $profit;
                                    @endphp

                                    <tr>
                                        <td>{{ Utility::invoiceNumberFormat($settings, $invoice->id) }}</td>
                                        <td>{{ Utility::dateFormat($settings, $invoice->issue_date) }}</td>
                                        <td>{{ $invoice->customer->name }}</td>
                                        <td>{{ $invoice->customer->contact }}</td>
                                        <td>{{ Utility::priceFormat($settings, $total) }}</td>
                                        <td>{{ Utility::priceFormat($settings, $discount) }}</td>
                                        <td>{{ Utility::priceFormat($settings, $total_after_discount) }}</td>
                                        <td>{{ Utility::priceFormat($settings, $total_wholesale) }}</td>
                                        <td><strong>{{ Utility::priceFormat($settings, $profit) }}</strong></td>
                                        <td>
                                            <a href="{{ route('invoice.profit.details', $invoice->id) }}"
                                                class="btn btn-sm btn-primary" title="عرض الفاتورة">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="8"><strong>{{ __('اجمالى الربح : ') }}</strong></td>
                                    <td><strong>{{ Utility::priceFormat($settings, $total_profit) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
