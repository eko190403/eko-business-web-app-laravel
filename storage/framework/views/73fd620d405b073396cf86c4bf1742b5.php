

<?php $__env->startSection('title', 'Create Questionnaire'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Create Questionnaire</h1>
    
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="<?php echo e(route('questionnaires.store')); ?>" id="questionnaire-form">
            <?php echo csrf_field(); ?>
            
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-medium mb-2">Title</label>
                <input type="text" name="title" id="title" value="<?php echo e(old('title')); ?>" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo e(old('description')); ?></textarea>
            </div>

            <div class="mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Questions</h3>
                    <button type="button" onclick="addQuestion()" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                        Add Question
                    </button>
                </div>
                
                <div id="questions-container" class="space-y-4">
                    <!-- Questions will be added here dynamically -->
                </div>
            </div>
            
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    Create Questionnaire
                </button>
                <a href="<?php echo e(route('questionnaires.index')); ?>" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    let questionCount = 0;

    function addQuestion() {
        questionCount++;
        const container = document.getElementById('questions-container');
        const questionDiv = document.createElement('div');
        questionDiv.className = 'border rounded-lg p-4 bg-gray-50';
        questionDiv.id = `question-${questionCount}`;
        
        questionDiv.innerHTML = `
            <div class="flex justify-between items-center mb-3">
                <h4 class="font-bold">Question ${questionCount}</h4>
                <button type="button" onclick="removeQuestion(${questionCount})" class="text-red-500 hover:text-red-700">Remove</button>
            </div>
            
            <input type="hidden" name="questions[${questionCount}][id]" value="${questionCount}">
            
            <div class="mb-3">
                <label class="block text-gray-700 mb-2">Question Text</label>
                <input type="text" name="questions[${questionCount}][question]" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-3">
                <label class="block text-gray-700 mb-2">Type</label>
                <select name="questions[${questionCount}][type]" onchange="handleTypeChange(${questionCount}, this.value)" required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="text">Text</option>
                    <option value="multiple_choice">Multiple Choice</option>
                    <option value="rating">Rating (1-5)</option>
                </select>
            </div>
            
            <div id="options-container-${questionCount}" class="mb-3" style="display: none;">
                <label class="block text-gray-700 mb-2">Options (comma separated)</label>
                <input type="text" name="questions[${questionCount}][options_string]" placeholder="Option 1, Option 2, Option 3"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-gray-700 mb-2">Correct Answer (optional)</label>
                    <input type="text" name="questions[${questionCount}][correct_answer]"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Points</label>
                    <input type="number" name="questions[${questionCount}][points]" value="1" min="0"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        `;
        
        container.appendChild(questionDiv);
    }

    function removeQuestion(id) {
        document.getElementById(`question-${id}`).remove();
    }

    function handleTypeChange(id, type) {
        const optionsContainer = document.getElementById(`options-container-${id}`);
        if (type === 'multiple_choice') {
            optionsContainer.style.display = 'block';
        } else {
            optionsContainer.style.display = 'none';
        }
    }

    // Process form before submission
    document.getElementById('questionnaire-form').addEventListener('submit', function(e) {
        // Convert options string to array
        const optionsInputs = document.querySelectorAll('input[name$="[options_string]"]');
        optionsInputs.forEach(input => {
            if (input.value) {
                const questionId = input.name.match(/\[(\d+)\]/)[1];
                const options = input.value.split(',').map(opt => opt.trim()).filter(opt => opt);
                
                // Create hidden input for options array
                options.forEach((option, index) => {
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = `questions[${questionId}][options][${index}]`;
                    hiddenInput.value = option;
                    input.parentNode.appendChild(hiddenInput);
                });
            }
        });
    });

    // Add initial question
    addQuestion();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/questionnaires/create.blade.php ENDPATH**/ ?>