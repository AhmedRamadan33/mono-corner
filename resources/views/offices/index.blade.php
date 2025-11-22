@extends('layouts.admin')

@section('page-title')
    {{ __('المشتريات') }}
@endsection

@push('script-page')
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('المشتريات') }}</li>
@endsection

@section('action-btn')
    <div class="float-end">
        <a href="#" data-size="lg" data-url="{{ route('offices.create') }}" data-ajax-popup="true"
            data-bs-toggle="tooltip" data-title="{{ __('إضافة') }}" class="btn btn-sm btn-primary">
            <i class="ti ti-plus"></i> {{ __('إضافة') }}
        </a>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('المكتب') }}</th>
                                    <th>{{ __('رقم التليفون') }}</th>
                                    <th>{{ __('العنوان') }}</th>
                                    <th>{{ __('الحساب البنكى') }}</th>
                                    <th>{{ __('المبلغ') }}</th>
                                    <th>{{ __('المتبقى') }}</th>
                                    <th>{{ __('التاريخ') }}</th>
                                    <th>{{ __('الإجراءات') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($offices as $office)
                                    <tr>
                                        <td>{{ $office->supplier->name }}</td>
                                        <td>{{ $office->supplier->phone }}</td>
                                        <td>{{ $office->supplier->address }}</td>
                                        <td>{{ $office->account->holder_name }} </td>
                                        <td>{{ number_format($office->amount, 2) }} جنيه</td>
                                        <td> 0 </td>
                                        <td>{{ $office->date }}</td>
                                        <td class="Action">
                                            <div class="d-flex">
                                                <a href="#" class="mx-2 btn btn-sm bg-info text-white"
                                                    data-url="{{ route('offices.edit', $office->id) }}"
                                                    data-ajax-popup="true" data-size="lg" data-bs-toggle="tooltip"
                                                    title="{{ __('تعديل ') }}" data-title="{{ __('تعديل ') }}">
                                                    <i class="ti ti-pencil"></i>
                                                </a>

                                                {!! Form::open([
                                                    'method' => 'DELETE',
                                                    'route' => ['offices.destroy', $office->id],
                                                    'id' => 'delete-form-' . $office->id,
                                                ]) !!}
                                                <button type="submit" class="mx-2 btn btn-sm bg-danger text-white"
                                                    data-bs-toggle="tooltip" title="{{ __('حذف ') }}"
                                                    onclick="return confirm('{{ __('هل أنت متأكد من حذف هذا ؟') }}');">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                                {!! Form::close() !!}
                                            </div>
                                        </td>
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


<Script>
$(document).on('click', '[data-ajax-popup="true"]', function (e) {
    e.preventDefault();
    var title = $(this).attr('data-title');
    var size = $(this).attr('data-size') ?? 'md';
    var url = $(this).attr('data-url');

    // فتح المودال
    $("#commonModal .modal-dialog").removeClass('modal-sm modal-md modal-lg').addClass('modal-' + size);
    $("#commonModal").modal('show');

    // تحميل البيانات عبر AJAX
    $.ajax({
        url: url,
        success: function (data) {
            $('#commonModalBody').html(data);
            $('#commonModal .modal-title').html(title);
        },
        error: function (xhr) {
            $('#commonModalBody').html('<div class="text-danger p-4">حدث خطأ أثناء تحميل النموذج</div>');
        }
    });
});
</Script>

