<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ \App\Models\Setting::getValue('seo_meta_title', config('app.name', 'Vije Boutique Resort')) }}</title>
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon.png">
        <link rel="shortcut icon" href="/favicon.png">
        <meta name="description" content="{{ \App\Models\Setting::getValue('seo_meta_description', 'Vije Boutique Resort — Quiet Luxury Sanctuary in Ubud, Bali.') }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ \App\Models\Setting::getValue('seo_meta_title', 'Vije Boutique Resort') }}">
        <meta property="og:description" content="{{ \App\Models\Setting::getValue('seo_meta_description', 'Quiet Luxury Sanctuary in Ubud, Bali.') }}">
        @if(\App\Models\Setting::getValue('seo_og_image'))
        <meta property="og:image" content="{{ url(\App\Models\Setting::getValue('seo_og_image')) }}">
        @endif
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Hotel",
          "name": "Vije Boutique Resort",
          "url": "{{ config('app.url') }}",
          "telephone": "{{ \App\Models\Setting::getValue('geo_phone', '+62 361 000 000') }}",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "{{ \App\Models\Setting::getValue('geo_address', 'Ubud, Gianyar, Bali') }}",
            "addressCountry": "ID"
          },
          "geo": {
            "@type": "GeoCoordinates",
            "latitude": "{{ \App\Models\Setting::getValue('geo_latitude', '-8.5069') }}",
            "longitude": "{{ \App\Models\Setting::getValue('geo_longitude', '115.2625') }}"
          }
        }
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

        <!-- Google Tag Manager -->
        @if(config('services.gtm.container_id'))
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','{{ config('services.gtm.container_id') }}');</script>
        @else
        <script>window.dataLayer = window.dataLayer || [];</script>
        @endif
        <!-- End Google Tag Manager -->

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased bg-[#FAF8F5] text-[#1C2826]">
        @if(config('services.gtm.container_id'))
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('services.gtm.container_id') }}"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
        @endif
        @inertia
        @if (!request()->is('admin*'))
        <script
            src="https://static.alaric.id/widget-booking/widget.offers-popup.min.js"
            data-id="au-vbr-VBRH"
            data-book-btn="room:Book Now,spa:Buy Spa Now"
            data-book-btn-color="#a5724e"
            data-autoslide="disable"
            data-style="left: auto; right: 20px;"
            data-bottom="20px"
            data-bottom-mobile="30px"
            data-toggle-btn="room:Special Offers,spa:Spa Offers,transportation:Transportation Offers,merchandise:Merchandise Offers,fnb:FNB Offers,activity:Activity Offers,extras:Extras Offers"
            data-toggle-btn-color="#000000"
            data-stack-order="1101"
            data-map=":room,en:room,fr:room,zh:room,*dining*:fnb,*spa*:spa,*wellness*:spa,*:room"
        ></script>
        <script>
        (function () {
            var FALLBACK_IMG = '/images/hero/hero-2-private-pool.jpg';
            var MAX_RETRIES = 2;

            function attachImgRecovery(img) {
                if (!img || img.dataset.alxBound) return;
                img.dataset.alxBound = '1';

                var origSrc = img.getAttribute('src') || '';
                if (!origSrc || origSrc.indexOf(FALLBACK_IMG) !== -1) return;
                img.dataset.alxOrigSrc = origSrc;

                function handleFail() {
                    var retries = parseInt(img.dataset.alxRetries || '0', 10);
                    if (retries < MAX_RETRIES) {
                        var next = retries + 1;
                        img.dataset.alxRetries = String(next);
                        var sep = origSrc.indexOf('?') === -1 ? '?' : '&';
                        setTimeout(function () {
                            img.src = origSrc + sep + '_alx_retry=' + next + '&t=' + Date.now();
                        }, next * 800);
                    } else if (img.src.indexOf(FALLBACK_IMG) === -1) {
                        img.src = FALLBACK_IMG;
                    }
                }

                img.addEventListener('error', handleFail);
                if (img.complete && img.naturalWidth === 0) {
                    handleFail();
                }
            }

            function scanAlaricImages(root) {
                if (!root || !root.querySelectorAll) return;
                var imgs = root.querySelectorAll('.alx-ntf img');
                for (var i = 0; i < imgs.length; i++) {
                    attachImgRecovery(imgs[i]);
                }
            }

            var observer = new MutationObserver(function (mutations) {
                for (var i = 0; i < mutations.length; i++) {
                    var added = mutations[i].addedNodes;
                    for (var j = 0; j < added.length; j++) {
                        var node = added[j];
                        if (node.nodeType !== 1) continue;
                        if (node.matches && node.matches('.alx-ntf')) {
                            scanAlaricImages(document);
                        } else if (node.closest && node.closest('.alx-ntf')) {
                            if (node.tagName === 'IMG') attachImgRecovery(node);
                            else scanAlaricImages(document);
                        }
                    }
                }
            });

            if (document.body) {
                observer.observe(document.body, { childList: true, subtree: true });
                scanAlaricImages(document);
            }
        })();
        </script>
        @endif
    </body>
</html>
