<section id="about" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">About <span class="gradient-text">Me</span></h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded-full"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <div class="bg-gradient-to-br from-purple-100 to-indigo-100 rounded-3xl p-8">
                    <div class="bg-white rounded-2xl shadow-xl p-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center p-4 bg-purple-50 rounded-xl">
                                <i class="fas fa-code text-3xl text-purple-600 mb-2"></i>
                                <p class="font-bold text-2xl text-gray-800">{{ $projects->count() }}</p>
                                <p class="text-sm text-gray-500">Projects</p>
                            </div>
                            <div class="text-center p-4 bg-indigo-50 rounded-xl">
                                <i class="fas fa-graduation-cap text-3xl text-indigo-600 mb-2"></i>
                                <p class="font-bold text-2xl text-gray-800">{{ $educations->count() }}</p>
                                <p class="text-sm text-gray-500">Education</p>
                            </div>
                            <div class="text-center p-4 bg-pink-50 rounded-xl">
                                <i class="fas fa-certificate text-3xl text-pink-600 mb-2"></i>
                                <p class="font-bold text-2xl text-gray-800">{{ $trainings->count() }}</p>
                                <p class="text-sm text-gray-500">Training</p>
                            </div>
                            <div class="text-center p-4 bg-green-50 rounded-xl">
                                <i class="fas fa-briefcase text-3xl text-green-600 mb-2"></i>
                                <p class="font-bold text-2xl text-gray-800">{{ $experiences->count() }}</p>
                                <p class="text-sm text-gray-500">Experience</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">
                    @if(isset($profile) && $profile && $profile->title)
                        {{ $profile->title }}
                    @else
                        Junior PHP Laravel Developer
                    @endif
                </h3>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    @if(isset($profile) && $profile)
                        {{ $profile->bio ?? 'I am Arafatul Islam, a passionate and dedicated Junior PHP Laravel Developer with a strong foundation in web development. I specialize in building robust, scalable, and efficient web applications using modern technologies and best practices.' }}
                    @else
                        I am Arafatul Islam, a passionate and dedicated Junior PHP Laravel Developer with a strong foundation 
                        in web development. I specialize in building robust, scalable, and efficient web applications using 
                        modern technologies and best practices.
                    @endif
                </p>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    My journey in web development started with curiosity and has evolved into a professional pursuit. 
                    I am constantly learning and adapting to new technologies to deliver the best solutions.
                </p>
                <div class="space-y-3">
                    <p>
                        <span class="font-semibold text-gray-800">
                            <i class="fas fa-user mr-3 text-purple-600"></i>Name:
                        </span> 
                        <span class="text-gray-600">
                            @if(isset($profile) && $profile)
                                {{ $profile->name }}
                            @else
                                Arafatul Islam
                            @endif
                        </span>
                    </p>
                    <p>
                        <span class="font-semibold text-gray-800">
                            <i class="fas fa-envelope mr-3 text-purple-600"></i>Email:
                        </span> 
                        <span class="text-gray-600">
                            @if(isset($profile) && $profile)
                                {{ $profile->email }}
                            @else
                                arafatul@example.com
                            @endif
                        </span>
                    </p>
                    <p>
                        <span class="font-semibold text-gray-800">
                            <i class="fas fa-phone mr-3 text-purple-600"></i>Phone:
                        </span> 
                        <span class="text-gray-600">
                            @if(isset($profile) && $profile && $profile->phone)
                                {{ $profile->phone }}
                            @else
                                +880 1XXX-XXXXXX
                            @endif
                        </span>
                    </p>
                    <p>
                        <span class="font-semibold text-gray-800">
                            <i class="fas fa-map-marker-alt mr-3 text-purple-600"></i>Location:
                        </span> 
                        <span class="text-gray-600">
                            @if(isset($profile) && $profile)
                                {{ $profile->location }}
                            @else
                                Bangladesh
                            @endif
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
