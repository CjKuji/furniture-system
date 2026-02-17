@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-4">Admin Dashboard</h1>
                <p class="mb-4">Welcome back, {{ Auth::user()->name }}!</p>
                
                <!-- Quick stats cards (placeholder) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-blue-900">Pending Inquiries</h3>
                        <p class="text-3xl font-bold text-blue-600">0</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-green-900">Active Chats</h3>
                        <p class="text-3xl font-bold text-green-600">0</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-purple-900">Completed Orders</h3>
                        <p class="text-3xl font-bold text-purple-600">0</p>
                    </div>
                </div>
                
                <!-- Empty state for inquiries -->
                <div class="bg-gray-50 p-8 text-center rounded-lg">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No inquiries yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Customer inquiries will appear here.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection