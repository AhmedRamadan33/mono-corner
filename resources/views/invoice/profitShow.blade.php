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
                                    <th>{{ __('العميل') }}</th>
                                    <th>{{ __('الاتصال') }}</th>
                                    <th>{{ __('المنتج/الشحن') }}</th>
                                    <th>{{ __('سعر البيع') }}</th>
                                    <th>{{ __('سعر الشراء ') }}</th>
                                    <th>{{ __('Net Profit') }}</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php
                                    $total_profit = 0;
                                @endphp

                                @foreach ($invoices as $invoice)
                                    @php
                                        $total = $invoice->price * $invoice->quantity;
                                        $total_wholesale = $invoice->wholesale_price * $invoice->quantity;
                                        $profit = $total - $total_wholesale;
                                        $total_profit += $profit;
                                    @endphp

                                    <tr>
                                        <td>{{ Utility::invoiceNumberFormat($settings, $invoice->invoice_id) }}</td>
                                        <td>{{ $invoice->invoice->customer->name }}</td>
                                        <td>{{ $invoice->invoice->customer->contact }}</td>
                                        @if ($invoice->shipping == 1)
                                            <td>{{ $invoice->shipping_company ?? 'N/A' }}
                                            </td>
                                        @else
                                            <td>{{ $invoice->item ?? 'N/A' }}
                                            </td>
                                        @endif
                                        </td>
                                        <td>{{ Utility::priceFormat($settings, $total) }}</td>
                                        <td>{{ Utility::priceFormat($settings, $total_wholesale) }}</td>
                                        <td>{{ Utility::priceFormat($settings, $profit) }}</td>

                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="6"><strong>{{ __('اجمالى الربح : ') }}</strong></td>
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
