<?php
// Discourage search-engine indexing while this domain is parked.
header('X-Robots-Tag: noindex, noarchive, nosnippet, noimageindex', true);

// Dynamic server variables for domain identification
$domain_name = isset($_SERVER['HTTP_HOST']) && !empty($_SERVER['HTTP_HOST']) ? htmlspecialchars($_SERVER['HTTP_HOST']) : 'thisdomain.com';
$current_year = date('Y');
$server_time = date('Y-m-d H:i:s T');
$visitor_ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

// Form handling logic
$message_sent = false;
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $sender_email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $sender_msg = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $subject_type = filter_input(INPUT_POST, 'subject_type', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if ($sender_name && $sender_email && $sender_msg) {
        // Successful mock processing
        $message_sent = true;
    } else {
        $error_msg = 'Please fill out all required fields with a valid email address.';
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, noarchive, nosnippet, noimageindex">
    <meta name="googlebot" content="noindex, noarchive, nosnippet, noimageindex">
    <title>Parked Domain | CG Infrasys</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <!-- Google Fonts (Inter & Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        kurrey: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            500: '#0284c7',
                            600: '#0265d2',
                            700: '#0352a8',
                            800: '#074688',
                            900: '#0c3a6f',
                            950: '#08254a',
                        },
                        accent: {
                            cyan: '#06b6d4',
                            emerald: '#10b981',
                            amber: '#f59e0b',
                        }
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 8s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        glow: {
                            '0%': { opacity: '0.4', filter: 'blur(40px)' },
                            '100%': { opacity: '0.8', filter: 'blur(60px)' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- Custom Style Overrides -->
    <style>
        body {
            background-color: #030712;
            color: #f3f4f6;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .cg-infrasys-font {
            font-family: 'Google Sans', 'Product Sans', Arial, sans-serif;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .bg-grid-pattern {
            background-size: 30px 30px;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        }

        .glass-card {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .glass-card-hover:hover {
            border-color: rgba(56, 189, 248, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px -10px rgba(2, 132, 199, 0.2);
        }

        .text-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #cbd5e1 50%, #38bdf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .text-gradient-brand {
            background: linear-gradient(135deg, #38bdf8 0%, #818cf8 50%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #030712;
        }
        ::-webkit-scrollbar-thumb {
            background: #1f2937;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #374151;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between relative bg-grid-pattern selection:bg-kurrey-500 selection:text-white">

    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-kurrey-600 rounded-full animate-glow"></div>
        <div class="absolute top-1/3 -right-40 w-96 h-96 bg-purple-900 rounded-full animate-glow" style="animation-delay: -3s;"></div>
        <div class="absolute -bottom-40 left-1/3 w-96 h-96 bg-cyan-900 rounded-full animate-glow" style="animation-delay: -5s;"></div>
    </div>

    <!-- Header Section -->
    <header class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-4">
        <div class="flex items-center justify-between py-3 px-5 rounded-2xl glass-card">
            <!-- Server Status Badge -->
            <div class="hidden sm:flex items-center space-x-3 text-xs bg-slate-900/80 border border-slate-800 px-3.5 py-1.5 rounded-full">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <span class="text-slate-300 font-medium">Server Status: <span class="text-emerald-400">Active</span></span>
            </div>

            <!-- Contact Trigger -->
            <button onclick="toggleModal('inquiryModal')" class="inline-flex items-center space-x-2 text-xs font-semibold bg-kurrey-600 hover:bg-kurrey-500 text-white px-4 py-2 rounded-xl transition-all shadow-md shadow-kurrey-600/20 active:scale-95">
                <i class="fa-regular fa-paper-plane"></i>
                <span>Get in Touch</span>
            </button>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="relative z-10 my-auto py-12 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto w-full">
        <div class="text-center space-y-8">
            
            <!-- Parked Pill Badge -->
            <div class="inline-flex items-center space-x-2 bg-slate-800/80 border border-slate-700/60 px-4 py-1.5 rounded-full text-xs text-slate-300 shadow-inner">
                <span class="inline-block w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                <span class="font-mono uppercase tracking-wider text-[11px] font-semibold text-slate-200">Domain Status: Reserved & Parked</span>
            </div>

            <!-- Main Heading -->
            <div class="space-y-4 max-w-3xl mx-auto">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-heading font-extrabold tracking-tight text-white leading-tight">
                    This website is parked in courtesy of 
                    <a href="https://cginfrasys.com" target="_blank" rel="noopener" class="cg-infrasys-font text-gradient-brand block mt-2 hover:opacity-90 transition-opacity">CG Infrasys</a>
                </h1>
                
                <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto font-normal leading-relaxed">
                    The domain <span class="text-cyan-400 font-mono font-semibold px-2 py-0.5 rounded bg-cyan-950/50 border border-cyan-800/50"><?php echo $domain_name; ?></span> has been registered and is currently under active management or reserved for future launch.
                </p>
            </div>

            <!-- Notification Banner for Form Submission -->
            <?php if ($message_sent): ?>
                <div class="max-w-md mx-auto p-4 rounded-xl bg-emerald-950/80 border border-emerald-500/50 text-emerald-200 text-sm flex items-center space-x-3 animate-fade-in shadow-lg">
                    <i class="fa-solid fa-circle-check text-emerald-400 text-xl"></i>
                    <div class="text-left">
                        <p class="font-semibold">Message Delivered!</p>
                        <p class="text-xs text-emerald-300">Thank you. <span class="cg-infrasys-font">CG Infrasys</span> will reach out shortly.</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error_msg): ?>
                <div class="max-w-md mx-auto p-4 rounded-xl bg-red-950/80 border border-red-500/50 text-red-200 text-sm flex items-center space-x-3">
                    <i class="fa-solid fa-triangle-exclamation text-red-400 text-xl"></i>
                    <div class="text-left">
                        <p class="font-semibold">Submission Error</p>
                        <p class="text-xs text-red-300"><?php echo $error_msg; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
                <button onclick="toggleModal('inquiryModal')" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-gradient-to-r from-kurrey-600 to-cyan-500 text-white font-semibold text-sm hover:opacity-95 transition-all shadow-lg shadow-kurrey-600/30 flex items-center justify-center space-x-2 group">
                    <span>Inquire About This Domain</span>
                    <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                </button>

            </div>


        </div>
    </main>

    <!-- Modal Form Component for Inquiries -->
    <div id="inquiryModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md hidden transition-opacity duration-300">
        <div class="glass-card border border-slate-700/80 rounded-2xl max-w-lg w-full p-6 sm:p-8 relative shadow-2xl animate-float" style="animation-duration: 0s;">
            <!-- Close Button -->
            <button onclick="toggleModal('inquiryModal')" class="absolute top-5 right-5 text-slate-400 hover:text-white w-8 h-8 rounded-lg bg-slate-800/50 flex items-center justify-center transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>

            <!-- Modal Title -->
            <div class="mb-6">
                <div class="inline-flex items-center space-x-2 text-xs font-semibold text-kurrey-500 uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-envelope"></i>
                    <span class="cg-infrasys-font">CG Infrasys</span>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white">Domain & Service Inquiry</h3>
                <p class="text-xs text-slate-400 mt-1">Fill in the details below to reach the administration team for <span class="text-cyan-400 font-mono"><?php echo $domain_name; ?></span>.</p>
            </div>

            <!-- Contact Form -->
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Inquiry Topic</label>
                    <select name="subject_type" class="w-full bg-slate-900/90 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-slate-200 focus:outline-none focus:border-kurrey-500 transition-colors">
                        <option value="Domain Acquisition / Partnership">Domain Acquisition / Partnership</option>
                        <option value="IT Consultancy Services">Consultancy Services Inquiry</option>
                        <option value="Website Development Request">Website Development Request</option>
                        <option value="General Question">General Question</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Your Name *</label>
                        <input type="text" name="name" required placeholder="John Doe" class="w-full bg-slate-900/90 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-kurrey-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="john@example.com" class="w-full bg-slate-900/90 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-kurrey-500 transition-colors">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Message / Project Details *</label>
                    <textarea name="message" rows="4" required placeholder="Specify your requirements or inquiry regarding this domain or consultancy services..." class="w-full bg-slate-900/90 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-kurrey-500 transition-colors resize-none"></textarea>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-kurrey-600 hover:bg-kurrey-500 text-white font-semibold text-sm transition-colors shadow-lg shadow-kurrey-600/30 flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                    <span>Submit Inquiry</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="relative z-10 w-full border-t border-slate-800/80 bg-slate-950/60 backdrop-blur-md mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                
                <!-- Left Details -->
                <div class="flex items-center space-x-3 text-xs text-slate-400 text-center md:text-left">
                    <div class="w-7 h-7 rounded-lg bg-kurrey-900/50 border border-kurrey-700/50 flex items-center justify-center text-kurrey-400">
                        <i class="fa-solid fa-copyright"></i>
                    </div>
                    <div>
                        <p class="font-medium text-slate-300"><?php echo $current_year; ?> <a href="https://cginfrasys.com" target="_blank" rel="noopener" class="cg-infrasys-font text-cyan-400 hover:text-cyan-300 transition-colors">CG Infrasys</a>. All rights reserved.</p>
                        <p class="text-[11px] text-slate-500">Domain Hosted & Maintained.</p>
                    </div>
                </div>

                <!-- Center Diagnostics Pills -->
                <div class="flex flex-wrap items-center justify-center gap-2 text-[11px] font-mono text-slate-400">
                    <span class="bg-slate-900 border border-slate-800 px-2.5 py-1 rounded-md">
                        <i class="fa-solid fa-server text-cyan-400 mr-1"></i> Host: <?php echo $domain_name; ?>
                    </span>
                    <span class="bg-slate-900 border border-slate-800 px-2.5 py-1 rounded-md">
                        <i class="fa-solid fa-clock text-slate-400 mr-1"></i> <span id="user-clock"><?php echo date('H:i T'); ?></span>
                    </span>
                    <span class="bg-slate-900 border border-slate-800 px-2.5 py-1 rounded-md hidden sm:inline-block">
                        <i class="fa-solid fa-network-wired text-emerald-400 mr-1"></i> Client IP: <?php echo $visitor_ip; ?>
                    </span>
                </div>

                <!-- Right Links -->
                <div class="flex items-center space-x-4 text-xs text-slate-400">
                    <a href="javascript:void(0)" onclick="toggleModal('inquiryModal')" class="hover:text-cyan-400 transition-colors">Contact Admin</a>

                </div>

            </div>
        </div>
    </footer>

    <!-- Interactive Scripts -->
    <script>
        // Modal Toggle Helper Function
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                if (modal.classList.contains('hidden')) {
                    modal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                } else {
                    modal.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            }
        }

        // Close modal when clicking outside contents
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('inquiryModal');
            if (event.target === modal) {
                toggleModal('inquiryModal');
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modal = document.getElementById('inquiryModal');
                if (modal && !modal.classList.contains('hidden')) {
                    toggleModal('inquiryModal');
                }
            }
        });

        // Display and update user's exact local time with timezone
        function updateUserTime() {
            const clockEl = document.getElementById('user-clock');
            if (clockEl) {
                const now = new Date();
                const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                const timeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;
                clockEl.textContent = `${timeStr} (${timeZone})`;
            }
        }
        updateUserTime();
        setInterval(updateUserTime, 1000);
    </script>
</body>
</html>