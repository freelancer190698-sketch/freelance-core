<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);
const flashError = computed(() => page.props.flash?.error);

const form = useForm({
    name: '',
    email: '',
    phone: '',
    project_type: '',
    message: '',
    file: null,
});

const fileInput = ref(null);
const uploadFileName = ref('');

const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.file = file;
        uploadFileName.value = file.name;
    } else {
        form.file = null;
        uploadFileName.value = '';
    }
};

const removeUploadedFile = () => {
    form.file = null;
    uploadFileName.value = '';
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const setProjectType = (type) => {
    form.project_type = type;
    // Smooth scroll to contact section
    const contactSection = document.getElementById('contact');
    if (contactSection) {
        contactSection.scrollIntoView({ behavior: 'smooth' });
    }
};

const submit = () => {
    form.post(route('queries.store'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            uploadFileName.value = '';
            if (fileInput.value) {
                fileInput.value.value = '';
            }
        },
    });
};
</script>

<template>
    <Head title="TrioWeb Studio | Premium Static & Dynamic Web Solutions" />

    <div class="bg-[#0b0f19] text-slate-100 min-h-screen font-sans selection:bg-purple-600 selection:text-white overflow-x-hidden">
        
        <!-- Header -->
        <header class="fixed top-0 left-0 w-full z-50 glass-panel border-b border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <div class="flex items-center">
                        <a href="/" class="flex items-center space-x-3 group">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 via-purple-600 to-pink-500 flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition-transform duration-300">
                                <i class="fa-solid fa-cubes text-white text-xl"></i>
                            </div>
                            <span class="text-2xl font-bold tracking-tight text-white">Trio<span class="text-indigo-400">Web</span></span>
                        </a>
                    </div>

                    <!-- Desktop Nav -->
                    <nav class="hidden md:flex items-center space-x-8">
                        <a href="#services" class="text-slate-300 hover:text-white font-medium text-sm transition-colors">Services</a>
                        <a href="#showcase" class="text-slate-300 hover:text-white font-medium text-sm transition-colors">Our Work</a>
                        <a href="#team" class="text-slate-300 hover:text-white font-medium text-sm transition-colors">The Team</a>
                        <a href="#contact" class="text-slate-300 hover:text-white font-medium text-sm transition-colors">Start a Project</a>
                        
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="px-4 py-2 rounded-lg bg-slate-800/80 border border-slate-700 hover:bg-slate-700 text-slate-200 hover:text-white font-medium text-xs tracking-wider uppercase transition-all"
                        >
                            <i class="fa-solid fa-gauge mr-1.5 text-indigo-400"></i>Dashboard
                        </Link>
                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="px-4 py-2 rounded-lg bg-slate-800/80 border border-slate-700 hover:bg-slate-700 text-slate-200 hover:text-white font-medium text-xs tracking-wider uppercase transition-all"
                            >
                                <i class="fa-solid fa-lock mr-1.5 text-indigo-400"></i>Login
                            </Link>
                        </template>
                    </nav>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="pt-20">
            <!-- Hero Section -->
            <section class="relative overflow-hidden py-24 lg:py-36 bg-gradient-glow">
                <div class="absolute inset-0 z-0">
                    <div class="absolute top-1/4 left-1/10 w-96 h-96 rounded-full bg-indigo-600/10 blur-3xl"></div>
                    <div class="absolute bottom-1/4 right-1/10 w-96 h-96 rounded-full bg-purple-600/10 blur-3xl"></div>
                </div>

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                        <!-- Hero Text -->
                        <div class="lg:col-span-7 space-y-6 text-left">
                            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-sm font-semibold animate-pulse">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                                <span>Elite Web Engineering Agency</span>
                            </div>
                            
                            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                                High-Performance <span class="text-gradient font-black">Vue & Laravel</span> Applications.
                            </h1>
                            
                            <p class="text-slate-400 text-base sm:text-lg max-w-xl leading-relaxed">
                                We are a collaborative agency of 3 specialists designing beautiful, fully-responsive static and dynamic websites. From portfolios to database portals, we build it with speed, SEO, and absolute security.
                            </p>
                            
                            <div class="flex flex-wrap gap-4 pt-2">
                                <a href="#contact" class="px-6 py-3.5 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold shadow-lg shadow-indigo-600/25 hover:shadow-indigo-600/35 hover:-translate-y-0.5 transition-all">
                                    Send Project Inquiry <i class="fa-solid fa-arrow-right ml-2 text-sm"></i>
                                </a>
                                <a href="#services" class="px-6 py-3.5 rounded-xl bg-slate-800/80 border border-slate-700 hover:bg-slate-700 text-slate-300 hover:text-white font-semibold transition-all">
                                    View Services
                                </a>
                            </div>

                            <!-- Trust Badges -->
                            <div class="pt-8 border-t border-white/5 flex items-center space-x-8">
                                <div>
                                    <div class="text-2xl font-bold text-white">SPA</div>
                                    <div class="text-xs text-slate-500 uppercase tracking-wider">Vue 3 Responsive</div>
                                </div>
                                <div class="h-8 w-px bg-white/10"></div>
                                <div>
                                    <div class="text-2xl font-bold text-white">99+</div>
                                    <div class="text-xs text-slate-500 uppercase tracking-wider">Lighthouse Speed</div>
                                </div>
                                <div class="h-8 w-px bg-white/10"></div>
                                <div>
                                    <div class="text-2xl font-bold text-white">Secure</div>
                                    <div class="text-xs text-slate-500 uppercase tracking-wider">Auth Dashboard</div>
                                </div>
                            </div>
                        </div>

                        <!-- Hero Showcase Mockup -->
                        <div class="lg:col-span-5 relative mt-8 lg:mt-0">
                            <div class="glass-panel p-6 rounded-2xl border border-white/10 shadow-2xl relative z-10 transition-transform duration-500 hover:scale-[1.02]">
                                <div class="flex items-center justify-between pb-4 border-b border-white/5 mb-6">
                                    <div class="flex space-x-1.5">
                                        <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                                        <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                                    </div>
                                    <div class="text-xs text-slate-500 font-mono">App.vue</div>
                                </div>

                                <div class="space-y-4">
                                    <div class="p-4 rounded-xl bg-slate-900/60 border border-indigo-500/20 flex items-center space-x-4">
                                        <div class="w-10 h-10 rounded-lg bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                                            <i class="fa-solid fa-laptop-code text-lg"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-semibold text-white">Static Web Pages</h4>
                                            <p class="text-xs text-slate-500 font-medium">Responsive landing pages & SaaS sites.</p>
                                        </div>
                                    </div>

                                    <div class="p-4 rounded-xl bg-slate-900/60 border border-purple-500/20 flex items-center space-x-4">
                                        <div class="w-10 h-10 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-400">
                                            <i class="fa-solid fa-database text-lg"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-semibold text-white">Dynamic Database Apps</h4>
                                            <p class="text-xs text-slate-500 font-medium">Laravel logic, APIs, secure logins.</p>
                                        </div>
                                    </div>

                                    <div class="p-4 rounded-xl bg-slate-900/60 border border-pink-500/20 flex items-center space-x-4 animate-pulse">
                                        <div class="w-10 h-10 rounded-lg bg-pink-500/10 flex items-center justify-center text-pink-400">
                                            <i class="fa-solid fa-file-arrow-up text-lg"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-semibold text-white">Requirements Upload</h4>
                                            <p class="text-xs text-slate-500 font-medium">Attach PDF/Doc files directly to inquiry.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6 text-center">
                                    <a href="#contact" class="inline-block text-xs font-semibold text-indigo-400 hover:text-indigo-300">
                                        Request free estimation inquiry <i class="fa-solid fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="absolute -inset-1 bg-gradient-to-tr from-indigo-500 to-purple-500 rounded-2xl blur-xl opacity-30 z-0"></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Services Section -->
            <section id="services" class="py-20 bg-slate-950/40 relative">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                        <h2 class="text-xs font-semibold text-indigo-400 uppercase tracking-widest">Our Services</h2>
                        <p class="text-3xl sm:text-4xl font-extrabold text-white">What We Build For You</p>
                        <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                            We combine static simplicity with dynamic database power using Vue 3 and Laravel frameworks.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Service 1: Static Sites -->
                        <div class="glass-card p-8 rounded-2xl flex flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 mb-6">
                                    <i class="fa-solid fa-laptop-code text-xl"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-3">Sleek Static Websites</h3>
                                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                                    Gorgeous designs, SEO optimization, and lightning speed. Perfect for portfolios, SaaS previews, landing pages, and corporate presentations.
                                </p>
                                <ul class="space-y-3 mb-8 text-sm text-slate-300">
                                    <li class="flex items-center"><i class="fa-regular fa-circle-check text-indigo-400 mr-3"></i> Fully responsive grid layouts</li>
                                    <li class="flex items-center"><i class="fa-regular fa-circle-check text-indigo-400 mr-3"></i> Extreme page speed scores</li>
                                    <li class="flex items-center"><i class="fa-regular fa-circle-check text-indigo-400 mr-3"></i> Built-in SEO metadata structures</li>
                                    <li class="flex items-center"><i class="fa-regular fa-circle-check text-indigo-400 mr-3"></i> Minimal hosting maintenance costs</li>
                                </ul>
                            </div>
                            <button @click="setProjectType('static')" class="text-left inline-flex items-center text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition-colors">
                                Inquire Static Website <i class="fa-solid fa-arrow-right ml-2"></i>
                            </button>
                        </div>

                        <!-- Service 2: Dynamic Apps -->
                        <div class="glass-card p-8 rounded-2xl flex flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center text-purple-400 mb-6">
                                    <i class="fa-solid fa-server text-xl"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-3">Custom Dynamic Web Apps</h3>
                                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                                    Interactive databases, secure member logins, CMS panels, E-commerce hubs, and real-time dashboard systems tailored to your company needs.
                                </p>
                                <ul class="space-y-3 mb-8 text-sm text-slate-300">
                                    <li class="flex items-center"><i class="fa-regular fa-circle-check text-purple-400 mr-3"></i> Secure authentication & user credentials</li>
                                    <li class="flex items-center"><i class="fa-regular fa-circle-check text-purple-400 mr-3"></i> Dynamic database operations (MySQL)</li>
                                    <li class="flex items-center"><i class="fa-regular fa-circle-check text-purple-400 mr-3"></i> Responsive Vue.js SPA panels</li>
                                    <li class="flex items-center"><i class="fa-regular fa-circle-check text-purple-400 mr-3"></i> Complete client file upload support</li>
                                </ul>
                            </div>
                            <button @click="setProjectType('dynamic')" class="text-left inline-flex items-center text-sm font-semibold text-purple-400 hover:text-purple-300 transition-colors">
                                Inquire Dynamic App <i class="fa-solid fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Showcase Section -->
            <section id="showcase" class="py-20 relative">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                        <h2 class="text-xs font-semibold text-indigo-400 uppercase tracking-widest">Our Work</h2>
                        <p class="text-3xl sm:text-4xl font-extrabold text-white">Interactive Web Showcase</p>
                        <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                            A preview of custom project modules we regularly deliver to clients.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="glass-card rounded-2xl overflow-hidden group">
                            <div class="h-48 bg-gradient-to-tr from-slate-900 to-indigo-950 flex items-center justify-center p-6 relative">
                                <i class="fa-solid fa-shop text-5xl text-indigo-400/80 group-hover:scale-110 transition-transform duration-300"></i>
                                <span class="absolute top-4 right-4 px-2 py-1 text-xs rounded bg-purple-500/20 border border-purple-500/30 text-purple-400 font-bold">Dynamic</span>
                            </div>
                            <div class="p-6 space-y-3">
                                <h4 class="text-lg font-bold text-white">E-Commerce Marketplace</h4>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    Featuring customized checkout modules, product filtration tables, and admin controls.
                                </p>
                            </div>
                        </div>

                        <div class="glass-card rounded-2xl overflow-hidden group">
                            <div class="h-48 bg-gradient-to-tr from-slate-900 to-pink-950 flex items-center justify-center p-6 relative">
                                <i class="fa-solid fa-laptop text-5xl text-pink-400/80 group-hover:scale-110 transition-transform duration-300"></i>
                                <span class="absolute top-4 right-4 px-2 py-1 text-xs rounded bg-indigo-500/20 border border-indigo-500/30 text-indigo-400 font-bold">Static</span>
                            </div>
                            <div class="p-6 space-y-3">
                                <h4 class="text-lg font-bold text-white">Premium Portfolio Template</h4>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    Speed optimized landing page featuring sleek scroll animations, SEO tagging, and maps.
                                </p>
                            </div>
                        </div>

                        <div class="glass-card rounded-2xl overflow-hidden group">
                            <div class="h-48 bg-gradient-to-tr from-slate-900 to-emerald-950 flex items-center justify-center p-6 relative">
                                <i class="fa-solid fa-chart-line text-5xl text-emerald-400/80 group-hover:scale-110 transition-transform duration-300"></i>
                                <span class="absolute top-4 right-4 px-2 py-1 text-xs rounded bg-purple-500/20 border border-purple-500/30 text-purple-400 font-bold">Dynamic</span>
                            </div>
                            <div class="p-6 space-y-3">
                                <h4 class="text-lg font-bold text-white">Customer Support Portal</h4>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    Custom dashboard for query records, file downloads, and agent status tracking.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Team Section -->
            <section id="team" class="py-20 bg-slate-950/40 relative">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                        <h2 class="text-xs font-semibold text-indigo-400 uppercase tracking-widest">Our Team</h2>
                        <p class="text-3xl sm:text-4xl font-extrabold text-white">Meet the 3 Specialists</p>
                        <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                            Each of us brings unique focus to Frontend design, backend logic, and optimization.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="glass-panel p-6 rounded-2xl text-center space-y-4 hover:-translate-y-1 transition-all duration-300">
                            <div class="w-24 h-24 mx-auto rounded-full bg-indigo-500/10 flex items-center justify-center text-indigo-400 border border-indigo-500/20">
                                <i class="fa-solid fa-user-gear text-4xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Amal</h3>
                                <p class="text-xs text-indigo-400 font-semibold uppercase tracking-wider">Lead Full-Stack Developer</p>
                            </div>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                Manages custom Laravel MVC controllers, database logic, secure auth systems, and API endpoints.
                            </p>
                            <div class="flex justify-center space-x-2 text-[10px] text-slate-500">
                                <span class="px-2 py-0.5 bg-slate-900 border border-white/5 rounded">Laravel</span>
                                <span class="px-2 py-0.5 bg-slate-900 border border-white/5 rounded">PHP</span>
                                <span class="px-2 py-0.5 bg-slate-900 border border-white/5 rounded">MySQL</span>
                            </div>
                        </div>

                        <div class="glass-panel p-6 rounded-2xl text-center space-y-4 hover:-translate-y-1 transition-all duration-300">
                            <div class="w-24 h-24 mx-auto rounded-full bg-purple-500/10 flex items-center justify-center text-purple-400 border border-purple-500/20">
                                <i class="fa-solid fa-user-ninja text-4xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Rahul</h3>
                                <p class="text-xs text-purple-400 font-semibold uppercase tracking-wider">Lead Frontend Specialist</p>
                            </div>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                Crafts premium responsive interfaces, fluid animations, page transitions, and interactive components.
                            </p>
                            <div class="flex justify-center space-x-2 text-[10px] text-slate-500">
                                <span class="px-2 py-0.5 bg-slate-900 border border-white/5 rounded">Vue 3</span>
                                <span class="px-2 py-0.5 bg-slate-900 border border-white/5 rounded">Tailwind</span>
                                <span class="px-2 py-0.5 bg-slate-900 border border-white/5 rounded">JavaScript</span>
                            </div>
                        </div>

                        <div class="glass-panel p-6 rounded-2xl text-center space-y-4 hover:-translate-y-1 transition-all duration-300">
                            <div class="w-24 h-24 mx-auto rounded-full bg-pink-500/10 flex items-center justify-center text-pink-400 border border-pink-500/20">
                                <i class="fa-solid fa-user-shield text-4xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Sneha</h3>
                                <p class="text-xs text-pink-400 font-semibold uppercase tracking-wider">SEO & Speed Architect</p>
                            </div>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                Optimizes loading speeds, Google core web vitals, metadata, and accessibility parameters.
                            </p>
                            <div class="flex justify-center space-x-2 text-[10px] text-slate-500">
                                <span class="px-2 py-0.5 bg-slate-900 border border-white/5 rounded">SEO</span>
                                <span class="px-2 py-0.5 bg-slate-900 border border-white/5 rounded">Core Vitals</span>
                                <span class="px-2 py-0.5 bg-slate-900 border border-white/5 rounded">Security</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Inquiry Form Section -->
            <section id="contact" class="py-20 relative">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-12 space-y-4">
                        <h2 class="text-xs font-semibold text-indigo-400 uppercase tracking-widest">Get Started</h2>
                        <p class="text-3xl sm:text-4xl font-extrabold text-white">Send Us Your Requirement Details</p>
                        <p class="text-slate-400 text-sm max-w-xl mx-auto">
                            Fill out the details below and attach your requirements file (PDF, Document or Zip) for a comprehensive estimation.
                        </p>
                    </div>

                    <!-- Flash Message success -->
                    <div v-if="flashSuccess" class="mb-8 p-6 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-start space-x-4 shadow-xl">
                        <i class="fa-solid fa-circle-check text-2xl mt-0.5 animate-bounce"></i>
                        <div>
                            <h4 class="font-bold text-white text-md">Submission Successful!</h4>
                            <p class="text-sm mt-1">{{ flashSuccess }}</p>
                        </div>
                    </div>

                    <!-- Validation Errors -->
                    <div v-if="form.errors && Object.keys(form.errors).length > 0" class="mb-8 p-6 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 flex items-start space-x-4 shadow-xl">
                        <i class="fa-solid fa-triangle-exclamation text-2xl mt-0.5"></i>
                        <div>
                            <h4 class="font-bold text-white text-md">Please Correct the Errors Below:</h4>
                            <ul class="list-disc pl-5 mt-2 text-sm space-y-1">
                                <li v-for="(error, key) in form.errors" :key="key">{{ error }}</li>
                            </ul>
                        </div>
                    </div>

                    <div class="glass-panel p-8 rounded-2xl border border-white/10 shadow-2xl">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Name -->
                                <div class="space-y-2">
                                    <label for="name" class="block text-sm font-semibold text-slate-300">Your Name <span class="text-rose-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-regular fa-user"></i></span>
                                        <input type="text" name="name" id="name" v-model="form.name" required placeholder="John Doe" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-900/50 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm">
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="space-y-2">
                                    <label for="email" class="block text-sm font-semibold text-slate-300">Your Email <span class="text-rose-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-regular fa-envelope"></i></span>
                                        <input type="email" name="email" id="email" v-model="form.email" required placeholder="john@example.com" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-900/50 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Phone -->
                                <div class="space-y-2">
                                    <label for="phone" class="block text-sm font-semibold text-slate-300">Phone Number <span class="text-xs text-slate-500">(Optional)</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-phone"></i></span>
                                        <input type="text" name="phone" id="phone" v-model="form.phone" placeholder="+1 (555) 000-0000" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-900/50 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm">
                                    </div>
                                </div>

                                <!-- Project Type -->
                                <div class="space-y-2">
                                    <label for="project_type" class="block text-sm font-semibold text-slate-300">Project Type <span class="text-rose-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-laptop-code"></i></span>
                                        <select name="project_type" id="project_type" v-model="form.project_type" required class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-900/50 border border-white/10 text-slate-300 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm appearance-none cursor-pointer">
                                            <option value="" disabled>Select project type...</option>
                                            <option value="static">Premium Static Website (Portfolio, Landing Page)</option>
                                            <option value="dynamic">Dynamic Web Application (Custom, Laravel Database)</option>
                                            <option value="ecommerce">E-commerce Marketplace Store</option>
                                            <option value="other">Other Custom Web Solution</option>
                                        </select>
                                        <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 pointer-events-none"><i class="fa-solid fa-chevron-down"></i></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Requirements file upload (Optional) -->
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-slate-300">Requirements Document <span class="text-xs text-slate-500">(Optional - PDF, Word, Txt or Zip)</span></label>
                                <div class="relative flex flex-col items-center justify-center p-6 border-2 border-dashed border-white/10 hover:border-indigo-500/50 rounded-xl bg-slate-900/20 transition-all cursor-pointer">
                                    <input type="file" ref="fileInput" id="file" @change="handleFileUpload" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept=".pdf,.doc,.docx,.txt,.zip">
                                    <div class="flex flex-col items-center space-y-2 pointer-events-none">
                                        <i class="fa-solid fa-cloud-arrow-up text-3xl text-indigo-400"></i>
                                        <span class="text-xs font-semibold text-slate-300" v-if="!uploadFileName">Drag & drop or click to upload file</span>
                                        <div class="flex items-center space-x-2 text-emerald-400 text-xs font-bold" v-else>
                                            <i class="fa-regular fa-file-pdf"></i>
                                            <span>{{ uploadFileName }}</span>
                                        </div>
                                        <span class="text-[10px] text-slate-500">Max size: 10MB</span>
                                    </div>
                                </div>
                                <div class="text-right" v-if="uploadFileName">
                                    <button type="button" @click="removeUploadedFile" class="text-[10px] font-bold text-rose-400 hover:text-rose-300 hover:underline">
                                        <i class="fa-regular fa-trash-can mr-1"></i> Remove File
                                    </button>
                                </div>
                            </div>

                            <!-- Message / Project Details -->
                            <div class="space-y-2">
                                <label for="message" class="block text-sm font-semibold text-slate-300">Project Details & Requirements <span class="text-rose-500">*</span></label>
                                <textarea name="message" id="message" v-model="form.message" required rows="5" placeholder="Briefly describe your business goals and dynamic/static requirements..." class="w-full p-4 rounded-xl bg-slate-900/50 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm resize-y"></textarea>
                            </div>

                            <div class="text-center pt-2">
                                <button type="submit" :disabled="form.processing" class="w-full sm:w-auto px-10 py-4 rounded-xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 hover:from-indigo-500 hover:via-purple-500 hover:to-pink-400 text-white font-bold tracking-wide shadow-lg shadow-indigo-600/30 hover:shadow-indigo-600/40 hover:-translate-y-0.5 transition-all cursor-pointer disabled:opacity-50">
                                    <span v-if="form.processing"><i class="fa-solid fa-spinner animate-spin mr-2"></i> Submitting...</span>
                                    <span v-else><i class="fa-solid fa-paper-plane mr-2 text-sm"></i> Send Project Details</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-[#070a12] border-t border-white/5 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center">
                                <i class="fa-solid fa-cubes text-white text-md"></i>
                            </div>
                            <span class="text-xl font-bold tracking-tight text-white">Trio<span class="text-indigo-400">Web</span></span>
                        </div>
                        <p class="text-slate-400 text-xs max-w-sm leading-relaxed">
                            A collaborative team of 3 web engineers building dynamic web apps and static layouts.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-slate-200 uppercase tracking-wider mb-4">Navigation</h3>
                        <ul class="space-y-2 text-xs">
                            <li><a href="#services" class="text-slate-400 hover:text-white transition-colors">Services</a></li>
                            <li><a href="#showcase" class="text-slate-400 hover:text-white transition-colors">Our Work</a></li>
                            <li><a href="#team" class="text-slate-400 hover:text-white transition-colors">The Team</a></li>
                            <li><a href="#contact" class="text-slate-400 hover:text-white transition-colors">Inquire Now</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-slate-200 uppercase tracking-wider mb-4">Secure Portal</h3>
                        <ul class="space-y-2 text-xs">
                            <li>
                                <Link :href="route('dashboard')" class="text-slate-400 hover:text-white flex items-center transition-colors">
                                    <i class="fa-solid fa-shield-halved mr-2 text-indigo-400"></i>Inquiry Board Dashboard
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="border-t border-white/5 pt-8 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-500">
                    <p>&copy; 2026 TrioWeb Studio. All rights reserved.</p>
                    <div class="flex space-x-6 mt-4 sm:mt-0">
                        <a href="#" class="hover:text-slate-400 transition-colors"><i class="fa-brands fa-github text-lg"></i></a>
                        <a href="#" class="hover:text-slate-400 transition-colors"><i class="fa-brands fa-linkedin text-lg"></i></a>
                        <a href="#" class="hover:text-slate-400 transition-colors"><i class="fa-brands fa-twitter text-lg"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
