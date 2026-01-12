

<?php $__env->startSection('title', 'Chat'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-4">
    <div class="flex justify-between items-center">
        <div>
            <a href="<?php echo e(route('chat.index')); ?>" class="text-blue-500 hover:text-blue-700">← Back to Conversations</a>
            <h1 class="text-2xl font-bold mt-2">
                Chat with 
                <?php if(auth()->user()->isUser()): ?>
                    <?php echo e($conversation->staff->name ?? 'Staff'); ?>

                <?php else: ?>
                    <?php echo e($conversation->user->name); ?>

                <?php endif; ?>
            </h1>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <!-- Messages Container -->
        <div id="messages-container" class="h-96 overflow-y-auto p-6 space-y-4">
            <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="message-item flex <?php echo e($message->sender_id === auth()->id() ? 'justify-end' : 'justify-start'); ?>" data-message-id="<?php echo e($message->id); ?>">
                <div class="max-w-xs lg:max-w-md">
                    <div class="rounded-lg p-3 <?php echo e($message->sender_id === auth()->id() ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800'); ?>">
                        <p class="text-sm"><?php echo e($message->message); ?></p>
                    </div>
                    <p class="text-xs text-gray-500 mt-1 <?php echo e($message->sender_id === auth()->id() ? 'text-right' : 'text-left'); ?>">
                        <?php echo e($message->sender->name); ?> • <?php echo e($message->created_at->format('H:i')); ?>

                    </p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Message Input -->
        <div class="border-t p-4">
            <form id="message-form" class="flex gap-2">
                <?php echo csrf_field(); ?>
                <input type="text" id="message-input" name="message" placeholder="Type your message..." required
                    class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                    Send
                </button>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    const conversationId = <?php echo e($conversation->id); ?>;
    const messagesContainer = document.getElementById('messages-container');
    const messageForm = document.getElementById('message-form');
    const messageInput = document.getElementById('message-input');
    let lastMessageId = <?php echo e($messages->last()->id ?? 0); ?>;
    let isPolling = true;

    // Auto-scroll to bottom
    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Initial scroll
    scrollToBottom();

    // Send message
    messageForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;

        const formData = new FormData();
        formData.append('message', message);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        try {
            const response = await fetch(`/chat/${conversationId}/message`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            });

            if (response.ok) {
                const data = await response.json();
                addMessage(data.message);
                messageInput.value = '';
                scrollToBottom();
            }
        } catch (error) {
            console.error('Error sending message:', error);
        }
    });

    // Add message to UI
    function addMessage(message) {
        const isOwnMessage = message.sender_id === <?php echo e(auth()->id()); ?>;
        const messageDiv = document.createElement('div');
        messageDiv.className = `message-item flex ${isOwnMessage ? 'justify-end' : 'justify-start'}`;
        messageDiv.dataset.messageId = message.id;
        
        const time = new Date(message.created_at).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        
        messageDiv.innerHTML = `
            <div class="max-w-xs lg:max-w-md">
                <div class="rounded-lg p-3 ${isOwnMessage ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800'}">
                    <p class="text-sm">${escapeHtml(message.message)}</p>
                </div>
                <p class="text-xs text-gray-500 mt-1 ${isOwnMessage ? 'text-right' : 'text-left'}">
                    ${message.sender.name} • ${time}
                </p>
            </div>
        `;
        
        messagesContainer.appendChild(messageDiv);
        lastMessageId = message.id;
    }

    // Escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Poll for new messages every 2 seconds
    async function pollMessages() {
        if (!isPolling) return;

        try {
            const response = await fetch(`/chat/${conversationId}/messages?after=${lastMessageId}`, {
                headers: {
                    'Accept': 'application/json',
                }
            });

            if (response.ok) {
                const data = await response.json();
                
                if (data.messages && data.messages.length > 0) {
                    data.messages.forEach(message => {
                        addMessage(message);
                    });
                    scrollToBottom();
                }
            }
        } catch (error) {
            console.error('Error polling messages:', error);
        }

        // Continue polling
        setTimeout(pollMessages, 2000);
    }

    // Start polling
    pollMessages();

    // Stop polling when leaving page
    window.addEventListener('beforeunload', () => {
        isPolling = false;
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\eko\resources\views/chat/show.blade.php ENDPATH**/ ?>