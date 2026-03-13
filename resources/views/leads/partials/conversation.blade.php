<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6"
     x-data="{ showMediaModal: false, mediaUrl: '' }">
    
    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-comments mr-2 text-indigo-500"></i>
        Conversation History
        <span class="ml-2 text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">{{ $lead->messages->count() }} messages</span>
    </h3>

    <!-- Conversation Container -->
    <div class="space-y-4 h-[300px] overflow-y-auto mb-4 pr-2 scroll-smooth" 
         id="conversationContainer">
        
        @php
            $messages = $lead->messages->sortBy('created_at');
            $lastDate = null;
        @endphp

        @forelse($messages as $index => $message)
            @php
                $currentDate = $message->created_at->format('Y-m-d');
                $showDateHeader = $lastDate !== $currentDate;
                $lastDate = $currentDate;
            @endphp
            
            <!-- Date Header -->
            @if($showDateHeader)
                <div class="flex justify-center my-3">
                    <span class="text-xs bg-gray-200 text-gray-600 px-3 py-1 rounded-full">
                        {{ $message->created_at->format('M d, Y') }}
                    </span>
                </div>
            @endif
            
            <!-- Message Item -->
            <div class="flex {{ $message->direction == 'outgoing' ? 'justify-end' : 'justify-start' }} 
                        message-item animate-fade-in">
                
                <!-- Incoming Avatar -->
                @if($message->direction == 'incoming')
                    <div class="flex-shrink-0 mr-2 self-end mb-1">
                        <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                            <span class="text-xs font-medium text-gray-600">
                                {{ substr($lead->name, 0, 1) }}
                            </span>
                        </div>
                    </div>
                @endif
                
                <!-- Message Content -->
                <!-- Message Content -->
