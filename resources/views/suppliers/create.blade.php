{{ Form::open(['route' => 'suppliers.store', 'enctype' => 'multipart/form-data', 'class' => 'needs-validation', 'novalidate']) }}
<div class="modal-body">
    <div class="row">

        <!-- اسم المورد -->
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('name', __('اسم المورد'), ['class' => 'form-label']) }}<x-required></x-required>
                {{ Form::text('name', null, ['class' => 'form-control', 'required' => 'required', 'placeholder' => __('ادخل اسم المورد')]) }}
            </div>
        </div>

        <!-- رقم التليفون -->
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('phone', __('رقم التليفون'), ['class' => 'form-label']) }}
                {{ Form::text('phone', null, ['class' => 'form-control', 'placeholder' => __('ادخل رقم التليفون')]) }}
            </div>
        </div>

        <!-- العنوان -->
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('address', __('العنوان'), ['class' => 'form-label']) }}
                {{ Form::text('address', null, ['class' => 'form-control', 'placeholder' => __('ادخل العنوان')]) }}
            </div>
        </div>

        <!-- الرصيد (المبلغ) -->
        {{-- <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('balance', __('الرصيد'), ['class' => 'form-label']) }}
                {{ Form::number('balance', 0, ['class' => 'form-control', 'step' => '0.01', 'placeholder' => __('ادخل الرصيد')]) }}
            </div>
        </div> --}}

    </div>
</div>

<!-- أزرار الحفظ والإلغاء -->
<div class="modal-footer">
    <input type="button" value="{{ __('إلغاء') }}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('حفظ') }}" class="btn btn-primary">
</div>
{{ Form::close() }}
