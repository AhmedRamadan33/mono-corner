@extends('layouts.admin')
@section('page-title')
    {{ __('Invoice Edit') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('invoice.index') }}">{{ __('Invoice') }}</a></li>
    <li class="breadcrumb-item">{{ __('Invoice Edit') }}</li>
@endsection
@push('script-page')
    <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('js/jquery.repeater.min.js') }}"></script>
    <script>
        $(document).on('change', '#customer', function() {
            $('#customer_detail').removeClass('d-none');
            $('#customer_detail').addClass('d-block');
            $('#customer-box').removeClass('d-block');
            $('#customer-box').addClass('d-none');
            var id = $(this).val();
            var url = $(this).data('url');
            $.ajax({
                url: url,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': jQuery('#token').val()
                },
                data: {
                    'id': id
                },
                cache: false,
                success: function(data) {
                    if (data != '') {
                        $('#customer_detail').html(data);
                    } else {
                        $('#customer-box').removeClass('d-none');
                        $('#customer-box').addClass('d-block');
                        $('#customer_detail').removeClass('d-block');
                        $('#customer_detail').addClass('d-none');
                    }
                },

            });
        });

        $(document).on('click', '#remove', function() {
            $('#customer-box').removeClass('d-none');
            $('#customer-box').addClass('d-block');
            $('#customer_detail').removeClass('d-block');
            $('#customer_detail').addClass('d-none');
        })
    </script>
@endpush