<div class="max-w-[75%] group relative"
     x-data="{ showActions: false, showEditForm: false, editMessage: '{{ $message->message }}' }">
    
    <!-- Message Bubble -->
    <div class="{{ $message->direction == 'outgoing'
                ? 'bg-indigo-600 text-white rounded-2xl rounded-tr-none'
                : 'bg-gray-100 text-gray-800 rounded-2xl rounded-tl-none' }} 
                px-4 py-2 shadow-sm"
         @mouseenter="showActions = true"
         @mouseleave="showActions = false">
        
        <!-- Sender Name -->
        @if($message->direction == 'incoming' && ($index === 0 || $messages[$index - 1]->direction != 'incoming'))
            <p class="text-xs font-semibold mb-1 text-gray-600">
                {{ $lead->name }}
            </p>
        @endif
        
        <!-- Message Type Indicator -->
        @if($message->message_type && $message->message_type != 'text')
            <div class="flex items-center gap-1 mb-1 text-xs opacity-75">
                @if($message->message_type == 'image')
                    <i class="fas fa-image"></i>
                    <span>Image</span>
                @elseif($message->message_type == 'document')
                    <i class="fas fa-file"></i>
                    <span>Document</span>
                @endif
            </div>
        @endif
        
        <!-- Media Content -->
        @if($message->media_url)
            @if($message->message_type == 'image')
                <div class="mb-2 cursor-pointer" 
                     @click="$dispatch('open-modal', { url: '{{ $message->full_media_url }}' })">
                    <img src="{{ $message->full_media_url }}" 
                         alt="Message attachment" 
                         class="max-w-full max-h-48 rounded-lg object-cover hover:opacity-90 transition">
                </div>
            @elseif($message->message_type == 'document')
                <div class="mb-2 flex items-center gap-2 p-2 rounded-lg {{ $message->direction == 'outgoing' ? 'bg-indigo-700' : 'bg-gray-200' }}">
                    <i class="fas fa-file-pdf text-xl"></i>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm truncate">{{ $message->file_name }}</p>
                        <a href="{{ $message->full_media_url }}" 
                           target="_blank" 
                           class="text-xs underline opacity-75 hover:opacity-100">
                            Download
                        </a>
                    </div>
                </div>
            @endif
        @endif
        
        <!-- Message Text or Edit Form -->
        <div x-show="!showEditForm">
            <p class="text-sm whitespace-pre-wrap break-words">
                {{ $message->message }}
                @if($message->is_edited)
                    <span class="text-xs {{ $message->direction == 'outgoing' ? 'text-indigo-200' : 'text-gray-400' }} ml-1">(edited)</span>
                @endif
            </p>
        </div>

        <!-- Edit Form -->
        <div x-show="showEditForm" x-cloak>
            <form method="POST" action="{{ route('messages.update', $message) }}" class="mt-1">
                @csrf
                @method('PUT')
                <textarea name="message" 
                          x-model="editMessage"
                          class="w-full text-sm rounded-lg border-gray-300 {{ $message->direction == 'outgoing' ? 'bg-indigo-500 text-white placeholder-indigo-200' : 'bg-white' }}"
                          rows="2"
                          required></textarea>
                <div class="flex justify-end gap-2 mt-2">
                    <button type="button" 
                            @click="showEditForm = false"
                            class="text-xs px-2 py-1 rounded {{ $message->direction == 'outgoing' ? 'bg-indigo-500 text-white hover:bg-indigo-400' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="text-xs px-2 py-1 rounded {{ $message->direction == 'outgoing' ? 'bg-white text-indigo-600 hover:bg-gray-100' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                        Save
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Message Footer -->
        <div class="flex items-center justify-between gap-1 mt-1">
            <div class="flex items-center gap-2">
                <!-- Edit/Delete Actions (only for outgoing messages that user can modify) -->
                @if($message->can_modify)
                    <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity"
                         x-show="!showEditForm"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100">
                        
                        <!-- Edit Button -->
                        <button @click="showEditForm = true; showActions = false" 
                                class="text-xs {{ $message->direction == 'outgoing' ? 'text-indigo-200 hover:text-white' : 'text-gray-500 hover:text-gray-700' }} mr-1"
                                title="Edit message">
                            <i class="fas fa-edit"></i>
                        </button>
                        
                        <!-- Delete Button -->
                        <form method="POST" action="{{ route('messages.destroy', $message) }}" 
                              onsubmit="return confirm('Are you sure you want to delete this message?')" 
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="text-xs {{ $message->direction == 'outgoing' ? 'text-indigo-200 hover:text-white' : 'text-gray-500 hover:text-gray-700' }}"
                                    title="Delete message">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                @endif
            </div>
            
            <div class="flex items-center gap-1 ml-auto">
                <!-- Time -->
                <div class="text-xs {{ $message->direction == 'outgoing' ? 'text-indigo-200' : 'text-gray-500' }}
                            md:opacity-0 md:group-hover:opacity-100 transition-opacity"
                     :class="{ 'md:opacity-100': showTime }">
                    {{ $message->created_at->format('h:i A') }}
                </div>
                
                <!-- Read Receipt -->
                @if($message->direction == 'outgoing')
                    <i class="fas fa-check-double text-xs {{ $message->created_at->diffInHours() < 24 ? 'text-indigo-200' : 'text-indigo-300' }}"></i>
                @endif
            </div>
        </div>
    </div>
</div>
                
                <!-- Outgoing Avatar -->
                @if($message->direction == 'outgoing')
                    <div class="flex-shrink-0 ml-2 self-end mb-1">
                        <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                            <span class="text-xs font-medium text-indigo-600">You</span>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <!-- Empty State -->
            <div class="flex flex-col items-center justify-center h-[400px] text-gray-400">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-comments text-3xl text-gray-300"></i>
                </div>
                <p class="text-sm font-medium text-gray-500">No messages yet</p>
                <p class="text-xs text-gray-400 mt-1">Start the conversation with {{ $lead->name }}</p>
                
                <!-- Suggested Starters -->
                <div class="mt-6 grid grid-cols-2 gap-2 max-w-sm">
                    <button onclick="insertQuickReply('Hi {{ $lead->name }}, thanks for your interest!')" 
                            class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-xl transition">
                        👋 Introduction
                    </button>
                    <button onclick="insertQuickReply('Would you like to schedule a call to discuss this further?')" 
                            class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-xl transition">
                        📅 Schedule call
                    </button>
                    <button onclick="insertQuickReply('I\'ll send you the brochure with more details.')" 
                            class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-xl transition">
                        📧 Send brochure
                    </button>
                    <button onclick="insertQuickReply('Just following up on our conversation. Any questions?')" 
                            class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-xl transition">
                        💬 Follow up
                    </button>
                </div>
            </div>
        @endforelse

        <!-- Scroll Anchor -->
        <div id="scroll-anchor"></div>
    </div>

    <!-- Media Modal -->
    <div x-show="showMediaModal" 
         x-cloak
         @open-modal.window="showMediaModal = true; mediaUrl = $event.detail.url"
         class="fixed inset-0 z-50 overflow-y-auto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="showMediaModal = false"></div>
            
            <!-- Modal panel -->
            <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                <div class="relative">
                    <img :src="mediaUrl" alt="Enlarged media" class="w-full h-auto">
                    <button @click="showMediaModal = false" 
                            class="absolute top-4 right-4 text-white bg-black bg-opacity-50 rounded-full p-2 hover:bg-opacity-75 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Message Input with Attachments -->
    <div class="border-t border-gray-100 pt-4">
        <form method="POST" 
              action="{{ route('messages.send', $lead) }}" 
              enctype="multipart/form-data"
              class="space-y-3"
              id="messageForm">
            
            @csrf
            
            <!-- Message Input Area -->
            <div class="flex items-end gap-2">
                <!-- Attachment Button -->
                <div class="relative">
                    <button type="button" 
                            id="attachmentButton"
                            class="bg-gray-100 text-gray-600 w-10 h-10 rounded-xl hover:bg-gray-200 transition flex items-center justify-center"
                            onclick="document.getElementById('fileInput').click()">
                        <i class="fas fa-paperclip text-lg"></i>
                    </button>
                    <input type="file" 
                           id="fileInput" 
                           name="attachment" 
                           class="hidden" 
                           accept="image/*,.pdf,.doc,.docx,.txt,.xls,.xlsx">
                </div>

                <!-- Message Input -->
                <div class="flex-1 relative">
                   <input type="text"
       name="message"
       id="messageInput"
       placeholder="Type a message..."
       class="w-full rounded-xl border-gray-200 focus:ring-0 focus:border-gray-200 text-sm px-4 py-2.5"
       autocomplete="off">
                    
                    <!-- Emoji Picker Button -->
                    <button type="button" 
                            class="absolute right-2 bottom-2 text-gray-400 hover:text-indigo-600 transition"
                            onclick="toggleEmojiPicker()">
                        <i class="far fa-smile text-lg"></i>
                    </button>
                </div>

                <!-- Hidden input for message type -->
                <input type="hidden" name="message_type" id="messageType" value="text">
                
                <!-- Send Button -->
                <button type="submit" 
                        id="sendButton"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-xl hover:bg-indigo-700 transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                    <span class="hidden sm:inline">Send</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>

            <!-- File Preview Area -->
            <div id="filePreviewContainer" class="hidden">
                <div class="bg-gray-50 rounded-xl p-3 flex items-center justify-between border border-gray-200">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <!-- File Icon -->
                        <div class="flex-shrink-0 w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                            <i id="fileIcon" class="fas fa-file text-gray-400 text-xl"></i>
                        </div>
                        
                        <!-- File Info -->
                        <div class="flex-1 min-w-0">
                            <p id="fileName" class="text-sm font-medium text-gray-700 truncate"></p>
                            <p id="fileSize" class="text-xs text-gray-500"></p>
                        </div>
                        
                        <!-- Image Preview -->
                        <div id="imagePreview" class="hidden flex-shrink-0">
                            <img src="" alt="Preview" class="w-12 h-12 rounded-lg object-cover">
                        </div>
                    </div>
                    
                    <!-- Remove File Button -->
                    <button type="button" 
                            onclick="clearFileInput()" 
                            class="ml-3 text-gray-400 hover:text-red-500 transition">
                        <i class="fas fa-times-circle"></i>
                    </button>
                </div>
                
                <!-- Optional Caption Field -->
                <div class="mt-2">
                    <input type="text" 
                           name="caption" 
                           placeholder="Add a caption (optional)" 
                           class="w-full text-sm border-gray-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>

            <!-- Quick Reply Suggestions -->
            <div class="flex flex-wrap gap-2 mt-2" id="quickReplies">
                <button type="button" 
                        onclick="insertQuickReply('Thanks for your interest!')"
                        class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-full transition">
                    👍 Thanks!
                </button>
                <button type="button" 
                        onclick="insertQuickReply('Send me more details')"
                        class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-full transition">
                    📧 Send details
                </button>
            </div>

            <!-- Character Count -->
            <div class="text-xs text-gray-400 text-right" id="charCount">0/1000</div>
        </form>
    </div>

    <!-- Emoji Picker -->
    <div id="emojiPicker" class="absolute bottom-20 right-0 hidden bg-white rounded-lg shadow-xl border border-gray-200 p-2 w-64 z-50">
        <div class="grid grid-cols-6 gap-1">
            <button type="button" class="hover:bg-gray-100 p-1 rounded" onclick="insertEmoji('😊')">😊</button>
            <button type="button" class="hover:bg-gray-100 p-1 rounded" onclick="insertEmoji('👍')">👍</button>
            <button type="button" class="hover:bg-gray-100 p-1 rounded" onclick="insertEmoji('🎉')">🎉</button>
            <button type="button" class="hover:bg-gray-100 p-1 rounded" onclick="insertEmoji('❤️')">❤️</button>
            <button type="button" class="hover:bg-gray-100 p-1 rounded" onclick="insertEmoji('😂')">😂</button>
            <button type="button" class="hover:bg-gray-100 p-1 rounded" onclick="insertEmoji('😮')">😮</button>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.3s ease-out;
    }
    
    /* Custom scrollbar */
    #conversationContainer::-webkit-scrollbar {
        width: 6px;
    }
    
    #conversationContainer::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    #conversationContainer::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 10px;
    }
    
    #conversationContainer::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Message bubble tail */
    .rounded-tl-none {
        border-top-left-radius: 0 !important;
    }
    
    .rounded-tr-none {
        border-top-right-radius: 0 !important;
    }
    
    /* Mobile optimizations */
    @media (max-width: 640px) {
        .max-w-[75%] {
            max-width: 85%;
        }
    }
    
    /* Loading state for send button */
    .btn-loading {
        position: relative;
        pointer-events: none;
    }
    
    .btn-loading i {
        opacity: 0;
    }
    
    .btn-loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 0.8s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Drag and drop highlight */
    .drag-over {
        border: 2px dashed #6366f1;
        background-color: rgba(99, 102, 241, 0.05);
    }
