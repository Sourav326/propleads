@extends('layouts.app')

@section('title', isset($campaign) ? 'Edit Campaign' : 'Create Campaign')
@section('page-title', isset($campaign) ? 'Edit Campaign' : 'Create New Campaign')

@section('content')
<div class="py-4 max-w-5xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('campaigns.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Campaigns
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form action="{{ isset($campaign) ? route('campaigns.update', $campaign) : route('campaigns.store') }}" 
              method="POST" 
              id="campaignForm"
              x-data="campaignForm()"
              x-init="init()">
            @csrf
            @if(isset($campaign))
                @method('PUT')
            @endif

            <!-- Campaign Name -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Campaign Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" 
                       value="{{ old('name', $campaign->name ?? '') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('name') border-red-500 @enderror"
                       placeholder="e.g., Spring Property Alert 2024" required>
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Campaign Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Campaign Type <span class="text-red-500">*</span></label>
                    <select name="type" x-model="campaignType" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm" required>
                        <option value="broadcast" {{ old('type', $campaign->type ?? '') == 'broadcast' ? 'selected' : '' }}>Broadcast (Send once)</option>
                        <option value="drip" {{ old('type', $campaign->type ?? '') == 'drip' ? 'selected' : '' }}>Drip Campaign (Automated sequence)</option>
                        <option value="autoresponder" {{ old('type', $campaign->type ?? '') == 'autoresponder' ? 'selected' : '' }}>Autoresponder (Trigger-based)</option>
                    </select>
                    @error('type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Channel -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Channel <span class="text-red-500">*</span></label>
                    <select name="channel" x-model="channel" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm" required>
                        <option value="email" {{ old('channel', $campaign->channel ?? '') == 'email' ? 'selected' : '' }}>Email</option>
                        <option value="whatsapp" {{ old('channel', $campaign->channel ?? '') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                        <option value="sms" {{ old('channel', $campaign->channel ?? '') == 'sms' ? 'selected' : '' }}>SMS</option>
                    </select>
                    @error('channel')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Template Selection -->
            <div class="mb-6 p-5 bg-gray-50 rounded-xl">
                <label class="block text-sm font-medium text-gray-700 mb-3">Use Template (Optional)</label>
                <div class="flex gap-3">
                    <select id="templateSelect" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
                        <option value="">Select a template...</option>
                        @foreach($templates as $template)
                            <option value="{{ $template->id }}" 
                                    data-content="{{ $template->content }}"
                                    data-subject="{{ $template->subject }}">
                                {{ $template->name }} ({{ ucfirst($template->channel) }})
                            </option>
                        @endforeach
                    </select>
                    <button type="button" onclick="loadTemplate()" class="px-5 py-2.5 bg-indigo-100 text-indigo-700 rounded-xl text-sm font-medium hover:bg-indigo-200 transition">
                        <i class="fas fa-file-import mr-2"></i> Load Template
                    </button>
                </div>
            </div>

            <!-- Email Subject (only for email) -->
            <div class="mb-6" x-show="channel === 'email'">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Subject</label>
                <input type="text" name="subject" 
                       value="{{ old('subject', $campaign->subject ?? '') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                       placeholder="Enter email subject line">
                @error('subject')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- Campaign Content -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Message Content <span class="text-red-500">*</span></label>
                <div class="border border-gray-300 rounded-xl overflow-hidden">
                    <div class="bg-gray-50 px-4 py-2 border-b border-gray-300 flex flex-wrap gap-2">
                        <button type="button" onclick="insertVariable('{{'lead_name'}}')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Lead Name</button>
                        <button type="button" onclick="insertVariable('{{'lead_email'}}')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Lead Email</button>
                        <button type="button" onclick="insertVariable('{{'lead_phone'}}')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Lead Phone</button>
                        <button type="button" onclick="insertVariable('{{'lead_budget'}}')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Budget</button>
                        <button type="button" onclick="insertVariable('{{'lead_location'}}')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Location</button>
                        <button type="button" onclick="insertVariable('{{'company_name'}}')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Company Name</button>
                    </div>
                    <textarea name="content" id="content" rows="12" 
                              class="w-full px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm font-mono"
                              placeholder="Write your message content here... Use variables like {{'lead_name'}} to personalize">{{ old('content', $campaign->content ?? '') }}</textarea>
                </div>
                @error('content')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- Audience Section -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-users mr-2 text-indigo-500"></i> Target Audience
                </h3>
                
                <!-- Segment Selection -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Use Saved Segment (Optional)</label>
                    <select id="segmentSelect" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
                        <option value="">Select a segment...</option>
                        @foreach($segments as $segment)
                            <option value="{{ $segment->id }}" data-rules="{{ json_encode($segment->rules) }}">
                                {{ $segment->name }} ({{ $segment->lead_count }} leads)
                            </option>
                        @endforeach
                    </select>
                </div>

                <p class="text-sm text-gray-500 mb-3">Or filter leads manually:</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="filters">
                    <!-- Status Filter -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Lead Status</label>
                        <select name="filters[status][]" multiple class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <option value="new">New</option>
                            <option value="contacted">Contacted</option>
                            <option value="qualified">Qualified</option>
                            <option value="proposal">Proposal</option>
                            <option value="negotiation">Negotiation</option>
                            <option value="won">Won</option>
                            <option value="lost">Lost</option>
                        </select>
                    </div>

                    <!-- Lead Score Range -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Lead Score</label>
                        <div class="flex gap-2">
                            <input type="number" name="filters[min_score]" placeholder="Min" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <input type="number" name="filters[max_score]" placeholder="Max" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>

                    <!-- Budget Range -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Budget Range</label>
                        <div class="flex gap-2">
                            <input type="number" name="filters[min_budget]" placeholder="Min $" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <input type="number" name="filters[max_budget]" placeholder="Max $" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>

                    <!-- Location -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Location</label>
                        <input type="text" name="filters[location]" placeholder="e.g., New York" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    </div>

                    <!-- Property Type -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Property Type</label>
                        <select name="filters[property_type]" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <option value="">Any</option>
                            <option value="apartment">Apartment</option>
                            <option value="house">House</option>
                            <option value="villa">Villa</option>
                            <option value="commercial">Commercial</option>
                            <option value="land">Land</option>
                        </select>
                    </div>

                    <!-- Timeline -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Purchase Timeline</label>
                        <select name="filters[timeline]" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <option value="">Any</option>
                            <option value="immediate">Immediate</option>
                            <option value="1-3months">1-3 Months</option>
                            <option value="3-6months">3-6 Months</option>
                            <option value="6-12months">6-12 Months</option>
                            <option value="just_browsing">Just Browsing</option>
                        </select>
                    </div>

                    <!-- Created Date -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Created After</label>
                        <input type="date" name="filters[created_after]" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    </div>

                    <!-- Last Contacted -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Last Contacted</label>
                        <select name="filters[last_contacted]" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <option value="">Any</option>
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                            <option value="month">This Month</option>
                            <option value="over_month">Over a Month Ago</option>
                            <option value="never">Never Contacted</option>
                        </select>
                    </div>
                </div>

                <!-- Calculate Recipients Button -->
                <div class="mt-4 flex items-center justify-between">
                    <button type="button" onclick="calculateRecipients()" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition">
                        <i class="fas fa-calculator mr-2"></i> Calculate Recipients
                    </button>
                    <span id="recipientCount" class="text-sm text-gray-600">No recipients calculated yet</span>
                </div>
            </div>

            <!-- Schedule -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-clock mr-2 text-indigo-500"></i> Schedule
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Schedule Date (Optional)</label>
                        <input type="date" name="scheduled_date" 
                               value="{{ old('scheduled_date', isset($campaign) && $campaign->scheduled_at ? $campaign->scheduled_at->format('Y-m-d') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Schedule Time (Optional)</label>
                        <input type="time" name="scheduled_time" 
                               value="{{ old('scheduled_time', isset($campaign) && $campaign->scheduled_at ? $campaign->scheduled_at->format('H:i') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Leave empty to send immediately after creation.</p>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                <a href="{{ route('campaigns.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">
                    Cancel
                </a>
                <div class="flex space-x-3">
                    <button type="submit" name="action" value="save" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                        <i class="fas fa-save mr-2"></i> Save Campaign
                    </button>
                    <button type="submit" name="action" value="save_and_prepare" class="px-6 py-2.5 text-sm font-medium text-white bg-green-600 rounded-xl hover:bg-green-700 transition shadow-sm">
                        <i class="fas fa-calculator mr-2"></i> Save & Calculate
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function campaignForm() {
        return {
            campaignType: '{{ old("type", $campaign->type ?? "broadcast") }}',
            channel: '{{ old("channel", $campaign->channel ?? "email") }}',
            init() {
                // Initialize any Alpine.js data
            }
        }
    }

    function loadTemplate() {
        const select = document.getElementById('templateSelect');
        const option = select.options[select.selectedIndex];
        
        if (option.value) {
            const content = option.dataset.content;
            const subject = option.dataset.subject;
            
            document.getElementById('content').value = content;
            if (subject) {
                document.querySelector('input[name="subject"]').value = subject;
            }
        }
    }

    function insertVariable(variable) {
        const textarea = document.getElementById('content');
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const text = textarea.value;
        
        const variableText = '{{' + variable + '}}';
        textarea.value = text.substring(0, start) + variableText + text.substring(end);
        
        // Move cursor after inserted variable
        textarea.selectionStart = textarea.selectionEnd = start + variableText.length;
        textarea.focus();
    }

    function calculateRecipients() {
        // Collect filter data
        const filters = {};
        
        // Get all filter inputs
        document.querySelectorAll('#filters input, #filters select').forEach(input => {
            if (input.name && input.value) {
                if (input.multiple) {
                    const values = Array.from(input.selectedOptions).map(opt => opt.value);
                    if (values.length > 0) {
                        filters[input.name] = values;
                    }
                } else {
                    filters[input.name] = input.value;
                }
            }
        });
        
        // Show loading
        document.getElementById('recipientCount').innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Calculating...';
        
        // Send to server for calculation
        fetch('{{ route("segments.preview") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ rules: filters })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('recipientCount').innerHTML = 
                `<span class="font-medium text-indigo-600">${data.count}</span> leads will receive this campaign`;
        })
        .catch(error => {
            document.getElementById('recipientCount').innerHTML = 'Error calculating recipients';
        });
    }

    // Load segment filters when selected
    document.getElementById('segmentSelect')?.addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        if (option.value && option.dataset.rules) {
            const rules = JSON.parse(option.dataset.rules);
            // Apply rules to filter inputs (simplified - would need mapping)
            alert('Segment filters applied! (Implementation would map rules to filter inputs)');
        }
    });
</script>
@endsection