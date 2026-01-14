<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-white tracking-tight">
                {{ __('Lead Management') }}
            </h2>
            <button class="px-5 py-2.5 bg-green-500 text-black rounded-full font-bold text-sm hover:bg-green-400 transition-all shadow-lg shadow-green-500/20">
                Create New Lead
            </button>
        </div>
    </x-slot>

    <div class="py-12 bg-[#050505] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/5 border border-white/10 rounded-3xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/5 bg-white/5">
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Customer</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Energy Bill</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Captured</th>
                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($leads as $lead)
                            <tr class="hover:bg-white/[0.02] transition-colors group">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-white group-hover:text-green-400 transition-colors">{{ $lead->customer_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $lead->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest 
                                        {{ $lead->status === 'qualified' ? 'bg-green-500/10 text-green-400' : 'bg-white/10 text-white' }}">
                                        {{ $lead->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-gray-300 font-medium">${{ number_format($lead->monthly_energy_bill, 2) }}</p>
                                    <p class="text-[10px] text-gray-600 uppercase">{{ $lead->roof_type }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $lead->created_at->format('M d, Y') }}</p>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <button class="p-2 hover:bg-white/10 rounded-lg transition-colors group/edit">
                                            <svg class="w-4 h-4 text-gray-500 group-hover/edit:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2"/></svg>
                                        </button>
                                        <button class="p-2 hover:bg-red-500/10 rounded-lg transition-colors group/del">
                                            <svg class="w-4 h-4 text-gray-500 group-hover/del:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-24 text-center">
                                    <p class="text-gray-500 text-sm italic">No leads currently in pipeline.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if($leads->hasPages())
                    <div class="px-6 py-4 bg-white/5 border-t border-white/5">
                        {{ $leads->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
