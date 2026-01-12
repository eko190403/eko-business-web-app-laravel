

<?php $__env->startSection('title', 'Staff Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <h1 class="text-3xl font-bold">Staff Dashboard</h1>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">My Appointments</h3>
            <p class="text-3xl font-bold text-blue-600"><?php echo e($stats['my_appointments']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Pending</h3>
            <p class="text-3xl font-bold text-yellow-600"><?php echo e($stats['pending_appointments']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Upcoming</h3>
            <p class="text-3xl font-bold text-green-600"><?php echo e($stats['upcoming_appointments']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-500 text-sm font-medium">Conversations</h3>
            <p class="text-3xl font-bold text-purple-600"><?php echo e($stats['my_conversations']); ?></p>
        </div>
    </div>

    <!-- Appointments -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">My Appointments</h2>
        <?php if($appointments->count() > 0): ?>
        <div class="space-y-3">
            <?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="border-l-4 border-blue-500 pl-4 py-2">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium"><?php echo e($appointment->date->format('M d, Y')); ?> at <?php echo e($appointment->time); ?></p>
                        <p class="text-sm text-gray-600">Patient: <?php echo e($appointment->user->name); ?></p>
                        <span class="inline-block px-2 py-1 text-xs rounded
                            <?php if($appointment->status === 'approved'): ?> bg-green-100 text-green-800
                            <?php elseif($appointment->status === 'pending'): ?> bg-yellow-100 text-yellow-800
                            <?php else: ?> bg-red-100 text-red-800 <?php endif; ?>">
                            <?php echo e(ucfirst($appointment->status)); ?>

                        </span>
                    </div>
                    <a href="<?php echo e(route('appointments.show', $appointment)); ?>" class="text-blue-500 hover:text-blue-700">Manage</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <p class="text-gray-500">No appointments assigned</p>
        <?php endif; ?>
    </div>

    <!-- Recent Conversations -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Recent Conversations</h2>
        <?php if($conversations->count() > 0): ?>
        <div class="space-y-3">
            <?php $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conversation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="border-b pb-3">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium"><?php echo e($conversation->user->name); ?></p>
                        <p class="text-sm text-gray-600">
                            <?php echo e($conversation->latestMessage ? Str::limit($conversation->latestMessage->message, 50) : 'No messages yet'); ?>

                        </p>
                    </div>
                    <a href="<?php echo e(route('chat.show', $conversation)); ?>" class="text-blue-500 hover:text-blue-700">Open</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <p class="text-gray-500">No conversations yet</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/dashboard/staff.blade.php ENDPATH**/ ?>