@extends('layouts.admin')

@section('page-title')
    {{ __('الموردين') }}
@endsection

@push('script-page')
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('الموردين') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="d-flex justify-content-end mb-3">
                <a href="#" class="btn btn-sm btn-primary" data-url="{{ route('suppliers.create') }}"
                    data-ajax-popup="true" data-size="lg" data-title="{{ __('إضافة مورد جديد') }}">
                    <i class="ti ti-plus"></i> {{ __('إضافة مورد') }}
                </a>
            </div>

            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('الاسم') }}</th>
                                    <th>{{ __('رقم التليفون') }}</th>
                                    <th>{{ __('العنوان') }}</th>
                                    {{-- <th>{{ __('الرصيد') }}</th> --}}
                                    <th>{{ __('الإجراءات') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($suppliers as $supplier)
                                    <tr>
                                        <td>{{ $supplier->name }}</td>
                                        <td>{{ $supplier->phone }}</td>
                                        <td>{{ $supplier->address }}</td>
                                        {{-- <td>{{ number_format($supplier->balance, 2) }} جنيه</td> --}}
                                        <td class="Action">
                                            <div class="d-flex">
                                                <a href="#" class="mx-2 btn btn-sm bg-info text-white"
                                                    data-url="{{ route('suppliers.edit', $supplier->id) }}"
                                                    data-ajax-popup="true" data-size="lg" data-bs-toggle="tooltip"
                                                    title="{{ __('تعديل') }}" data-title="{{ __('تعديل المورد') }}">
                                                    <i class="ti ti-pencil"></i>
                                                </a>

                                                {!! Form::open([
                                                    'method' => 'DELETE',
                                                    'route' => ['suppliers.destroy', $supplier->id],
                                                    'id' => 'delete-form-' . $supplier->id,
                                                ]) !!}
                                                <button type="submit" class="mx-2 btn btn-sm bg-danger text-white"
                                                    data-bs-toggle="tooltip" title="{{ __('حذف') }}"
                                                    onclick="return confirm('{{ __('هل أنت متأكد من حذف هذا المورد؟') }}');">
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
