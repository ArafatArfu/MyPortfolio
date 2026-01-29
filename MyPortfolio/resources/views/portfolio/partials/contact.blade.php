<section id="contact" class="py-20 bg-gradient-to-br from-gray-900 via-purple-900 to-indigo-900 relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute w-96 h-96 bg-purple-500/20 rounded-full blur-3xl -top-48 -left-48 animate-pulse"></div>
        <div class="absolute w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl -bottom-48 -right-48 animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute w-64 h-64 bg-pink-500/10 rounded-full blur-3xl top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"></div>
    </div>
    
    <!-- Floating Particles -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-purple-300 text-sm font-medium mb-4">
                <i class="fas fa-envelope mr-2"></i>Contact Me
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Let's Work <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">Together</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Have a project in mind? Let's discuss how I can help bring your ideas to life.</p>
            <div class="w-20 h-1 bg-gradient-to-r from-purple-500 to-pink-500 mx-auto rounded-full mt-6"></div>
        </div>

        <div class="grid lg:grid-cols-5 gap-8">
            <!-- Left Side - Contact Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Main Info Card -->
                <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-8 border border-white/10 hover:border-purple-500/50 transition-all duration-300">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center mr-4 shadow-lg shadow-purple-500/30">
                            <i class="fas fa-headset text-2xl text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">Let's Talk</h3>
                            <p class="text-gray-400 text-sm">I'm available for freelance</p>
                        </div>
                    </div>
                    <p class="text-gray-300 leading-relaxed mb-6">
                        Feel free to get in touch with me. I am always open to discussing new projects, creative ideas, or opportunities to be part of your vision.
                    </p>
                    <div class="flex items-center text-green-400 text-sm">
                        <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                        @if(isset($profile) && $profile && $profile->is_freelance_available)
                            Available for new projects
                        @else
                            Currently not available
                        @endif
                    </div>
                </div>

                <!-- Contact Cards -->
                <div class="space-y-4">
                    <!-- Email Card -->
                    <a href="mailto:{{ isset($profile) && $profile ? $profile->email : 'arafatul@example.com' }}" class="group flex items-center bg-white/5 backdrop-blur-sm rounded-2xl p-5 border border-white/10 hover:bg-white/10 hover:border-purple-500/50 transition-all duration-300 hover:transform hover:scale-[1.02]">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center mr-4 group-hover:from-purple-500 group-hover:to-pink-500 transition-all duration-300">
                            <i class="fas fa-envelope text-xl text-purple-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-400 text-sm">Email Me</p>
                            <p class="text-white font-medium group-hover:text-purple-300 transition-colors">
                                {{ isset($profile) && $profile ? $profile->email : 'arafatul@example.com' }}
                            </p>
                        </div>
                        <i class="fas fa-arrow-right text-gray-500 group-hover:text-purple-400 group-hover:translate-x-1 transition-all"></i>
                    </a>

                    <!-- Phone Card -->
                    @if(isset($profile) && $profile && $profile->phone)
                        <a href="tel:{{ $profile->phone }}" class="group flex items-center bg-white/5 backdrop-blur-sm rounded-2xl p-5 border border-white/10 hover:bg-white/10 hover:border-purple-500/50 transition-all duration-300 hover:transform hover:scale-[1.02]">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center mr-4 group-hover:from-green-500 group-hover:to-emerald-500 transition-all duration-300">
                                <i class="fas fa-phone-alt text-xl text-green-400 group-hover:text-white transition-colors"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-400 text-sm">Call Me</p>
                                <p class="text-white font-medium group-hover:text-green-300 transition-colors">{{ $profile->phone }}</p>
                            </div>
                            <i class="fas fa-arrow-right text-gray-500 group-hover:text-green-400 group-hover:translate-x-1 transition-all"></i>
                        </a>
                    @endif

                    <!-- WhatsApp Card -->
                    <a href="https://wa.me/{{ isset($profile) && $profile ? str_replace(['+', '-', ' '], '', $profile->phone) : '8801234567890' }}" target="_blank" class="group flex items-center bg-white/5 backdrop-blur-sm rounded-2xl p-5 border border-white/10 hover:bg-white/10 hover:border-purple-500/50 transition-all duration-300 hover:transform hover:scale-[1.02]">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-green-600/20 to-green-500/20 flex items-center justify-center mr-4 group-hover:from-green-600 group-hover:to-green-500 transition-all duration-300">
                            <i class="fab fa-whatsapp text-2xl text-green-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-400 text-sm">WhatsApp</p>
                            <p class="text-white font-medium group-hover:text-green-300 transition-colors">Chat with me</p>
                        </div>
                        <i class="fas fa-arrow-right text-gray-500 group-hover:text-green-400 group-hover:translate-x-1 transition-all"></i>
                    </a>

                    <!-- Location Card -->
                    <div class="group flex items-center bg-white/5 backdrop-blur-sm rounded-2xl p-5 border border-white/10">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center mr-4">
                            <i class="fas fa-map-marker-alt text-xl text-blue-400"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-400 text-sm">Location</p>
                            <p class="text-white font-medium">
                                {{ isset($profile) && $profile ? $profile->location : 'Bangladesh' }}
                            </p>
                        </div>
                        <span class="px-3 py-1 bg-blue-500/20 text-blue-400 rounded-full text-xs">Remote Friendly</span>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                    <h4 class="text-white font-semibold mb-4">Connect with me</h4>
                    <div class="flex flex-wrap gap-3">
                        @if(isset($socialLinks) && $socialLinks->count() > 0)
                            @foreach($socialLinks as $link)
                                <a href="{{ $link->url }}" target="_blank" class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-gray-400 hover:bg-gradient-to-br hover:from-purple-500 hover:to-pink-500 hover:text-white transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-purple-500/30">
                                    <i class="{{ $link->icon ?? 'fab fa-link' }} text-lg"></i>
                                </a>
                            @endforeach
                        @else
                            <a href="#" class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-gray-400 hover:bg-gradient-to-br hover:from-purple-500 hover:to-pink-500 hover:text-white transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-purple-500/30">
                                <i class="fab fa-github text-lg"></i>
                            </a>
                            <a href="#" class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-gray-400 hover:bg-gradient-to-br hover:from-blue-600 hover:to-blue-500 hover:text-white transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-blue-500/30">
                                <i class="fab fa-linkedin-in text-lg"></i>
                            </a>
                            <a href="#" class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-gray-400 hover:bg-gradient-to-br hover:from-sky-500 hover:to-sky-400 hover:text-white transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-sky-500/30">
                                <i class="fab fa-twitter text-lg"></i>
                            </a>
                            <a href="#" class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-gray-400 hover:bg-gradient-to-br hover:from-blue-700 hover:to-blue-600 hover:text-white transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-blue-500/30">
                                <i class="fab fa-facebook-f text-lg"></i>
                            </a>
                            <a href="#" class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-gray-400 hover:bg-gradient-to-br hover:from-pink-600 hover:to-rose-500 hover:text-white transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-pink-500/30">
                                <i class="fab fa-instagram text-lg"></i>
                            </a>
                            <a href="#" class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-gray-400 hover:bg-gradient-to-br hover:from-red-600 hover:to-red-500 hover:text-white transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-red-500/30">
                                <i class="fab fa-youtube text-lg"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Side - Contact Form -->
            <div class="lg:col-span-3">
                <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-8 md:p-10 border border-white/10 hover:border-purple-500/30 transition-all duration-300">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center mr-4">
                            <i class="fas fa-paper-plane text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">Send Me a Message</h3>
                            <p class="text-gray-400 text-sm">I'll get back to you within 24 hours</p>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-500/20 border border-green-500/30 rounded-xl text-green-400">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Name Input -->
                            <div class="group">
                                <label class="block text-gray-400 text-sm mb-2 group-focus-within:text-purple-400 transition-colors">
                                    <i class="fas fa-user mr-2"></i>Your Name
                                </label>
                                <input type="text" name="name" required placeholder="John Doe" 
                                    class="w-full px-5 py-4 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 focus:bg-white/10 transition-all duration-300">
                                @error('name')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email Input -->
                            <div class="group">
                                <label class="block text-gray-400 text-sm mb-2 group-focus-within:text-purple-400 transition-colors">
                                    <i class="fas fa-envelope mr-2"></i>Your Email
                                </label>
                                <input type="email" name="email" required placeholder="john@example.com" 
                                    class="w-full px-5 py-4 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 focus:bg-white/10 transition-all duration-300">
                                @error('email')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Phone Input -->
                            <div class="group">
                                <label class="block text-gray-400 text-sm mb-2 group-focus-within:text-purple-400 transition-colors">
                                    <i class="fas fa-phone mr-2"></i>Phone Number
                                </label>
                                <input type="tel" name="phone" placeholder="+880 1XXX-XXXXXX" 
                                    class="w-full px-5 py-4 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 focus:bg-white/10 transition-all duration-300">
                            </div>

                            <!-- Subject Input -->
                            <div class="group">
                                <label class="block text-gray-400 text-sm mb-2 group-focus-within:text-purple-400 transition-colors">
                                    <i class="fas fa-tag mr-2"></i>Subject
                                </label>
                                <input type="text" name="subject" placeholder="Project Inquiry" 
                                    class="w-full px-5 py-4 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 focus:bg-white/10 transition-all duration-300">
                            </div>
                        </div>

                        <!-- Message Input -->
                        <div class="group">
                            <label class="block text-gray-400 text-sm mb-2 group-focus-within:text-purple-400 transition-colors">
                                <i class="fas fa-comment mr-2"></i>Your Message
                            </label>
                            <textarea name="message" required rows="5" placeholder="Tell me about your project..." 
                                class="w-full px-5 py-4 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 focus:bg-white/10 transition-all duration-300 resize-none"></textarea>
                            @error('message')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full py-4 gradient-bg text-white rounded-xl font-semibold hover:opacity-90 transition-all duration-300 transform hover:scale-[1.02] shadow-lg shadow-purple-500/30">
                            <i class="fas fa-paper-plane mr-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
