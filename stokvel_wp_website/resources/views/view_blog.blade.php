<x-guest-layout>

    <!-- Hero Section with Featured Image -->
    <section class="w-full relative h-96 lg:h-[500px] overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('storage/' . $post->image)}}" class="w-full h-full object-cover" alt="{{$post->title}}">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/50 to-transparent"></div>

        <!-- Title Overlay -->
        <div class="absolute bottom-0 left-0 right-0 p-8 lg:p-16">
            <div class="max-w-4xl mx-auto">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-4 py-1.5 bg-secondaryColor text-primaryDark text-sm font-bold rounded-full">Blog Post</span>
                    <span class="text-gray-300 text-sm">{{ $post->created_at->format('F d, Y') }}</span>
                </div>
                <h1 class="text-3xl lg:text-5xl font-bold text-white leading-tight">{{$post->title}}</h1>
            </div>
        </div>
    </section>

    <!-- Main Content Area -->
    <section class="w-full py-16 lg:py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

                <!-- Article Content -->
                <div class="lg:col-span-2">
                    <article class="bg-white rounded-2xl shadow-lg p-8 lg:p-12">

                        <!-- Article Meta -->
                        <div class="flex items-center gap-4 pb-6 mb-8 border-b border-gray-200">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-primaryColor to-accentColor flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">SWP Team</p>
                                <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <!-- Article Body -->
                        <div class="prose prose-lg max-w-none">
                            <div class="text-gray-700 leading-relaxed">
                                {!! html_entity_decode($post->body) !!}
                            </div>
                        </div>

                        <!-- Share Section -->
                        <div class="mt-12 pt-8 border-t border-gray-200">
                            <p class="text-sm font-semibold text-gray-700 mb-4">Share this article:</p>
                            <div class="flex gap-3">
                                <a href="#" class="w-10 h-10 rounded-full bg-blue-600 hover:bg-blue-700 flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                    </svg>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-full bg-sky-500 hover:bg-sky-600 flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                    </svg>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-full bg-blue-500 hover:bg-blue-600 flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                    </article>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 space-y-8">

                        <!-- Related Posts -->
                        <div class="bg-white rounded-2xl shadow-lg p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <span class="w-1 h-6 bg-secondaryColor rounded-full mr-3"></span>
                                Related Articles
                            </h3>

                            <div class="space-y-6">
                                @foreach ($posts as $relatedPost)
                                <a href="{{route('view_blog', $relatedPost->slug)}}" class="group block">
                                    <div class="flex gap-4">
                                        <div class="w-24 h-24 flex-shrink-0 rounded-lg overflow-hidden">
                                            <img src="{{ asset('storage/' . $relatedPost->image)}}" alt="{{$relatedPost->title}}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-semibold text-gray-900 group-hover:text-primaryColor transition-colors line-clamp-2 mb-2">{{$relatedPost->title}}</h4>
                                            <p class="text-xs text-gray-500">{{ $relatedPost->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                </a>
                                @if(!$loop->last)
                                <hr class="border-gray-200">
                                @endif
                                @endforeach
                            </div>

                            <a href="{{route('blog')}}" class="mt-6 w-full block text-center py-3 px-4 bg-gradient-to-r from-primaryColor to-accentColor text-white font-semibold rounded-lg hover:shadow-lg transition-all">
                                View All Posts
                            </a>
                        </div>

                        <!-- Categories/Tags -->
                        <div class="bg-gradient-to-br from-primaryColor to-primaryDark rounded-2xl shadow-lg p-6 text-white">
                            <h3 class="text-xl font-bold mb-4">Popular Topics</h3>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1.5 bg-white/20 hover:bg-white/30 rounded-full text-sm cursor-pointer transition-colors">Stokvels</span>
                                <span class="px-3 py-1.5 bg-white/20 hover:bg-white/30 rounded-full text-sm cursor-pointer transition-colors">Financial Tips</span>
                                <span class="px-3 py-1.5 bg-white/20 hover:bg-white/30 rounded-full text-sm cursor-pointer transition-colors">AI Features</span>
                                <span class="px-3 py-1.5 bg-white/20 hover:bg-white/30 rounded-full text-sm cursor-pointer transition-colors">Savings</span>
                                <span class="px-3 py-1.5 bg-white/20 hover:bg-white/30 rounded-full text-sm cursor-pointer transition-colors">Community</span>
                            </div>
                        </div>

                        <!-- CTA Card -->
                        <div class="bg-gradient-to-br from-secondaryColor to-goldLight rounded-2xl shadow-lg p-6 text-primaryDark">
                            <svg class="w-12 h-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <h3 class="text-xl font-bold mb-2">Ready to Get Started?</h3>
                            <p class="text-sm mb-4 opacity-90">Join thousands of stokvels using SWP to manage their finances.</p>
                            <a href="https://app.stokvelwealthpartners.com/register" class="block w-full text-center py-3 px-4 bg-primaryDark text-white font-semibold rounded-lg hover:bg-gray-900 transition-colors">
                                Register Now
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

</x-guest-layout>