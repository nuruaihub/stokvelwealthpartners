<x-guest-layout>
    <!-- Hero Section -->
    <section class="w-full h-60 lg:h-80 relative">
        <div class="w-full h-full flex justify-center absolute">
            <img src="/img/about-us.jpg" class="w-full object-center object-cover" alt="">
        </div>

        <div class="w-full h-full absolute bg-gradient-to-b from-secondaryColor to-primaryColor opacity-90"></div>

        <div class="w-full h-full flex flex-col justify-center text-center absolute">
            <div class="w-full flex justify-center">
                <h1 class="text-2xl lg:text-5xl font-extrabold text-white">About Us</h1>
            </div>
        </div>
    </section>

    <!-- Main Content Section - Now Responsive -->
    <section class="w-full py-10 lg:py-16">
        <div class="w-full max-w-7xl mx-auto px-5 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center mt-8 lg:mt-16">

                <!-- Image with Multi-Color Border - Responsive -->
                <div class="relative group order-1">
                    <!-- Multi-colored gradient border -->
                    <div class="absolute -inset-1 bg-gradient-to-r from-primaryColor via-secondaryColor to-accentColor rounded-3xl blur opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200 animate-pulse"></div>

                    <!-- Image container -->
                    <div class="relative">
                        <img src="/img/landing/aboutus.jpg" class="w-full h-auto object-contain rounded-3xl shadow-2xl group-hover:scale-[1.02] transition-transform duration-300" alt="About Stokvelwealthpartners">
                    </div>
                </div>

                <!-- Content - Now Responsive -->
                <div class="order-2">
                    <span class="text-sm text-secondaryColor font-medium">About us</span>
                    <h1 class="text-2xl lg:text-3xl font-bold mt-2">Technology-First Stokvel Platform</h1>

                    <p class="mt-6 text-base lg:text-md text-gray-500">At Stokvelwealthpartners, we're a digital-first platform built to help stokvels in Lesotho operate with modern technology, strong governance, and strategic frameworks. We provide the tools, expert team support, and training to transform traditional savings groups into professionally-run, digitally-enabled organizations.</p>

                    <p class="mt-6 text-base lg:text-md text-gray-500">We combine powerful AI-driven platform features with human expertise—from governance consultancy delivered by our team to strategic planning support. As your stokvel grows and operates efficiently, access financial services including loans, insurance, and savings—all within one integrated ecosystem built on trust and transparency.</p>

                    <div class="mt-8">
                        <a href="{{route('contact_us')}}" class="inline-block px-8 py-3 rounded-lg text-center text-white font-semibold bg-gradient-to-b from-secondaryColor to-primaryColor hover:shadow-xl transition-all">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section - Responsive -->
    <section class="w-full mt-12 lg:mt-24 py-16 lg:py-28 px-6 lg:px-16 bg-gray-100">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">

                <!-- Left Column -->
                <div class="w-full">
                    <h1 class="text-base lg:text-xl font-bold text-gray-500">Why Choose Us?</h1>

                    <h1 class="text-2xl lg:text-4xl font-bold mt-2">Empowering Communities. Built on Trust. Backed by Innovation.</h1>

                    <p class="mt-6 lg:mt-8 text-base lg:text-md text-gray-600">At Stokvelwealthpartners, we believe finance should serve people — not exclude them. That's why we've built a digital platform that combines technology with human expertise to support stokvels across Lesotho.<br><br>
                        We don't just offer technology — we offer governance support through our expert team, strategic planning consultancy, and tools for long-term growth. Technology first, financial access when you're ready.
                    </p>

                    <h1 class="text-lg lg:text-2xl font-bold mt-6">Our Vision</h1>
                    <p class="mt-3 text-base lg:text-md text-gray-600">To build the most trusted, technology-enabled stokvel ecosystem in Lesotho — rooted in strong governance, digital tools, and community empowerment.
                    </p>

                    <h1 class="text-lg lg:text-2xl font-bold mt-4">Our Mission</h1>
                    <p class="mt-3 text-base lg:text-md text-gray-600">To digitize and professionalize stokvels through our platform, expert governance support, and strategic frameworks—with access to financial services as groups grow.
                    </p>
                </div>

                <!-- Right Column - Feature Cards -->
                <div class="w-full flex flex-col space-y-4">
                    <div class="px-5 py-6 rounded-xl shadow-lg flex items-start space-x-3 bg-white hover:shadow-xl transition-shadow">
                        <div class="w-8 h-8 flex-shrink-0 bg-secondaryColor/20 rounded-xl flex justify-center items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 text-secondaryColor" viewBox="0 0 16 16">
                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z" />
                            </svg>
                        </div>

                        <div class="flex flex-col flex-1">
                            <h1 class="text-lg lg:text-xl font-bold text-gray-700">Digital Platform First</h1>
                            <p class="mt-2 text-sm lg:text-base text-gray-500">Our AI-powered platform provides the tools for efficient operations, member management, and transparent record-keeping.</p>
                        </div>
                    </div>

                    <div class="px-5 py-6 rounded-xl shadow-lg flex items-start space-x-3 bg-white hover:shadow-xl transition-shadow">
                        <div class="w-8 h-8 flex-shrink-0 bg-secondaryColor/20 rounded-xl flex justify-center items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 text-secondaryColor" viewBox="0 0 16 16">
                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z" />
                            </svg>
                        </div>

                        <div class="flex flex-col flex-1">
                            <h1 class="text-lg lg:text-xl font-bold text-gray-700">Expert Governance Support</h1>
                            <p class="mt-2 text-sm lg:text-base text-gray-500">Our professional team helps you implement best-practice governance frameworks, policies, and decision-making structures.</p>
                        </div>
                    </div>

                    <div class="px-5 py-6 rounded-xl shadow-lg flex items-start space-x-3 bg-white hover:shadow-xl transition-shadow">
                        <div class="w-8 h-8 flex-shrink-0 bg-secondaryColor/20 rounded-xl flex justify-center items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 text-secondaryColor" viewBox="0 0 16 16">
                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z" />
                            </svg>
                        </div>

                        <div class="flex flex-col flex-1">
                            <h1 class="text-lg lg:text-xl font-bold text-gray-700">Financial Access When Ready</h1>
                            <p class="mt-2 text-sm lg:text-base text-gray-500">As your stokvel operates professionally, access loans, insurance, grocery vouchers, and more—backed by our bailout fund protection.</p>
                        </div>
                    </div>

                    <div class="px-5 py-6 rounded-xl shadow-lg flex items-start space-x-3 bg-white hover:shadow-xl transition-shadow">
                        <div class="w-8 h-8 flex-shrink-0 bg-secondaryColor/20 rounded-xl flex justify-center items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 text-secondaryColor" viewBox="0 0 16 16">
                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z" />
                            </svg>
                        </div>

                        <div class="flex flex-col flex-1">
                            <h1 class="text-lg lg:text-xl font-bold text-gray-700">Powered by AI, Guided by People</h1>
                            <p class="mt-2 text-sm lg:text-base text-gray-500">Combine smart technology (AI analytics, automation) with hands-on support from our consultants and local team.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="w-full flex flex-col items-center justify-center py-20 lg:py-36">
        <h1 class="text-xl lg:text-2xl font-bold text-center px-4">Do You Have Questions?</h1>

        <a href="{{route('contact_us')}}" class="px-8 py-3 text-center bg-primaryColor text-white rounded-full mt-6 hover:bg-opacity-90 transition-all">Contact Us</a>
    </section>

</x-guest-layout>