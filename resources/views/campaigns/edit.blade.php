@extends('layouts.app')

@section('title', 'Edit Campaign')
@section('page-title', 'Edit Campaign')

@section('content')
<div class="py-4 max-w-5xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('campaigns.show', $campaign) }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Campaign Details
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-800">
                <i class="fas fa-edit mr-2 text-indigo-500"></i> Edit Campaign: {{ $campaign->name }}
            </h3>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                {{ $campaign->status == 'draft' ? 'bg-gray-100 text-gray-800' : '' }}
                {{ $campaign->status == 'scheduled' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $campaign->status == 'sending' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $campaign->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
                {{ $campaign->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                {{ ucfirst($campaign->status) }}
            </span>
        </div>

        @if(!in_array($campaign->status, ['draft', 'scheduled']))
        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-yellow-600 mt-0.5 mr-3"></i>
                <div>
                    <p class="text-sm font-medium text-yellow-800">Campaign is {{ $campaign->status }}</p>
                    <p class="text-xs text-yellow-700 mt-1">Only draft or scheduled campaigns can be edited. Create a duplicate if you need to make changes.</p>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('campaigns.update', $campaign) }}" 
              method="POST" 
              id="campaignForm"
              x-data="campaignForm()"
              x-init="init()">
            @csrf
            @method('PUT')

            <!-- Campaign Name -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Campaign Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" 
                       value="{{ old('name', $campaign->name) }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('name') border-red-500 @enderror"
                       placeholder="e.g., Spring Property Alert 2024" 
                       {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}
                       required>
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Campaign Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Campaign Type <span class="text-red-500">*</span></label>
                    <select name="type" x-model="campaignType" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                            {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}
                            required>
                        <option value="broadcast" {{ old('type', $campaign->type) == 'broadcast' ? 'selected' : '' }}>Broadcast (Send once)</option>
                        <option value="drip" {{ old('type', $campaign->type) == 'drip' ? 'selected' : '' }}>Drip Campaign (Automated sequence)</option>
                        <option value="autoresponder" {{ old('type', $campaign->type) == 'autoresponder' ? 'selected' : '' }}>Autoresponder (Trigger-based)</option>
                    </select>
                    @error('type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Channel -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Channel <span class="text-red-500">*</span></label>
                    <select name="channel" x-model="channel" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                            {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}
                            required>
                        <option value="email" {{ old('channel', $campaign->channel) == 'email' ? 'selected' : '' }}>Email</option>
                        <option value="whatsapp" {{ old('channel', $campaign->channel) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                        <option value="sms" {{ old('channel', $campaign->channel) == 'sms' ? 'selected' : '' }}>SMS</option>
                    </select>
                    @error('channel')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Template Selection -->
            <div class="mb-6 p-5 bg-gray-50 rounded-xl">
                <label class="block text-sm font-medium text-gray-700 mb-3">Use Template (Optional)</label>
                <div class="flex gap-3">
                    <select id="templateSelect" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm"
                            {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                        <option value="">Select a template...</option>
                        @foreach($templates as $template)
                            <option value="{{ $template->id }}" 
                                    data-content="{{ $template->content }}"
                                    data-subject="{{ $template->subject }}">
                                {{ $template->name }} ({{ ucfirst($template->channel) }})
                            </option>
                        @endforeach
                    </select>
                    <button type="button" onclick="loadTemplate()" class="px-5 py-2.5 bg-indigo-100 text-indigo-700 rounded-xl text-sm font-medium hover:bg-indigo-200 transition"
                            {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                        <i class="fas fa-file-import mr-2"></i> Load Template
                    </button>
                </div>
            </div>

            <!-- Email Subject (only for email) -->
            <div class="mb-6" x-show="channel === 'email'">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Subject</label>
                <input type="text" name="subject" 
                       value="{{ old('subject', $campaign->subject) }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                       placeholder="Enter email subject line"
                       {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                @error('subject')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- Campaign Content -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Message Content <span class="text-red-500">*</span></label>
                <div class="border border-gray-300 rounded-xl overflow-hidden">
                    <div class="bg-gray-50 px-4 py-2 border-b border-gray-300 flex flex-wrap gap-2">
                        <button type="button" onclick="insertVariable('lead_name')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Lead Name</button>
                        <button type="button" onclick="insertVariable('lead_email')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Lead Email</button>
                        <button type="button" onclick="insertVariable('lead_phone')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Lead Phone</button>
                        <button type="button" onclick="insertVariable('lead_budget')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Budget</button>
                        <button type="button" onclick="insertVariable('lead_location')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Location</button>
                        <button type="button" onclick="insertVariable('company_name')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Company Name</button>
                    </div>
                    <textarea name="content" id="content" rows="12" 
                              class="w-full px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm font-mono"
                              placeholder="Write your message content here... Use variables like {{'lead_name'}} to personalize"
                              {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}
                              required>{{ old('content', $campaign->content) }}</textarea>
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
                    <select id="segmentSelect" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm"
                            {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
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
                        <select name="filters[status][]" multiple class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                            <option value="new" {{ in_array('new', old('filters.status', $campaign->filters['status'] ?? [])) ? 'selected' : '' }}>New</option>
                            <option value="contacted" {{ in_array('contacted', old('filters.status', $campaign->filters['status'] ?? [])) ? 'selected' : '' }}>Contacted</option>
                            <option value="qualified" {{ in_array('qualified', old('filters.status', $campaign->filters['status'] ?? [])) ? 'selected' : '' }}>Qualified</option>
                            <option value="proposal" {{ in_array('proposal', old('filters.status', $campaign->filters['status'] ?? [])) ? 'selected' : '' }}>Proposal</option>
                            <option value="negotiation" {{ in_array('negotiation', old('filters.status', $campaign->filters['status'] ?? [])) ? 'selected' : '' }}>Negotiation</option>
                            <option value="won" {{ in_array('won', old('filters.status', $campaign->filters['status'] ?? [])) ? 'selected' : '' }}>Won</option>
                            <option value="lost" {{ in_array('lost', old('filters.status', $campaign->filters['status'] ?? [])) ? 'selected' : '' }}>Lost</option>
                        </select>
                    </div>

                    <!-- Lead Score Range -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Lead Score</label>
                        <div class="flex gap-2">
                            <input type="number" name="filters[min_score]" 
                                   value="{{ old('filters.min_score', $campaign->filters['min_score'] ?? '') }}"
                                   placeholder="Min" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                            <input type="number" name="filters[max_score]" 
                                   value="{{ old('filters.max_score', $campaign->filters['max_score'] ?? '') }}"
                                   placeholder="Max" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                        </div>
                    </div>

                    <!-- Budget Range -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Budget Range</label>
                        <div class="flex gap-2">
                            <input type="number" name="filters[min_budget]" 
                                   value="{{ old('filters.min_budget', $campaign->filters['min_budget'] ?? '') }}"
                                   placeholder="Min $" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                            <input type="number" name="filters[max_budget]" 
                                   value="{{ old('filters.max_budget', $campaign->filters['max_budget'] ?? '') }}"
                                   placeholder="Max $" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                        </div>
                    </div>

                    <!-- Location -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Location</label>
                        <input type="text" name="filters[location]" 
                               value="{{ old('filters.location', $campaign->filters['location'] ?? '') }}"
                               placeholder="e.g., New York" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                               {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                    </div>

                    <!-- Property Type -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Property Type</label>
                        <select name="filters[property_type]" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                            <option value="">Any</option>
                            <option value="apartment" {{ old('filters.property_type', $campaign->filters['property_type'] ?? '') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                            <option value="house" {{ old('filters.property_type', $campaign->filters['property_type'] ?? '') == 'house' ? 'selected' : '' }}>House</option>
                            <option value="villa" {{ old('filters.property_type', $campaign->filters['property_type'] ?? '') == 'villa' ? 'selected' : '' }}>Villa</option>
                            <option value="commercial" {{ old('filters.property_type', $campaign->filters['property_type'] ?? '') == 'commercial' ? 'selected' : '' }}>Commercial</option>
                            <option value="land" {{ old('filters.property_type', $campaign->filters['property_type'] ?? '') == 'land' ? 'selected' : '' }}>Land</option>
                        </select>
                    </div>

                    <!-- Timeline -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Purchase Timeline</label>
                        <select name="filters[timeline]" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                            <option value="">Any</option>
                            <option value="immediate" {{ old('filters.timeline', $campaign->filters['timeline'] ?? '') == 'immediate' ? 'selected' : '' }}>Immediate</option>
                            <option value="1-3months" {{ old('filters.timeline', $campaign->filters['timeline'] ?? '') == '1-3months' ? 'selected' : '' }}>1-3 Months</option>
                            <option value="3-6months" {{ old('filters.timeline', $campaign->filters['timeline'] ?? '') == '3-6months' ? 'selected' : '' }}>3-6 Months</option>
                            <option value="6-12months" {{ old('filters.timeline', $campaign->filters['timeline'] ?? '') == '6-12months' ? 'selected' : '' }}>6-12 Months</option>
                            <option value="just_browsing" {{ old('filters.timeline', $campaign->filters['timeline'] ?? '') == 'just_browsing' ? 'selected' : '' }}>Just Browsing</option>
                        </select>
                    </div>

                    <!-- Created Date -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Created After</label>
                        <input type="date" name="filters[created_after]" 
                               value="{{ old('filters.created_after', $campaign->filters['created_after'] ?? '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                               {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                    </div>

                    <!-- Last Contacted -->
                    <div>
                        <label class="block text-xs text-gray-600 mb-1">Last Contacted</label>
                        <select name="filters[last_contacted]" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                            <option value="">Any</option>
                            <option value="today" {{ old('filters.last_contacted', $campaign->filters['last_contacted'] ?? '') == 'today' ? 'selected' : '' }}>Today</option>
                            <option value="week" {{ old('filters.last_contacted', $campaign->filters['last_contacted'] ?? '') == 'week' ? 'selected' : '' }}>This Week</option>
                            <option value="month" {{ old('filters.last_contacted', $campaign->filters['last_contacted'] ?? '') == 'month' ? 'selected' : '' }}>This Month</option>
                            <option value="over_month" {{ old('filters.last_contacted', $campaign->filters['last_contacted'] ?? '') == 'over_month' ? 'selected' : '' }}>Over a Month Ago</option>
                            <option value="never" {{ old('filters.last_contacted', $campaign->filters['last_contacted'] ?? '') == 'never' ? 'selected' : '' }}>Never Contacted</option>
                        </select>
                    </div>
                </div>

                <!-- Calculate Recipients Button -->
                <div class="mt-4 flex items-center justify-between">
                    <button type="button" onclick="calculateRecipients()" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition"
                            {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                        <i class="fas fa-calculator mr-2"></i> Calculate Recipients
                    </button>
                    <span id="recipientCount" class="text-sm text-gray-600">
                        {{ $campaign->total_recipients > 0 ? $campaign->total_recipients . ' recipients' : 'No recipients calculated yet' }}
                    </span>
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
                               value="{{ old('scheduled_date', $campaign->scheduled_at ? $campaign->scheduled_at->format('Y-m-d') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                               {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Schedule Time (Optional)</label>
                        <input type="time" name="scheduled_time" 
                               value="{{ old('scheduled_time', $campaign->scheduled_at ? $campaign->scheduled_at->format('H:i') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                               {{ !in_array($campaign->status, ['draft', 'scheduled']) ? 'disabled' : '' }}>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Leave empty to send immediately after saving.</p>
            </div>

            <!-- Status (only for draft/scheduled campaigns) -->
            @if(in_array($campaign->status, ['draft', 'scheduled']))
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Campaign Status</label>
                <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                    <option value="draft" {{ old('status', $campaign->status) == 'draft' ? 'selected' : '' }}>Draft (Keep editing)</option>
                    <option value="scheduled" {{ old('status', $campaign->status) == 'scheduled' ? 'selected' : '' }}>Scheduled (Will send at scheduled time)</option>
                </select>
            </div>
            @endif

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                <div>
                    @if(in_array($campaign->status, ['draft', 'scheduled']))
                    <button type="button" onclick="if(confirm('Delete this campaign?')) document.getElementById('delete-form').submit();" 
                            class="px-5 py-2.5 text-sm font-medium text-red-600 border border-red-200 rounded-xl hover:bg-red-50 transition">
                        <i class="fas fa-trash mr-2"></i> Delete Campaign
                    </button>
                    @endif
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('campaigns.show', $campaign) }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">
                        Cancel
                    </a>
                    @if(in_array($campaign->status, ['draft', 'scheduled']))
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                        <i class="fas fa-save mr-2"></i> Update Campaign
                    </button>
                    @endif
                </div>
            </div>
        </form>

        <!-- Delete Form -->
        @if(in_array($campaign->status, ['draft', 'scheduled']))
        <form id="delete-form" action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
        @endif
    </div>
</div>

<script>
    function campaignForm() {
        return {
            campaignType: '{{ old("type", $campaign->type) }}',
            channel: '{{ old("channel", $campaign->channel) }}',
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
            const subjectInput = document.querySelector('input[name="subject"]');
            if (subject && subjectInput) {
                subjectInput.value = subject;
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
            if (input.name && input.value && !input.disabled) {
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
            console.error(error);
        });
    }

    // Load segment filters when selected
    document.getElementById('segmentSelect')?.addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        if (option.value && option.dataset.rules) {
            const rules = JSON.parse(option.dataset.rules);
            // Here you would map rules to filter inputs
            // This is a simplified version - in production you'd need to map each rule
            alert('Segment filters loaded! (Manual mapping would happen here)');
        }
    });
</script>
@endsection