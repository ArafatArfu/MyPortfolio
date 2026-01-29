<section id="projects" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">My <span class="gradient-text">Projects</span></h2>
            <div class="w-20 h-1 gradient-bg mx-auto rounded-full"></div>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @if(isset($projects) && $projects->count() > 0)
                @foreach($projects as $project)
                    @php
                        $techArray = $project->technologies_array;
                        $coverImage = $project->images->where('is_primary', true)->first() ?? $project->images->first();
                    @endphp
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover project-card" onclick='openProjectModal({{ json_encode(["id" => $project->id, "title" => $project->title, "description" => $project->description, "cover_image" => $coverImage ? Storage::url($coverImage->image_path) : null, "technologies" => $techArray, "github_url" => $project->github_url, "project_url" => $project->project_url, "is_featured" => $project->is_featured, "images" => $project->images->map(function($img) { return ["image_path" => Storage::url($img->image_path), "is_primary" => $img->is_primary]; })->toArray()]) }})'>
                        <div class="h-48 bg-gradient-to-br from-purple-100 to-indigo-100 flex items-center justify-center relative">
                            @if($coverImage)
                                <img src="{{ Storage::url($coverImage->image_path) }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-project-diagram text-6xl text-purple-300"></i>
                            @endif
                            @if($project->is_featured)
                                <div class="absolute top-3 right-3">
                                    <span class="px-3 py-1 bg-green-500 text-white rounded-full text-xs font-medium">Featured</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $project->title }}</h3>
                            <p class="text-gray-600 mb-4 text-sm line-clamp-2">{{ $project->description ?? 'No description available.' }}</p>
                            @if(count($techArray) > 0)
                                <div class="flex flex-wrap gap-2 mb-4">
                                    @foreach(array_slice($techArray, 0, 3) as $tech)
                                        <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">{{ $tech }}</span>
                                    @endforeach
                                    @if(count($techArray) > 3)
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs">+{{ count($techArray) - 3 }} more</span>
                                    @endif
                                </div>
                            @endif
                            <button class="text-purple-600 font-medium hover:text-purple-800 transition flex items-center w-full">
                                View Details <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Default projects -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover project-card" onclick='openProjectModalDefault(1)'>
                    <div class="h-48 bg-gradient-to-br from-purple-100 to-indigo-100 flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-6xl text-purple-300"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">E-Commerce Platform</h3>
                        <p class="text-gray-600 mb-4 text-sm">A full-featured e-commerce platform with cart, checkout, and payment integration.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">Laravel</span>
                            <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">MySQL</span>
                            <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">Bootstrap</span>
                        </div>
                        <button class="text-purple-600 font-medium hover:text-purple-800 transition flex items-center w-full">
                            View Details <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover project-card" onclick='openProjectModalDefault(2)'>
                    <div class="h-48 bg-gradient-to-br from-green-100 to-teal-100 flex items-center justify-center">
                        <i class="fas fa-tasks text-6xl text-green-300"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Task Management System</h3>
                        <p class="text-gray-600 mb-4 text-sm">A collaborative task management application with real-time updates.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">Laravel</span>
                            <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">Vue.js</span>
                            <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">Pusher</span>
                        </div>
                        <button class="text-purple-600 font-medium hover:text-purple-800 transition flex items-center w-full">
                            View Details <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover project-card" onclick='openProjectModalDefault(3)'>
                    <div class="h-48 bg-gradient-to-br from-blue-100 to-cyan-100 flex items-center justify-center">
                        <i class="fas fa-blog text-6xl text-blue-300"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Blog Application</h3>
                        <p class="text-gray-600 mb-4 text-sm">A modern blog with categories, tags, comments, and admin panel.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">Laravel</span>
                            <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">Tailwind</span>
                            <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded text-xs">CKEditor</span>
                        </div>
                        <button class="text-purple-600 font-medium hover:text-purple-800 transition flex items-center w-full">
                            View Details <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Project Detail Modal -->
<div id="projectViewModal" class="modal hidden fixed inset-0 z-[55] bg-black/70 backdrop-blur-md flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-6xl max-h-[95vh] overflow-hidden shadow-2xl ring-4 ring-purple-100 transform transition-all">
        <div id="projectViewContent">
            <!-- Project details will be rendered here -->
        </div>
    </div>
</div>

