

<?php $__env->startSection('title', 'Questionnaires'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">Questionnaires</h1>
        <?php if(auth()->user()->isAdmin()): ?>
        <a href="<?php echo e(route('questionnaires.create')); ?>" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
            Create Questionnaire
        </a>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__currentLoopData = $questionnaires; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $questionnaire): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-3">
                <h3 class="font-bold text-lg"><?php echo e($questionnaire->title); ?></h3>
                <?php if(auth()->user()->isAdmin()): ?>
                <span class="px-2 py-1 text-xs rounded <?php echo e($questionnaire->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'); ?>">
                    <?php echo e($questionnaire->is_active ? 'Active' : 'Inactive'); ?>

                </span>
                <?php endif; ?>
            </div>
            <p class="text-gray-600 text-sm mb-4"><?php echo e(Str::limit($questionnaire->description, 100)); ?></p>
            <p class="text-xs text-gray-500 mb-4"><?php echo e(count($questionnaire->questions)); ?> questions</p>
            
            <div class="flex flex-wrap gap-2">
                <a href="<?php echo e(route('questionnaires.show', $questionnaire)); ?>" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 text-sm">
                    View/Take
                </a>
                
                <?php if(auth()->user()->isAdmin() || auth()->user()->isStaff()): ?>
                <a href="<?php echo e(route('questionnaires.results', $questionnaire)); ?>" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 text-sm">
                    Results
                </a>
                <?php endif; ?>
                
                <?php if(auth()->user()->isAdmin()): ?>
                <form method="POST" action="<?php echo e(route('questionnaires.toggleActive', $questionnaire)); ?>" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm">
                        Toggle
                    </button>
                </form>
                
                <form method="POST" action="<?php echo e(route('questionnaires.destroy', $questionnaire)); ?>" class="inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 text-sm"
                        onclick="return confirm('Are you sure?')">
                        Delete
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if($questionnaires->count() === 0): ?>
    <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
        No questionnaires available yet.
    </div>
    <?php endif; ?>

    <div>
        <?php echo e($questionnaires->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/questionnaires/index.blade.php ENDPATH**/ ?>