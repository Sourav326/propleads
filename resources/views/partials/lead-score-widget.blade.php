<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-chart-line mr-2 text-indigo-500"></i> Lead Distribution by Score
    </h3>
    
    @php
        $hotCount = $leads->hot()->count();
        $warmCount = $leads->warm()->count();
        $coldCount = $leads->cold()->count();
        $qualifiedCount = $leads->qualified()->count();
        $total = $leads->count();
    @endphp
    
    <div class="space-y-4">
        <!-- Hot Leads -->
        <div>
            <div class="flex items-center justify-between text-sm mb-1">
                <span class="font-medium text-gray-700">Hot Leads</span>
                <span class="text-gray-600">{{ $hotCount }} ({{ $total > 0 ? round(($hotCount/$total)*100) : 0 }}%)</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-red-600 h-2.5 rounded-full" style="width: {{ $total > 0 ? ($hotCount/$total)*100 : 0 }}%"></div>
            </div>
        </div>
        
        <!-- Warm Leads -->
        <div>
            <div class="flex items-center justify-between text-sm mb-1">
                <span class="font-medium text-gray-700">Warm Leads</span>
                <span class="text-gray-600">{{ $warmCount }} ({{ $total > 0 ? round(($warmCount/$total)*100) : 0 }}%)</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-orange-500 h-2.5 rounded-full" style="width: {{ $total > 0 ? ($warmCount/$total)*100 : 0 }}%"></div>
            </div>
        </div>
        
        <!-- Cold Leads -->
        <div>
            <div class="flex items-center justify-between text-sm mb-1">
                <span class="font-medium text-gray-700">Cold Leads</span>
                <span class="text-gray-600">{{ $coldCount }} ({{ $total > 0 ? round(($coldCount/$total)*100) : 0 }}%)</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-yellow-500 h-2.5 rounded-full" style="width: {{ $total > 0 ? ($coldCount/$total)*100 : 0 }}%"></div>
            </div>
        </div>
        
        <!-- Qualified -->
        <div>
            <div class="flex items-center justify-between text-sm mb-1">
                <span class="font-medium text-gray-700">Qualified</span>
                <span class="text-gray-600">{{ $qualifiedCount }} ({{ $total > 0 ? round(($qualifiedCount/$total)*100) : 0 }}%)</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-blue-500 h-2.5 rounded-full" style="width: {{ $total > 0 ? ($qualifiedCount/$total)*100 : 0 }}%"></div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="mt-6 grid grid-cols-2 gap-3">
        <a href="{{ route('leads.index', ['qualification' => 'hot']) }}" 
           class="text-center px-3 py-2 bg-red-50 text-red-700 rounded-xl text-sm hover:bg-red-100 transition">
            View Hot Leads
        </a>
        <a href="{{ route('leads.index', ['sort' => 'score']) }}" 
           class="text-center px-3 py-2 bg-indigo-50 text-indigo-700 rounded-xl text-sm hover:bg-indigo-100 transition">
            Sort by Score
        </a>
    </div>
</div>