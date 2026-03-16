@extends('layouts.app')

@section('title', 'Edit Segment')
@section('page-title', 'Edit Lead Segment')

@section('content')
<div class="py-4 max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('segments.show', $segment) }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Segment Details
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-800">
                <i class="fas fa-edit mr-2 text-indigo-500"></i> Edit Segment: {{ $segment->name }}
            </h3>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $segment->is_dynamic ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                {{ $segment->is_dynamic ? 'Dynamic' : 'Static' }}
            </span>
        </div>

        <form action="{{ route('segments.update', $segment) }}" 
              method="POST" 
              id="segmentForm"
              x-data="segmentForm()"
              x-init="init()">
            @csrf
            @method('PUT')

            <!-- Segment Name -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Segment Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" 
                       value="{{ old('name', $segment->name) }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('name') border-red-500 @enderror"
                       placeholder="e.g., Hot Leads in New York" required>
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="2" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                          placeholder="Describe what this segment is for">{{ old('description', $segment->description) }}</textarea>
            </div>

            <!-- Segment Type -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Segment Type</label>
                <div class="flex space-x-6">
                    <label class="flex items-center">
                        <input type="radio" name="is_dynamic" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500" 
                               {{ old('is_dynamic', $segment->is_dynamic) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">Dynamic (updates automatically)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="is_dynamic" value="0" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                               {{ old('is_dynamic', $segment->is_dynamic) ? '' : 'checked' }}>
                        <span class="ml-2 text-sm text-gray-700">Static (fixed list)</span>
                    </label>
                </div>
            </div>

            <!-- Rules Builder -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Segment Rules</h3>
                <p class="text-sm text-gray-500 mb-4">Leads that match ALL of these rules will be included in the segment.</p>

                <div id="rules-container" class="space-y-3">
                    <!-- Rules will be added here dynamically by Alpine.js -->
                </div>

                <button type="button" @click="addRule()" class="mt-3 px-4 py-2 bg-indigo-50 text-indigo-700 rounded-xl text-sm font-medium hover:bg-indigo-100 transition">
                    <i class="fas fa-plus mr-2"></i> Add Rule
                </button>
            </div>

            <!-- Preview -->
            <div class="mb-6 p-4 bg-gray-50 rounded-xl">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Segment Preview</h4>
                <div class="flex items-center justify-between">
                    <span id="previewCount" class="text-sm text-gray-600">
                        <span class="font-medium text-indigo-600">{{ $segment->lead_count }}</span> leads currently match these rules
                    </span>
                    <button type="button" @click="previewSegment()" class="text-sm text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-sync-alt mr-1"></i> Refresh Preview
                    </button>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                <button type="button" onclick="if(confirm('Delete this segment?')) document.getElementById('delete-form').submit();" 
                        class="px-5 py-2.5 text-sm font-medium text-red-600 border border-red-200 rounded-xl hover:bg-red-50 transition">
                    <i class="fas fa-trash mr-2"></i> Delete Segment
                </button>
                <div class="flex space-x-4">
                    <a href="{{ route('segments.show', $segment) }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                        <i class="fas fa-save mr-2"></i> Update Segment
                    </button>
                </div>
            </div>
        </form>

        <!-- Delete Form -->
        <form id="delete-form" action="{{ route('segments.destroy', $segment) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>


<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('segmentForm', () => ({
            rules: [],
            
            init() {
                // Load existing rules
                @if(isset($segment) && $segment->rules)
                    const rules = @json($segment->rules);
                    if (rules && rules.length > 0) {
                        this.rules = rules;
                    } else {
                        this.addRule();
                    }
                @else
                    this.addRule();
                @endif
                
                this.$watch('rules', () => {
                    this.renderRules();
                });
                
                // Initial render
                this.$nextTick(() => {
                    this.renderRules();
                });
            },
            
            addRule(ruleData = null) {
                const defaultRule = {
                    field: 'status',
                    operator: '=',
                    value: ''
                };
                
                if (ruleData) {
                    this.rules.push(ruleData);
                } else {
                    this.rules.push({...defaultRule});
                }
                
                this.renderRules();
            },
            
            removeRule(index) {
                this.rules.splice(index, 1);
                this.renderRules();
            },
            
            updateRule(index, field, value) {
                if (!this.rules[index]) return;
                this.rules[index][field] = value;
                
                // If field changes, reset operator and value based on field type
                if (field === 'field') {
                    this.resetOperatorAndValue(index, value);
                }
            },
            
            resetOperatorAndValue(index, fieldName) {
                const rule = this.rules[index];
                
                // Set default operator based on field type
                switch(fieldName) {
                    case 'lead_score':
                    case 'budget':
                    case 'min_bedrooms':
                        rule.operator = '>=';
                        rule.value = '';
                        break;
                    case 'status':
                    case 'property_type':
                    case 'timeline':
                        rule.operator = '=';
                        rule.value = '';
                        break;
                    case 'location':
                        rule.operator = 'contains';
                        rule.value = '';
                        break;
                    case 'last_contacted':
                        rule.operator = '<=';
                        rule.value = '30';
                        break;
                    default:
                        rule.operator = '=';
                        rule.value = '';
                }
            },
            
            getOperatorOptions(fieldName) {
                switch(fieldName) {
                    case 'lead_score':
                    case 'budget':
                    case 'min_bedrooms':
                        return [
                            { value: '>=', label: 'Greater than or equal' },
                            { value: '<=', label: 'Less than or equal' },
                            { value: '=', label: 'Equals' },
                            { value: 'between', label: 'Between' }
                        ];
                    case 'status':
                    case 'property_type':
                    case 'timeline':
                        return [
                            { value: '=', label: 'Equals' },
                            { value: '!=', label: 'Not equals' },
                            { value: 'in', label: 'In list' },
                            { value: 'not_in', label: 'Not in list' }
                        ];
                    case 'location':
                        return [
                            { value: 'contains', label: 'Contains' },
                            { value: '=', label: 'Equals' },
                            { value: '!=', label: 'Not equals' }
                        ];
                    case 'last_contacted':
                        return [
                            { value: '<=', label: 'Within days' },
                            { value: '>', label: 'More than days' },
                            { value: 'never', label: 'Never contacted' }
                        ];
                    default:
                        return [
                            { value: '=', label: 'Equals' },
                            { value: '!=', label: 'Not equals' }
                        ];
                }
            },
            
            getFieldInput(rule, index) {
                const field = rule.field;
                const operator = rule.operator;
                
                if (operator === 'never') {
                    return '<input type="hidden" name="rules[' + index + '][value]" value="">';
                }
                
                if (operator === 'in' || operator === 'not_in') {
                    let options = '';
                    const possibleValues = this.getPossibleValues(field);
                    const currentValue = rule.value || [];
                    
                    for (const [val, label] of Object.entries(possibleValues)) {
                        const selected = Array.isArray(currentValue) && currentValue.includes(val) ? 'selected' : '';
                        options += `<option value="${val}" ${selected}>${label}</option>`;
                    }
                    
                    return `<select name="rules[${index}][value][]" multiple class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm" onchange="updateRuleValue(${index}, Array.from(this.selectedOptions).map(o => o.value))">${options}</select>`;
                }
                
                if (operator === 'between') {
                    const currentValue = rule.value || ['', ''];
                    return `
                        <div class="flex gap-2">
                            <input type="number" value="${currentValue[0] || ''}" onchange="updateRuleValue(${index}, [this.value, document.getElementById('rule-max-${index}').value])" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="Min">
                            <input type="number" id="rule-max-${index}" value="${currentValue[1] || ''}" onchange="updateRuleValue(${index}, [document.getElementById('rule-min-${index}').value, this.value])" class="w-1/2 px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="Max">
                        </div>
                    `;
                }
                
                if (field === 'last_contacted' && (operator === '<=' || operator === '>')) {
                    return `<input type="number" value="${rule.value || ''}" onchange="updateRuleValue(${index}, this.value)" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="Number of days">`;
                }
                
                if (field === 'status' || field === 'property_type') {
                    let options = '';
                    const possibleValues = this.getPossibleValues(field);
                    const currentValue = rule.value || '';
                    
                    for (const [val, label] of Object.entries(possibleValues)) {
                        const selected = currentValue == val ? 'selected' : '';
                        options += `<option value="${val}" ${selected}>${label}</option>`;
                    }
                    
                    return `<select name="rules[${index}][value]" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm" onchange="updateRuleValue(${index}, this.value)">${options}</select>`;
                }
                
                return `<input type="text" value="${rule.value || ''}" onchange="updateRuleValue(${index}, this.value)" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="Value">`;
            },
            
            getPossibleValues(field) {
                switch(field) {
                    case 'status':
                        return {
                            'new': 'New',
                            'contacted': 'Contacted',
                            'qualified': 'Qualified',
                            'proposal': 'Proposal',
                            'negotiation': 'Negotiation',
                            'won': 'Won',
                            'lost': 'Lost'
                        };
                    case 'property_type':
                        return {
                            'apartment': 'Apartment',
                            'house': 'House',
                            'villa': 'Villa',
                            'commercial': 'Commercial',
                            'land': 'Land'
                        };
                    case 'timeline':
                        return {
                            'immediate': 'Immediate',
                            '1-3months': '1-3 Months',
                            '3-6months': '3-6 Months',
                            '6-12months': '6-12 Months',
                            'just_browsing': 'Just Browsing'
                        };
                    default:
                        return {};
                }
            },
            
            renderRules() {
                const container = document.getElementById('rules-container');
                if (!container) return;
                
                let html = '';
                
                this.rules.forEach((rule, index) => {
                    const operatorOptions = this.getOperatorOptions(rule.field).map(op => 
                        `<option value="${op.value}" ${rule.operator == op.value ? 'selected' : ''}>${op.label}</option>`
                    ).join('');
                    
                    const fieldInput = this.getFieldInput(rule, index);
                    
                    html += `
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl" data-rule-index="${index}">
                            <select onchange="updateRuleField(${index}, this.value)" class="w-36 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <option value="status" ${rule.field === 'status' ? 'selected' : ''}>Status</option>
                                <option value="lead_score" ${rule.field === 'lead_score' ? 'selected' : ''}>Lead Score</option>
                                <option value="budget" ${rule.field === 'budget' ? 'selected' : ''}>Budget</option>
                                <option value="location" ${rule.field === 'location' ? 'selected' : ''}>Location</option>
                                <option value="property_type" ${rule.field === 'property_type' ? 'selected' : ''}>Property Type</option>
                                <option value="timeline" ${rule.field === 'timeline' ? 'selected' : ''}>Timeline</option>
                                <option value="last_contacted" ${rule.field === 'last_contacted' ? 'selected' : ''}>Last Contacted</option>
                                <option value="min_bedrooms" ${rule.field === 'min_bedrooms' ? 'selected' : ''}>Min Bedrooms</option>
                            </select>
                            
                            <select onchange="updateRuleOperator(${index}, this.value)" class="w-40 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                ${operatorOptions}
                            </select>
                            
                            ${fieldInput}
                            
                            <button type="button" onclick="removeRule(${index})" class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                });
                
                container.innerHTML = html;
            },
            
            previewSegment() {
                fetch('{{ route("segments.preview") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ rules: this.rules })
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('previewCount').innerHTML = 
                        `<span class="font-medium text-indigo-600">${data.count}</span> leads match these rules`;
                })
                .catch(error => {
                    console.error('Error previewing segment:', error);
                    document.getElementById('previewCount').innerHTML = 'Error calculating preview';
                });
            }
        }));
    });

    // Global helper functions for Alpine.js
    window.updateRuleField = function(index, value) {
        const form = document.getElementById('segmentForm').__x.$data;
        form.updateRule(index, 'field', value);
    };

    window.updateRuleOperator = function(index, value) {
        const form = document.getElementById('segmentForm').__x.$data;
        form.updateRule(index, 'operator', value);
    };

    window.updateRuleValue = function(index, value) {
        const form = document.getElementById('segmentForm').__x.$data;
        form.updateRule(index, 'value', value);
    };

    window.removeRule = function(index) {
        const form = document.getElementById('segmentForm').__x.$data;
        form.removeRule(index);
    };
</script>

@endsection