<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Stokvelwealthpartners') }} - Empowering Stokvels</title>

    <meta name="title" content="Stokvelwealthpartners - Empowering Stokvels, Building Wealth Together">
    <meta name="description" content="Community-driven microfinance platform for stokvels in Lesotho. Access affordable loans, digital savings, group insurance, and financial services designed for real lives.">
    <meta name="keywords" content="stokvel finance, microfinance Lesotho, group lending, savings groups, community finance, bailout fund, grocery vouchers, financial literacy, digital banking Lesotho">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Stokvelwealthpartners">
    <meta name="language" content="English">

    <!-- Social Media Meta Tags -->
    <meta property="og:title" content="Stokvelwealthpartners - Empowering Stokvels, Building Wealth Together">
    <meta property="og:description" content="Lesotho's leading microfinance platform supporting stokvels with loans, insurance, savings, and financial empowerment.">
    <meta property="og:image" content="{{ asset('/img/logos/logo.webp') }}">
    <meta property="og:url" content="https://stokvelwealthpartners.com">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Stokvelwealthpartners - Community Microfinance">
    <meta name="twitter:description" content="Empowering stokvels and communities with accessible financial services in Lesotho.">
    <meta name="twitter:image" content="{{ asset('/img/logos/logo.webp') }}">

    <link rel="canonical" content="https://stokvelwealthpartners.com">
    <link rel="shortcut icon" href="{{ asset('/img/logos/logo.webp') }}" type="image/x-icon" />


    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @livewireStyles
</head>

