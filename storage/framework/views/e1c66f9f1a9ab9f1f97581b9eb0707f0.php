

<?php $__env->startSection('title', $questionnaire->title); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold mb-2"><?php echo e($questionnaire->title); ?></h1>
    <p class="text-gray-600 mb-6"><?php echo e($questionnaire->description); ?></p>

    <?php if($existingAnswer): ?>
    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-6">
        You have already submitted this questionnaire. 
        <a href="<?php echo e(route('questionnaires.result', $existingAnswer)); ?>" class="underline">View your result</a>
    </div>
    <?php endif; ?>
    
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="<?php echo e(route('questionnaires.submit', $questionnaire)); ?>">
            <?php echo csrf_field(); ?>
            
            <div class="space-y-6">
                <?php $__currentLoopData = $questionnaire->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border-b pb-6">
                    <label class="block text-gray-800 font-medium mb-3">
                        <?php echo e($index + 1); ?>. <?php echo e($question['question']); ?>

                    </label>
                    
                    <?php if($question['type'] === 'text'): ?>
                    <textarea name="answers[<?php echo e($question['id']); ?>]" rows="3" required
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        <?php echo e($existingAnswer ? 'disabled' : ''); ?>><?php echo e($existingAnswer ? ($existingAnswer->answers[$question['id']] ?? '') : ''); ?></textarea>
                    
                    <?php elseif($question['type'] === 'multiple_choice'): ?>
                    <div class="space-y-2">
                        <?php $__currentLoopData = $question['options'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="flex items-center">
                            <input type="radio" name="answers[<?php echo e($question['id']); ?>]" value="<?php echo e($option); ?>" required
                                <?php echo e($existingAnswer ? 'disabled' : ''); ?>

                                <?php echo e($existingAnswer && isset($existingAnswer->answers[$question['id']]) && $existingAnswer->answers[$question['id']] === $option ? 'checked' : ''); ?>

                                class="mr-2">
                            <span><?php echo e($option); ?></span>
                        </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    
                    <?php elseif($question['type'] === 'rating'): ?>
                    <div class="flex gap-4">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                        <label class="flex items-center">
                            <input type="radio" name="answers[<?php echo e($question['id']); ?>]" value="<?php echo e($i); ?>" required
                                <?php echo e($existingAnswer ? 'disabled' : ''); ?>

                                <?php echo e($existingAnswer && isset($existingAnswer->answers[$question['id']]) && $existingAnswer->answers[$question['id']] == $i ? 'checked' : ''); ?>

                                class="mr-1">
                            <span><?php echo e($i); ?></span>
                        </label>
                        <?php endfor; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <?php if(!$existingAnswer): ?>
            <div class="mt-6 flex gap-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    Submit Answers
                </button>
                <a href="<?php echo e(route('questionnaires.index')); ?>" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Cancel
                </a>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/questionnaires/show.blade.php ENDPATH**/ ?>