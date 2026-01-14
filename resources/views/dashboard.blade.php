<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-white tracking-tight">
                {{ __('Energy Portal') }}
            </h2>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                <span class="text-xs font-medium text-gray-400 uppercase tracking-widest">System Active</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-[#050505] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Current Output -->
                <div class="bg-white/5 border border-white/10 p-6 rounded-2xl">
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Current Output</p>
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-bold text-white">4.2</span>
                        <span class="text-green-400 text-sm font-medium pb-1">kW</span>
                    </div>
                </div>

                <!-- Daily Total -->
                <div class="bg-white/5 border border-white/10 p-6 rounded-2xl">
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Daily Total</p>
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-bold text-white">28.4</span>
                        <span class="text-green-400 text-sm font-medium pb-1">kWh</span>
                    </div>
                </div>

                <!-- Monthly Forecast -->
                <div class="bg-white/5 border border-white/10 p-6 rounded-2xl">
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Efficiency</p>
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-bold text-white">98.2</span>
                        <span class="text-green-400 text-sm font-medium pb-1">%</span>
                    </div>
                </div>

                <!-- CO2 Offset -->
                <div class="bg-white/5 border border-white/10 p-6 rounded-2xl">
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">CO2 Offset</p>
                    <div class="flex items-end gap-2">
                        <span class="text-3xl font-bold text-white">12.5</span>
                        <span class="text-green-400 text-sm font-medium pb-1">kg</span>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Generation Graph Placeholder -->
                <div class="lg:col-span-2 bg-white/5 border border-white/10 p-8 rounded-3xl relative overflow-hidden">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-xl font-bold text-white">Live Generation</h3>
                            <p class="text-sm text-gray-500">Real-time solar harvesting metrics</p>
                        </div>
                        <select class="bg-black/50 border-white/10 text-white text-xs rounded-lg px-3 py-2 outline-none">
                            <option>Last 24 Hours</option>
                            <option>Last 7 Days</option>
                        </select>
                    </div>
                    
                    <div class="h-64 flex items-end gap-2 px-2">
                        @foreach(range(1, 24) as $hour)
                            @php $height = rand(20, 90); @endphp
                            <div class="flex-1 bg-green-500/20 rounded-t-lg transition-all hover:bg-green-500 group relative" style="height: {{ $height }}%">
                                <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-black text-[10px] font-bold px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    {{ rand(1, 5) }}.{{ rand(0, 9) }}kW
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex justify-between mt-4 text-[10px] font-bold text-gray-600 uppercase tracking-widest">
                        <span>06:00 AM</span>
                        <span>12:00 PM</span>
                        <span>06:00 PM</span>
                    </div>
                </div>

                <!-- Project Timeline -->
                <div class="bg-white/5 border border-white/10 p-8 rounded-3xl">
                    <h3 class="text-xl font-bold text-white mb-6">Installation Status</h3>
                    <div class="space-y-8">
                        @php
                            $steps = [
                                ['name' => 'Site Analysis', 'status' => 'completed'],
                                ['name' => 'Engineering Design', 'status' => 'completed'],
                                ['name' => 'Permitting', 'status' => 'active'],
                                ['name' => 'Installation', 'status' => 'pending'],
                                ['name' => 'Final Inspection', 'status' => 'pending'],
                            ];
                        @endphp

                        @foreach($steps as $step)
                            <div class="flex items-start gap-4">
                                <div class="relative">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center 
                                        {{ $step['status'] === 'completed' ? 'bg-green-500' : ($step['status'] === 'active' ? 'bg-green-500/20 border-2 border-green-500' : 'bg-white/5 border border-white/10') }}">
                                        @if($step['status'] === 'completed')
                                            <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                            </svg>
                                        @elseif($step['status'] === 'active')
                                            <div class="w-2 h-2 bg-green-500 rounded-full animate-ping"></div>
                                        @endif
                                    </div>
                                    @unless($loop->last)
                                        <div class="absolute top-8 left-4 w-px h-8 bg-white/10"></div>
                                    @endunless
                                </div>
                                <div>
                                    <p class="font-bold {{ $step['status'] === 'pending' ? 'text-gray-600' : 'text-white' }}">{{ $step['name'] }}</p>
                                    <p class="text-xs uppercase tracking-widest {{ $step['status'] === 'active' ? 'text-green-400' : 'text-gray-500' }}">
                                        {{ $step['status'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button class="w-full mt-10 py-4 bg-white/5 border border-white/10 text-white rounded-2xl font-bold text-sm hover:bg-white/10 transition-all">
                        View Detailed Timeline
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

