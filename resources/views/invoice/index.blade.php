@extends('layouts.admin')
@section('page-title')
    {{ __('Manage Invoices') }}
@endsection

@push('script-page')
    <script>
        function copyToClipboard(element) {

            var copyText = element.id;
            navigator.clipboard.writeText(copyText);
            // document.addEventListener('copy', function (e) {
            //     e.clipboardData.setData('text/plain', copyText);
            //     e.preventDefault();
            // }, true);
            //
            // document.execCommand('copy');
            show_toastr('success', 'Url copied to clipboard', 'success');
        }
    </script>
@endpush

@push('style')
<style>
      .status-cell {
    cursor: pointer;
    position: relative;
}

.status-select {
    position: absolute;
    z-index: 10;
    width: 100%;
    top: 0;
    left: 0;
}
</style>
@endpush


@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('Invoice') }}</li>
@endsection

@section('action-btn')
    <div class="float-end d-flex">
        {{--        <a class="btn btn-sm btn-primary" data-bs-toggle="collapse" href="#multiCollapseExample1" role="button" aria-expanded="false" aria-controls="multiCollapseExample1" data-bs-toggle="tooltip" title="{{__('Filter')}}"> --}}
        {{--            <i class="ti ti-filter"></i> --}}
        {{--        </a> --}}

        <a href="{{ route('invoice.export') }}" class="btn btn-sm btn-primary me-2" data-bs-toggle="tooltip"
            title="{{ __('Export') }}">
            <i class="ti ti-file-export"></i>
        </a>

        {{-- @can('create invoice')
            <a href="{{ route('invoice.create', 0) }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip"
                title="{{ __('Create') }}">
                <i class="ti ti-plus"></i>
            </a>
        @endcan --}}

        <!-- Button to open modal -->
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#invoiceCreateModal">
            <i class="ti ti-plus"></i>
        </button>

        <!-- Modal -->
        <div class="modal fade" id="invoiceCreateModal" tabindex="-1" aria-labelledby="invoiceCreateModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="invoiceCreateModalLabel">{{ __('إنشاء فاتورة') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="{{ __('إغلاق') }}"></button>
                    </div>
                    <div class="modal-body" id="invoiceCreateModalBody">

                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection



