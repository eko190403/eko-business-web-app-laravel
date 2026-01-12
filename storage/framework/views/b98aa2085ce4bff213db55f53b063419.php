

<?php $__env->startSection('title', 'Questionnaire Results'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <a href="<?php echo e(route('questionnaires.index')); ?>" class="text-blue-500 hover:text-blue-700">← Back to Questionnaires</a>
            <h1 class="text-3xl font-bold mt-2">Results: <?php echo e($questionnaire->title); ?></h1>
        </div>
        <div class="flex gap-2">
            <a href="<?php echo e(route('exports.questionnaire.pdf', $questionnaire)); ?>" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                Export PDF
            </a>
            <a href="<?php echo e(route('exports.questionnaire.excel', $questionnaire)); ?>" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                Export Excel
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <?php if($answers->count() > 0): ?>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submitted</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php $__currentLoopData = $answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div>
                            <p class="font-medium"><?php echo e($answer->user->name); ?></p>
                            <p class="text-sm text-gray-500"><?php echo e($answer->user->email); ?></p>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-2xl font-bold text-blue-600"><?php echo e($answer->score); ?></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        <?php echo e($answer->created_at->format('M d, Y H:i')); ?>

                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="<?php echo e(route('questionnaires.result', $answer)); ?>" class="text-blue-500 hover:text-blue-700">View Details</a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        
        <div class="px-6 py-4">
            <?php echo e($answers->links()); ?>

        </div>
        <?php else: ?>
        <div class="p-6 text-center text-gray-500">
            No responses yet.
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/questionnaires/results.blade.php ENDPATH**/ ?>