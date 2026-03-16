@extends('layouts.app')

@section('title', isset($template) ? 'Edit Template' : 'Create Template')
@section('page-title', isset($template) ? 'Edit Message Template' : 'Create Message Template')

@section('content')
<div class="py-4 max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('templates.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Templates
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form action="{{ isset($template) ? route('templates.update', $template) : route('templates.store') }}" 
              method="POST" 
              x-data="{ channel: '{{ old('channel', $template->channel ?? 'email') }}' }">
            @csrf
            @if(isset($template))
                @method('PUT')
            @endif

            <!-- Template Name -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Template Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" 
                       value="{{ old('name', $template->name ?? '') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('name') border-red-500 @enderror"
                       placeholder="e.g., Welcome Email, Property Alert" required>
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Channel -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Channel <span class="text-red-500">*</span></label>
                    <select name="channel" x-model="channel" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm" required>
                        <option value="email" {{ old('channel', $template->channel ?? '') == 'email' ? 'selected' : '' }}>Email</option>
                        <option value="whatsapp" {{ old('channel', $template->channel ?? '') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                        <option value="sms" {{ old('channel', $template->channel ?? '') == 'sms' ? 'selected' : '' }}>SMS</option>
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
                    </select>
                </div>
            </div>

            <!-- Category -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                    <option value="">Select Category</option>
                    <option value="promotional" {{ old('category', $template->category ?? '') == 'promotional' ? 'selected' : '' }}>Promotional</option>
                    <option value="transactional" {{ old('category', $template->category ?? '') == 'transactional' ? 'selected' : '' }}>Transactional</option>
                    <option value="welcome" {{ old('category', $template->category ?? '') == 'welcome' ? 'selected' : '' }}>Welcome</option>
                    <option value="followup" {{ old('category', $template->category ?? '') == 'followup' ? 'selected' : '' }}>Follow-up</option>
                </select>
            </div>

            <!-- Email Subject (only for email) -->
            <div class="mb-6" x-show="channel === 'email'">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Subject</label>
                <input type="text" name="subject" 
                       value="{{ old('subject', $template->subject ?? '') }}"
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
                        <button type="button" onclick="insertVariable('company_name')" class="text-xs bg-white px-2 py-1 rounded border border-gray-300 hover:bg-indigo-50">Company Name</button>
                    </div>
                    <textarea name="content" id="content" rows="15" 
                              class="w-full px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm font-mono"
                              placeholder="Write your template content here... Use variables like {{'lead_name'}} to personalize"
                              required>{{ old('content', $template->content ?? '') }}</textarea>
                </div>
                @error('content')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- Active Status -->
            <div class="mb-6">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ old('is_active', $template->is_active ?? true) ? 'checked' : '' }}>
                    <span class="text-sm font-medium text-gray-700">Active (available for campaigns)</span>
                </label>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-100">
                <a href="{{ route('templates.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    <i class="fas fa-save mr-2"></i> {{ isset($template) ? 'Update' : 'Create' }} Template
                </button>
            </div>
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
    }
</script>
@endsection