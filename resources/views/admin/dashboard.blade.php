<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800">Welcome back, {{ Auth::user()->name }}!</h3>
                        <p class="text-gray-500 mt-1">Here's an overview of your content.</p>
                    </div>

                    <!-- Blog Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <a href="{{ route('admin.blogs.index') }}" class="bg-gradient-to-br from-indigo-50 to-blue-50 border border-indigo-100 rounded-xl p-6 hover:shadow-md hover:border-indigo-200 transition-all duration-200 group block">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center group-hover:bg-indigo-200 transition-colors">
                                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                                <span class="text-sm font-medium text-indigo-600 group-hover:translate-x-1 transition-transform inline-flex items-center gap-1">
                                    View All
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                            <h4 class="font-semibold text-indigo-900 text-sm">Total Blogs</h4>
                            <p class="text-4xl font-bold text-indigo-700 mt-1">{{ \App\Models\Blog::count() }}</p>
                        </a>

                        <div class="bg-gradient-to-br from-emerald-50 to-green-50 border border-emerald-100 rounded-xl p-6">
                            <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h4 class="font-semibold text-emerald-900 text-sm">Published Blogs</h4>
                            <p class="text-4xl font-bold text-emerald-700 mt-1">{{ \App\Models\Blog::where('is_published', true)->count() }}</p>
                        </div>

                        <div class="bg-gradient-to-br from-amber-50 to-yellow-50 border border-amber-100 rounded-xl p-6">
                            <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </div>
                            <h4 class="font-semibold text-amber-900 text-sm">Draft Blogs</h4>
                            <p class="text-4xl font-bold text-amber-700 mt-1">{{ \App\Models\Blog::where('is_published', false)->count() }}</p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('admin.blogs.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-3 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Create New Blog
                        </a>
                        <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center gap-2 bg-white text-gray-700 font-semibold py-3 px-6 rounded-lg border-2 border-gray-200 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            View All Blogs
                        </a>
                    </div>

                    <!-- Events Section -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-800">Events Overview</h3>
                            <p class="text-gray-500 text-sm mt-1">Manage your STEAM events and activities.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <a href="{{ route('admin.events.index') }}" class="bg-gradient-to-br from-purple-50 to-pink-50 border border-purple-100 rounded-xl p-6 hover:shadow-md hover:border-purple-200 transition-all duration-200 group block">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <span class="text-sm font-medium text-purple-600 group-hover:translate-x-1 transition-transform inline-flex items-center gap-1">
                                        View All
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </span>
                                </div>
                                <h4 class="font-semibold text-purple-900 text-sm">Total Events</h4>
                                <p class="text-4xl font-bold text-purple-700 mt-1">{{ \App\Models\Event::count() }}</p>
                            </a>

                            <div class="bg-gradient-to-br from-emerald-50 to-green-50 border border-emerald-100 rounded-xl p-6">
                                <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center mb-4">
                                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <h4 class="font-semibold text-emerald-900 text-sm">Published</h4>
                                <p class="text-4xl font-bold text-emerald-700 mt-1">{{ \App\Models\Event::where('is_published', true)->count() }}</p>
                            </div>

                            <a href="{{ route('admin.events.create') }}" class="bg-gradient-to-br from-amber-50 to-yellow-50 border border-amber-100 rounded-xl p-6 hover:shadow-md hover:border-amber-200 transition-all duration-200 group cursor-pointer block">
                                <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center mb-4 group-hover:bg-amber-200 transition-colors">
                                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </div>
                                <h4 class="font-semibold text-amber-900 text-sm">Create New Event</h4>
                                <p class="text-4xl font-bold text-amber-700 mt-1">+</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
