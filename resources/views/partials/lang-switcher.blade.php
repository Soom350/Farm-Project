@php $currentLang = $currentLang ?? app()->getLocale(); @endphp
<div class="lang-switch" role="group" aria-label="{{ __('lang.switch_label') }}">
    <a class="lang-switch__btn{{ $currentLang === 'fr' ? ' is-active' : '' }}" href="{{ route('lang.switch', ['lang' => 'fr', 'next' => request()->getRequestUri()]) }}" hreflang="fr" lang="fr" @if($currentLang === 'fr') aria-current="true" @endif>FR</a>
    <a class="lang-switch__btn{{ $currentLang === 'en' ? ' is-active' : '' }}" href="{{ route('lang.switch', ['lang' => 'en', 'next' => request()->getRequestUri()]) }}" hreflang="en" lang="en" @if($currentLang === 'en') aria-current="true" @endif>EN</a>
</div>