@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="mt-2 " id="multiCollapseExample1">
                <div class="card">
                    <div class="card-body">

                        <div class="row mb-5">
                            <div class="col-md-6">
                                <form id="bulkShippingCompanyForm" method="POST"
                                    action="{{ route('invoice.bulkShippingCompanyUpdate') }}">
                                    @csrf
                                    <div class="input-group">
                                        <select name="shipping_company_id" class="form-control" required>
                                            <option value="">اختر شركة الشحن</option>
                                            @foreach ($shipping_companies as $company)
                                                <option value="{{ $company->name }}">{{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-success"> تأكيد الشحن</button>
                                    </div>
                                    <input type="hidden" name="invoice_ids" id="bulk-shipping-invoice-ids">
                                </form>

                            </div>

                            <div class="col-md-6">
                                <form id="bulkDeliveryStatusForm" method="POST"
                                    action="{{ route('invoice.bulkShippingUpdate') }}">
                                    @csrf
                                    <div class="input-group">
                                        <select id="bulk-shipping-select" name="delivery_status" class="form-control"
                                            required>
                                            <option value="">{{ __('اختر حالة التحصيل') }}</option>
                                            <option value="collected">Collected</option>
                                            <option value="returned">Returned</option>
                                            <option value="uncollected">Uncollected</option>
                                            <option value="unreturned">Unreturned</option>
                                        </select>
                                        <select class="form-control d-none" name="bank_account_id" id="bank_account_id">
                                            <option value="">{{ __('اختر الحساب') }}</option>
                                            @foreach ($bank_accounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->holder_name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit"
                                            class="btn btn-warning">{{ __('تحديث حالة التحصيل') }}</button>
                                    </div>

                                    <input type="hidden" name="invoice_ids" id="bulk-delivery-status-invoice-ids">
                                </form>
                            </div>


                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <form id="bulkStatusForm" method="POST" action="{{ route('invoice.bulkUpdateStatus') }}">
                                    @csrf
                                    <div class="input-group mb-2">
                                        <select name="status" id="bulk-status-select" class="form-control" required>
                                            <option value="">{{ __('اختر الحالة') }}</option>
                                            <option value="0">Pending</option>
                                            <option value="1">Out for Delivery</option>
                                            <option value="2">Delivered</option>
                                            <option value="3">undlivered</option>
                                        </select>

                                        <button type="submit"
                                            class="btn btn-sm btn-primary">{{ __('تحديث الحالة') }}</button>
                                    </div>

                                    <input type="hidden" name="invoice_ids" id="bulk-status-invoice-ids">
                                </form>

                            </div>

                            <div class="col-md-2">
                                <button class="btn btn-success mb-3" onclick="openAccountModal()">تحويل مبلغ </button>

                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="accountModal" tabindex="-1" aria-labelledby="accountModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('invoice.storeAmountToAccount') }}" method="POST">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="accountModalLabel">تحويل مبلغ إلى حساب</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="إغلاق"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="invoice_id" id="selected-invoice-id">

                                                <div class="mb-3">
                                                    <label for="bank_account_id" class="form-label">اختر الحساب</label>
                                                    <select name="bank_account_id" id="bank_account_id"
                                                        class="form-control" required>
                                                        <option value="">-- اختر الحساب --</option>
                                                        @foreach ($bank_accounts as $account)
                                                            <option value="{{ $account->id }}">
                                                                {{ $account->holder_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="amount" class="form-label">المبلغ</label>
                                                    <input type="number" name="amount" id="amount"
                                                        class="form-control" step="0.01" min="0.01">
                                                </div>

                                                <div class="mb-3">
                                                    <label for="returned" class="form-label">ارجاع</label>
                                                    <input type="number" name="returned" id="returned"
                                                        class="form-control" step="0.01" min="0.01">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">تحويل</button>
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">إغلاق</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>


                            <div class="col-md-2">

                                <form id="bulkDeleteForm" action="{{ route('invoice.bulkDelete') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="invoice_ids" id="bulk_invoice_ids">
                                    <button type="submit" class="btn btn-danger" onclick="submitBulkDelete(event)">
                                        حذف مجمع
                                    </button>
                                </form>
                            </div>



                        </div>



                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <form id="invoiceForm" action="{{ route('invoice.printMultiple') }}" method="POST" target="_blank">
                @csrf
                <div class="card">
                    <div class="card-body table-border-style">
                        <h5></h5>
                        <div class="table-responsive">
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>{{ __('Invoice') }}</th>
                                        <th>{{ __('Issue Date') }}</th>
                                        <th>تاريخ الشحن</th>
                                        <th> العميل</th>
                                        <th> تليفون </th>
                                        <th> العنوان</th>
                                        <th> الاجمالى </th>
                                        <th> بعد التحويل </th>
                                        <th> الشحن</th>
                                        <th> الصافى </th>
                                        <th> شركة الشحن</th>
                                        <th> التحصيل </th>
                                        <th> الارجاع </th>

                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Action') }}</th>

                                        {{-- <th>
                                <td class="barcode">
                                    {!! DNS1D::getBarcodeHTML($invoice->sku, "C128",1.4,22) !!}
                                    <p class="pid">{{$invoice->sku}}</p>
                                </td>
                            </th> --}}
                                    </tr>

                                    <tr class="tr_search">
                                        <th></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder=" Invoice"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder=" Date"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder="date"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder=" customer"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder="phone"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder="address"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder="total"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder="amount"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder="cost"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder="net"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder="company"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder="company"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder="company"></th>
                                        <th><input type="text" class="form-control form-control-sm column-search"
                                                placeholder=" Status"></th>
                                        <th></th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach ($invoices as $invoice)
                                        <tr>
                                            <td><input type="checkbox" class="invoice-checkbox" name="invoice_ids[]"
                                                    value="{{ $invoice->id }}">
                                            </td>
                                            <td class="Id">
                                                <a href="{{ route('invoice.show', \Crypt::encrypt($invoice->id)) }}"
                                                    class="btn btn-outline-primary">{{ AUth::user()->invoiceNumberFormat($invoice->invoice_id) }}</a>
                                            </td>
                                            <td>{{ Auth::user()->dateFormat($invoice->issue_date) }}</td>
                                            <td>{{ $invoice->shippingProduct->shipping_date ?? 'لا يوجد' }}</td>
                                            <td>{{ $invoice->customer->name ?? '' }}</td>
                                            <td>{{ $invoice->customer->contact ?? '' }}</td>
                                            <td>{{ $invoice->customer->billing_address ?? '' }}</td>
                                            <td>{{ $invoice->total_price }}</td>
                                            <td>{{ $invoice->total_after_discount - $invoice->transferred ?? 0 }}</td>
                                            <td>{{ $invoice->shippingProduct->wholesale_price ?? 0 }}</td>
                                            <td>{{ $invoice->net }}</td>
                                            <td>{{ $invoice->shippingProduct->shipping_company ?? 'لايوجد' }}</td>
                                            <td>
                                                @if ($invoice->collected)
                                                    ✅
                                                    {{ $invoice->collected_date ? \Carbon\Carbon::parse($invoice->collected_date)->format('Y-m-d') : '' }}
                                                @else
                                                    ❌
                                                @endif
                                            </td>

                                            <td>
                                                @if ($invoice->returned)
                                                    ✅
                                                    {{ $invoice->returned_date ? \Carbon\Carbon::parse($invoice->returned_date)->format('Y-m-d') : '' }}
                                                @else
                                                    ❌
                                                @endif
                                            </td>


                                            <td class="status-cell" data-invoice-id="{{ $invoice->id }}">
                                                <div class="current-status">
                                                    @if ($invoice->status == 0)
                                                        <span
                                                            class="status_badge badge bg-secondary p-2 px-3 rounded">Pending</span>
                                                    @elseif($invoice->status == 1)
                                                        <span class="status_badge badge bg-warning p-2 px-3 rounded">Out
                                                            for Delivery</span>
                                                    @elseif($invoice->status == 2)
                                                        <span
                                                            class="status_badge badge bg-danger p-2 px-3 rounded">Delivered</span>
                                                    @elseif($invoice->status == 3)
                                                        <span
                                                            class="status_badge badge bg-info p-2 px-3 rounded">undelivered</span>
                                                    @endif
                                                </div>

                                                <select class="form-select status-select d-none">
                                                    <option value="0" {{ $invoice->status == 0 ? 'selected' : '' }}>
                                                        Pending</option>
                                                    <option value="1" {{ $invoice->status == 1 ? 'selected' : '' }}>
                                                        Out for Delivery</option>
                                                    <option value="2" {{ $invoice->status == 2 ? 'selected' : '' }}>
                                                        Delivered</option>
                                                    <option value="3" {{ $invoice->status == 3 ? 'selected' : '' }}>
                                                        undelivered</option>
                                                </select>
                                            </td>
                                            @if (Gate::check('edit invoice') || Gate::check('delete invoice') || Gate::check('show invoice'))
                                                <td class="Action">
                                                    <span>
                                                        @php $invoiceID= Crypt::encrypt($invoice->id); @endphp

                                                        {{-- @can('copy invoice')
                                                            <div class="action-btn me-2">
                                                                <a href="#"
                                                                    id="{{ route('invoice.link.copy', [$invoiceID]) }}"
                                                                    class="mx-3 btn btn-sm align-items-center bg-secondary"
                                                                    onclick="copyToClipboard(this)" data-bs-toggle="tooltip"
                                                                    title="{{ __('Copy Invoice') }}"
                                                                    data-original-title="{{ __('Copy Invoice') }}"><i
                                                                        class="ti ti-link text-white"></i></a>
                                                            </div>
                                                        @endcan
                                                        @can('duplicate invoice')
                                                            <div class="action-btn me-2">
                                                                {!! Form::open([
                                                                    'method' => 'get',
                                                                    'route' => ['invoice.duplicate', $invoice->id],
                                                                    'id' => 'duplicate-form-' . $invoice->id,
                                                                ]) !!}

                                                                <a href="#"
                                                                    class="mx-3 btn btn-sm align-items-center bs-pass-para bg-primary"
                                                                    data-toggle="tooltip"
                                                                    data-original-title="{{ __('Duplicate') }}"
                                                                    data-bs-toggle="tooltip" title="Duplicate Invoice"
                                                                    data-original-title="{{ __('Delete') }}"
                                                                    data-confirm="You want to confirm this action. Press Yes to continue or Cancel to go back"
                                                                    data-confirm-yes="document.getElementById('duplicate-form-{{ $invoice->id }}').submit();">
                                                                    <i class="ti ti-copy text-white"></i>
                                                                    {!! Form::open([
                                                                        'method' => 'get',
                                                                        'route' => ['invoice.duplicate', $invoice->id],
                                                                        'id' => 'duplicate-form-' . $invoice->id,
                                                                    ]) !!}
                                                                    {!! Form::close() !!}
                                                                </a>
                                                            </div>
                                                        @endcan --}}
                                                        {{-- @can('show invoice')
                                                            <div class="action-btn me-2">
                                                                <a href="{{ route('invoice.show', \Crypt::encrypt($invoice->id)) }}"
                                                                    class="mx-3 btn btn-sm align-items-center bg-warning"
                                                                    data-bs-toggle="tooltip" title="Show "
                                                                    data-original-title="{{ __('Detail') }}">
                                                                    <i class="ti ti-eye text-white"></i>
                                                                </a>
                                                            </div>
                                                        @endcan --}}


                                                        @can('edit invoice')
                                                            <div class="action-btn me-2">
                                                                <a href="{{ route('invoice.edit', \Crypt::encrypt($invoice->id)) }}"
                                                                    class="mx-3 btn btn-sm align-items-center  bg-warning"
                                                                    data-bs-toggle="tooltip" title="Edit "
                                                                    data-original-title="{{ __('Edit') }}">
                                                                    <i class="ti ti-pencil text-white"></i>
                                                                </a>
                                                            </div>
                                                        @endcan
                                                        @can('delete invoice')
                                                            <div class="action-btn ">
                                                                {!! Form::open([
                                                                    'method' => 'DELETE',
                                                                    'route' => ['invoice.destroy', $invoice->id],
                                                                    'id' => 'delete-form-' . $invoice->id,
                                                                ]) !!}
                                                                <a href="#"
                                                                    class="mx-3 btn btn-sm align-items-center bs-pass-para bg-danger "
                                                                    data-bs-toggle="tooltip" title="{{ __('Delete') }}"
                                                                    data-original-title="{{ __('Delete') }}"
                                                                    data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                                                                    data-confirm-yes="document.getElementById('delete-form-{{ $invoice->id }}').submit();">
                                                                    <i class="ti ti-trash text-white"></i>
                                                                </a>
                                                                {!! Form::close() !!}
                                                            </div>
                                                        @endcan

                                                    </span>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>


                                <tfoot>
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th id="total_price_total"></th> <!-- عمود الاجمالي -->
                                        <th id="transferred_total"></th> <!-- عمود التحويل -->
                                        <th id="shipping_price_total"></th> <!-- عمود الشحن -->
                                        <th id="net_total"></th> <!-- عمود الصافي -->
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot>


                            </table>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">{{ __('Print Selected Invoices') }}</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
@endsection


@push('script-page')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


    <script>
        $(document).ready(function() {
            var table = $('.datatable').DataTable({
                "ordering": false,
                "dom": 'rtip',

                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    // دالة لتحويل النص إلى رقم صحيح أو صفر لو النص فاضي
                    var intVal = function(i) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ?
                            i : 0;
                    };

                    // حساب الإجمالي لكل عمود تريده (مثلاً الأعمدة 7 و 8 و 9 و 10)
                    var total_price = api
                        .column(7, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    var transferred = api
                        .column(8, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    var shipping_price = api
                        .column(9, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    var net = api
                        .column(10, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    // عرض النتائج في خلايا footer حسب الـ id اللي حددناهم في تذييل الجدول
                    $('#total_price_total').html(total_price.toFixed(2));
                    $('#transferred_total').html(transferred.toFixed(2));
                    $('#shipping_price_total').html(shipping_price.toFixed(2));
                    $('#net_total').html(net.toFixed(2));
                }


            });

            $('.dataTable thead tr:eq(1) th').each(function(i) {
                var input = $(this).find('input');
                if (input.length) {
                    input.on('keyup', function() {
                        table.column(i).search(this.value).draw();
                    });
                }
            });
        });
    </script>
@endpush

@push('script-page')
    <script>
        $(document).ready(function() {
            $('#invoiceCreateModal').on('show.bs.modal', function() {
                $('#invoiceCreateModalBody').html(
                    '<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>'
                );

                $.ajax({
                    url: "{{ route('invoice.create') }}",
                    type: "GET",
                    success: function(response) {
                        $('#invoiceCreateModalBody').html(response);
                    },
                    error: function(xhr) {
                        $('#invoiceCreateModalBody').html(
                            '<div class="alert alert-danger">{{ __('حدث خطأ أثناء تحميل الفورم.') }}</div>'
                        );
                    }
                });
            });
        });
    </script>


    <script>
        function submitBulkDelete(e) {
            e.preventDefault();

            var selectedIds = [];
            $('input[name="invoice_ids[]"]:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) {
                alert('برجاء اختيار فواتير أولاً');
                return;
            }

            if (confirm('هل أنت متأكد من حذف الفواتير المحددة؟')) {
                $('#bulk_invoice_ids').val(JSON.stringify(selectedIds));
                $('#bulkDeleteForm').submit();
            }
        }
    </script>
@endpush


@push('script-page')
    <script>
        document.getElementById('bulkStatusForm').addEventListener('submit', function(e) {
            const checkedBoxes = document.querySelectorAll('input[name="invoice_ids[]"]:checked');
            if (checkedBoxes.length === 0) {
                e.preventDefault();
                alert('يرجى اختيار فاتورة واحدة على الأقل.');
                return false;
            }

            let selectedIds = [];
            checkedBoxes.forEach(function(box) {
                selectedIds.push(box.value);
            });

            document.getElementById('bulk-status-invoice-ids').value = selectedIds.join(',');
        });
    </script>
@endpush


@push('script-page')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deliverySelect = document.getElementById('bulk-shipping-select');
            const bankAccountSelect = document.getElementById('bank_account_id');

            deliverySelect.addEventListener('change', function() {
                if (this.value === 'collected' || this.value === 'uncollected') {
                    bankAccountSelect.classList.remove('d-none');
                    bankAccountSelect.setAttribute('required', 'required');
                } else {
                    bankAccountSelect.classList.add('d-none');
                    bankAccountSelect.removeAttribute('required');
                    bankAccountSelect.value = '';
                }
            });
        });

        document.getElementById('bulkDeliveryStatusForm').addEventListener('submit', function(e) {
            // نجمع جميع الفواتير المتعلم عليها
            const checkedBoxes = document.querySelectorAll('input[name="invoice_ids[]"]:checked');
            if (checkedBoxes.length === 0) {
                e.preventDefault();
                alert('يرجى اختيار فاتورة واحدة على الأقل.');
                return false;
            }

            let selectedIds = [];
            checkedBoxes.forEach(function(box) {
                selectedIds.push(box.value);
            });

            // نحط القيم في الحقل المخفي
            document.getElementById('bulk-delivery-status-invoice-ids').value = selectedIds.join(',');

            // الفورم سيُرسل تلقائياً بعد هذه الخطوة
        });
    </script>
@endpush


@push('script-page')
    <script>
        document.getElementById('bulkShippingCompanyForm').addEventListener('submit', function(e) {
            // نجمع جميع الفواتير المتعلم عليها
            const checkedBoxes = document.querySelectorAll('input[name="invoice_ids[]"]:checked');
            if (checkedBoxes.length === 0) {
                e.preventDefault();
                alert('يرجى اختيار فاتورة واحدة على الأقل.');
                return false;
            }

            let selectedIds = [];
            checkedBoxes.forEach(function(box) {
                selectedIds.push(box.value);
            });

            // نحط القيم في الحقل المخفي
            document.getElementById('bulk-shipping-invoice-ids').value = selectedIds.join(',');

            // الفورم سيُرسل تلقائياً بعد هذه الخطوة
        });
    </script>
@endpush

@push('script-page')
    <script>
        function openAccountModal() {
            const selectedCheckboxes = document.querySelectorAll('.invoice-checkbox:checked');

            if (selectedCheckboxes.length === 0) {
                alert('يرجى اختيار فاتورة أولاً.');
                return;
            }

            if (selectedCheckboxes.length > 1) {
                alert('لا يمكنك اختيار أكثر من فاتورة واحدة.');
                return;
            }

            const invoiceId = selectedCheckboxes[0].value;
            document.getElementById('selected-invoice-id').value = invoiceId;

            const myModal = new bootstrap.Modal(document.getElementById('accountModal'));
            myModal.show();
        }
    </script>
@endpush

@push('script-page')
<script>
    $(document).ready(function() {
        // جعل خلية الحالة قابلة للنقر
        $('td.status-cell').on('click', function(e) {
            e.stopPropagation();
            
            const $cell = $(this);
            const $currentStatus = $cell.find('.current-status');
            const $statusSelect = $cell.find('.status-select');
            
            // إخفاء النص الحالي وإظهار القائمة المنسدلة
            $currentStatus.addClass('d-none');
            $statusSelect.removeClass('d-none').focus();
        });

        // تحديث الحالة عند تغيير القيمة
        $('.status-select').on('change', function() {
            const $select = $(this);
            const invoiceId = $select.closest('td').data('invoice-id');
            const newStatus = $select.val();
            
            $.ajax({
                url: "{{ route('invoice.updateStatus') }}",
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    invoice_id: invoiceId,
                    status: newStatus
                },
                success: function(response) {
                    if (response.success) {
                        // تحديث الواجهة
                        const $cell = $select.closest('td');
                        const $currentStatus = $cell.find('.current-status');
                        
                        // إخفاء القائمة المنسدلة
                        $select.addClass('d-none');
                        
                        // تحديث النص واللون
                        let badgeClass = '';
                        let statusText = '';
                        
                        switch(newStatus) {
                            case '0':
                                badgeClass = 'bg-secondary';
                                statusText = 'Pending';
                                break;
                            case '1':
                                badgeClass = 'bg-warning';
                                statusText = 'Out for Delivery';
                                break;
                            case '2':
                                badgeClass = 'bg-danger';
                                statusText = 'Delivered';
                                break;
                            case '3':
                                badgeClass = 'bg-info';
                                statusText = 'undelivered';
                                break;
                        }
                        
                        $currentStatus.html(
                            `<span class="status_badge badge ${badgeClass} p-2 px-3 rounded">${statusText}</span>`
                        ).removeClass('d-none');
                        
                        show_toastr('success', 'تم تحديث الحالة بنجاح', 'success');
                    }
                },
                error: function() {
                    show_toastr('error', 'حدث خطأ أثناء تحديث الحالة', 'error');
                }
            });
        });

        // إخفاء القائمة عند النقر خارجها
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.status-select').length) {
                $('.status-select').addClass('d-none');
                $('.current-status').removeClass('d-none');
            }
        });
    });
</script>
@endpush