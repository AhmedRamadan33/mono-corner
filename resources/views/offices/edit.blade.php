{{ Form::model($office, ['route' => ['offices.update', $office->id], 'method' => 'PUT', 'class' => 'needs-validation', 'novalidate']) }}
<div class="modal-body">
    <div class="row">

          <!-- حقل اختيار المورد -->
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('supplier_id', __('المورد'), ['class' => 'form-label']) }}<x-required></x-required>
                {{ Form::select('supplier_id', $suppliers, $office->supplier_id, ['class' => 'form-control', 'required', 'placeholder' => 'اختر المورد']) }}
            </div>
        </div>
        
        <!-- حقل العنوان -->
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}<x-required></x-required>
                {{ Form::text('name', null, ['class' => 'form-control', 'required' => 'required', 'placeholder' => __('Enter Name')]) }}
            </div>
        </div>

        <!-- حقل المبلغ -->
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('amount', __('Amount'), ['class' => 'form-label']) }}<x-required></x-required>
                {{ Form::number('amount', null, ['class' => 'form-control', 'required' => 'required', 'step' => '0.01', 'placeholder' => __('Enter Amount')]) }}
            </div>
        </div>

        <!-- حقل التاريخ -->
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('date', __('Date'), ['class' => 'form-label']) }}<x-required></x-required>
                {{ Form::date('date', $office->date ?? \Carbon\Carbon::now()->format('Y-m-d'), ['class' => 'form-control', 'required' => 'required']) }}
            </div>
        </div>

        <!-- حقل الحساب البنكي -->
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('bank_account_id', __('الحساب البنكي'), ['class' => 'form-label']) }}<x-required></x-required>
                {{ Form::select('bank_account_id', $bank_accounts, null, ['class' => 'form-control', 'required' => 'required', 'placeholder' => 'اختر الحساب']) }}
            </div>
        </div>


        <!-- حقل الوصف -->
        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'), ['class' => 'form-label']) }}
            {!! Form::textarea('description', null, [
                'class' => 'form-control',
                'rows' => '2',
                'placeholder' => __('Enter Description'),
            ]) !!}
        </div>
    </div>
</div>

<!-- أزرار الحفظ والإلغاء -->
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Update') }}" class="btn btn-primary">
</div>
{{ Form::close() }}
