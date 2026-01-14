<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>PowerLux | Smart Solar Energy Enterprise</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .glass {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }
            .text-glow {
                text-shadow: 0 0 20px rgba(74, 222, 128, 0.5);
            }
            @keyframes bounce-slow {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }
            .animate-bounce-slow {
                animation: bounce-slow 4s ease-in-out infinite;
            }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="bg-[#050505] text-white min-h-screen selection:bg-green-500 selection:text-white">
        <!-- Navigation -->
        <nav x-data="{ mobileMenuOpen: false }" class="fixed top-0 w-full z-50 glass border-b border-white/5">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between font-outfit">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center shadow-lg shadow-green-500/20">
                        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold tracking-tight">Power<span class="text-green-500">Lux</span></span>
                </div>
                
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-400">
                    <a href="#" class="hover:text-green-400 transition-colors">Residential</a>
                    <a href="#" class="hover:text-green-400 transition-colors">Commercial</a>
                    <a href="#" class="hover:text-green-400 transition-colors">Technology</a>
                    <a href="#" class="hover:text-green-400 transition-colors">Support</a>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 bg-white text-black rounded-full font-semibold text-sm hover:bg-green-500 transition-all">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium hover:text-green-400 transition-colors">Log in</a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-green-500 text-black rounded-full font-semibold text-sm hover:bg-green-400 transition-all shadow-lg shadow-green-500/20">Get Started</a>
                        @endauth
                    </div>
                    
                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-gray-400 hover:text-white transition-colors">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu Overlay -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-4"
                 class="md:hidden glass border-b border-white/5 py-8 px-6 space-y-6" x-cloak>
                <div class="flex flex-col gap-6 text-lg font-medium">
                    <a href="#" class="text-gray-400 hover:text-green-400 transition-colors">Residential</a>
                    <a href="#" class="text-gray-400 hover:text-green-400 transition-colors">Commercial</a>
                    <a href="#" class="text-gray-400 hover:text-green-400 transition-colors">Technology</a>
                    <a href="#" class="text-gray-400 hover:text-green-400 transition-colors">Support</a>
                </div>
                <div class="pt-6 border-t border-white/5 flex flex-col gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="w-full text-center py-4 bg-white text-black rounded-2xl font-bold">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="w-full text-center py-4 glass text-white rounded-2xl font-bold">Log in</a>
                        <a href="{{ route('register') }}" class="w-full text-center py-4 bg-green-500 text-black rounded-2xl font-bold">Get Started</a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="relative pt-20">
            <div class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
                <div class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-green-600 to-green-900 opacity-20 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]"></div>
            </div>

            <div class="max-w-7xl mx-auto px-6 py-24 lg:py-32 flex flex-col lg:flex-row items-center gap-16">
                <div class="flex-1 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-500/10 border border-green-500/20 text-green-400 text-xs font-semibold mb-6">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        Powering the Future of Solar
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-bold tracking-tight mb-8 leading-[1.1]">
                        Clean Energy <br/>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-600 italic">Redefined.</span>
                    </h1>
                    <p class="text-lg text-gray-400 mb-10 max-w-xl mx-auto lg:mx-0">
                        Experience the next generation of solar enterprise management. PowerLux delivers smart energy solutions for residential and commercial infrastructure with real-time monitoring.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                        <button class="w-full sm:w-auto px-8 py-4 bg-green-500 text-black rounded-full font-bold text-lg hover:bg-green-400 transition-all transform hover:scale-105 shadow-xl shadow-green-500/25">
                            Inquire Now
                        </button>
                        <button class="w-full sm:w-auto px-8 py-4 glass text-white rounded-full font-bold text-lg hover:bg-white/10 transition-all">
                            View Methodology
                        </button>
                    </div>
                    
                    <div class="mt-12 flex items-center gap-8 justify-center lg:justify-start opacity-50 grayscale transition-all hover:grayscale-0 hover:opacity-100">
                        <span class="text-xs font-bold uppercase tracking-widest text-gray-500">Trusted By</span>
                        <div class="flex gap-6 items-center">
                            <span class="text-xl font-black">SOLARIS</span>
                            <span class="text-xl font-black">ECOGRID</span>
                            <span class="text-xl font-black">HELIOS</span>
                        </div>
                    </div>
                </div>

                <div class="flex-1 relative">
                    <div class="relative z-10 rounded-2xl overflow-hidden border border-white/10 shadow-2xl">
                        <img src="/hero_solar.png" alt="Solar Home Infrastructure" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#050505] via-transparent to-transparent opacity-60"></div>
                        
                        <!-- Floating Glass Stats Card -->
                        <div class="absolute bottom-6 right-6 glass p-6 rounded-xl border border-white/20 animate-bounce-slow">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-green-500/20 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-xs font-medium uppercase tracking-wider">Daily Generation</p>
                                    <p class="text-2xl font-bold">142.8 <span class="text-sm font-normal text-green-400">kWh</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <section class="py-24 bg-white/5">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass p-8 rounded-3xl hover:border-green-500/30 transition-all group">
                    <div class="w-12 h-12 bg-green-500/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-green-500 transition-colors">
                        <svg class="w-6 h-6 text-green-400 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Enterprise Security</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Advanced encryption and monitoring protocols to protect your energy infrastructure and data.</p>
                </div>
                
                <div class="glass p-8 rounded-3xl hover:border-green-500/30 transition-all group">
                    <div class="w-12 h-12 bg-green-500/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-green-500 transition-colors">
                        <svg class="w-6 h-6 text-green-400 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Real-time Analytics</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Monitor generation and consumption metrics in real-time with our proprietary PowerLink™ technology.</p>
                </div>

                <div class="glass p-8 rounded-3xl hover:border-green-500/30 transition-all group">
                    <div class="w-12 h-12 bg-green-500/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-green-500 transition-colors">
                        <svg class="w-6 h-6 text-green-400 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Unmatched Efficiency</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Our advanced panel positioning and inverter optimization ensures maximum yield from your setup.</p>
                </div>
            </div>
        </section>

        <!-- About Us Section -->
        <section class="py-24 relative overflow-hidden bg-[#0a0a0a]">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_50%_120%,rgba(74,222,128,0.1),transparent)]"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="flex flex-col lg:flex-row gap-16 items-center">
                    <div class="flex-1">
                        <span class="text-xs font-black text-green-500 uppercase tracking-[0.3em] mb-4 block">Our Legacy</span>
                        <h2 class="text-4xl lg:text-6xl font-bold mb-8 leading-tight italic">Who we <br/><span class="text-green-500">Are.</span></h2>
                        <div class="space-y-6 text-gray-400 leading-relaxed text-lg italic">
                            <p>PowerLux isn't just a solar company; we are an energy architecture firm dedicated to the professionalization of green technology. Founded on the principles of efficiency and transparency, we aim to bridge the gap between traditional energy and the smart grid of tomorrow.</p>
                            <p>Our methodology combines high-end engineering with proprietary monitoring software to deliver an unmatched energy experience for both residential and commercial sectors.</p>
                        </div>
                    </div>

                    <div class="flex-1 grid grid-cols-1 gap-6">
                        <div class="glass p-10 rounded-[2.5rem] border border-white/5 hover:border-green-500/30 transition-all group">
                            <div class="flex gap-6">
                                <div class="w-14 h-14 bg-green-500/10 rounded-2xl flex items-center justify-center shrink-0">
                                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-width="2"/></svg>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-white mb-2 italic">Our Mission</h4>
                                    <p class="text-sm text-gray-500 italic">To accelerate the global transition to sustainable energy through precision engineering and smart monitoring systems.</p>
                                </div>
                            </div>
                        </div>

                        <div class="glass p-10 rounded-[2.5rem] border border-white/5 hover:border-green-500/30 transition-all group">
                            <div class="flex gap-6">
                                <div class="w-14 h-14 bg-green-500/10 rounded-2xl flex items-center justify-center shrink-0">
                                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2"/></svg>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-white mb-2 italic">Our Vision</h4>
                                    <p class="text-sm text-gray-500 italic">A world where every structure is its own clean power plant, contributing to a decentralized and resilient energy future.</p>
                                </div>
                            </div>
                        </div>

                        <div class="glass p-10 rounded-[2.5rem] border border-white/5 hover:border-green-500/30 transition-all group">
                            <div class="flex gap-6">
                                <div class="w-14 h-14 bg-green-500/10 rounded-2xl flex items-center justify-center shrink-0">
                                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2"/></svg>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-white mb-2 italic">Core Values</h4>
                                    <p class="text-sm text-gray-500 italic">Integrity in engineering, security in data, and excellence in customer life-cycle management.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Solar Packages & Products Section -->
        <section class="py-24 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-40 w-96 h-96 bg-green-500/5 rounded-full blur-3xl"></div>
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl lg:text-5xl font-bold mb-6">Solar Packages & Products</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">
                        Engineered for excellence. Our predefined systems are optimized for performance, scalability, and seamless integration into professional quotations and sales proposals.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- 3.5kVA Package -->
                    <div class="glass p-1 p-0.5 rounded-[2.5rem] bg-gradient-to-b from-white/10 to-transparent hover:from-green-500/20 transition-all duration-500">
                        <div class="bg-[#0a0a0a] rounded-[2.4rem] p-10 h-full flex flex-col">
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-14 h-14 bg-green-500/10 rounded-2xl flex items-center justify-center">
                                    <span class="text-green-500 font-black text-xl italic">3.5</span>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-green-500 uppercase tracking-widest">Entry Level</p>
                                    <h4 class="text-2xl font-bold italic">kVA Essential</h4>
                                </div>
                            </div>
                            <ul class="space-y-4 mb-10 flex-grow">
                                <li class="flex items-center gap-3 text-sm text-gray-400">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Residential Focused
                                </li>
                                <li class="flex items-center gap-3 text-sm text-gray-400">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Off-grid / On-grid compatible
                                </li>
                                <li class="flex items-center gap-3 text-sm text-gray-400">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Scalable architecture
                                </li>
                            </ul>
                            <button class="w-full py-4 glass rounded-2xl text-sm font-bold uppercase tracking-widest hover:bg-white/10 transition-all">Add to Proposal</button>
                        </div>
                    </div>

                    <!-- 5kVA Package -->
                    <div class="glass p-1 p-0.5 rounded-[2.5rem] bg-gradient-to-b from-green-500/30 to-transparent transition-all duration-500 scale-105 shadow-2xl shadow-green-500/10">
                        <div class="bg-[#0a0a0a] rounded-[2.4rem] p-10 h-full flex flex-col relative overflow-hidden">
                            <div class="absolute top-0 right-0 bg-green-500 text-black text-[10px] font-black px-6 py-1.5 transform rotate-45 translate-x-6 translate-y-3 uppercase tracking-widest">Popular</div>
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-14 h-14 bg-green-500 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/20">
                                    <span class="text-black font-black text-xl italic">5.0</span>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-green-500 uppercase tracking-widest">Mid-Range</p>
                                    <h4 class="text-2xl font-bold italic">kVA Professional</h4>
                                </div>
                            </div>
                            <ul class="space-y-4 mb-10 flex-grow">
                                <li class="flex items-center gap-3 text-sm text-gray-300">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Hybrid Optimization
                                </li>
                                <li class="flex items-center gap-3 text-sm text-gray-300">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Advanced Load Balancing
                                </li>
                                <li class="flex items-center gap-3 text-sm text-gray-300">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Smart Grid Integration
                                </li>
                            </ul>
                            <button class="w-full py-4 bg-green-500 text-black rounded-2xl text-sm font-bold uppercase tracking-widest hover:bg-green-400 transition-all shadow-xl shadow-green-500/20">Add to Quotation</button>
                        </div>
                    </div>

                    <!-- 10kVA+ Package -->
                    <div class="glass p-1 p-0.5 rounded-[2.5rem] bg-gradient-to-b from-white/10 to-transparent hover:from-green-500/20 transition-all duration-500">
                        <div class="bg-[#0a0a0a] rounded-[2.4rem] p-10 h-full flex flex-col">
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-14 h-14 bg-green-500/10 rounded-2xl flex items-center justify-center">
                                    <span class="text-green-500 font-black text-xl italic">10+</span>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-green-500 uppercase tracking-widest">High Performance</p>
                                    <h4 class="text-2xl font-bold italic">kVA Enterprise</h4>
                                </div>
                            </div>
                            <ul class="space-y-4 mb-10 flex-grow">
                                <li class="flex items-center gap-3 text-sm text-gray-400">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Industrial Configuration
                                </li>
                                <li class="flex items-center gap-3 text-sm text-gray-400">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Custom Grid Synthesis
                                </li>
                                <li class="flex items-center gap-3 text-sm text-gray-400">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Redundant Power Array
                                </li>
                            </ul>
                            <button class="w-full py-4 glass rounded-2xl text-sm font-bold uppercase tracking-widest hover:bg-white/10 transition-all">Add to Proposal</button>
                        </div>
                    </div>
                </div>

                <div class="mt-24 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="glass p-12 rounded-[3rem] border border-white/5 flex flex-col md:flex-row items-center gap-8 group hover:border-green-500/20 transition-all">
                        <div class="w-20 h-20 bg-green-500/10 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-width="2"/></svg>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold mb-2 italic">Custom System Topology</h4>
                            <p class="text-gray-400 text-sm">Need something unique? Our engineers can architect Hybrid, Off-grid, or On-grid solutions tailored to your specific infrastructure requirements.</p>
                        </div>
                    </div>
                    
                    <div class="glass p-12 rounded-[3rem] border border-white/5 flex flex-col md:flex-row items-center gap-8 group hover:border-green-500/20 transition-all">
                        <div class="w-20 h-20 bg-green-500/10 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2"/></svg>
                        </div>
                        <div>
                            <h4 class="text-2xl font-bold mb-2 italic">Sales Integration</h4>
                            <p class="text-gray-400 text-sm">Every package is ready for direct inclusion in PowerLux Quotations and high-stakes Sales Proposals for rapid turnaround.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Maintenance & Support Section -->
        <section class="py-24 bg-white/5 relative">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col lg:flex-row items-center gap-16">
                    <div class="flex-1">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-500/10 border border-green-500/20 text-green-400 text-xs font-semibold mb-6 uppercase tracking-widest">
                            After-Sales Excellence
                        </div>
                        <h2 class="text-3xl lg:text-5xl font-bold mb-8 leading-tight">Maintenance & <br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-600">Enterprise Support.</span></h2>
                        <p class="text-gray-400 text-lg mb-10">We don't just install; we manage. PowerLux provides a robust ecosystem for long-term infrastructure health, ensuring your investment remains at peak performance for decades.</p>
                        
                        <div class="space-y-6">
                            <div class="flex gap-4 p-6 glass rounded-2xl hover:bg-white/10 transition-all border border-white/5">
                                <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Recurring Revenue Channel</h4>
                                    <p class="text-sm text-gray-500">Subscription-based maintenance plans designed for enterprise stability and consistent ROI.</p>
                                </div>
                            </div>

                            <div class="flex gap-4 p-6 glass rounded-2xl hover:bg-white/10 transition-all border border-white/5">
                                <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Warranty Tracking</h4>
                                    <p class="text-sm text-gray-500">Automated lifecycle management for panels, inverters, and battery systems with proactive expiration alerts.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="p-8 glass rounded-[2.5rem] bg-gradient-to-br from-white/5 to-transparent border border-white/10">
                            <div class="w-14 h-14 bg-green-500/10 rounded-2xl flex items-center justify-center mb-6">
                                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2"/></svg>
                            </div>
                            <h4 class="text-xl font-bold mb-4 italic text-white">Maintenance Tickets</h4>
                            <p class="text-sm text-gray-500 leading-relaxed mb-6">Real-time issue reporting and dispatch system. Integrated with our staff portal for rapid engineer assignment.</p>
                            <span class="text-[10px] font-black text-green-500 uppercase tracking-widest">Live Dispatch Active</span>
                        </div>

                        <div class="p-8 glass rounded-[2.5rem] bg-gradient-to-br from-green-500/10 to-transparent border border-green-500/20">
                            <div class="w-14 h-14 bg-green-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-green-500/20">
                                <svg class="w-8 h-8 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2"/></svg>
                            </div>
                            <h4 class="text-xl font-bold mb-4 italic text-white">SLA Management</h4>
                            <p class="text-sm text-gray-400 leading-relaxed mb-6">Guaranteed response times and uptime commitments for critical energy infrastructure. Tiered support levels for enterprise clients.</p>
                            <div class="flex gap-2">
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <div class="w-2 h-2 rounded-full bg-green-500/20"></div>
                            </div>
                        </div>

                        <div class="sm:col-span-2 p-8 glass rounded-[2.5rem] border border-white/5 flex items-center justify-between bg-white/[0.02]">
                            <div>
                                <h4 class="font-bold text-lg mb-1 italic">Ready for 24/7 Monitoring?</h4>
                                <p class="text-xs text-gray-500">Connect your system to the PowerLux Support Network today.</p>
                            </div>
                            <button class="px-6 py-3 bg-white text-black rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-green-500 transition-all">Support Portal</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Client Testimonials Section -->
        <section class="py-24 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl lg:text-5xl font-bold mb-6 italic">Trust in <span class="text-green-500">PowerLux.</span></h2>
                    <p class="text-gray-400 max-w-2xl mx-auto italic">Hear from the pioneers who have transformed their energy infrastructure with our smart solar technology.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Testimony 1 -->
                    <div class="glass p-8 rounded-[2rem] border border-white/5 hover:border-green-500/30 transition-all group">
                        <div class="flex flex-col items-center text-center">
                            <div class="w-24 h-24 rounded-full border-4 border-green-500/20 bg-green-500/10 flex items-center justify-center mb-6 group-hover:border-green-500 transition-all">
                                <span class="text-2xl font-black text-green-500 italic">SJ</span>
                            </div>
                            <h4 class="text-lg font-bold text-white mb-1">Sarah Jenkins</h4>
                            <p class="text-[10px] font-black text-green-500 uppercase tracking-widest mb-4">CTO @ NexGen</p>
                            <p class="text-gray-400 text-sm leading-relaxed italic">"PowerLux restructured our entire data center energy grid. The efficiency gains were immediate."</p>
                        </div>
                    </div>

                    <!-- Testimony 2 -->
                    <div class="glass p-8 rounded-[2rem] border border-white/5 hover:border-green-500/30 transition-all group">
                        <div class="flex flex-col items-center text-center">
                            <div class="w-24 h-24 rounded-full border-4 border-green-500/20 bg-green-500/10 flex items-center justify-center mb-6 group-hover:border-green-500 transition-all">
                                <span class="text-2xl font-black text-green-500 italic">DM</span>
                            </div>
                            <h4 class="text-lg font-bold text-white mb-1">David Miller</h4>
                            <p class="text-[10px] font-black text-green-500 uppercase tracking-widest mb-4">Residential Client</p>
                            <p class="text-gray-400 text-sm leading-relaxed italic">"The transition to off-grid was seamless. Their monitoring app gives me total peace of mind."</p>
                        </div>
                    </div>

                    <!-- Testimony 3 -->
                    <div class="glass p-8 rounded-[2rem] border border-white/5 hover:border-green-500/30 transition-all group">
                        <div class="flex flex-col items-center text-center">
                            <div class="w-24 h-24 rounded-full border-4 border-green-500/20 bg-green-500/10 flex items-center justify-center mb-6 group-hover:border-green-500 transition-all">
                                <span class="text-2xl font-black text-green-500 italic">ER</span>
                            </div>
                            <h4 class="text-lg font-bold text-white mb-1">Elena Rodriguez</h4>
                            <p class="text-[10px] font-black text-green-500 uppercase tracking-widest mb-4">Lead Architect</p>
                            <p class="text-gray-400 text-sm leading-relaxed italic">"Integrated solar design is the future. PowerLux provided the technical topology we needed."</p>
                        </div>
                    </div>

                    <!-- Testimony 4 -->
                    <div class="glass p-8 rounded-[2rem] border border-white/5 hover:border-green-500/30 transition-all group">
                        <div class="flex flex-col items-center text-center">
                            <div class="w-24 h-24 rounded-full border-4 border-green-500/20 bg-green-500/10 flex items-center justify-center mb-6 group-hover:border-green-500 transition-all">
                                <span class="text-2xl font-black text-green-500 italic">MT</span>
                            </div>
                            <h4 class="text-lg font-bold text-white mb-1">Marcus Thorne</h4>
                            <p class="text-[10px] font-black text-green-500 uppercase tracking-widest mb-4">Ops Manager</p>
                            <p class="text-gray-400 text-sm leading-relaxed italic">"Their industrial kVA arrays are a powerhouse. We've seen a 40% reduction in grid dependency."</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Location & Contact Section -->
        <section class="py-24 relative bg-white/[0.02]">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col lg:flex-row gap-16">
                    <!-- Location Detail -->
                    <div class="flex-1">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-500/10 border border-green-500/20 text-green-400 text-xs font-semibold mb-6 uppercase tracking-widest">
                            Global Presence
                        </div>
                        <h2 class="text-3xl lg:text-5xl font-bold mb-8 italic">Find <span class="text-green-500">Us.</span></h2>
                        
                        <div class="space-y-10">
                            <div class="flex gap-6 items-start">
                                <div class="w-12 h-12 bg-green-500/10 rounded-2xl flex items-center justify-center shrink-0 border border-green-500/20">
                                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-width="2"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"/></svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-white mb-2 italic">Global Headquarters</h4>
                                    <p class="text-gray-500 text-sm leading-relaxed italic">101 Energy Way, Suite 500<br/>Silicon Valley, CA 94025<br/>United States</p>
                                </div>
                            </div>

                            <div class="flex gap-6 items-start">
                                <div class="w-12 h-12 bg-green-500/10 rounded-2xl flex items-center justify-center shrink-0 border border-green-500/20">
                                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-width="2"/></svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-white mb-2 italic">General Inquiries</h4>
                                    <p class="text-gray-500 text-sm italic">enterprise@powerlux.com</p>
                                    <p class="text-gray-500 text-sm italic">+1 (800) SOLAR-LUX</p>
                                </div>
                            </div>

                            <!-- Stylized Map Placeholder -->
                            <div class="relative w-full h-48 rounded-[2rem] overflow-hidden border border-white/10 glass group">
                                <div class="absolute inset-0 bg-green-500/5 group-hover:bg-green-500/10 transition-all"></div>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full animate-ping mx-auto mb-2"></div>
                                        <span class="text-[10px] font-black text-green-500 uppercase tracking-widest">Live HQ Status: Online</span>
                                    </div>
                                </div>
                                <!-- Decorative Map Lines -->
                                <svg class="absolute inset-0 w-full h-full opacity-10 pointer-events-none" viewBox="0 0 100 100" preserveAspectRatio="none">
                                    <path d="M0 20 L100 80 M20 0 L80 100 M0 50 L100 50" stroke="white" stroke-width="0.5" fill="none"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="flex-1 glass p-10 rounded-[2.5rem] border border-white/5 relative">
                        <h3 class="text-2xl font-bold mb-8 italic text-white flex items-center gap-3">
                            Direct Message
                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        </h3>
                        
                        <form action="#" class="space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Full Name</label>
                                    <input type="text" placeholder="John Doe" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm focus:border-green-500/50 focus:ring-0 transition-all text-white placeholder:text-gray-600">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Email Address</label>
                                    <input type="email" placeholder="john@enterprise.com" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm focus:border-green-500/50 focus:ring-0 transition-all text-white placeholder:text-gray-600">
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Department</label>
                                <select class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm focus:border-green-500/50 focus:ring-0 transition-all text-white">
                                    <option class="bg-black">Sales & Quotation</option>
                                    <option class="bg-black">Technical Support</option>
                                    <option class="bg-black">Partnerships</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest ml-1">Message</label>
                                <textarea rows="4" placeholder="How can we help your energy transition?" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm focus:border-green-500/50 focus:ring-0 transition-all text-white placeholder:text-gray-600"></textarea>
                            </div>

                            <button type="submit" class="w-full py-4 bg-green-500 text-black rounded-xl font-bold text-xs uppercase tracking-[0.2em] hover:bg-green-400 transition-all shadow-lg shadow-green-500/20">Send Inquiry</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>


        <!-- Enterprise Footer -->
        <footer class="pt-24 pb-12 bg-black border-t border-white/5 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5 pointer-events-none">
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-green-500 rounded-full blur-[120px]"></div>
            </div>

            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 mb-20">
                    <!-- Brand Column -->
                    <div class="space-y-8">
                        <div class="flex items-center gap-2">
                            <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center shadow-lg shadow-green-500/20">
                                <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <span class="text-2xl font-bold tracking-tight">Power<span class="text-green-500">Lux</span></span>
                        </div>
                        <p class="text-gray-500 text-sm leading-relaxed italic">
                            Architecting the future of decentralized energy. PowerLux provides premium solar infrastructure and smart monitoring for the modern enterprise.
                        </p>
                        <div class="flex gap-4">
                            <a href="#" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-green-500 hover:text-black transition-all group">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-green-500 hover:text-black transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Solutions -->
                    <div>
                        <h4 class="text-white font-bold mb-8 italic">Solutions</h4>
                        <ul class="space-y-4 text-sm text-gray-500">
                            <li><a href="#" class="hover:text-green-500 transition-colors">Residential Systems</a></li>
                            <li><a href="#" class="hover:text-green-500 transition-colors">Commercial Arrays</a></li>
                            <li><a href="#" class="hover:text-green-500 transition-colors">Hybrid Storage</a></li>
                            <li><a href="#" class="hover:text-green-500 transition-colors">Off-grid Solutions</a></li>
                        </ul>
                    </div>

                    <!-- Support -->
                    <div>
                        <h4 class="text-white font-bold mb-8 italic">Support</h4>
                        <ul class="space-y-4 text-sm text-gray-500">
                            <li><a href="#" class="hover:text-green-500 transition-colors">Technical Docs</a></li>
                            <li><a href="#" class="hover:text-green-500 transition-colors">Maintenance Portal</a></li>
                            <li><a href="#" class="hover:text-green-500 transition-colors">SLA Agreements</a></li>
                            <li><a href="#" class="hover:text-green-500 transition-colors">Warranty Claim</a></li>
                        </ul>
                    </div>

                    <!-- Newsletter -->
                    <div class="space-y-8">
                        <h4 class="text-white font-bold italic">Energy Insights</h4>
                        <p class="text-xs text-gray-500 italic">Stay updated on the latest in solar topology and grid modernization.</p>
                        <div class="relative">
                            <input type="email" placeholder="Email Address" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-xs focus:border-green-500/50 transition-all text-white outline-none">
                            <button class="absolute right-2 top-2 bottom-2 px-3 bg-green-500 text-black rounded-lg font-bold text-[10px] uppercase tracking-widest hover:bg-green-400 transition-all">Join</button>
                        </div>
                    </div>
                </div>

                <!-- Bottom Bar -->
                <div class="pt-12 border-t border-white/5 flex flex-col md:flex-row items-center justify-between gap-8 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">
                    <div class="flex flex-wrap justify-center gap-8">
                        <span>&copy; 2026 PowerLux Energy Enterprise</span>
                        <a href="#" class="hover:text-white transition-colors">Privacy Architecture</a>
                        <a href="#" class="hover:text-white transition-colors">Service Terms</a>
                        <a href="#" class="hover:text-white transition-colors">Global Compliance</a>
                    </div>
                    <div class="flex items-center gap-2 text-green-500/50">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                        All Systems Operational
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