</style>

<script>
    (function() {
        console.log('Script initializing...');
        
        // Define all functions in the global scope
        window.insertQuickReply = function(text) {
            console.log('insertQuickReply called with:', text);
            const input = document.getElementById('messageInput');
            if (input) {
                input.value = text;
                input.focus();
                // Trigger char count update
                const event = new Event('input', { bubbles: true });
                input.dispatchEvent(event);
            } else {
                console.error('Message input not found');
            }
        };

        window.clearFileInput = function() {
            console.log('clearFileInput called');
            const fileInput = document.getElementById('fileInput');
            const filePreviewContainer = document.getElementById('filePreviewContainer');
            const messageType = document.getElementById('messageType');
            const imagePreview = document.getElementById('imagePreview');
            
            if (fileInput) fileInput.value = '';
            if (filePreviewContainer) filePreviewContainer.classList.add('hidden');
            if (messageType) messageType.value = 'text';
            if (imagePreview) imagePreview.classList.add('hidden');
        };

        window.toggleEmojiPicker = function() {
            console.log('toggleEmojiPicker called');
            const picker = document.getElementById('emojiPicker');
            if (picker) {
                picker.classList.toggle('hidden');
            }
        };

        window.insertEmoji = function(emoji) {
            console.log('insertEmoji called with:', emoji);
            const input = document.getElementById('messageInput');
            if (input) {
                const start = input.selectionStart;
                const end = input.selectionEnd;
                const text = input.value;
                
                input.value = text.substring(0, start) + emoji + text.substring(end);
                input.focus();
                input.selectionStart = input.selectionEnd = start + emoji.length;
                
                // Trigger char count update
                const event = new Event('input', { bubbles: true });
                input.dispatchEvent(event);
            }
            
            // Close emoji picker
            const picker = document.getElementById('emojiPicker');
            if (picker) picker.classList.add('hidden');
        };

        window.scrollToBottom = function(smooth = true) {
            const container = document.getElementById('conversationContainer');
            const anchor = document.getElementById('scroll-anchor');
            if (anchor) {
                anchor.scrollIntoView({
                    behavior: smooth ? 'smooth' : 'auto',
                    block: 'end'
                });
            }
        };

        window.formatFileSize = function(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        };

        // File preview function
        function displayFilePreview(file) {
            const filePreviewContainer = document.getElementById('filePreviewContainer');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const fileIcon = document.getElementById('fileIcon');
            const imagePreview = document.getElementById('imagePreview');
            const messageType = document.getElementById('messageType');

            if (!filePreviewContainer || !fileName || !fileSize || !fileIcon || !imagePreview || !messageType) {
                console.error('File preview elements not found');
                return;
            }

            // Set message type
            if (file.type.startsWith('image/')) {
                messageType.value = 'image';
                fileIcon.className = 'fas fa-image text-blue-500 text-xl';
                
                // Show image preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = imagePreview.querySelector('img');
                    if (img) {
                        img.src = e.target.result;
                    }
                    imagePreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                messageType.value = 'document';
                fileIcon.className = 'fas fa-file-pdf text-red-500 text-xl';
                imagePreview.classList.add('hidden');
            }

            // Set file info
            fileName.textContent = file.name;
            fileSize.textContent = window.formatFileSize(file.size);
            
            // Show preview container
            filePreviewContainer.classList.remove('hidden');
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing event listeners...');
            
            // Verify functions are available
            console.log('insertQuickReply available:', typeof window.insertQuickReply === 'function');
            
            // Scroll to bottom
            setTimeout(() => window.scrollToBottom(false), 100);

            // Get elements
            const fileInput = document.getElementById('fileInput');
            const messageInput = document.getElementById('messageInput');
            const charCount = document.getElementById('charCount');
            const sendButton = document.getElementById('sendButton');
            const messageForm = document.getElementById('messageForm');

            // Character counter
            if (messageInput && charCount) {
                messageInput.addEventListener('input', function() {
                    const length = this.value.length;
                    charCount.textContent = length + '/1000';
                    if (length > 900) {
                        charCount.classList.add('text-orange-500');
                    } else {
                        charCount.classList.remove('text-orange-500');
                    }
                });
            }

            // File selection handler
            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        displayFilePreview(file);
                    }
                });
            }

            // Drag and drop support
            if (messageForm) {
                messageForm.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.classList.add('drag-over');
                });

                messageForm.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    this.classList.remove('drag-over');
                });

                messageForm.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.classList.remove('drag-over');
                    
                    const files = e.dataTransfer.files;
                    if (files.length > 0 && fileInput) {
                        fileInput.files = files;
                        displayFilePreview(files[0]);
                    }
                });

                // Form submission with loading state
                messageForm.addEventListener('submit', function(e) {
                    const message = messageInput?.value.trim() || '';
                    const hasFile = fileInput?.files.length > 0;
                    
                    if (!message && !hasFile) {
                        e.preventDefault();
                        alert('Please enter a message or select a file.');
                        return;
                    }

                    // Show loading state
                    if (sendButton) {
                        sendButton.classList.add('btn-loading');
                        sendButton.disabled = true;
                    }
                });
            }

            // Close emoji picker when clicking outside
            document.addEventListener('click', function(e) {
                const picker = document.getElementById('emojiPicker');
                const emojiButton = document.querySelector('[onclick="toggleEmojiPicker()"]');
                
                if (picker && !picker.contains(e.target) && emojiButton && !emojiButton.contains(e.target)) {
                    picker.classList.add('hidden');
                }
            });
        });
    })();
</script>