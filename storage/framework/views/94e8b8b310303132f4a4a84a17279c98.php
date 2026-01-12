<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Business Portfolio App'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="<?php echo e(route('dashboard')); ?>" class="text-xl font-bold text-gray-800">
                        Business Portfolio
                    </a>
                </div>
                
                <?php if(auth()->guard()->check()): ?>
                <div class="flex items-center space-x-4">
                    <a href="<?php echo e(route('dashboard')); ?>" class="text-gray-700 hover:text-gray-900">Dashboard</a>
                    <a href="<?php echo e(route('appointments.index')); ?>" class="text-gray-700 hover:text-gray-900">Appointments</a>
                    <a href="<?php echo e(route('chat.index')); ?>" class="text-gray-700 hover:text-gray-900">Chat</a>
                    <a href="<?php echo e(route('questionnaires.index')); ?>" class="text-gray-700 hover:text-gray-900">Questionnaires</a>
                    
                    <?php if(auth()->user()->isAdmin()): ?>
                    <a href="<?php echo e(route('users.index')); ?>" class="text-gray-700 hover:text-gray-900">Users</a>
                    <?php endif; ?>
                    
                    <div class="relative flex items-center space-x-3">
                        <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center space-x-2 hover:opacity-80 transition">
                            <?php if(auth()->user()->avatar): ?>
                            <img src="<?php echo e(asset('storage/' . auth()->user()->avatar)); ?>" alt="Avatar" class="w-8 h-8 rounded-full object-cover border-2 border-gray-300">
                            <?php else: ?>
                            <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                                <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <?php endif; ?>
                            <div>
                                <span class="text-gray-700 font-medium"><?php echo e(auth()->user()->name); ?></span>
                                <span class="text-xs text-gray-500 block">(<?php echo e(ucfirst(auth()->user()->role)); ?>)</span>
                            </div>
                        </a>
                    </div>
                    
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if(session('success')): ?>
    <div class="max-w-7xl mx-auto px-4 mt-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
            <?php echo e(session('success')); ?>

        </div>
    </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class="max-w-7xl mx-auto px-4 mt-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            <?php echo e(session('error')); ?>

        </div>
    </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div class="max-w-7xl mx-auto px-4 mt-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            <ul class="list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-lg mt-12">
        <div class="max-w-7xl mx-auto px-4 py-6 text-center text-gray-600">
            <p>&copy; <?php echo e(date('Y')); ?> Business Portfolio App. Built with Laravel 10.</p>
        </div>
    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\eko\resources\views/layouts/app.blade.php ENDPATH**/ ?>