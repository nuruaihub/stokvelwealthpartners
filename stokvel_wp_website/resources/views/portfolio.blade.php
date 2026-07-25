<x-guest-layout> 
    <section class="w-full h-60 lg:h-80 relative"> 
        <div class="w-full h-full flex justify-center absolute">
            <img src="/img/portfolio.webp" class="object-center " alt="">
        </div>

        <div class="w-full h-full absolute bg-gradient-to-b from-secondaryColor to-primaryColor opacity-80"></div>

        <div class="w-full h-full flex flex-col justify-center text-center absolute ">
            <div class="w-full flex justify-center">
                <h1 class="text-2xl lg:text-5xl font-extrabold text-white">Our Portfolio</h1> 
            </div>
        </div>
    </section>

    <section class="w-full py-32"> 
        <div class="w-full flex justify-center mt-16">
            <div class="w-[85%] flex items-center ">
                <div class="w-1/3 pl-5 group">
                    <div class="w-full  bg-gray-100 rounded-2xl shadow p-5">
                        <div class="flex flex-col items-start">
                            <span class="text-gray-500 text-sm">/ 2024</span>
                            <h1 class="text-2xl font-bold text-primaryColor mt-2">Post Bank Lesotho Building</h1>

                            <div class="w-full h-64 mt-5 rounded-lg group-hover:shadow shadow-primaryColor">
                                <img src="/img/portfolio/post_bank_building.jpeg" class="w-full h-full object-cover object-center rounded-lg group-hover:ring-2 ring-primaryColor" alt="">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-1/3 pl-5 group">
                    <div class="w-full  bg-gray-100 rounded-2xl shadow p-5">
                        <div class="flex flex-col items-start">
                            <span class="text-gray-500 text-sm">/ 2024</span>
                            <h1 class="text-2xl font-bold text-primaryColor mt-2">Key Holders</h1>

                            <div class="w-full h-64 mt-5 rounded-lg group-hover:shadow shadow-primaryColor">
                                <img src="/img/portfolio/key_holders.jpg" class="w-full h-full object-cover object-center rounded-lg group-hover:ring-2 ring-primaryColor" alt="">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-1/3 pl-5 group">
                    <div class="w-full  bg-gray-100 rounded-2xl shadow p-5">
                        <div class="flex flex-col items-start">
                            <span class="text-gray-500 text-sm">/ 2024</span>
                            <h1 class="text-2xl font-bold text-primaryColor mt-2">Soccer Jersey </h1>

                            <div class="w-full h-64 mt-5 rounded-lg group-hover:shadow shadow-primaryColor">
                                <img src="/img/portfolio/football-js.jpeg" class="w-full h-full object-cover object-center rounded-lg group-hover:ring-2 ring-primaryColor" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full flex justify-center mt-6">
            <div class="w-[85%] flex items-center ">
                <div class="w-1/3 pl-5 group">
                    <div class="w-full  bg-gray-100 rounded-2xl shadow p-5">
                        <div class="flex flex-col items-start">
                            <span class="text-gray-500 text-sm">/ 2025</span>
                            <h1 class="text-2xl font-bold text-primaryColor mt-2">Smart Journal</h1>

                            <div class="w-full h-64 mt-5 rounded-lg group-hover:shadow shadow-primaryColor">
                                <img src="/img/portfolio/journal_phone_pack.jpeg" class="w-full h-full object-cover object-center rounded-lg group-hover:ring-2 ring-primaryColor" alt="">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-1/3 pl-5 group">
                    <div class="w-full  bg-gray-100 rounded-2xl shadow p-5">
                        <div class="flex flex-col items-start">
                            <span class="text-gray-500 text-sm">/ 2024</span>
                            <h1 class="text-2xl font-bold text-primaryColor mt-2">Fast Food Signage</h1>

                            <div class="w-full h-64 mt-5 rounded-lg group-hover:shadow shadow-primaryColor">
                                <img src="/img/portfolio/monate_fast-food.jpeg" class="w-full h-full object-cover object-center rounded-lg group-hover:ring-2 ring-primaryColor" alt="">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-1/3 pl-5 group">
                    <div class="w-full  bg-gray-100 rounded-2xl shadow p-5">
                        <div class="flex flex-col items-start">
                            <span class="text-gray-500 text-sm">/ 2024</span>
                            <h1 class="text-2xl font-bold text-primaryColor mt-2">Post Bank Banner</h1>

                            <div class="w-full h-64 mt-5 rounded-lg group-hover:shadow shadow-primaryColor">
                                <img src="/img/portfolio/postbank_banner.jpeg" class="w-full h-full object-cover object-center rounded-lg group-hover:ring-2 ring-primaryColor" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full flex flex-col items-center justify-center mb-20 ">
        <h1 class="text-2xl font-bold">Have Questions?</h1>

        <a href="{{route('contact_us')}}" class="w-28 text-center bg-primaryColor text-white py-2 rounded-full mt-6">Contact Us</a>
    </section>
</x-guest-layout>
