<section id="home" class="min-h-screen flex items-center relative overflow-hidden pt-16">
    <div class="blob w-72 h-72 bg-purple-400 top-20 left-10"></div>
    <div class="blob w-96 h-96 bg-indigo-400 bottom-20 right-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="order-2 md:order-1">
                <p class="text-purple-600 font-medium mb-2">👋 Hello, I'm</p>
                <h1 class="text-5xl md:text-6xl font-bold text-gray-800 mb-4">
                    @if(isset($profile) && $profile)
                        {{ $profile->name }}
                    @else
                        Arafatul Islam
                    @endif
                </h1>
                <div class="flex items-center mb-6">
                    <span class="text-xl md:text-2xl text-gray-600">I'm a </span>
                    <span id="typingText" class="text-xl md:text-2xl gradient-text font-semibold ml-2 typing-text"></span>
                </div>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    @if(isset($profile) && $profile && $profile->bio)
                        {{ Str::limit($profile->bio, 200) }}
                    @else
                        A passionate PHP Laravel Developer crafting elegant web solutions. 
                        I love building scalable applications and turning ideas into reality.
                    @endif
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#contact" class="gradient-bg text-white px-8 py-3 rounded-full font-medium hover:opacity-90 transition shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>Hire Me
                    </a>
                    <button onclick="downloadResume()" class="border-2 border-purple-600 text-purple-600 px-8 py-3 rounded-full font-medium hover:bg-purple-600 hover:text-white transition">
                        <i class="fas fa-download mr-2"></i>Download CV
                    </button>
                </div>
                <div class="flex space-x-4 mt-8">
                    @if(isset($socialLinks) && $socialLinks->count() > 0)
                        @foreach($socialLinks as $link)
                            <a href="{{ $link->url }}" target="_blank" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-purple-600 hover:text-white transition">
                                <i class="{{ $link->icon ?? 'fab fa-link' }}"></i>
                            </a>
                        @endforeach
                    @else
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-purple-600 hover:text-white transition">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-purple-600 hover:text-white transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-purple-600 hover:text-white transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-purple-600 hover:text-white transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="order-1 md:order-2 flex justify-center">
                <div class="relative">
                    <div class="w-72 h-72 md:w-96 md:h-96 rounded-full gradient-bg p-2">
                        <div class="w-full h-full rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
                            @if(isset($profile) && $profile && $profile->profile_image)
                                <img src="{{ $profile->profile_image }}" alt="{{ $profile->name }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-user text-8xl text-gray-400"></i>
                            @endif
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -right-4 bg-white rounded-2xl shadow-xl p-4">
                        <p class="text-sm text-gray-500">Experience</p>
                        <p class="text-2xl font-bold gradient-text">
                            @if(isset($profile) && $profile)
                                {{ $profile->experience_years ?? '1+' }} Years
                            @else
                                1+ Years
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function downloadResume() {
        @if(isset($profile) && $profile && $profile->cv_file)
            window.location.href = '{{ $profile->cv_file }}';
        @else
            alert('CV will be available soon!');
        @endif
    }
</script>
