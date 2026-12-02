@props(['name', 'label', 'type' => 'text', 'id' => null, 'showErrors' => true, 'help' => null])
@php
    $id ??= $name;
    $messages = $showErrors ? $errors->get($name) : [];
@endphp
<div class="field">
    <label for="{{ $id }}">{{ $label }}</label>
    <input {{ $attributes->class('form-control') }} id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @if($type !== 'password') value="{{ $showErrors ? old($name) : '' }}" @endif
        @if($messages) aria-invalid="true" @endif
        @if($messages || $help) aria-describedby="{{ trim(($help ? $id.'-help ' : '').($messages ? $id.'-error' : '')) }}" @endif>
    @if($help)<div class="form-help" id="{{ $id }}-help">{{ $help }}</div>@endif
    @if($messages)
        <ul class="auth-field-errors" id="{{ $id }}-error" role="alert">
            @foreach($messages as $message)<li>{{ $message }}</li>@endforeach
        </ul>
    @endif
</div>
