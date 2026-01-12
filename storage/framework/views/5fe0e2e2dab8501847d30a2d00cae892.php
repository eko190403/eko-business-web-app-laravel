

<?php $__env->startSection('title', 'Chat'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Conversations</h1>
        <a href="<?php echo e(route('chat.create')); ?>" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
            New Conversation
        </a>
    </div>

    <div class="bg-white rounded-lg shadow">
        <?php if($conversations->count() > 0): ?>
        <div class="divide-y divide-gray-200">
            <?php $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conversation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('chat.show', $conversation)); ?>" class="block hover:bg-gray-50 p-6 transition">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="font-bold text-lg">
                            <?php if(auth()->user()->isUser()): ?>
                                <?php echo e($conversation->staff->name ?? 'Staff'); ?>

                            <?php else: ?>
                                <?php echo e($conversation->user->name); ?>

                            <?php endif; ?>
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">
                            <?php echo e($conversation->latestMessage ? Str::limit($conversation->latestMessage->message, 60) : 'No messages yet'); ?>

                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            <?php echo e($conversation->updated_at->diffForHumans()); ?>

                        </p>
                    </div>
                    <span class="text-blue-500">→</span>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <div class="p-6 text-center text-gray-500">
            No conversations yet. Start a new conversation!
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/chat/index.blade.php ENDPATH**/ ?>