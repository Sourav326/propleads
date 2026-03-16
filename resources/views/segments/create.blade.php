@extends('layouts.app')

@section('title', isset($segment) ? 'Edit Segment' : 'Create Segment')
@section('page-title', isset($segment) ? 'Edit Lead Segment' : 'Create Lead Segment')

@section('content')
<div class="py-4 max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('segments.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Segments
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form action="{{ isset($segment) ? route('segments.update', $segment) : route('segments.store') }}" 
              method="POST" 
              id="segmentForm"
              x-data="segmentForm()">
            @csrf
            @if(isset($segment))
                @method('PUT')
            @endif

            <!-- Segment Name -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Segment Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" 
                       value="{{ old('name', $segment->name ?? '') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('name') border-red-500 @enderror"
                       placeholder="e.g., Hot Leads in New York" required>
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="2" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                          placeholder="Describe what this segment is for">{{ old('description', $segment->description ?? '') }}</textarea>
            </div>

            <!-- Segment Type -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Segment Type</label>
                <div class="flex space-x-6">
                    <label class="flex items-center">
                        <input type="radio" name="is_dynamic" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500" 
                               {{ old('is_dynamic', $segment->is_dynamic ?? true) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">Dynamic (updates automatically)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="is_dynamic" value="0" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                               {{ old('is_dynamic', $segment->is_dynamic ?? true) ? '' : 'checked' }}>
                        <span class="ml-2 text-sm text-gray-700">Static (fixed list)</span>
                    </label>
                </div>
            </div>

            <!-- Rules Builder -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Segment Rules</h3>
                <p class="text-sm text-gray-500 mb-4">Leads that match ALL of these rules will be included in the segment.</p>

                <div id="rules-container" class="space-y-3">
                    <!-- Rules will be added here dynamically -->
                </div>

                <button type="button" onclick="addRule()" class="mt-3 px-4 py-2 bg-indigo-50 text-indigo-700 rounded-xl text-sm font-medium hover:bg-indigo-100 transition">
                    <i class="fas fa-plus mr-2"></i> Add Rule
                </button>
            </div>

            <!-- Preview -->
            <div class="mb-6 p-4 bg-gray-50 rounded-xl">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Segment Preview</h4>
                <div class="flex items-center justify-between">
                    <span id="previewCount" class="text-sm text-gray-600">0 leads match these rules</span>
                    <button type="button" onclick="previewSegment()" class="text-sm text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-eye mr-1"></i> Refresh Preview
                    </button>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-100">
                <a href="{{ route('segments.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    <i class="fas fa-save mr-2"></i> {{ isset($segment) ? 'Update' : 'Create' }} Segment
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let ruleIndex = 0;

    function segmentForm() {
        return {
            rules: [],
            init() {
                // Load existing rules if editing
                @if(isset($segment) && $segment->rules)
                    const rules = @json($segment->rules);
                    rules.forEach(rule => this.addRule(rule));
                @else
                    // Add one empty rule by default
                    this.addRule();
                @endif
            },
            addRule(ruleData = null) {
                const rule = ruleData || { field: 'status', operator: '=', value: '' };
                this.rules.push(rule);
                this.renderRules();
            },
            removeRule(index) {
                this.rules.splice(index, 1);
                this.renderRules();
            },
            renderRules() {
                const container = document.getElementById('rules-container');
                container.innerHTML = '';
                
                this.rules.forEach((rule, index) => {
                    const ruleHtml = `
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                            <select onchange="updateRule(${index}, 'field', this.value)" class="w-40 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <option value="status" ${rule.field === 'status' ? 'selected' : ''}>Status</option>
                                <option value="lead_score" ${rule.field === 'lead_score' ? 'selected' : ''}>Lead Score</option>
                                <option value="budget" ${rule.field === 'budget' ? 'selected' : ''}>Budget</option>
                                <option value="location" ${rule.field === 'location' ? 'selected' : ''}>Location</option>
                                <option value="property_type" ${rule.field === 'property_type' ? 'selected' : ''}>Property Type</option>
                                <option value="timeline" ${rule.field === 'timeline' ? 'selected' : ''}>Timeline</option>
                                <option value="created_at" ${rule.field === 'created_at' ? 'selected' : ''}>Created Date</option>
                                <option value="last_contacted" ${rule.field === 'last_contacted' ? 'selected' : ''}>Last Contacted</option>
                            </select>
                            
                            <select onchange="updateRule(${index}, 'operator', this.value)" class="w-32 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <option value="=" ${rule.operator === '=' ? 'selected' : ''}>Equals</option>
                                <option value="!=" ${rule.operator === '!=' ? 'selected' : ''}>Not Equals</option>
                                <option value=">" ${rule.operator === '>' ? 'selected' : ''}>Greater Than</option>
                                <option value="<" ${rule.operator === '<' ? 'selected' : ''}>Less Than</option>
                                <option value=">=" ${rule.operator === '>=' ? 'selected' : ''}>Greater/Equal</option>
                                <option value="<=" ${rule.operator === '<=' ? 'selected' : ''}>Less/Equal</option>
                                <option value="contains" ${rule.operator === 'contains' ? 'selected' : ''}>Contains</option>
                            </select>
                            
                            <input type="text" value="${rule.value}" onchange="updateRule(${index}, 'value', this.value)" 
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   placeholder="Value">
                            
                            <button type="button" onclick="removeRule(${index})" class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                    container.innerHTML += ruleHtml;
                });
            }
        }
    }

    function updateRule(index, field, value) {
        const form = document.getElementById('segmentForm').__x.$data;
        form.rules[index][field] = value;
    }

    function removeRule(index) {
        const form = document.getElementById('segmentForm').__x.$data;
        form.removeRule(index);
    }

    function addRule() {
        const form = document.getElementById('segmentForm').__x.$data;
        form.addRule();
    }

    function previewSegment() {
        const form = document.getElementById('segmentForm').__x.$data;
        
        fetch('{{ route("segments.preview") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ rules: form.rules })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('previewCount').innerHTML = 
                `<span class="font-medium text-indigo-600">${data.count}</span> leads match these rules`;
        });
    }
</script>
@endsection