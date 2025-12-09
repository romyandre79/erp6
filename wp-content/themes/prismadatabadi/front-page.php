<?php get_header(); ?>

<!-- Hero Section with "Node" Visuals -->
<section id="home" class="relative pt-32 pb-24 lg:pt-48 lg:pb-32 overflow-hidden">
    <!-- Background Grid -->
    <div class="absolute inset-0 z-0 opacity-20" 
         style="background-image: radial-gradient(#408CFF 1px, transparent 1px); background-size: 32px 32px;">
    </div>
    
    <!-- Glowing Orbs -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/20 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-secondary/20 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="container mx-auto px-6 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs font-semibold text-primary mb-8 animate-fade-in-up">
            <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
            v2.0 Now Available
        </div>
        
        <h1 class="text-5xl lg:text-7xl font-extrabold text-white mb-6 leading-tight tracking-tight max-w-4xl mx-auto">
            Automate your <br/>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-orange-400">Business Logic</span>
        </h1>
        
        <p class="text-xl text-slate-400 mb-10 max-w-2xl mx-auto leading-relaxed">
            The enterprise-grade workflow automation platform. Connect your ERP, Databases, and Apps in one unified visual interface.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-20">
            <a href="#contact" class="px-8 py-4 bg-primary hover:bg-orange-600 text-white rounded-xl font-bold transition shadow-xl shadow-primary/20 flex items-center justify-center gap-2">
                Start Building Free
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </a>
            <a href="#solutions" class="px-8 py-4 bg-white/5 hover:bg-white/10 text-white rounded-xl font-bold transition border border-white/10 flex items-center justify-center gap-2">
                View Solutions
            </a>
        </div>

        <!-- Visual Representation of "Nodes" (CSS only mock) -->
        <div class="relative max-w-4xl mx-auto mt-12 p-1 rounded-2xl bg-gradient-to-b from-white/10 to-transparent">
             <div class="bg-surface rounded-xl border border-white/10 shadow-2xl overflow-hidden relative min-h-[400px] flex items-center justify-center">
                 <!-- Mock Interface -->
                 <div class="absolute top-4 left-4 flex gap-2">
                     <div class="w-3 h-3 rounded-full bg-red-500"></div>
                     <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                     <div class="w-3 h-3 rounded-full bg-green-500"></div>
                 </div>
                 
                 <!-- Node Diagram -->
                 <div class="relative w-full h-full p-12 flex items-center justify-center gap-8">
                     <!-- Node 1: Source -->
                     <div class="w-40 h-24 bg-[#1E293B] rounded-lg border border-white/10 shadow-lg p-4 flex flex-col justify-between z-10 relative group hover:border-primary/50 transition cursor-pointer">
                         <div class="flex items-center gap-2 text-sm font-bold text-white"><div class="w-6 h-6 rounded bg-blue-500 flex items-center justify-center">D</div> Database</div>
                         <div class="text-xs text-slate-400">Fetch New Orders</div>
                         <!-- Connector Point -->
                         <div class="absolute -right-1 top-1/2 w-2 h-2 bg-slate-500 rounded-full"></div>
                     </div>

                     <!-- Connection Line -->
                     <div class="w-16 h-[2px] bg-slate-700 relative overflow-hidden">
                         <div class="absolute inset-0 bg-primary animate-[shimmer_2s_infinite] w-full transform -translate-x-full"></div>
                     </div>

                     <!-- Node 2: Logic -->
                     <div class="w-40 h-24 bg-[#1E293B] rounded-lg border border-white/10 shadow-lg p-4 flex flex-col justify-between z-10 relative group hover:border-primary/50 transition cursor-pointer">
                         <div class="flex items-center gap-2 text-sm font-bold text-white"><div class="w-6 h-6 rounded bg-yellow-500 flex items-center justify-center">L</div> Logic</div>
                         <div class="text-xs text-slate-400">Transform Data</div>
                         <div class="absolute -left-1 top-1/2 w-2 h-2 bg-slate-500 rounded-full"></div>
                         <div class="absolute -right-1 top-1/2 w-2 h-2 bg-slate-500 rounded-full"></div>
                     </div>

                     <!-- Connection Line -->
                     <div class="w-16 h-[2px] bg-slate-700 relative overflow-hidden">
                         <div class="absolute inset-0 bg-primary animate-[shimmer_2s_infinite] w-full transform -translate-x-full" style="animation-delay: 1s"></div>
                     </div>

                     <!-- Node 3: Target -->
                     <div class="w-40 h-24 bg-[#1E293B] rounded-lg border border-white/10 shadow-lg p-4 flex flex-col justify-between z-10 relative group hover:border-primary/50 transition cursor-pointer">
                         <div class="flex items-center gap-2 text-sm font-bold text-white"><div class="w-6 h-6 rounded bg-green-500 flex items-center justify-center">E</div> ERP</div>
                         <div class="text-xs text-slate-400">Create Invoice</div>
                         <div class="absolute -left-1 top-1/2 w-2 h-2 bg-slate-500 rounded-full"></div>
                     </div>
                 </div>
                 
                 <!-- Grid overlay -->
                 <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:20px_20px]"></div>
             </div>
        </div>
    </div>
</section>

<!-- Features Grid -->
<section id="services" class="py-24 bg-surface relative">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-white mb-4">Powerful Integrations</h2>
            <p class="text-slate-400">Connect with any database, API, or service.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Card 1 -->
            <div class="p-6 rounded-2xl bg-white/5 border border-white/5 hover:bg-white/10 transition group">
                <div class="w-12 h-12 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Web Development</h3>
                <p class="text-sm text-slate-400">Modern stack development for high-performance applications.</p>
            </div>

            <!-- Card 2 -->
             <div class="p-6 rounded-2xl bg-white/5 border border-white/5 hover:bg-white/10 transition group">
                <div class="w-12 h-12 rounded-lg bg-yellow-500/20 text-yellow-400 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                   <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">ERP Automation</h3>
                <p class="text-sm text-slate-400">Streamline your operations with Capella, SAP, and Odoo integrations.</p>
            </div>

            <!-- Card 3 -->
             <div class="p-6 rounded-2xl bg-white/5 border border-white/5 hover:bg-white/10 transition group">
                <div class="w-12 h-12 rounded-lg bg-green-500/20 text-green-400 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Database Admin</h3>
                <p class="text-sm text-slate-400">Enterprise-grade management for SQL and NoSQL databases.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section id="contact" class="py-24 relative overflow-hidden">
    <!-- Gradient Blobs -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary/10 rounded-full blur-3xl"></div>
    
    <div class="container mx-auto px-6 relative z-10 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Ready to optimize your workflow?</h2>
        <p class="text-slate-400 mb-8 max-w-xl mx-auto">
            Join innovative companies using Prisma Databadi to power their mission-critical infrastructure.
        </p>
        <form class="max-w-md mx-auto flex gap-2">
            <input type="email" placeholder="Enter your work email" class="flex-1 px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-primary transition">
            <button class="px-6 py-3 bg-primary hover:bg-orange-600 text-white font-bold rounded-lg transition whitespace-nowrap">
                Get Started
            </button>
        </form>
        <p class="mt-4 text-xs text-slate-500">No credit card required • Free consultation</p>
    </div>
</section>

<style>
@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}
</style>

<?php get_footer(); ?>
