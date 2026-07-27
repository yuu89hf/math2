<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Math2 - Visual Math Division & BGM'); ?></title>
    <meta name="description" content="Aplikasi Belajar Pembagian Matematika Interaktif Math2 dengan BGM Music Player & Focus Mode Mobile.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:ital,wght@0,400;0,700;1,400;1,700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        if (localStorage.getItem('math2_theme') === 'dark' || (!('math2_theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        } else {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        }
    </script>
    
    <!-- Laravel Vite Asset Bundler -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-slate-100 dark:bg-slate-950 text-slate-900 dark:text-slate-100 font-sans h-screen h-[100dvh] overflow-hidden flex flex-col transition-colors duration-300 antialiased">

    <!-- Background MP3 Audio Tag -->
    <audio id="bgmAudio" loop preload="auto">
        <source src="<?php echo e(asset('bgm/bgm.mp3')); ?>" type="audio/mpeg">
    </audio>

    <!-- Background Orbs -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute -top-24 -left-24 w-72 h-72 sm:w-96 sm:h-96 bg-indigo-500/10 dark:bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-72 h-72 sm:w-96 sm:h-96 bg-purple-500/10 dark:bg-purple-500/20 rounded-full blur-3xl"></div>
    </div>

    <!-- Main Full Viewport Screen Container -->
    <div class="relative z-10 w-full max-w-7xl mx-auto px-2 sm:px-6 py-2 flex flex-col flex-1 h-full min-h-0 overflow-hidden">
        <?php echo e($slot); ?>

    </div>

    <!-- Modals & Drawers -->
    <?php echo e($drawers ?? ''); ?>


</body>
</html>
<?php /**PATH C:\Users\weixi\scoop\persist\laragon\www\math2\resources\views/components/layout/app.blade.php ENDPATH**/ ?>