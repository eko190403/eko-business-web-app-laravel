

<?php $__env->startSection('title', 'User Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <h1 class="text-3xl font-bold">User Dashboard</h1>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Total Appointments</h3>
            <p class="text-3xl font-bold text-blue-600"><?php echo e($stats['my_appointments']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Pending</h3>
            <p class="text-3xl font-bold text-yellow-600"><?php echo e($stats['pending_appointments']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Approved</h3>
            <p class="text-3xl font-bold text-green-600"><?php echo e($stats['approved_appointments']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Conversations</h3>
            <p class="text-3xl font-bold text-purple-600"><?php echo e($stats['my_conversations']); ?></p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
        <div class="flex gap-4">
            <a href="<?php echo e(route('appointments.create')); ?>" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                Book Appointment
            </a>
            <a href="<?php echo e(route('chat.create')); ?>" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                Start Chat
            </a>
            <a href="<?php echo e(route('questionnaires.index')); ?>" class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600">
                Take Questionnaire
            </a>
        </div>
    </div>

    <!-- Upcoming Appointments -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Upcoming Appointments</h2>
        <?php if($appointments->count() > 0): ?>
        <div class="space-y-3">
            <?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="border-l-4 border-blue-500 pl-4 py-2">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium"><?php echo e($appointment->date->format('M d, Y')); ?> at <?php echo e($appointment->time); ?></p>
                        <p class="text-sm text-gray-600">Staff: <?php echo e($appointment->staff->name ?? 'Not assigned'); ?></p>
                        <span class="inline-block px-2 py-1 text-xs rounded
                            <?php if($appointment->status === 'approved'): ?> bg-green-100 text-green-800
                            <?php elseif($appointment->status === 'pending'): ?> bg-yellow-100 text-yellow-800
                            <?php else: ?> bg-red-100 text-red-800 <?php endif; ?>">
                            <?php echo e(ucfirst($appointment->status)); ?>

                        </span>
                    </div>
                    <a href="<?php echo e(route('appointments.show', $appointment)); ?>" class="text-blue-500 hover:text-blue-700">View</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <p class="text-gray-500">No upcoming appointments</p>
        <?php endif; ?>
    </div>

    <!-- Available Questionnaires -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Available Questionnaires</h2>
        <?php if($questionnaires->count() > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php $__currentLoopData = $questionnaires; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $questionnaire): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="border rounded-lg p-4">
                <h3 class="font-bold text-lg"><?php echo e($questionnaire->title); ?></h3>
                <p class="text-gray-600 text-sm mb-2"><?php echo e($questionnaire->description); ?></p>
                <a href="<?php echo e(route('questionnaires.show', $questionnaire)); ?>" class="text-blue-500 hover:text-blue-700">Take Questionnaire →</a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <p class="text-gray-500">No questionnaires available</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/dashboard/user.blade.php ENDPATH**/ ?>