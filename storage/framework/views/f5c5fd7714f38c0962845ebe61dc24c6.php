

<?php $__env->startSection('title', 'Questionnaire Result'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    <a href="<?php echo e(route('questionnaires.index')); ?>" class="text-blue-500 hover:text-blue-700 mb-4 inline-block">← Back to Questionnaires</a>
    
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h1 class="text-3xl font-bold mb-2"><?php echo e($answer->questionnaire->title); ?></h1>
        <p class="text-gray-600 mb-4"><?php echo e($answer->questionnaire->description); ?></p>
        
        <div class="bg-blue-50 rounded-lg p-6 mb-6">
            <div class="text-center">
                <p class="text-gray-600 mb-2">Your Score</p>
                <p class="text-5xl font-bold text-blue-600"><?php echo e($answer->score); ?></p>
                <p class="text-gray-600 mt-2">Submitted <?php echo e($answer->created_at->diffForHumans()); ?></p>
            </div>
        </div>

        <div class="space-y-6">
            <h2 class="text-xl font-bold">Your Answers</h2>
            
            <?php $__currentLoopData = $answer->questionnaire->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="border-l-4 border-blue-500 pl-4 py-2">
                <p class="font-medium mb-2"><?php echo e($index + 1); ?>. <?php echo e($question['question']); ?></p>
                <p class="text-gray-700">
                    <strong>Your Answer:</strong> <?php echo e($answer->answers[$question['id']] ?? 'No answer'); ?>

                </p>
                <?php if(isset($question['correct_answer'])): ?>
                <p class="text-gray-600 text-sm mt-1">
                    <strong>Correct Answer:</strong> <?php echo e($question['correct_answer']); ?>

                </p>
                <?php endif; ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/questionnaires/result.blade.php ENDPATH**/ ?>