@section('content')
    <div class="row">
        {{ Form::model($invoice, ['route' => ['invoice.update', $invoice->id], 'method' => 'PUT', 'class' => 'w-100', 'class' => 'needs-validation', 'novalidate']) }}
        <div class="col-12">
            <input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" id="customer-box">
                                {{ Form::label('customer_id', __('Customer'), ['class' => 'form-label']) }}<x-required></x-required>
                                {{ Form::select('customer_id', $customers, null, ['class' => 'form-control select ', 'id' => 'customer', 'data-url' => route('invoice.customer'), 'required' => 'required']) }}
                            </div>
                            <div id="customer_detail" class="d-none">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {{ Form::label('issue_date', __('Issue Date'), ['class' => 'form-label']) }}<x-required></x-required>
                                        <div class="form-icon-user">
                                            {{ Form::date('issue_date', null, ['class' => 'form-control', 'required' => 'required']) }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        {{ Form::label('ref_number', __('Ref Number'), ['class' => 'form-label']) }}
                                        <div class="form-icon-user">
                                            <span><i class="ti ti-joint"></i></span>
                                            {{ Form::text('ref_number', null, ['class' => 'form-control']) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <h5 class="mb-4">{{ __('الشحن & المنتجات') }}</h5>
            <button type="button" id="toggle-shipping-form"
                class="btn btn-success mb-3">{{ __('إضافة معلومات الشحن') }}</button>
            <button type="button" id="add-product-form" class="btn btn-primary mb-3">{{ __('إضافة منتج') }}</button>

            <div class="card repeater">
                <div class="card-body table-border-style mt-2">
                    <div class="table-responsive">
                        <table class="table mb-0 table-custom-style">
                            <thead>
                                <tr>
                                    <th>{{ __('Item') }}<x-required></x-required></th>
                                    <th>{{ __('Quantity') }}<x-required></x-required></th>
                                    <th>{{ __('Price') }}<x-required></x-required></th>
                                    <th>{{ __('Wholesale Price') }}<x-required></x-required></th>
                                    <th>{{ __('Discount') }}<x-required></x-required></th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody id="products-container">
                                @foreach ($invoice->items as $item)
                                    <tr>
                                        <td class="form-group" width="20%">
                                            {{ Form::text('items[' . $loop->index . '][item]', $item->item, ['class' => 'form-control item', 'required', 'placeholder' => __('Item')]) }}
                                        </td>
                                        <td>
                                            {{ Form::text('items[' . $loop->index . '][quantity]', $item->quantity, ['class' => 'form-control quantity', 'required' => 'required', 'placeholder' => __('Quantity'), 'disabled' => isset($item->shipping) && $item->shipping ? true : false]) }}
                                        </td>
                                        <td>
                                            <div class="fprice-input input-group search-form">
                                                {{ Form::text('items[' . $loop->index . '][price]', $item->price, ['class' => 'form-control price' . (isset($item->shipping) && $item->shipping ? ' shipping' : ''), 'required' => 'required', 'placeholder' => __('Price')]) }}
                                                <span
                                                    class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
                                            </div>
                                        <td>
                                            <div class="price-input input-group search-form">
                                                {{ Form::text('items[' . $loop->index . '][wholesale_price]', $item->wholesale_price, ['class' => 'form-control wholesale_price', 'required' => 'required', 'placeholder' => __('Wholesale Price')]) }}
                                                <span
                                                    class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
                                            </div>
                                        <td>
                                            <div class="price-input input-group search-form">
                                                {{ Form::text('items[' . $loop->index . '][discount]', $item->discount, ['class' => 'form-control discount', 'placeholder' => __('Discount')]) }}
                                                <span
                                                    class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
                                            </div>
                                        </td>
                                        <td><a href="#" class="ti ti-trash text-white btn btn-sm bg-danger"
                                                id="remove-product">حذف</a></td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <td colspan="3"></td>
                                    <td colspan="1"><strong>{{ __('Subtotal') }}
                                            ({{ \Auth::user()->currencySymbol() }})</strong></td>
                                    <td class="text-end subTotal">0.00</td>
                                    <td colspan="1"></td>
                                </tr>
                                <tr>
                                    <td colspan="3"></td>
                                    <td colspan="1"><strong>{{ __('Total Wholesale Price') }}
                                            ({{ \Auth::user()->currencySymbol() }})</strong></td>
                                    <td class="text-end totalWholesale">0.00</td>
                                    <td colspan="1"></td>
                                </tr>
                                <tr>
                                    <td colspan="3"></td>
                                    <td colspan="1"><strong>{{ __('Total Discount') }}
                                            ({{ \Auth::user()->currencySymbol() }})</strong></td>
                                    <td class="text-end totalDiscount">0.00</td>
                                    <td colspan="1"></td>
                                </tr>
                                <tr>
                                    <td colspan="3"></td>
                                    <td colspan="1"><strong>{{ __('Shipping Cost') }}
                                            ({{ \Auth::user()->currencySymbol() }})</strong></td>
                                    <td class="text-end totalShipping">0.00</td>
                                    <td colspan="1"></td>
                                </tr>
                                <tr>
                                    <td colspan="3"></td>
                                    <td colspan="1"><strong>{{ __('Profit') }}
                                            ({{ \Auth::user()->currencySymbol() }})</strong></td>
                                    <td class="text-end totalProfit">0.00</td>
                                    <td colspan="1"></td>
                                </tr>
                                <tr>
                                    <td colspan="3"></td>
                                    <td colspan="1" class="blue-text"><strong>{{ __('Total Amount') }}
                                            ({{ \Auth::user()->currencySymbol() }})</strong></td>
                                    <td class="text-end totalAmount blue-text">0.00</td>
                                    <td colspan="1"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <input type="button" value="{{ __('Cancel') }}" onclick="location.href = '{{ route('invoice.index') }}';"
                class="btn btn-secondary me-2">
            <input type="submit" value="{{ __('Create') }}" class="btn btn-primary">
        </div>
        {{ Form::close() }}
    </div>
@endsection

@push('script-page')
   <script type="text/template" id="service-template">
    <tr id="shipping-form">
        <td  width="20%"  class="pt-0">
            {{ Form::select('items[][item]', $product_services, '', ['class' => 'form-control select2 item','id'=>'select2', 'data-url' => route('invoice.product'), 'required' => 'required']) }}
        </td>
         <td>
            {{ Form::text('items[][quantity]', '1', ['class' => 'form-control quantity', 'required' => 'required', 'placeholder' => __('Quantity'), 'readonly' => true]) }}
        </td>
        <td>
            <div class="price-input input-group search-form">
                {{ Form::text('items[][price]', '', ['class' => 'form-control price shipping', 'required' => 'required', 'placeholder' => __('Price')]) }}
                <span class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
            </div>
        </td>
        <td>
            <div class="price-input input-group search-form">
                {{ Form::text('items[][wholesale_price]', '', ['class' => 'form-control wholesale_price', 'required' => 'required', 'placeholder' => __('Wholesale Price')]) }}
                <span class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
            </div>
        </td>
        <td>
            <div class="price-input input-group search-form">
                {{ Form::text('items[][discount]', '', ['class' => 'form-control discount', 'placeholder' => __('Discount')]) }}
                <span class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
            </div>
        </td>
        
        <td><a href="#" class="ti ti-trash text-white btn btn-sm bg-danger remove-shipping">حذف</a></td>
    </tr>
</script>

@endpush

@push('script-page')
    <script type="text/template" id="product-template">
    <tr>
        <td class="form-group" width="20%">{{ Form::text('items[][item]', '', ['class' => 'form-control item', 'required', 'placeholder' => __('Item')]) }}</td>
        <td>
            {{ Form::text('items[][quantity]', '', ['class' => 'form-control quantity', 'required' => 'required', 'placeholder' => __('Quantity')]) }}
        </td>
        <td>
            <div class="fprice-input input-group search-form">
                {{ Form::text('items[][price]', '', ['class' => 'form-control price', 'required' => 'required', 'placeholder' => __('Price')]) }}
                <span class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
            </div>
        <td>
            <div class="price-input input-group search-form">
                {{ Form::text('items[][wholesale_price]', '', ['class' => 'form-control wholesale_price', 'required' => 'required', 'placeholder' => __('Wholesale Price')]) }}
                <span class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
            </div>
        <td>
            <div class="price-input input-group search-form">
                {{ Form::text('items[][discount]', '', ['class' => 'form-control discount', 'placeholder' => __('Discount')]) }}
                <span class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
            </div>
        </td>        
        <td><a href="#" class="ti ti-trash text-white btn btn-sm bg-danger" id="remove-product">حذف</a></td>
    </tr>
</script>
    <script>
        $(document).ready(function() {
            let productIndex = 0;

            function updateTotals() {
                let totalPrice = 0,
                    totalWholesale = 0,
                    totalDiscount = 0,
                    totalAmount = 0,
                    totalShipping = 0;

                $('tr').each(function() {
                    let price = parseFloat($(this).find('.price').val()) || 0;
                    let quantity = parseFloat($(this).find('.quantity').val()) || 1;
                    let wholesalePrice = parseFloat($(this).find('.wholesale_price').val()) || 0;
                    let shipping = parseFloat($(this).find('.shipping').val()) || 0;
                    let discount = parseFloat($(this).find('.discount').val()) || 0;

                    let amount = price * quantity - discount;
                    $(this).find('.amount').text(amount.toFixed(2));

                    totalPrice += price * quantity;
                    totalWholesale += wholesalePrice;
                    totalDiscount += discount;
                    totalAmount += amount;
                    totalShipping += shipping;
                });

                let profit = totalPrice - totalWholesale;

                $('.subTotal').text(totalPrice.toFixed(2));
                $('.totalWholesale').text(totalWholesale.toFixed(2));
                $('.totalDiscount').text(totalDiscount.toFixed(2));
                $('.totalProfit').text(profit.toFixed(2));
                $('.totalShipping').text(totalShipping.toFixed(2));
                $('.totalAmount').text(totalAmount.toFixed(2));
            }

            $('#toggle-shipping-form').on('click', function() {
                if ($('#shipping-form').length === 0) {
                    let template = $('#service-template').html();
                    template = template.replace(/items\[\]/g, `items[${productIndex}]`);
                    $('#products-container').append(template);
                    productIndex++;
                }
                updateTotals();
            });

            $('#add-product-form').on('click', function() {
                let template = $('#product-template').html();
                template = template.replace(/items\[\]/g, `items[${productIndex}]`);
                $('#products-container').append(template);
                productIndex++;
                updateTotals();
            });

            $(document).on('click', '.remove-shipping', function(e) {
                e.preventDefault();
                $('#shipping-form').remove();
                updateTotals();
            });

            $(document).on('click', '#remove-product', function(e) {
                e.preventDefault();
                $(this).closest('tr').remove();
                updateTotals();
            });


            $(document).on('keyup change', '.price, .discount, .wholesale_price, .quantity', function() {
                console.log("change")
                updateTotals();
            });

            $(document).on('change', '.select2', function() {
                let product_id = $(this).val();
                let url = "{{ route('invoice.product') }}";

                $.ajax({
                    url: url,
                    type: 'post',
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: product_id
                    },
                    success: function(response) {
                        let product = JSON.parse(response).product;

                        $('#shipping-form .price').val(product.sale_price);
                        $('#shipping-form .wholesale_price').val(product.purchase_price);
                        updateTotals();
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });
            updateTotals();

        });
    </script>
@endpush
