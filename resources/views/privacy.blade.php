{{-- The privacy policy, in resources/views/privacy/{locale}. On a route of aguet's own, in Kami's `kami` group: no session, so no cookie, as the text says. --}}
@php
    $locale = app()->getLocale();
    $urls = ['fr' => route('privacy'), 'en' => route('privacy.en')];
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-kami::seo :title="__('site.privacy.title')" :description="__('site.privacy.description')" />
    <link rel="canonical" href="{{ $urls[$locale] }}">
    @foreach ($urls as $code => $url)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ $url }}">
    @endforeach
    @vite(['resources/css/app.css'])
</head>
<body data-density="comfortable" data-fx="subtle">
    {{-- The layout's own script, byte for byte: Kami's CSP allows it by its hash. --}}
    <script>try{var t=localStorage.getItem('theme');if(t)document.body.dataset.theme=t;}catch(e){}</script>
    <main class="section">
        <div class="wrap legal">
            <p class="cmd"><span class="prompt" aria-hidden="true">steve@aguet ~ %</span> <span class="arg">cat privacy.md</span></p>
            <h1>{{ __('site.privacy.title') }}</h1>
            @include("privacy.{$locale}")
            <p class="legal-nav">
                <a href="{{ $locale === 'en' ? url('/en') : url('/') }}">{{ __('site.privacy.back') }}</a>
                @foreach (Arr::except($urls, $locale) as $code => $url)
                    <a href="{{ $url }}" hreflang="{{ $code }}" lang="{{ $code }}">{{ __('site.privacy.switch', [], $code) }}</a>
                @endforeach
            </p>
        </div>
    </main>
</body>
</html>
