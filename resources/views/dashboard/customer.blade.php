@extends('layouts.app')

@section('content')
<div x-data="customerDashboard()" class="py-12">
    <!-- Success Notification - INSIDE Alpine component -->
    <div x-show="showSuccessNotification" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span x-text="notificationMessage"></span>
    </div>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">My Furniture Inquiries</h1>
                    <button 
                        onclick="window.dispatchEvent(new CustomEvent('open-inquiry-modal'))"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                        + New Inquiry
                    </button>
                </div>
                
                <p class="mb-6">Welcome back, {{ Auth::user()->name }}!</p>
                
                @if($inquiries->isEmpty())
                    <!-- Empty state -->
                    <div class="bg-gray-50 p-8 text-center rounded-lg">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No inquiries yet</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by creating a new furniture inquiry.</p>
                    </div>
                @else
                    <!-- Inquiries List -->
                    <div class="space-y-4">
                        @foreach($inquiries as $inquiry)
                        <div class="border rounded-lg p-4 hover:shadow-md transition">
                            <!-- Status Badge and AR Icon -->
<div class="flex justify-between items-start mb-3">
    <div class="flex items-center space-x-2">
        <span class="text-sm text-gray-500">Inquiry #{{ $inquiry->id }}</span>
        <span class="px-2 py-1 text-xs rounded-full 
            @if($inquiry->status == 'pending') bg-yellow-100 text-yellow-800
            @elseif($inquiry->status == 'processing') bg-blue-100 text-blue-800
            @elseif($inquiry->status == 'quoted') bg-green-100 text-green-800
            @elseif($inquiry->status == 'completed') bg-gray-100 text-gray-800
            @else bg-red-100 text-red-800
            @endif">
            {{ ucfirst($inquiry->status) }}
        </span>
        @if($inquiry->status == 'quoted' || $inquiry->status == 'completed')
            <span class="px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded-full">
                AR Ready
            </span>
        @endif
    </div>
    
   <!-- In your dashboard, replace the AR button with this -->
<div class="flex items-center space-x-3">

<!-- 3D Viewer Button -->
<a href="{{ route('view.3d', $inquiry->id) }}" 
   class="flex items-center space-x-1 text-blue-600 hover:text-blue-800 transition-all duration-200 transform hover:scale-105 group"
   title="View in 3D">
    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5" />
    </svg>
    <span class="text-sm font-medium">3D View</span>
</a>
    
    <!-- AR Button (keep your existing one) -->
    <button @click="openARView({{ $inquiry->id }})"
            class="flex items-center space-x-1 text-purple-600 hover:text-purple-800 transition-all duration-200 transform hover:scale-105 group"
            title="View in AR">
        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
        </svg>
        <span class="text-sm font-medium">AR View</span>
    </button>
    <span class="text-sm text-gray-500">{{ $inquiry->created_at->format('M d, Y') }}</span>
</div>
                            
                            <!-- Inquiry Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-3">
                                <div>
                                    <span class="text-xs text-gray-500 block">Furniture Type</span>
                                    <span class="font-medium">{{ $inquiry->display_type }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">Material</span>
                                    <span class="font-medium">{{ ucfirst($inquiry->material) }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">Color</span>
                                    <div class="flex items-center">
                                        <span class="w-4 h-4 rounded-full mr-2" style="background-color: {{ $inquiry->color }}"></span>
                                        <span>{{ $inquiry->color }}</span>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-500 block">Dimensions</span>
                                    <span class="font-medium">
                                        @if($inquiry->width && $inquiry->height && $inquiry->depth)
                                            {{ $inquiry->width }} x {{ $inquiry->height }} x {{ $inquiry->depth }} cm
                                        @else
                                            Not specified
                                        @endif
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Notes if any -->
                            @if($inquiry->notes)
                            <div class="mb-3 text-sm text-gray-600 bg-gray-50 p-2 rounded">
                                <span class="text-xs text-gray-500 block mb-1">Notes:</span>
                                {{ $inquiry->notes }}
                            </div>
                            @endif
                            
                            <!-- Actions -->
                            <div class="flex justify-end space-x-2">
                                @if($inquiry->status == 'pending')
                                <button @click="editInquiry({{ $inquiry->id }})"
                                        class="px-3 py-1 text-sm text-blue-600 hover:text-blue-800 border border-blue-300 rounded hover:bg-blue-50">
                                    Edit
                                </button>
                                <button @click="deleteInquiry({{ $inquiry->id }})"
                                        :disabled="deleting"
                                        class="px-3 py-1 text-sm text-red-600 hover:text-red-800 border border-red-300 rounded hover:bg-red-50"
                                        :class="{ 'opacity-50 cursor-not-allowed': deleting }">
                                    <span x-show="!deleting">Cancel</span>
                                    <span x-show="deleting" class="flex items-center">
                                        <svg class="animate-spin h-4 w-4 mr-1" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                        </svg>
                                        Deleting...
                                    </span>
                                </button>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Include the inquiry modal -->
    @include('inquiries.create-modal')
</div>

<script>
function customerDashboard() {
    return {
        deleting: false,
        showSuccessNotification: false,
        notificationMessage: '',
        
        init() {
            console.log('Customer dashboard initialized');
            
            // Listen for notifications from anywhere
            window.addEventListener('show-notification', (event) => {
                this.showNotification(event.detail.message || 'Success!');
            });
        },
        
        showNotification(message) {
            this.notificationMessage = message;
            this.showSuccessNotification = true;
            
            setTimeout(() => {
                this.showSuccessNotification = false;
            }, 3000);
        },
        
        deleteInquiry(id) {
            if (!confirm('Are you sure you want to cancel this inquiry?')) {
                return;
            }
            
            this.deleting = true;
            
            const formData = new FormData();
            formData.append('_method', 'DELETE');
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            
            fetch(`/inquiries/${id}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.dispatchEvent(new CustomEvent('show-notification', { 
                        detail: { message: '✅ Inquiry cancelled successfully!' } 
                    }));
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    alert(data.message || 'Failed to cancel inquiry');
                }
            })
            .catch(error => {
                console.error('Delete error:', error);
                alert('Failed to cancel inquiry. Please try again.');
            })
            .finally(() => {
                this.deleting = false;
            });
        },
        
        editInquiry(id) {
            console.log('Edit inquiry:', id);
            this.showNotification('Edit feature coming soon!');
        },
        
        openARView(inquiryId) {
            console.log('Opening AR view for inquiry:', inquiryId);
            this.showNotification(`🚀 AR view for inquiry #${inquiryId} - Coming soon with Three.js!`);
        }
    }
}

// Initialize Alpine
document.addEventListener('alpine:init', () => {
    console.log('Alpine initialized');
});
</script>

<style>
    [x-cloak] { display: none !important; }
</style>

@endsection