<x-guest-layout>
    <section class="w-full h-60 lg:h-80 relative">
        <div class="w-full h-full flex justify-center absolute">
            <img src="/img/faqs.png" class="object-center " alt="">
        </div>

        <div class="w-full h-full absolute bg-gradient-to-b from-secondaryColor to-primaryColor opacity-80"></div>

        <div class="w-full h-full flex flex-col justify-center text-center absolute ">
            <div class="w-full flex justify-center">
                <h1 class="text-2xl lg:text-5xl font-extrabold text-white">Frequently Asked Question</h1>
            </div>
        </div>
    </section>

    <section class="w-full my-10 md:my-16 px-6 lg:px-28">
        <div class="w-full flex justify-center ">
            <div class="lg:w-4/5">
                <h1 class="text-2xl lg:text-3xl font-bold text-center">Get Your Answers</h1>
            </div>
        </div>

        <div
            x-data="{
            faqs1: [
                { open: false, question: 'What is Stokvelwealthpartners?', answer: 'SWP is an AI-powered digital platform for stokvels in Lesotho. We help groups manage contributions, loans, members, and analytics in one secure place.' },
                { open: false, question: 'How does the platform work?', answer: 'Register your stokvel at app.stokvelwealthpartners.com/register, complete onboarding with your group details, then access all features including contributions, loans, members management, and AI-powered reports.' },
                { open: false, question: 'Is my data secure?', answer: 'Yes! We use bank-level 256-bit encryption, secure servers, and comprehensive data protection. Your information is safe and private.' },
                { open: false, question: 'What features does the app include?', answer: 'Track contributions, manage loan applications, oversee members, issue vouchers, view AI-powered analytics, access the bailout fund, and get 24/7 support from our AI chat assistant.' }
            ],
            faqs2: [
                { open: false, question: 'How do I access the platform?', answer: 'Access SWP through any web browser at app.stokvelwealthpartners.com. No mobile app download needed - it works on phones, tablets, and computers.' },
                { open: false, question: 'What is the AI assistant?', answer: 'Our AI chat assistant provides instant answers 24/7, helps you navigate features, and offers contextual support without waiting for human agents.' },
                { open: false, question: 'Can I manage multiple stokvels?', answer: 'Yes, a single account can manage multiple stokvel groups. Switch between them easily from your dashboard.' },
                { open: false, question: 'How do I get support?', answer: 'Use our AI chat assistant for instant help, email us at info@stokvelwealthpartners.com, or call +266 1234 5678 during business hours.' }
            ]
        }"


            class="w-full mt-16 flex flex-col lg:flex-row lg:space-y-0 space-y-6 lg:items-start lg:space-x-8">

            <div class="w-full lg:w-1/2 flex flex-col space-y-8">
                <template x-for="(faq, index) in faqs1" :key="index">
                    <button @click="faq.open = !faq.open" class="w-full shadow-md hover:cursor-pointer rounded-lg px-6 lg:px-10 py-6 lg:py-8 border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="text-left flex-1 text-md lg:text-lg" x-text="faq.question"></div>
                            <div class="w-5 lg:w-8 flex justify-end">
                                <template x-if="faq.open">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-chevron-down w-4 text-gray-500" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708" />
                                    </svg>
                                </template>
                                <template x-if="!faq.open">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-chevron-up w-4 text-gray-500" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708z" />
                                    </svg>
                                </template>
                            </div>
                        </div>
                        <div x-show="faq.open" class="w-full mt-4">
                            <p class="text-sm lg:text-lg text-gray-500 text-left" x-text="faq.answer"></p>
                        </div>
                    </button>
                </template>
            </div>


            <div class="w-full lg:w-1/2 flex flex-col space-y-8">
                <template x-for="(faq, index) in faqs2" :key="index">
                    <button @click="faq.open = !faq.open" class="w-full shadow-md hover:cursor-pointer rounded-lg px-6 lg:px-10 py-6 lg:py-8 border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="text-left flex-1 text-md lg:text-lg" x-text="faq.question"></div>
                            <div class="w-5 lg:w-8 flex justify-end">
                                <template x-if="faq.open">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-chevron-down w-4 text-gray-500" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708" />
                                    </svg>
                                </template>
                                <template x-if="!faq.open">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-chevron-up w-4 text-gray-500" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708z" />
                                    </svg>
                                </template>
                            </div>
                        </div>
                        <div x-show="faq.open" class="w-full mt-4">
                            <p class="text-sm lg:text-lg text-gray-500 text-left" x-text="faq.answer"></p>
                        </div>
                    </button>
                </template>
            </div>
        </div>

    </section>

    <section class="w-full flex flex-col items-center justify-center mb-20 mt-16">
        <h1 class="text-2xl font-bold">Still Have Questions?</h1>

        <a href="{{route('contact_us')}}" class="w-28 text-center bg-primaryColor text-white py-2 rounded-full mt-6">Contact Us</a>
    </section>
</x-guest-layout>