<x-guest-layout> 

    <section class="w-full h-60 lg:h-72 relative"> 
        <div class="w-full h-full flex justify-center absolute">
            <img src="/img/modern-newspaper-template-indd-00.jpg" class="w-full h-auto object-center object-cover " alt="">
        </div>

        <div class="w-full h-full absolute bg-primaryColor  opacity-70"></div>

        <div class="w-full h-full flex flex-col justify-center text-center absolute ">
            <div class="w-full flex justify-center">
                <h1 class="text-2xl lg:text-5xl font-extrabold text-white">Our Blog</h1> 
            </div>
        </div>
    </section>
     

    <section class="w-full px-4 lg:px-20 mt-28">
            
        <div class="mt-12 mb-20 lg:mb-32 flex flex-col lg:flex-row lg:space-x-6 lg:items-stretch">
            @foreach ($posts as $index => $post)
                <a href="{{ route('view_blog', $post->slug) }}" class="lg:min-h-full w-full hover:shadow-secondaryColor/30 lg:w-1/3 flex flex-col justify-between shadow mb-6 lg:mb-0 rounded-xl">

                    <div class="w-full h-[200px]">
                        <img src="{{ asset('storage/' . $post->image)}}" class="h-full w-full object-cover object-center rounded-t-xl" alt="">
                    </div>


                    <div class="bg-white w-full pt-5 pb-10 px-4 rounded-b-xl">
                        <div class="flex items-center space-x-3"> 
                            <span class="text-gray-500 text-sm md:text-md">{{ $post->created_at->format('F j') }}</span>
                            <span class="text-xl font-bold text-primaryColor">•</span>
                            <span class="text-gray-700 text-sm md:text-md">5 min read</span>
                        </div>
    
                        <h1 class="mt-3 text-lg md:text-xl font-bold text-gray-600">{{ $post->title }}</h1>
     
                    </div>
                </a> 
            @endforeach
        </div> 
    </section>
 
</x-guest-layout>
