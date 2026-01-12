

<?php $__env->startSection('title', 'Appointment Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Appointment Details</h1>
        <a href="<?php echo e(route('appointments.index')); ?>" class="text-blue-500 hover:text-blue-700">← Back to Appointments</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500">Date</p>
                <p class="font-medium text-lg"><?php echo e($appointment->date->format('M d, Y')); ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Time</p>
                <p class="font-medium text-lg"><?php echo e($appointment->time); ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Patient</p>
                <p class="font-medium"><?php echo e($appointment->user->name); ?></p>
                <p class="text-sm text-gray-600"><?php echo e($appointment->user->email); ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Staff</p>
                <p class="font-medium"><?php echo e($appointment->staff->name ?? 'Not assigned'); ?></p>
                <?php if($appointment->staff): ?>
                <p class="text-sm text-gray-600"><?php echo e($appointment->staff->email); ?></p>
                <?php endif; ?>
            </div>
            <div>
                <p class="text-sm text-gray-500">Status</p>
                <span class="inline-block px-3 py-1 text-sm rounded
                    <?php if($appointment->status === 'approved'): ?> bg-green-100 text-green-800
                    <?php elseif($appointment->status === 'pending'): ?> bg-yellow-100 text-yellow-800
                    <?php else: ?> bg-red-100 text-red-800 <?php endif; ?>">
                    <?php echo e(ucfirst($appointment->status)); ?>

                </span>
            </div>
            <div>
                <p class="text-sm text-gray-500">Created</p>
                <p class="font-medium"><?php echo e($appointment->created_at->format('M d, Y')); ?></p>
            </div>
        </div>

        <?php if($appointment->notes): ?>
        <div class="mt-6">
            <p class="text-sm text-gray-500 mb-2">Notes</p>
            <p class="p-4 bg-gray-50 rounded"><?php echo e($appointment->notes); ?></p>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="mt-6 flex flex-wrap gap-4">
            <?php if((auth()->user()->isAdmin() || auth()->user()->isStaff()) && $appointment->status === 'pending'): ?>
            <form method="POST" action="<?php echo e(route('appointments.updateStatus', $appointment)); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="status" value="approved">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                    Approve
                </button>
            </form>
            <?php endif; ?>

            <?php if($appointment->status !== 'canceled'): ?>
            <form method="POST" action="<?php echo e(route('appointments.cancel', $appointment)); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600"
                    onclick="return confirm('Are you sure you want to cancel this appointment?')">
                    Cancel Appointment
                </button>
            </form>
            <?php endif; ?>

            <?php if(auth()->user()->isAdmin()): ?>
            <form method="POST" action="<?php echo e(route('appointments.destroy', $appointment)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800"
                    onclick="return confirm('Are you sure you want to delete this appointment?')">
                    Delete
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/appointments/show.blade.php ENDPATH**/ ?>