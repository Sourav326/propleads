@extends('layouts.app')

@section('title', 'Edit Template')
@section('page-title', 'Edit Message Template')

@section('content')
<div class="py-4 max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('templates.show', $template) }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Template Details
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-800">
                <i class="fas fa-edit mr-2 text-indigo-500"></i> Edit Template: {{ $template->name }}
            </h3>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $template->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                {{ $template->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <form action="{{ route('templates.update', $template) }}" 
              method="POST" 
              x-data="{ channel: '{{ old('channel', $template->channel) }}' }">
            @csrf
            @method('PUT')

            <!-- Template Name -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Template Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" 
                       value="{{ old('name', $template->name) }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('name') border-red-500 @enderror"
                       placeholder="e.g., Welcome Email, Property Alert" required>
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Channel -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Channel <span class="text-red-500">*</span></label>
                    <select name="channel" x-model="channel" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm" required>
                        <option value="email" {{ old('channel', $template->channel) == 'email' ? 'selected' : '' }}>Email</option>
                        <option value="whatsapp" {{ old('channel', $template->channel) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                        <option value="sms" {{ old('channel', $template->channel) == 'sms' ? 'selected' : '' }}>SMS</option>
                    </select>
                    @error('channel')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Language -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Language</label>
                    <select name="language" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                        <option value="en" {{ old('language', $template->language ?? 'en') == 'en' ? 'selected' : '' }}>English</option>
                        <option value="es" {{ old('language', $template->language ?? '') == 'es' ? 'selected' : '' }}>Spanish</option>
                        <option value="fr" {{ old('language', $template->language ?? '') == 'fr' ? 'selected' : '' }}>French</option>
                        <option value="de" {{ old('language', $template->language ?? '') == 'de' ? 'selected' : '' }}>German</option>
                        <option value="it" {{ old('language', $template->language ?? '') == 'it' ? 'selected' : '' }}>Italian</option>
                        <option value="pt" {{ old('language', $template->language ?? '') == 'pt' ? 'selected' : '' }}>Portuguese</option>
                    </select>
                </div>
            </div>

            <!-- Category -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                    <option value="">Select Category</option>
                    <option value="promotional" {{ old('category', $template->category) == 'promotional' ? 'selected' : '' }}>Promotional</option>
                    <option value="transactional" {{ old('category', $template->category) == 'transactional' ? 'selected' : '' }}>Transactional</option>
                    <option value="welcome" {{ old('category', $template->category) == 'welcome' ? 'selected' : '' }}>Welcome</option>
                    <option value="followup" {{ old('category', $template->category) == 'followup' ? 'selected' : '' }}>Follow-up</option>
                    <option value="newsletter" {{ old('category', $template->category) == 'newsletter' ? 'selected' : '' }}>Newsletter</option>
                    <option value="alert" {{ old('category', $template->category) == 'alert' ? 'selected' : '' }}>Alert</option>
                </select>
            </div>

            <!-- Email Subject (only for email) -->
            <div class="mb-6" x-show="channel === 'email'">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Subject</label>
                <input type="text" name="subject" 
                       value="{{ old('subject', $template->subject) }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                       placeholder="Enter email subject line">
                @error('subject')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- Template Content -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Template Content <span class="text-red-500">*</span></label>
                <div class="border border-gray-300 rounded-xl overflow-hidden">
                    <div class="bg-gray-50 px-4 py-2 border-b border-gray-300 flex flex-wrap gap-2">
                        <button type="button" onclick="insertVariable('lead_name')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Lead Name</button>
                        <button type="button" onclick="insertVariable('lead_email')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Lead Email</button>
                        <button type="button" onclick="insertVariable('lead_phone')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Lead Phone</button>
                        <button type="button" onclick="insertVariable('lead_budget')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Budget</button>
                        <button type="button" onclick="insertVariable('lead_location')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Location</button>
                        <button type="button" onclick="insertVariable('lead_score')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Lead Score</button>
                        <button type="button" onclick="insertVariable('company_name')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Company Name</button>
                        <button type="button" onclick="insertVariable('current_date')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Current Date</button>
                    </div>
                    <textarea name="content" id="content" rows="15" 
                              class="w-full px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm font-mono"
                              placeholder="Write your template content here... Use variables like {{'lead_name'}} to personalize"
                              required>{{ old('content', $template->content) }}</textarea>
                </div>
                @error('content')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                
                <!-- Character Count -->
                <div class="mt-2 text-right text-xs text-gray-400" id="charCount">0 characters</div>
            </div>

            <!-- Variables Preview -->
            <div class="mb-6 p-4 bg-indigo-50 rounded-xl border border-indigo-100">
                <h4 class="text-sm font-medium text-indigo-800 mb-2 flex items-center">
                    <i class="fas fa-code mr-2"></i> Available Variables
                </h4>
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="text-xs bg-white px-2 py-1 rounded border border-indigo-200 text-indigo-700">{% raw %}{{lead_name}}{% endraw %}</span>
                    <span class="text-xs bg-white px-2 py-1 rounded border border-indigo-200 text-indigo-700">{% raw %}{{lead_email}}{% endraw %}</span>
                    <span class="text-xs bg-white px-2 py-1 rounded border border-indigo-200 text-indigo-700">{% raw %}{{lead_phone}}{% endraw %}</span>
                    <span class="text-xs bg-white px-2 py-1 rounded border border-indigo-200 text-indigo-700">{% raw %}{{lead_budget}}{% endraw %}</span>
                    <span class="text-xs bg-white px-2 py-1 rounded border border-indigo-200 text-indigo-700">{% raw %}{{lead_location}}{% endraw %}</span>
                    <span class="text-xs bg-white px-2 py-1 rounded border border-indigo-200 text-indigo-700">{% raw %}{{lead_score}}{% endraw %}</span>
                    <span class="text-xs bg-white px-2 py-1 rounded border border-indigo-200 text-indigo-700">{% raw %}{{company_name}}{% endraw %}</span>
                    <span class="text-xs bg-white px-2 py-1 rounded border border-indigo-200 text-indigo-700">{% raw %}{{current_date}}{% endraw %}</span>
                </div>
                <p class="text-xs text-indigo-600">These variables will be automatically replaced with actual lead data when sending.</p>
            </div>

            <!-- Sample Preview -->
            <div class="mb-6">
                <button type="button" onclick="showPreview()" class="text-sm text-indigo-600 hover:text-indigo-800 mb-2">
                    <i class="fas fa-eye mr-1"></i> Preview with Sample Data
                </button>
                <div id="samplePreview" class="hidden p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <div class="flex justify-between items-center mb-2">
                        <h5 class="text-sm font-medium text-gray-700">Sample Preview</h5>
                        <button type="button" onclick="closePreview()" class="text-xs text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div id="previewContent" class="text-sm text-gray-800 prose max-w-none"></div>
                </div>
            </div>

            <!-- Active Status -->
            <div class="mb-6">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ old('is_active', $template->is_active) ? 'checked' : '' }}>
                    <span class="text-sm font-medium text-gray-700">Active (available for campaigns)</span>
                </label>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                <button type="button" onclick="if(confirm('Delete this template?')) document.getElementById('delete-form').submit();" 
                        class="px-5 py-2.5 text-sm font-medium text-red-600 border border-red-200 rounded-xl hover:bg-red-50 transition">
                    <i class="fas fa-trash mr-2"></i> Delete Template
                </button>
                <div class="flex space-x-4">
                    <a href="{{ route('templates.show', $template) }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                        <i class="fas fa-save mr-2"></i> Update Template
                    </button>
                </div>
            </div>
        </form>

        <!-- Delete Form -->
        <form id="delete-form" action="{{ route('templates.destroy', $template) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

<script>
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
        updateCharCount();
    }

    function updateCharCount() {
        const textarea = document.getElementById('content');
        const count = textarea.value.length;
        document.getElementById('charCount').textContent = count + ' characters';
    }

    function showPreview() {
        const content = document.getElementById('content').value;
        const sampleData = {
            lead_name: 'John Doe',
            lead_email: 'john.doe@example.com',
            lead_phone: '(555) 123-4567',
            lead_budget: '$500,000',
            lead_location: 'New York, NY',
            lead_score: '85',
            company_name: '{{ auth()->user()->company->name ?? 'Your Company' }}',
            current_date: new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })
        };
        
        let preview = content;
        
        // Simple string replacement without regex
        preview = preview.replace(/{{lead_name}}/g, sampleData.lead_name);
        preview = preview.replace(/{{lead_email}}/g, sampleData.lead_email);
        preview = preview.replace(/{{lead_phone}}/g, sampleData.lead_phone);
        preview = preview.replace(/{{lead_budget}}/g, sampleData.lead_budget);
        preview = preview.replace(/{{lead_location}}/g, sampleData.lead_location);
        preview = preview.replace(/{{lead_score}}/g, sampleData.lead_score);
        preview = preview.replace(/{{company_name}}/g, sampleData.company_name);
        preview = preview.replace(/{{current_date}}/g, sampleData.current_date);
        
        document.getElementById('previewContent').innerHTML = preview.replace(/\n/g, '<br>');
        document.getElementById('samplePreview').classList.remove('hidden');
    }

    function closePreview() {
        document.getElementById('samplePreview').classList.add('hidden');
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateCharCount();
        document.getElementById('content').addEventListener('input', updateCharCount);
    });
</script>

@endsection