<!-- Image Lightbox Modal -->
<div id="imageLightbox" class="modal hidden fixed inset-0 z-[60] bg-black/95 backdrop-blur-md flex items-center justify-center p-4">
    <button onclick="closeImageLightbox()" class="absolute top-5 right-5 w-14 h-14 bg-white/20 hover:bg-white/40 backdrop-blur-sm rounded-full flex items-center justify-center text-white text-xl transition-all duration-300 hover:rotate-90 hover:scale-110">
        <i class="fas fa-times"></i>
    </button>
    <img id="lightboxImage" src="" alt="Full size image" class="max-w-[95vw] max-h-[90vh] object-contain rounded-xl shadow-2xl transform animate-scale-in">
</div>

<script>
    const defaultProjects = {
        1: {
            id: 1,
            title: 'E-Commerce Platform',
            description: 'A full-featured e-commerce platform with cart functionality, checkout process, and payment integration using Stripe. Includes admin panel for product and order management.',
            technologies: ['Laravel', 'MySQL', 'Bootstrap', 'Stripe API'],
            github_url: '#',
            project_url: '#',
            is_featured: true,
            cover_image: null,
            images: [],
        },
        2: {
            id: 2,
            title: 'Task Management System',
            description: 'A collaborative task management application with real-time updates, team collaboration, and project tracking features.',
            technologies: ['Laravel', 'Vue.js', 'Pusher', 'MySQL'],
            github_url: '#',
            project_url: '#',
            is_featured: true,
            cover_image: null,
            images: [],
        },
        3: {
            id: 3,
            title: 'Blog Application',
            description: 'A modern blog with categories, tags, comments, rich text editor, and admin panel for content management.',
            technologies: ['Laravel', 'Tailwind CSS', 'CKEditor'],
            github_url: '#',
            project_url: '#',
            is_featured: false,
            cover_image: null,
            images: [],
        }
    };

    let currentProject = null;

    function openProjectModal(project) {
        currentProject = project;
        const modal = document.getElementById('projectViewModal');
        const content = document.getElementById('projectViewContent');

        const techHtml = project.technologies && project.technologies.length > 0 
            ? project.technologies.map(tech => `<span class="px-4 py-2 bg-gradient-to-r from-purple-50 to-indigo-50 text-purple-700 rounded-lg text-sm font-medium border border-purple-100">${tech}</span>`).join('')
            : '';

        // Build gallery images HTML
        let galleryHtml = '';
        if (project.images && project.images.length > 0) {
            galleryHtml = `
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center font-arial">
                        <i class="fas fa-images text-purple-600 mr-3"></i>Gallery
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                        ${project.images.map(img => `
                            <div class="relative group rounded-xl overflow-hidden cursor-pointer shadow-lg transform hover:scale-105 transition-all duration-300" onclick="openImageLightbox('${img.image_path}')">
                                <img src="${img.image_path}" alt="Project image" class="w-full h-52 object-cover ring-2 ring-gray-100 rounded-xl">
                                ${img.is_primary ? '<span class="absolute top-3 left-3 bg-yellow-400 text-white text-xs px-3 py-1.5 rounded-full shadow-md font-arial"><i class="fas fa-star mr-1"></i>Primary</span>' : ''}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-4 rounded-xl">
                                    <span class="text-white font-medium font-arial flex items-center"><i class="fas fa-expand mr-2"></i>View Full Size</span>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        // Cover image HTML with gradient overlay
        const coverImageHtml = project.cover_image 
            ? `<div class="w-full h-full relative"><img src="${project.cover_image}" alt="${project.title}" class="w-full h-full object-cover"><div class="absolute inset-0 ring-4 ring-purple-500/30"></div></div>`
            : `<div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-500 shadow-inner"><div class="text-center"><i class="fas fa-project-diagram text-white text-8xl mb-4 drop-shadow-lg"></i><p class="text-white/80 text-lg font-arial">No Preview Available</p></div></div>`;

        content.innerHTML = `
            <div class="relative shadow-2xl rounded-3xl overflow-hidden bg-white">
                <div class="h-96 md:h-[500px] relative overflow-hidden shadow-lg m-4 rounded-2xl">
                    ${coverImageHtml}
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/30 to-transparent shadow-inner"></div>
                    <button onclick="closeProjectView()" class="absolute top-6 right-6 w-12 h-12 bg-white/25 hover:bg-white/45 backdrop-blur-sm rounded-full flex items-center justify-center text-white text-xl transition-all duration-300 hover:rotate-90 shadow-lg">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="absolute bottom-0 left-0 right-0 p-8">
                        <div class="flex items-center gap-3 mb-4">
                            ${project.is_featured ? '<span class="px-4 py-1.5 bg-gradient-to-r from-yellow-400 to-orange-500 text-white rounded-full text-sm font-bold shadow-lg ring-2 ring-yellow-400/50 flex items-center"><i class="fas fa-star mr-2"></i>Featured Project</span>' : ''}
                        </div>
                        <h2 class="text-4xl md:text-5xl font-bold text-white mb-3 drop-shadow-lg font-arial">${project.title}</h2>
                        <div class="flex items-center gap-5 text-white/85 text-lg font-arial">
                            ${project.project_url && project.project_url !== '#' ? `<a href="${project.project_url}" target="_blank" class="flex items-center hover:text-white transition shadow-md px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20"><i class="fas fa-external-link-alt mr-2"></i>Live Demo</a>` : ''}
                            ${project.github_url && project.github_url !== '#' ? `<a href="${project.github_url}" target="_blank" class="flex items-center hover:text-white transition shadow-md px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20"><i class="fab fa-github mr-2"></i>Source Code</a>` : ''}
                        </div>
                    </div>
                </div>
                <div class="p-8 max-h-[65vh] overflow-y-auto bg-gradient-to-b from-white to-gray-50 m-4 mt-0 rounded-b-3xl shadow-lg">
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center font-arial">
                            <span class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4 shadow-md ring-2 ring-purple-200"><i class="fas fa-info-circle text-purple-600 text-lg"></i></span>About This Project
                        </h3>
                        <div class="pl-16">
                            <p class="text-gray-700 leading-relaxed text-lg font-arial shadow-sm p-4 bg-white rounded-xl border border-gray-100">${project.description || 'No description available.'}</p>
                        </div>
                    </div>
                    ${galleryHtml}
                    ${techHtml ? `
                        <div class="mb-8">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center font-arial">
                                <span class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4 shadow-md ring-2 ring-purple-200"><i class="fas fa-code text-purple-600 text-lg"></i></span>Technologies Used
                            </h3>
                            <div class="pl-16 flex flex-wrap gap-3">
                                ${project.technologies.map(tech => `<span class="px-5 py-2.5 bg-gradient-to-r from-purple-50 to-indigo-50 text-purple-800 rounded-full text-base font-semibold border border-purple-200 shadow-md hover:shadow-lg transition-all">${tech}</span>`).join('')}
                            </div>
                        </div>
                    ` : ''}
                    <div class="flex flex-wrap gap-4 pt-6 border-t-2 border-gray-200">
                        ${project.project_url && project.project_url !== '#' ? `
                            <a href="${project.project_url}" target="_blank" class="group bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-8 py-4 rounded-xl font-bold hover:shadow-xl hover:shadow-purple-500/30 transition-all duration-300 flex items-center font-arial">
                                <i class="fas fa-external-link-alt mr-3 group-hover:translate-x-1 transition-transform"></i>Live Demo
                            </a>
                        ` : ''}
                        ${project.github_url && project.github_url !== '#' ? `
                            <a href="${project.github_url}" target="_blank" class="bg-gray-800 text-white px-8 py-4 rounded-xl font-bold hover:bg-gray-900 hover:shadow-xl transition-all duration-300 flex items-center font-arial">
                                <i class="fab fa-github mr-3"></i>View Code
                            </a>
                        ` : ''}
                        <button onclick="closeProjectView()" class="bg-gray-100 text-gray-700 px-8 py-4 rounded-xl font-bold hover:bg-gray-200 hover:shadow-xl transition-all duration-300 flex items-center font-arial">
                            <i class="fas fa-times mr-3"></i>Close
                        </button>
                    </div>
                </div>
            </div>
        `;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function openProjectModalDefault(id) {
        openProjectModal(defaultProjects[id]);
    }

    function closeProjectView() {
        document.getElementById('projectViewModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    document.getElementById('projectViewModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeProjectView();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeProjectView();
        }
    });

    // Image Lightbox Functions
    function openImageLightbox(imageUrl) {
        const lightbox = document.getElementById('imageLightbox');
        const lightboxImg = document.getElementById('lightboxImage');
        lightboxImg.src = imageUrl;
        lightbox.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeImageLightbox() {
        document.getElementById('imageLightbox').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    document.getElementById('imageLightbox')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeImageLightbox();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageLightbox();
        }
    });
</script>
