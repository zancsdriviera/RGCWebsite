<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Riviera Golf Club')</title>

    <!-- Global CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('public/favicon.png') }}">

    <link href="{{ asset('css/m_body.css') }}" rel="stylesheet">
    <link href="{{ asset('css/footer.css') }}" rel="stylesheet">
    <link href="{{ asset('css/header.css') }}?v={{ filemtime(public_path('css/header.css')) }}" rel="stylesheet">
    <link href="{{ asset('css/fonts.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">

    @stack('styles') {{-- Page-specific CSS --}}

    <style>
        body {
            display: flex;
            flex-direction: column;
        }

        main.m_body {
            flex: 1;
            /* pushes footer down */
        }

        .lang-box {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 120px;
            z-index: 99999;
            background: #ffffff;
            border-radius: 8px;
            padding: 6px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }

        /* Completely hide Google Translate banner */
        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        iframe.goog-te-menu-frame.skiptranslate {
            display: none !important;
        }
    </style>

</head>

<body class="@yield('body_class')">
    <div id="google_translate_element" style="display:none;"></div>
    {{-- Header --}}
    @include('partials.header')
    <!-- Desktop Floating Language Selector -->
    <div id="language-switcher" class="lang-box d-none d-lg-block">
        <div class="dropdown lang-picker">
            <button class="btn btn-light dropdown-toggle lang-picker-toggle" type="button" data-bs-toggle="dropdown"
                aria-expanded="false">

                <img class="lang-flag" src="https://flagcdn.com/gb.svg" alt="" width="28" height="20"
                    loading="eager" decoding="async">
                <span class="lang-picker-label">English</span>
            </button>

            <div class="dropdown-menu dropdown-menu-end">
                <button type="button" class="dropdown-item lang-picker-option" data-lang="en" data-label="English">
                    <img class="lang-flag" src="https://flagcdn.com/gb.svg" alt="" width="28" height="20"
                        loading="eager" decoding="async">
                    English
                </button>

                <button type="button" class="dropdown-item lang-picker-option" data-lang="ja" data-label="日本語">
                    <img class="lang-flag" src="https://flagcdn.com/jp.svg" alt="" width="28" height="20"
                        loading="eager" decoding="async">
                    日本語
                </button>

                <button type="button" class="dropdown-item lang-picker-option" data-lang="ko" data-label="한국어">
                    <img class="lang-flag" src="https://flagcdn.com/kr.svg" alt="" width="28" height="20"
                        loading="eager" decoding="async">
                    한국어
                </button>
            </div>
        </div>

        <!-- Hidden select used by Google Translate -->
        <select id="lang-select" class="lang-select d-none">
            <option value="en">English</option>
            <option value="ja">日本語</option>
            <option value="ko">한국어</option>
        </select>
    </div>

    {{-- Main content --}}
    <main class="m_body">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    @include('partials.chatbot')

    <!-- Global JS -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>

    <script src="{{ asset('js/chatbot.js') }}"></script>

    @stack('scripts') {{-- Page-specific JS --}}

    <script>
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'en,ja,ko',
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>

    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <script>
        function changeLanguage(lang) {
            let translateCombo = document.querySelector(".goog-te-combo");
            if (translateCombo) {
                translateCombo.value = lang;
                translateCombo.dispatchEvent(new Event("change"));
            }
        }

        document.querySelectorAll(".lang-select").forEach(function(select) {
            select.addEventListener("change", function() {
                changeLanguage(this.value);
            });
        });
        // Custom language selector with actual flag images
        document.querySelectorAll(".lang-picker-option").forEach(function(option) {

            option.addEventListener("click", function() {

                const selectedLang = this.dataset.lang;

                // Update both hidden language selectors
                document.querySelectorAll(".lang-select").forEach(function(select) {
                    select.value = selectedLang;
                });

                // Trigger Google Translate once
                const languageSelect = document.querySelector(".lang-select");

                if (languageSelect) {
                    languageSelect.dispatchEvent(new Event("change", {
                        bubbles: true
                    }));
                }

                // Update the visible language selection on desktop and mobile
                document.querySelectorAll(".lang-picker").forEach(function(picker) {

                    const selectedOption = picker.querySelector(
                        `.lang-picker-option[data-lang="${selectedLang}"]`
                    );

                    if (!selectedOption) return;

                    const selectedFlag = selectedOption.querySelector("img");
                    const currentFlag = picker.querySelector(".lang-flag");
                    const currentLabel = picker.querySelector(".lang-picker-label");

                    if (selectedFlag && currentFlag) {
                        currentFlag.src = selectedFlag.src;
                    }

                    if (currentLabel) {
                        currentLabel.textContent = selectedOption.dataset.label;
                    }
                });
            });
        });
    </script>

</body>

</html>
