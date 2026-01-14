<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-white tracking-tight">
                {{ __('Operational Workflow') }}
            </h2>
            <div class="flex gap-2">
                <span class="px-3 py-1 rounded-lg bg-white/5 border border-white/10 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                    {{ \App\Domains\Projects\Project::count() }} Total Systems
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-[#050505] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/5 border border-white/10 rounded-3xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/5 bg-white/5">
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Project / Client</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">System Size</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Phase</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Schedule</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($projects as $project)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-white group-hover:text-green-400 transition-colors">{{ $project->project_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $project->user->name }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-gray-300 font-medium">{{ $project->system_size_kw }} kW</p>
                                    <p class="text-[10px] text-gray-600 uppercase">{{ $project->panel_count }} x Panels</p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full {{ $project->status === 'completed' ? 'bg-green-500' : 'bg-green-500/50 animate-pulse' }}"></div>
                                        <span class="text-[10px] font-bold uppercase tracking-widest text-white">
                                            {{ $project->status }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $project->installation_scheduled_date ? $project->installation_scheduled_date->format('M d, Y') : 'TBD' }}</p>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button class="px-4 py-1.5 glass text-[10px] font-bold uppercase tracking-widest hover:bg-white/10 transition-all rounded-lg">
                                        Update Phase
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-24 text-center">
                                    <p class="text-gray-500 text-sm italic">No active installation projects.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if($projects->hasPages())
                    <div class="px-6 py-4 bg-white/5 border-t border-white/5">
                        {{ $projects->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
