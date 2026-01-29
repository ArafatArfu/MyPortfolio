<section id="education" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Education & <span class="gradient-text">Experience</span></h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded-full"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-8">
            <div>
                <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <span class="w-10 h-10 gradient-bg rounded-full flex items-center justify-center text-white mr-3">
                        <i class="fas fa-graduation-cap"></i>
                    </span>
                    Education
                </h3>
                <div class="space-y-6">
                    @if(isset($educations) && $educations->count() > 0)
                        @foreach($educations as $education)
                            <div class="bg-white rounded-2xl p-6 shadow-lg card-hover">
                                <div class="flex items-start">
                                    <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center text-white mr-4 flex-shrink-0">
                                        <i class="fas fa-university"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-lg font-bold text-gray-800">{{ $education->degree }}</h4>
                                        <p class="text-purple-600 font-medium">{{ $education->institution }}</p>
                                        @if($education->field)
                                            <p class="text-gray-500 text-sm">{{ $education->field }}</p>
                                        @endif
                                        <p class="text-gray-500 text-sm mt-2">
                                            {{ $education->start_date->format('M Y') }} - 
                                            {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('M Y') : 'N/A') }}
                                        </p>
                                        @if($education->description)
                                            <p class="text-gray-600 mt-3 text-sm">{{ $education->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Default education -->
                        <div class="bg-white rounded-2xl p-6 shadow-lg card-hover">
                            <div class="flex items-start">
                                <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center text-white mr-4 flex-shrink-0">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-800">Bachelor of Science in Computer Science</h4>
                                    <p class="text-purple-600 font-medium">University Name</p>
                                    <p class="text-gray-500 text-sm">Dhaka, Bangladesh</p>
                                    <p class="text-gray-500 text-sm mt-2">Jan 2020 - Present</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl p-6 shadow-lg card-hover">
                            <div class="flex items-start">
                                <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center text-white mr-4 flex-shrink-0">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-800">Higher Secondary Certificate</h4>
                                    <p class="text-purple-600 font-medium">College Name</p>
                                    <p class="text-gray-500 text-sm">Dhaka, Bangladesh</p>
                                    <p class="text-gray-500 text-sm mt-2">2018 - 2019</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <span class="w-10 h-10 gradient-bg rounded-full flex items-center justify-center text-white mr-3">
                        <i class="fas fa-briefcase"></i>
                    </span>
                    Experience
                </h3>
                <div class="space-y-6">
                    @if(isset($experiences) && $experiences->count() > 0)
                        @foreach($experiences as $experience)
                            <div class="bg-white rounded-2xl p-6 shadow-lg card-hover">
                                <div class="flex items-start">
                                    <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center text-white mr-4 flex-shrink-0">
                                        <i class="fas fa-briefcase"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-lg font-bold text-gray-800">{{ $experience->position }}</h4>
                                        <p class="text-purple-600 font-medium">{{ $experience->company }}</p>
                                        @if($experience->location)
                                            <p class="text-gray-500 text-sm">{{ $experience->location }}</p>
                                        @endif
                                        <p class="text-gray-500 text-sm mt-2">
                                            {{ $experience->start_date->format('M Y') }} - 
                                            {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : 'N/A') }}
                                        </p>
                                        @if($experience->description)
                                            <p class="text-gray-600 mt-3 text-sm">{{ $experience->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Default experience -->
                        <div class="bg-white rounded-2xl p-6 shadow-lg card-hover">
                            <div class="flex items-start">
                                <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center text-white mr-4 flex-shrink-0">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-800">Junior PHP Laravel Developer</h4>
                                    <p class="text-purple-600 font-medium">Tech Company Name</p>
                                    <p class="text-gray-500 text-sm">Remote</p>
                                    <p class="text-gray-500 text-sm mt-2">Jan 2023 - Present</p>
                                    <p class="text-gray-600 mt-3 text-sm">Developing and maintaining web applications using Laravel, MySQL, and modern frontend technologies.</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl p-6 shadow-lg card-hover">
                            <div class="flex items-start">
                                <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center text-white mr-4 flex-shrink-0">
                                    <i class="fas fa-code"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-800">Web Developer Intern</h4>
                                    <p class="text-purple-600 font-medium">Startup Name</p>
                                    <p class="text-gray-500 text-sm">Dhaka, Bangladesh</p>
                                    <p class="text-gray-500 text-sm mt-2">Jun 2022 - Dec 2022</p>
                                    <p class="text-gray-600 mt-3 text-sm">Learned and implemented web development best practices while working on real projects.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
