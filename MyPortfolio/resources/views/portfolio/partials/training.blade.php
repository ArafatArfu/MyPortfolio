<section id="training" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Training & <span class="gradient-text">Courses</span></h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded-full"></div>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @if(isset($trainings) && $trainings->count() > 0)
                @foreach($trainings as $training)
                    <div class="bg-white rounded-2xl shadow-lg p-6 card-hover border border-gray-100">
                        <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-white mb-4">
                            <i class="fas fa-certificate text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $training->title }}</h3>
                        <p class="text-purple-600 font-medium mb-2">{{ $training->institution }}</p>
                        @if($training->completion_date)
                            <p class="text-gray-500 text-sm mb-3">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                {{ $training->completion_date->format('M Y') }}
                            </p>
                        @endif
                        @if($training->description)
                            <p class="text-gray-600 text-sm mb-3">{{ $training->description }}</p>
                        @endif
                        @if($training->duration)
                            <p class="text-gray-500 text-sm mb-3">
                                <i class="fas fa-clock mr-2"></i>
                                {{ $training->duration }} hours
                            </p>
                        @endif
                        @if($training->skills && is_array($training->skills) && count($training->skills) > 0)
                            <div class="flex flex-wrap gap-2">
                                @foreach($training->skills as $skill)
                                    <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">{{ $skill }}</span>
                                @endforeach
                            </div>
                        @endif
                        @if($training->certificate_url)
                            <a href="{{ $training->certificate_url }}" target="_blank" class="inline-block mt-4 text-purple-600 hover:text-purple-800 text-sm font-medium">
                                <i class="fas fa-external-link-alt mr-1"></i>View Certificate
                            </a>
                        @endif
                    </div>
                @endforeach
            @else
                <!-- Default trainings -->
                <div class="bg-white rounded-2xl shadow-lg p-6 card-hover border border-gray-100">
                    <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-white mb-4">
                        <i class="fas fa-certificate text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Complete Web Development Bootcamp</h3>
                    <p class="text-purple-600 font-medium mb-2">Programming Hero</p>
                    <p class="text-gray-500 text-sm mb-3">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        Dec 2022
                    </p>
                    <p class="text-gray-600 text-sm mb-3">Comprehensive web development course covering HTML, CSS, JavaScript, PHP, and Laravel.</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">HTML</span>
                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">CSS</span>
                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">JavaScript</span>
                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">PHP</span>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-6 card-hover border border-gray-100">
                    <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-white mb-4">
                        <i class="fas fa-laptop-code text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Laravel Framework Mastery</h3>
                    <p class="text-purple-600 font-medium mb-2">Laravel Daily</p>
                    <p class="text-gray-500 text-sm mb-3">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        Mar 2023
                    </p>
                    <p class="text-gray-600 text-sm mb-3">Advanced Laravel course covering MVC architecture, database migrations, and API development.</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">Laravel</span>
                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">MVC</span>
                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">REST API</span>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-lg p-6 card-hover border border-gray-100">
                    <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center text-white mb-4">
                        <i class="fas fa-database text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Database Design & Management</h3>
                    <p class="text-purple-600 font-medium mb-2">Coursera</p>
                    <p class="text-gray-500 text-sm mb-3">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        Jan 2023
                    </p>
                    <p class="text-gray-600 text-sm mb-3">Learn database design principles, SQL optimization, and data modeling.</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">MySQL</span>
                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">SQL</span>
                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">Database Design</span>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
