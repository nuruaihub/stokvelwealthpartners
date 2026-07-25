<div class="js-cookie-consent fixed bottom-0 right-6">
<div class="container mb-5 ">
    <div class="w-full" style='background-color:rgb(255, 255, 255)'>
        <div class="w-full lg:w-80 bg-white rounded-lg shadow-md p-6" style="cursor: auto;">
        <div class="w-16 mx-auto relative -mt-10 mb-3">
            <img class="-mt-1" src="/img/cookie.svg" alt="Cookie Icon SVG">
        </div>

        <span class="w-full   block leading-normal text-gray-800 text-md mb-3 mt-5">{!! trans('cookie-consent::texts.message') !!}</span>
        <div class="flex items-center justify-between">
            <a class="text-xs text-blue-400 mr-1 hover:text-gray-800" href="/privacy-policy">Privacy Policy</a>
            <div class="w-1/2">
            <button type="button" class="js-cookie-consent-agree cookie-consent__agree py-2 px-4  bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500 focus:ring-offset-indigo-200 text-white w-full transition ease-in duration-200 text-center text-base font-semibold shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2  rounded-lg ">{{ trans('cookie-consent::texts.agree') }}</button>
            </div>
        </div>
        </div>
    </div>
</div>
</div>
