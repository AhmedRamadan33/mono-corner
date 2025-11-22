@extends('layouts.admin')
@section('content')
    <div class="container">
        <h3 class="mb-4">📋 سجل النشاطات</h3>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>المستخدم</th>
                    <th>العملية</th>
                    <th>العنصر</th>
                    <th>الوصف</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>{{ optional($log->user)->name ?? 'غير معروف' }}</td>
                        <td>
                            <span
                                class="badge bg-{{ $log->action == 'created' ? 'success' : ($log->action == 'updated' ? 'warning' : 'danger') }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td>{{ class_basename($log->model_type) }}#{{ $log->model_id }}</td>
                        <td>{{ $log->description }}</td>

                        <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">لا يوجد بيانات</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $logs->links() }}
    </div>
@endsection
