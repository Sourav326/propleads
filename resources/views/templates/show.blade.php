@extends('layouts.app')

@section('title', $template->name)
@section('page-title', 'Template Details')

@section('content')
<div class="py-4 max-w-5xl mx-auto">

    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('templates.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Templates
        </a>
        <div class="flex gap-3">
            <a href="{{ route('templates.edit', $template) }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                <i class="fas fa-edit mr-2"></i> Edit Template
            </a>
            <button onclick="duplicateTemplate()" class="inline-flex items-center px-4 py-2.5 bg-green-600 text-white text-sm rounded-xl hover:bg-green-700 transition">
                <i class="fas fa-copy mr-2"></i> Duplicate
            </button>
            <form action="{{ route('templates.destroy', $template) }}" method="POST" class="inline"
                  onsubmit="return confirm('Are you sure you want to delete this template?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-red-600 text-white text-sm rounded-xl hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <!-- Template Info Banner -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-start justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center
                    {{ $template->channel == 'email' ? 'bg-indigo-100' : '' }}
                    {{ $template->channel == 'whatsapp' ? 'bg-green-100' : '' }}
                    {{ $template->channel == 'sms' ? 'bg-yellow-100' : '' }}">
                    <i class="fas 
                        {{ $template->channel == 'email' ? 'fa-envelope text-indigo-600' : '' }}
                        {{ $template->channel == 'whatsapp' ? 'fa-brands fa-whatsapp text-green-600' : '' }}
                        {{ $template->channel == 'sms' ? 'fa-message text-yellow-600' : '' }} text-3xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $template->name }}</h2>
                    <div class="flex items-center space-x-3 mt-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                            {{ $template->channel == 'email' ? 'bg-indigo-100 text-indigo-800' : '' }}
                            {{ $template->channel == 'whatsapp' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $template->channel == 'sms' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                            <i class="fas 
                                {{ $template->channel == 'email' ? 'fa-envelope' : '' }}
                                {{ $template->channel == 'whatsapp' ? 'fa-brands fa-whatsapp' : '' }}
                                {{ $template->channel == 'sms' ? 'fa-message' : '' }} mr-1"></i>
                            {{ ucfirst($template->channel) }}
                        </span>
                        @if($template->category)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            {{ ucfirst($template->category) }}
                        </span>
                        @endif
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $template->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $template->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Language</p>
                <p class="text-lg font-semibold text-gray-800">{{ strtoupper($template->language ?? 'EN') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Template Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Metadata Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-indigo-500"></i> Template Info
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-500">Created By</p>
                        <p class="text-sm font-medium text-gray-800">{{ $template->creator?->name ?? 'System' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Created At</p>
                        <p class="text-sm font-medium text-gray-800">{{ $template->created_at->format('M d, Y g:i A') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Last Updated</p>
                        <p class="text-sm font-medium text-gray-800">{{ $template->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <!-- Variables Card -->
            @if($template->variables && count($template->variables) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-code mr-2 text-indigo-500"></i> Available Variables
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($template->variables as $variable)
                    <span class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-sm font-mono">
                        <i class="fas fa-at text-xs text-gray-400 mr-1"></i>
                        {{ $variable }}
                    </span>
                    @endforeach
                </div>
                <p class="text-xs text-gray-400 mt-3">Use these variables in your template to personalize messages.</p>
            </div>
            @endif

            <!-- Usage Stats Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-bar mr-2 text-indigo-500"></i> Usage Statistics
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-500">Used in Campaigns</p>
                        <p class="text-2xl font-bold text-indigo-600">{{ $template->campaigns_count ?? 0 }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Last Used</p>
                        <p class="text-sm font-medium text-gray-800">{{ $template->last_used_at?->diffForHumans() ?? 'Never' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Template Content Preview -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Subject (for email) -->
            @if($template->subject)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-heading mr-2 text-indigo-500"></i> Subject Line
                </h3>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-gray-800">{{ $template->subject }}</p>
                </div>
            </div>
            @endif

            <!-- Content Preview -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-file-alt mr-2 text-indigo-500"></i> Content Preview
                </h3>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <pre class="whitespace-pre-wrap font-sans text-gray-700">{{ $template->content }}</pre>
                </div>
            </div>

            <!-- Sample Preview with Variables -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-eye mr-2 text-indigo-500"></i> Sample Preview
                </h3>
                <div class="mb-3 flex items-center space-x-2">
                    <span class="text-xs text-gray-500">Preview with sample data:</span>
                    <button onclick="refreshSample()" class="text-xs text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-sync-alt mr-1"></i> Refresh
                    </button>
                </div>
                <div id="samplePreview" class="p-4 bg-indigo-50 rounded-xl border border-indigo-100">
                    <!-- Sample preview will be loaded here -->
                </div>
            </div>

            <!-- HTML Preview (for email templates) -->
            @if($template->channel == 'email' && !str_contains($template->content, '{{'))
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-code mr-2 text-indigo-500"></i> HTML Preview
                </h3>
                <div class="border border-gray-200 rounded-xl overflow-hidden">
                    <iframe srcdoc="{{ $template->content }}" class="w-full h-96 bg-white"></iframe>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Related Campaigns -->
    @if(isset($template->campaigns) && $template->campaigns->count() > 0)
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-bullhorn mr-2 text-indigo-500"></i> Campaigns Using This Template
        </h3>
        <div class="space-y-3">
            @foreach($template->campaigns as $campaign)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $campaign->name }}</p>
                    <p class="text-xs text-gray-500">Last used: {{ $campaign->created_at->diffForHumans() }}</p>
                </div>
                <a href="{{ route('campaigns.show', $campaign) }}" class="text-indigo-600 hover:text-indigo-800">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
    function refreshSample() {
        const sampleData = {
            lead_name: 'John Doe',
            lead_email: 'john.doe@example.com',
            lead_phone: '(555) 123-4567',
            lead_budget: '$500,000',
            lead_location: 'New York',
            company_name: '{{ auth()->user()->company->name }}'
        };
        
        let content = `{{ addslashes($template->content) }}`;
        
        // Replace variables with sample data
        Object.entries(sampleData).forEach(([key, value]) => {
            const regex = new RegExp(`{{\\s*${key}\\s*}}`, 'g');
            content = content.replace(regex, value);
        });
        
        document.getElementById('samplePreview').innerHTML = `<div class="whitespace-pre-wrap">${content}</div>`;
    }

    function duplicateTemplate() {
        if (!confirm('Duplicate this template?')) return;
        
        fetch('{{ route("templates.duplicate", $template) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.redirect;
            }
        });
    }

    // Load sample preview on page load
    document.addEventListener('DOMContentLoaded', function() {
        refreshSample();
    });
</script>
@endsection