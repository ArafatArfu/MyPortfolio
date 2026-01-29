<section id="skills" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">My <span class="gradient-text">Skills</span></h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded-full"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-laptop-code mr-2 text-purple-600"></i>Technical Skills
                </h3>
                <div class="space-y-5">
                    @if(isset($technicalSkills) && $technicalSkills->count() > 0)
                        @foreach($technicalSkills as $skill)
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="font-medium text-gray-700">{{ $skill->name }}</span>
                                    <span class="text-purple-600 font-medium">{{ $skill->percentage }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="gradient-bg h-2.5 rounded-full skill-bar" style="width: {{ $skill->percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Default skills -->
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="font-medium text-gray-700">PHP</span>
                                <span class="text-purple-600 font-medium">90%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="gradient-bg h-2.5 rounded-full skill-bar" style="width: 90%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="font-medium text-gray-700">Laravel</span>
                                <span class="text-purple-600 font-medium">85%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="gradient-bg h-2.5 rounded-full skill-bar" style="width: 85%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="font-medium text-gray-700">JavaScript</span>
                                <span class="text-purple-600 font-medium">80%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="gradient-bg h-2.5 rounded-full skill-bar" style="width: 80%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="font-medium text-gray-700">MySQL</span>
                                <span class="text-purple-600 font-medium">85%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="gradient-bg h-2.5 rounded-full skill-bar" style="width: 85%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="font-medium text-gray-700">HTML/CSS</span>
                                <span class="text-purple-600 font-medium">90%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="gradient-bg h-2.5 rounded-full skill-bar" style="width: 90%"></div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-tools mr-2 text-purple-600"></i>Tools & Technologies
                </h3>
                <div class="flex flex-wrap gap-3">
                    @if(isset($toolSkills) && $toolSkills->count() > 0)
                        @foreach($toolSkills as $skill)
                            <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 rounded-full font-medium hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-300">
                                {{ $skill->name }}
                            </span>
                        @endforeach
                    @else
                        <!-- Default tools -->
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 rounded-full font-medium hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-300">Git</span>
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 rounded-full font-medium hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-300">Docker</span>
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 rounded-full font-medium hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-300">VS Code</span>
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 rounded-full font-medium hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-300">Postman</span>
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 rounded-full font-medium hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-300">npm</span>
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 rounded-full font-medium hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-300">Composer</span>
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 rounded-full font-medium hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-300">XAMPP</span>
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 rounded-full font-medium hover:from-purple-600 hover:to-indigo-600 hover:text-white transition-all duration-300">Figma</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
