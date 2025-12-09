<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        // n8n inspired palette
                        background: '#0B0D17', // Very dark blue/black
                        surface: '#15192b',    // Slightly lighter
                        primary: '#FF6D5A',    // Vibrant Orange/Red
                        secondary: '#408CFF',  // Bright Blue
                        text: '#E0E0E0',
                        muted: '#9CA3AF',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        body { background-color: #0B0D17; color: #E0E0E0; }
        .glass-nav {
            background: rgba(11, 13, 23, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body <?php body_class('antialiased'); ?>>

<header class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 glass-nav">
    <div class="container mx-auto px-6 h-20 flex justify-between items-center">
        <!-- Logo -->
        <a href="<?php echo home_url(); ?>" class="text-2xl font-bold text-white flex items-center gap-2 tracking-tight">
            <div class="w-8 h-8 bg-gradient-to-br from-primary to-orange-600 rounded-lg flex items-center justify-center text-white font-black text-lg shadow-lg shadow-primary/20">
                P
            </div>
            Prisma<span class="text-primary">Databadi</span>
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-1">
            <a href="#home" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white transition rounded-full hover:bg-white/5">Home</a>
            <a href="#services" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white transition rounded-full hover:bg-white/5">Services</a>
            <a href="#solutions" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white transition rounded-full hover:bg-white/5">Solutions</a>
            <a href="#pricing" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white transition rounded-full hover:bg-white/5">Pricing</a>
        </nav>

        <!-- CTA -->
        <div class="flex items-center gap-4">
            <a href="#contact" class="hidden md:flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-orange-600 text-white text-sm font-bold rounded-lg transition shadow-lg shadow-primary/25">
                Get Started
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
            <!-- Mobile Menu Button -->
            <button class="md:hidden text-white p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
</header>
