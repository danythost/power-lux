<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-white tracking-tight">
                {{ __('Enterprise Command Center') }}
            </h2>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-green-500/10 border border-green-500/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                    <span class="text-[10px] font-bold text-green-400 uppercase tracking-widest">{{ Auth::user()->role }} access</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-[#050505] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Staff Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Leads Stats -->
                <div class="glass p-8 rounded-3xl border border-white/5 hover:border-green-500/20 transition-all group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/10 rounded-2xl flex items-center justify-center group-hover:bg-green-500 transition-colors">
                            <svg class="w-6 h-6 text-green-400 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Pipeline</span>
                    </div>
                    <p class="text-4xl font-bold text-white mb-1">{{ $stats['total_leads'] }}</p>
                    <p class="text-sm text-gray-400">Total Leads Captured</p>
                    <a href="{{ route('staff.leads.index') }}" class="mt-6 flex items-center gap-2 text-xs font-bold text-green-400 hover:text-green-300 transition-colors uppercase tracking-widest">
                        Manage Leads
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="3"/></svg>
                    </a>
                </div>

                <!-- Active Projects -->
                <div class="glass p-8 rounded-3xl border border-white/5 hover:border-green-500/20 transition-all group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/10 rounded-2xl flex items-center justify-center group-hover:bg-green-500 transition-colors">
                            <svg class="w-6 h-6 text-green-400 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Operations</span>
                    </div>
                    <p class="text-4xl font-bold text-white mb-1">{{ $stats['active_projects'] }}</p>
                    <p class="text-sm text-gray-400">Installations in Progress</p>
                    <a href="{{ route('staff.projects.index') }}" class="mt-6 flex items-center gap-2 text-xs font-bold text-green-400 hover:text-green-300 transition-colors uppercase tracking-widest">
                        Active Projects
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="3"/></svg>
                    </a>
                </div>

                <!-- Support Requests -->
                <div class="glass p-8 rounded-3xl border border-white/5 hover:border-green-500/20 transition-all group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/10 rounded-2xl flex items-center justify-center group-hover:bg-green-500 transition-colors">
                            <svg class="w-6 h-6 text-green-400 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Support</span>
                    </div>
                    <p class="text-4xl font-bold text-white mb-1">{{ $stats['pending_service_requests'] }}</p>
                    <p class="text-sm text-gray-400">Open Service Tickets</p>
                    <a href="#" class="mt-6 flex items-center gap-2 text-xs font-bold text-green-400 hover:text-green-300 transition-colors uppercase tracking-widest">
                        View Tickets
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Actions & Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Leads Management Snippet -->
                <div class="bg-white/5 border border-white/10 p-8 rounded-3xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white">Latest Leads</h3>
                        <a href="{{ route('staff.leads.index') }}" class="text-xs font-bold text-gray-400 hover:text-white uppercase tracking-widest">View All</a>
                    </div>
                    <div class="space-y-4">
                        @forelse(\App\Domains\Leads\Lead::latest()->take(5)->get() as $lead)
                            <div class="flex items-center justify-between p-4 bg-white/5 rounded-2xl border border-white/5 hover:border-green-500/20 transition-all">
                                <div>
                                    <p class="font-bold text-white">{{ $lead->customer_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $lead->email }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-1 rounded-md bg-green-500/10 text-green-400 text-[10px] font-bold uppercase tracking-widest">
                                        {{ $lead->status }}
                                    </span>
                                    <p class="text-[10px] text-gray-600 font-bold mt-1 uppercase">{{ $lead->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm text-center py-8 italic">No leads found.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Active Projects Snippet -->
                <div class="bg-white/5 border border-white/10 p-8 rounded-3xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white">Operational Status</h3>
                        <a href="{{ route('staff.projects.index') }}" class="text-xs font-bold text-gray-400 hover:text-white uppercase tracking-widest">View Operations</a>
                    </div>
                    <div class="space-y-4">
                        @forelse(\App\Domains\Projects\Project::latest()->take(5)->get() as $project)
                            <div class="flex items-center justify-between p-4 bg-white/5 rounded-2xl border border-white/5 hover:border-green-500/20 transition-all">
                                <div>
                                    <p class="font-bold text-white">{{ $project->project_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $project->system_size_kw }} kW System</p>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-1 rounded-md bg-white/10 text-white text-[10px] font-bold uppercase tracking-widest">
                                        {{ $project->status }}
                                    </span>
                                    <p class="text-[10px] text-gray-600 font-bold mt-1 uppercase">Install: {{ $project->installation_scheduled_date ?? 'TBD' }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm text-center py-8 italic">No active projects found.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
