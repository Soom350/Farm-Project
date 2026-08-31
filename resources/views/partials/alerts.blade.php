@if(session('info') || session('status'))
    <div class="alert">
        <div class="alert__title">{{ __('site.common.info') }}</div>
        <div>{{ session('info') ?: session('status') }}</div>
    </div>
@endif
@if($errors->any())
    <div class="alert alert--error" role="alert">
        <ul class="alert__list">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
