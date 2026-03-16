@extends('layouts.app')

@section('title', 'Message Templates')
@section('page-title', 'Message Templates')

@section('content')
<div class="py-4">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <p class="text-gray-500 text-sm">Create and manage reusable message templates for your campaigns.</p>
        </div>
        <a href="{{ route('templates.create') }}" 
           class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition shadow-sm">
            <i class="fas fa-plus mr-2"></i> New Template
        </a>
    </div>

    <!-- Templates Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($templates as $template)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition group">
            <div class="p-5">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                            {{ $template->channel == 'email' ? 'bg-indigo-100 text-indigo-800' : '' }}
                            {{ $template->channel == 'whatsapp' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $template->channel == 'sms' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                            <i class="fas 
                                {{ $template->channel == 'email' ? 'fa-envelope' : '' }}
                                {{ $template->channel == 'whatsapp' ? 'fa-brands fa-whatsapp' : '' }}
                                {{ $template->channel == 'sms' ? 'fa-message' : '' }} mr-1"></i>
                            {{ ucfirst($template->channel) }}
                        </span>
                        @if(!$template->is_active)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            Draft
                        </span>
                        @endif
                    </div>
                    <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition">
                        <a href="{{ route('templates.edit', $template) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 rounded-lg hover:bg-indigo-50" title="Edit">
                            <i class="fas fa-edit text-sm"></i>
                        </a>
                        <form action="{{ route('templates.destroy', $template) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this template?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50" title="Delete">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $template->name }}</h3>
                
                @if($template->subject)
                <p class="text-xs text-gray-500 mb-2">Subject: {{ $template->subject }}</p>
                @endif
                
                <p class="text-sm text-gray-600 line-clamp-3 mb-3">{{ $template->preview }}</p>
                
                @if($template->variables && count($template->variables) > 0)
                <div class="flex flex-wrap gap-1 mt-2">
                    @foreach(array_slice($template->variables, 0, 3) as $variable)
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">&#123;&#123;{{ $variable }}&#125;&#125;</span>
                    @endforeach
                    @if(count($template->variables) > 3)
                    <span class="text-xs text-gray-400">+{{ count($template->variables) - 3 }} more</span>
                    @endif
                </div>
                @endif
            </div>
            
            <div class="border-t border-gray-100 px-5 py-3 bg-gray-50 flex justify-between items-center">
                <span class="text-xs text-gray-500">{{ $template->language ?? 'EN' }}</span>
                <button onclick="previewTemplate({{ $template->id }})" class="text-xs text-indigo-600 hover:text-indigo-800">
                    <i class="fas fa-eye mr-1"></i> Preview
                </button>
            </div>
        </div>
        @empty
        <div class="col-span-full flex flex-col items-center justify-center py-16">
            <div class="w-20 h-20 bg-indigo-100 rounded-2xl flex items-center justify-center mb-4">
                <i class="fas fa-file-alt text-indigo-400 text-3xl"></i>
            </div>
            <h3 class="text-gray-700 font-semibold text-lg">No templates yet</h3>
            <p class="text-gray-500 text-sm mt-1">Create your first message template to reuse in campaigns.</p>
            <a href="{{ route('templates.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                <i class="fas fa-plus mr-2"></i> Create Template
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(method_exists($templates, 'links'))
    <div class="mt-6">
        {{ $templates->links() }}
    </div>
    @endif
</div>

<!-- Preview Modal -->
<div id="previewModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" onclick="closePreviewModal()"></div>
        <div class="relative bg-white rounded-2xl max-w-2xl w-full p-6">
            <h3 class="text-lg font-semibold mb-4" id="previewTitle">Template Preview</h3>
            <div id="previewContent" class="prose max-w-none mb-4"></div>
            <div class="mt-6 flex justify-end">
                <button onclick="closePreviewModal()" class="px-4 py-2 bg-gray-100 rounded-xl hover:bg-gray-200">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function previewTemplate(id) {
        fetch(`/templates/${id}/preview`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                data: {
                    lead_name: 'John Doe',
                    lead_email: 'john@example.com',
                    company_name: '{{ auth()->user()->company->name }}'
                }
            })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('previewTitle').textContent = data.subject || 'Template Preview';
            document.getElementById('previewContent').innerHTML = data.content;
            document.getElementById('previewModal').classList.remove('hidden');
        });
    }

    function closePreviewModal() {
        document.getElementById('previewModal').classList.add('hidden');
    }
</script>

@endsection