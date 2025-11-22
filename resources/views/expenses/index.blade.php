@extends('layouts.admin')

@section('page-title')
    {{__('المصروفات')}}
@endsection

@push('script-page')
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('المصروفات') }}</li>
@endsection

@section('action-btn')
    <div class="float-end">
        <a href="#" data-size="lg" data-url="{{ route('custom-expense.create') }}" data-ajax-popup="true" 
           data-bs-toggle="tooltip" data-title="{{__('إضافة مصروف جديد')}}" 
           class="btn btn-sm btn-primary">
            <i class="ti ti-plus"></i> {{ __('إضافة مصروف') }}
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
                                    <th>{{__('Name')}}</th>
                                    <th>{{__('المبلغ')}}</th>
                                    <th>{{__('الحساب البنكى')}}</th>
                                    <th>{{__('التاريخ')}}</th>
                                    <th>{{__('الإجراءات')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->name }}</td>
                                        <td>{{ number_format($expense->amount, 2) }} جنيه</td>
                                        <td>{{ $expense->account->holder_name}} </td>
                                        <td>{{ $expense->date }}</td>
                                        <td class="Action">
                                            <div class="d-flex">
                                                <a href="#" class="mx-2 btn btn-sm bg-info text-white"
                                                   data-url="{{ route('custom-expense.edit', $expense->id) }}" 
                                                   data-ajax-popup="true" data-size="lg" 
                                                   data-bs-toggle="tooltip" title="{{__('تعديل المصروف')}}" 
                                                   data-title="{{__('تعديل المصروف')}}">
                                                    <i class="ti ti-pencil"></i>
                                                </a>

                                                {!! Form::open(['method' => 'DELETE', 'route' => ['custom-expense.destroy', $expense->id], 'id' => 'delete-form-'.$expense->id]) !!}
                                                    <button type="submit" class="mx-2 btn btn-sm bg-danger text-white" 
                                                            data-bs-toggle="tooltip" title="{{__('حذف المصروف')}}" 
                                                            onclick="return confirm('{{__('هل أنت متأكد من حذف هذا المصروف؟')}}');">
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
