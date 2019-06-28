@env('production')

{{-- Google Tag Manager --}}
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-134743153-1"></script>

{{-- HotJar Tracking --}}
<script async src="https://static.hotjar.com/c/hotjar-1338066.js?sv=6"></script>

@endenv

<script>
    // Google Tag Manager
    window.gtag = window.gtag || function () {
        (window.dataLayer = window.dataLayer || []).push(arguments);
    };
    window.gtag('js', new Date);
    window.gtag('config', 'UA-134743153-1');

    // HotJar Tracking
    window.hj = window.hj || function () {
        (window.hj.q = window.hj.q || []).push(arguments)
    };
    window._hjSettings = { hjid: 1338066, hjsv: 6 };
</script>
