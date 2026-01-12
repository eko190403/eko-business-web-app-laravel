

<?php $__env->startSection('title', 'Start Conversation'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Start New Conversation</h1>
    
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="<?php echo e(route('chat.store')); ?>">
            <?php echo csrf_field(); ?>
            
            <div class="mb-4">
                <label for="recipient_id" class="block text-gray-700 font-medium mb-2">
                    <?php if(auth()->user()->isUser()): ?>
                        Select Staff Member
                    <?php else: ?>
                        Select User
                    <?php endif; ?>
                </label>
                <select name="recipient_id" id="recipient_id" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Select --</option>
                    <?php if(auth()->user()->isUser()): ?>
                        <?php $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($member->id); ?>"><?php echo e($member->name); ?> (<?php echo e(ucfirst($member->role)); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </select>
            </div>
            
            <div class="mb-4">
                <label for="message" class="block text-gray-700 font-medium mb-2">First Message</label>
                <textarea name="message" id="message" rows="4" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo e(old('message')); ?></textarea>
            </div>
            
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    Start Conversation
                </button>
                <a href="<?php echo e(route('chat.index')); ?>" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/chat/create.blade.php ENDPATH**/ ?>