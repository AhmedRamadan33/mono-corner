<div class="{{ $divClass }}">
    <div class="form-group">
        {{Form::label($name,$label,['class'=>'form-label'])}}@if($required)<x-required></x-required> @endif
        {{Form::text($name,$value,array('class'=>$class,'placeholder'=>$placeholder,'id'=>$id,'required'=>$required))}}
        <!--<div class=" text-xs text-danger">-->
        <!--    {{ __('Please use with country code. (ex. +91)') }}-->
        <!--</div>-->
    </div>
</div>
