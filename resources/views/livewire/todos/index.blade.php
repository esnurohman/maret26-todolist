@php
    use Carbon\Carbon;
@endphp

<div class="h-full w-full ">
    @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif
    <h1 class="text-2xl font-extrabold flex items-center gap-2">
        <x-elusive-check class="h-6 w-6 text-blue-600"/>
        {{ __('Todolists') }}
    </h1>

    <p class="font-normal text-xs">Hi 👋 <span class="font-bold text-blue-500">{{ Auth::user()->name }}</span>, {{ __('Kelola daftar tugas Anda di sini.') }}</p>
    
    

    
    <div class="my-4 w-full">
        <div class="p-3 flex  flex-col-reverse md:flex-row gap-4  rounded min-h-screen">
            <div class="md:w-9/12  h-full flex flex-col gap-4">
                <div x-data="{ open: false }" class="border rounded-lg p-4 mb-3">

                    <!-- Header -->
                    <button 
                        @click="open = !open"
                        class="w-full flex justify-between items-center font-semibold text-left"
                    >
                        <h2 class="font-bold text-xl text-slate-900 py-2 ">Tambah Todo</h2>

                        <span x-text="open ? '-' : '+'" class="text-4xl"></span>
                    </button>

                    <!-- Content -->
                    <div x-show="open" x-transition class="mt-3 text-gray-600">
                        <div class="p-4  rounded-xl shadow-md bg-slate-50">
                    <form wire:submit="save" class="flex flex-col gap-4">
                
                        <div class="flex flex-col gap-2">
                            <flux:input
                            label="Title"
                            placeholder="Enter title"
                            wire:model.defer="title"
                            required
                        />
    
                        <flux:input
                            label="Description"
                            placeholder="Enter description"
                            wire:model.defer="description"
                        />
                        </div>
                        
                        <div class="flex flex-col md:flex-row gap-4 md:justify-between">
                            <flux:input
                            type="date"
                            label="Due Date"
                            wire:model.defer="due_date"
                        />
                        
                        
                        {{-- <flux:select
                            label="Is Completed"
                            wire:model.defer="is_completed"
                        >
                            <option value="">Select status</option>
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </flux:select> --}}
    
                        <flux:select
                            label="Priority"
                            wire:model.defer="priority"
                        >
                            <option value="">Select priority</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </flux:select>
                        </div>
                        
    
                        <button type="submit" icon="plus" class="bg-blue-600 py-2 px-4 rounded-xl text-white hover:bg-blue-700 hover:-translate-y-1 transition-all duration-500" wire:loading.attr="disabled">
                            <span wire:loading.remove>
                                Create
                            </span>

                            <span wire:loading>
                                Loading...
                            </span>
                        </button>
                    </form>
                </div>
                    </div>

                </div>
                
                <div>
                    <div class="overflow-x-auto">
                        <table class="table-auto w-full border-collapse border border-gray-200">
                            <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                                    📑 Tugas
                                </th>
                                
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                                    🔄 Status
                                    
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                                    🕒 Deadline
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                                    🏷️ Prioritas
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                                    🛠️ Tindakan
                                </th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                            @forelse($todos as $todo)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 align-middle border border-gray-200 {{ $todo->is_completed ? 'line-through text-gray-400' : '' }}">
                                        
                                        {{ $todo->title }}
                                    </td>
                                    
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 align-middle border border-gray-200">
                                        <div class="flex items-center gap-2">
                                            
                                            <input 
                                                type="checkbox"
                                                wire:click="toggle({{ $todo->id }})"
                                                wire:loading.attr="disabled"
                                                {{ $todo->is_completed ? 'checked' : '' }}
                                            >

                                            <span wire:loading wire:target="toggle({{ $todo->id }})" class="text-xs text-gray-400">
                                                Updating...
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 align-middle border border-gray-200">
                                        
                                        @if($todo->due_date)
                                            

                                            <span class="{{ $todo->due_date->isPast() ? 'text-red-500' : '' }}">
                                                {{ $todo->due_date->translatedFormat('d M Y') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 border text-center">
                                        <span class="
                                            px-2 py-1 rounded text-xs font-semibold capitalize
                                            @if($todo->priority === 'high') bg-red-100 text-red-600
                                            @elseif($todo->priority === 'medium') bg-yellow-100 text-yellow-600
                                            @else bg-green-100 text-green-600
                                            @endif
                                        ">
                                            @if ($todo->priority === 'high')
                                                🔴
                                                
                                            @endif
                                            {{ $todo->priority }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-900 text-center align-middle space-x-2 border border-gray-200">
                                        <flux:button :href="route('todos.show', $todo)" class="inline-block bg-amber-100">Show</flux:button>
                                        <flux:button 
                                            variant="danger" 
                                            wire:click="delete({{ $todo->id }})"
                                            wire:loading.attr="disabled"
                                        >
                                            <span wire:loading.remove>Delete</span>
                                            <span wire:loading>Deleting...</span>
                                        </flux:button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-6">
                                        <div class="flex flex-col items-center gap-2">
                                            <div class="text-3xl">📭</div>
                                            <p>Belum ada todo</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-2">
                        {{ $todos->links() }}
                    </div>
                </div>
            </div>
            
            <div class="md:w-3/12  h-full">
                <div class="p-4 mb-4 rounded-xl shadow-md bg-slate-50">
                <h2 class="font-bold text-xl mb-4">
                    Ringkasan Hari Ini
                </h2>
                
                
                <div class="my-4">
                    <div class="flex justify-between text-sm mb-1">
                        <span>Progress Hari Ini</span>
                        <span>{{ round($this->dailyProgress['percent']) }}%</span>
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-2">
                        
                        <div 
                            class="{{ $this->dailyProgress['color'] }} h-2 rounded-full transition-all"
                            style="width: {{ $this->dailyProgress['percent'] }}%"
                        ></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        @if($this->dailyProgress['percent'] == 100)
                            🔥 Semua selesai! Mantap!
                        @elseif($this->dailyProgress['percent'] > 50)
                            💪 Sudah setengah jalan!
                        @else
                            🚀 Yuk mulai kerjakan!
                        @endif
                    </p>
                </div>

    <div class="grid grid-cols-2 gap-3">

        <!-- Dibuat -->
        <div class="bg-blue-50 p-3 rounded-lg flex items-center gap-2">
            <div class="text-blue-500 text-xl">🆕</div>
            <div>
                <p class="text-xs text-gray-500">Dibuat</p>
                <p class="font-bold text-lg">
                    {{-- @dd($this->dailyStats) --}}
                    {{ $this->dailyStats['created_today'] }}
                </p>
            </div>
        </div>

        <!-- Diselesaikan -->
        <div class="bg-green-50 p-3 rounded-lg flex items-center gap-2">
            <div class="text-green-500 text-xl">✅</div>
            <div>
                <p class="text-xs text-gray-500">Selesai</p>
                <p class="font-bold text-lg">
                    {{ $this->dailyStats['completed_today'] }}
                </p>
            </div>
        </div>

    </div>
</div>
                    <div class="p-4 rounded-xl shadow-md bg-slate-50">
                        <h2 class="font-bold text-xl text-slate-900 mb-4">
                            Ringkasan Todo
                        </h2>
                        

                        <div class="my-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span>Progress Keseluruhan</span>
                                <span>{{ round($this->overallProgress['percent']) }}%</span>
                            </div> 
                            

                            <div class="w-full bg-gray-200 rounded-full h-2">
                               
                                <div 
                                    class="{{ $this->overallProgress['color'] }} h-2 rounded-full transition-all"
                                    style="width: {{ $this->overallProgress['percent'] }}%"
                                ></div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-4">
                            

                                <!-- Total -->
                                <div class="bg-blue-50 p-3 rounded-lg flex items-center gap-2">
                                    <div class="text-blue-500 text-xl">📋</div>
                                    <div>
                                        <p class="text-xs text-gray-500">Total</p>
                                        <p class="font-bold text-lg">{{ $this->stats['total'] }}</p>
                                    </div>
                                </div>
    
                                <!-- Completed -->
                                <div class="bg-green-50 p-3 rounded-lg flex items-center gap-2">
                                    <div class="text-green-500 text-xl">✅</div>
                                    <div>
                                        <p class="text-xs text-gray-500">Selesai</p>
                                        <p class="font-bold text-lg">{{ $this->stats['completed'] }}</p>
                                    </div>
                                </div>
                            

                            <!-- Pending -->
                            <div class="bg-yellow-50 p-3 rounded-lg flex items-center gap-2">
                                <div class="text-yellow-500 text-xl">⏳</div>
                                <div>
                                    <p class="text-xs text-gray-500">Pending</p>
                                    <p class="font-bold text-lg">{{ $this->stats['pending'] }}</p>
                                </div>
                            </div>

                        </div>
                    </div>


                    <div class="p-4 mt-4  rounded-xl shadow-md bg-slate-50">
                        <h2 class="font-bold text-xl text-slate-900 py-2 mb-4">
                            Tugas Mendatang
                        </h2>
                        @forelse($this->upcomingTodos as $upcoming)
                            @php $due = \Carbon\Carbon::parse($upcoming->due_date); @endphp

                            <div class="mb-3 p-3 border rounded-lg">
                                <p class="font-semibold">{{ $upcoming->title }}</p>

                                <p class="text-sm">
                                    @if($due->isPast())
                                        🔴 Terlambat
                                    @elseif($due->isToday())
                                        🟡 Hari ini
                                    @else
                                        🟢 {{ $due->diffForHumans() }}
                                    @endif
                                </p>

                                <p class="text-xs text-gray-500">
                                    {{ $due->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400 text-center">
                                Tidak ada tugas mendatang
                            </p>
                        @endforelse
                    </div>
            </div>
        </div>
    </div>
    
</div>

@script
    <script src="//unpkg.com/alpinejs" defer></script>

    
@endscript