<body>

    <header
        x-data="{ open: false }"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        class="w-full flex justify-center bg-white sticky top-0 z-50">
        <div class="w-full px-5 lg:px-16 py-4 border border-gray-100 shadow flex items-center justify-between lg:space-x-12">
            <a href="{{route('index')}}" class="flex items-center">
                <img src="/img/logos/logo.webp" class="h-10  lg:h-10" alt="">
                <span class="ml-2 font-extrabold text-primaryColor text-2xl">SWP</span>
            </a>

            <div class="hidden lg:flex items-center space-x-12">
                <a href="{{route('about')}}" class="font-medium hover:text-primaryColor text-md tracking-wide  ">About Us</a>

                <a href="{{route('marketplace')}}" class="font-medium hover:text-primaryColor text-md tracking-wide text-primaryColor font-semibold">Marketplace</a>

                <a href="{{route('faqs')}}" class="font-medium hover:text-primaryColor text-md tracking-wide  ">FAQs</a>

                <a href="{{route('blog')}}" class="font-medium hover:text-primaryColor text-md tracking-wide  ">Blog</a>
            </div>

            <div class="hidden lg:flex items-center lg:space-x-4">
                <a href="{{route('contact_us')}}" class="bg-secondaryColor focus:opacity-80 text-white text-sm lg:text-md tracking-wide flex items-center py-1.5 lg:py-2 px-3 lg:px-6 rounded-lg font-semibold hover:bg-opacity-90 transition-all">
                    Contact Us
                    <svg class="w-4 ml-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>

                <a href="https://app.stokvelwealthpartners.com/register" class="bg-primaryColor text-white text-sm lg:text-md tracking-wide flex items-center py-1.5 lg:py-2 px-3 lg:px-6 rounded-lg font-semibold hover:bg-primaryDark transition-all">
                    Register Now
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="w-4 ml-2" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
                    </svg>
                </a>
            </div>

            <div class="relative lg:hidden ">
                <button @click="open = !open" class=" inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div
                    x-show="open"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="transform opacity-0 scale-95"
                    x-transition:enter-end="transform opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100"
                    x-transition:leave-end="transform opacity-0 scale-95"
                    @click.away="open = false"
                    class="fixed inset-0 z-50 bg-white lg:hidden shadow-lg">
                    <div class="w-full flex justify-end py-4 px-3">
                        <button @click="open = !open" class="">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-gray-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="flex flex-col items-center justify-center mt-24">
                        <a href="{{route('about')}}" class="block py-2 px-4 text-gray-800 hover:bg-gray-100">About Us</a>
                        <a href="{{route('marketplace')}}" class="block py-2 px-4 text-primaryColor font-semibold hover:bg-gray-100">Marketplace</a>
                        <a href="{{route('faqs')}}" class="block py-2 px-4 text-gray-800 hover:bg-gray-100">FAQs</a>
                        <a href="{{route('contact_us')}}" class="block py-2 px-4 text-gray-800 hover:bg-gray-100">Contact Us</a>
                        <a href="{{route('blog')}}" class="block py-2 px-4 text-gray-800 hover:bg-gray-100">Blog</a>
                        <a href="https://app.stokvelwealthpartners.com/register" class="block py-2 px-4 bg-primaryColor text-white rounded-lg mt-4">Register Now</a>
                    </div>

                </div>
            </div>
        </div>
    </header>

    <div class="font-sans text-gray-900 antialiased">
        {{ $slot }}
    </div>

    <!-- Footer - Modern & Aesthetic -->
    <footer class="bg-gradient-to-br from-primaryColor via-primaryDark to-gray-900 text-white">
        <div class="mx-auto w-full max-w-screen-xl py-12 lg:py-16 px-6 lg:px-16">

            <!-- Main Footer Content -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">

                <!-- Company Info - Column 1 -->
                <div class="space-y-6">
                    <a href="/" class="flex items-center group">
                        <img src="/img/logos/logo.webp" class="h-10 group-hover:scale-105 transition-transform" alt="SWP Logo" />
                        <span class="ml-2 font-extrabold text-white text-2xl">SWP</span>
                    </a>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Empowering stokvels and communities in Lesotho with AI-powered financial services.
                    </p>
                    <!-- Social Media Icons -->
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 hover:bg-secondaryColor flex items-center justify-center transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 hover:bg-secondaryColor flex items-center justify-center transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 hover:bg-secondaryColor flex items-center justify-center transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z" />
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 hover:bg-secondaryColor flex items-center justify-center transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links - Column 2 -->
                <div class="space-y-6">
                    <h2 class="text-sm font-bold uppercase text-secondaryColor tracking-wider">Quick Links</h2>
                    <ul class="space-y-3">
                        <li><a href="{{route('about')}}" class="text-gray-300 hover:text-secondaryColor transition-colors text-sm flex items-center group">
                                <span class="w-1.5 h-1.5 bg-secondaryColor rounded-full mr-2 group-hover:scale-150 transition-transform"></span>
                                About Us
                            </a></li>
                        <li><a href="{{route('marketplace')}}" class="text-gray-300 hover:text-secondaryColor transition-colors text-sm flex items-center group">
                                <span class="w-1.5 h-1.5 bg-secondaryColor rounded-full mr-2 group-hover:scale-150 transition-transform"></span>
                                Marketplace
                            </a></li>
                        <li><a href="{{route('faqs')}}" class="text-gray-300 hover:text-secondaryColor transition-colors text-sm flex items-center group">
                                <span class="w-1.5 h-1.5 bg-secondaryColor rounded-full mr-2 group-hover:scale-150 transition-transform"></span>
                                FAQs
                            </a></li>
                        <li><a href="{{route('blog')}}" class="text-gray-300 hover:text-secondaryColor transition-colors text-sm flex items-center group">
                                <span class="w-1.5 h-1.5 bg-secondaryColor rounded-full mr-2 group-hover:scale-150 transition-transform"></span>
                                Blog
                            </a></li>
                        <li><a href="{{route('contact_us')}}" class="text-gray-300 hover:text-secondaryColor transition-colors text-sm flex items-center group">
                                <span class="w-1.5 h-1.5 bg-secondaryColor rounded-full mr-2 group-hover:scale-150 transition-transform"></span>
                                Contact Us
                            </a></li>
                    </ul>
                </div>
                        <li><a href="{{route('blog')}}" class="text-gray-300 hover:text-secondaryColor transition-colors text-sm flex items-center group">
                                <span class="w-1.5 h-1.5 bg-secondaryColor rounded-full mr-2 group-hover:scale-150 transition-transform"></span>
                                Blog
                            </a></li>
                        <li><a href="{{route('contact_us')}}" class="text-gray-300 hover:text-secondaryColor transition-colors text-sm flex items-center group">
                                <span class="w-1.5 h-1.5 bg-secondaryColor rounded-full mr-2 group-hover:scale-150 transition-transform"></span>
                                Contact Us
                            </a></li>
                    </ul>
                </div>

                <!-- Services - Column 3 -->
                <div class="space-y-6">
                    <h2 class="text-sm font-bold uppercase text-secondaryColor tracking-wider">Our Services</h2>
                    <ul class="space-y-3">
                        <li class="text-gray-300 text-sm flex items-center">
                            <svg class="w-4 h-4 text-secondaryColor mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Microloans
                        </li>
                        <li class="text-gray-300 text-sm flex items-center">
                            <svg class="w-4 h-4 text-secondaryColor mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Group Insurance
                        </li>
                        <li class="text-gray-300 text-sm flex items-center">
                            <svg class="w-4 h-4 text-secondaryColor mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Savings Programs
                        </li>
                        <li class="text-gray-300 text-sm flex items-center">
                            <svg class="w-4 h-4 text-secondaryColor mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            AI-Powered Analytics
                        </li>
                    </ul>
                </div>

                <!-- Contact Info - Column 4 -->
                <div class="space-y-6">
                    <h2 class="text-sm font-bold uppercase text-secondaryColor tracking-wider">Contact</h2>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start gap-3 text-gray-300">
                            <svg class="w-5 h-5 text-secondaryColor mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Downtown, Maseru<br>Lesotho</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-300 hover:text-secondaryColor transition-colors">
                            <svg class="w-5 h-5 text-secondaryColor flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <a href="mailto:info@stokvelwealthpartners.com">info@stokvelwealthpartners.com</a>
                        </li>
                        <li class="flex items-center gap-3 text-gray-300">
                            <svg class="w-5 h-5 text-secondaryColor flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span>+266 1234 5678</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Divider -->
            <hr class="my-8 border-gray-700/50" />

            <!-- Bottom Bar -->
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <span class="text-sm text-gray-400 text-center md:text-left">
                    © 2025 <a href="/" class="hover:text-secondaryColor transition-colors font-semibold">Stokvelwealthpartners</a>. All Rights Reserved.
                </span>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="/privacy-policy" class="text-sm text-gray-400 hover:text-secondaryColor transition-colors">Privacy Policy</a>
                    <a href="/terms-of-service" class="text-sm text-gray-400 hover:text-secondaryColor transition-colors">Terms & Conditions</a>
                    <a href="{{route('cookie')}}" class="text-sm text-gray-400 hover:text-secondaryColor transition-colors">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>


    @livewireScripts
</body>

</html>