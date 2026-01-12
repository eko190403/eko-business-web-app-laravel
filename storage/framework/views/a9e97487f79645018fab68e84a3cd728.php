

<?php $__env->startSection('title', 'Appointments'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Appointments</h1>
        <?php if(auth()->user()->isUser()): ?>
        <a href="<?php echo e(route('appointments.create')); ?>" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
            Book Appointment
        </a>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <?php if($appointments->count() > 0): ?>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                    <?php if(!auth()->user()->isUser()): ?>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    <?php endif; ?>
                    <?php if(!auth()->user()->isStaff()): ?>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Staff</th>
                    <?php endif; ?>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div>
                            <p class="font-medium"><?php echo e($appointment->date->format('M d, Y')); ?></p>
                            <p class="text-sm text-gray-500"><?php echo e($appointment->time); ?></p>
                        </div>
                    </td>
                    <?php if(!auth()->user()->isUser()): ?>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo e($appointment->user->name); ?></td>
                    <?php endif; ?>
                    <?php if(!auth()->user()->isStaff()): ?>
                    <td class="px-6 py-4 whitespace-nowrap"><?php echo e($appointment->staff->name ?? 'Not assigned'); ?></td>
                    <?php endif; ?>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded
                            <?php if($appointment->status === 'approved'): ?> bg-green-100 text-green-800
                            <?php elseif($appointment->status === 'pending'): ?> bg-yellow-100 text-yellow-800
                            <?php else: ?> bg-red-100 text-red-800 <?php endif; ?>">
                            <?php echo e(ucfirst($appointment->status)); ?>

                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="<?php echo e(route('appointments.show', $appointment)); ?>" class="text-blue-500 hover:text-blue-700">View</a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        
        <div class="px-6 py-4">
            <?php echo e($appointments->links()); ?>

        </div>
        <?php else: ?>
        <div class="p-6 text-center text-gray-500">
            No appointments found.
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/appointments/index.blade.php ENDPATH**/ ?>