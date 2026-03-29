<div class="h-full w-full ">
    @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif
    <h1 class="text-2xl font-extrabold">{{ __('Todolists') }}</h1>
    <p class="font-normal text-xs">{{ __('Manage your todolists here.') }}</p>

    <div class="my-4 w-full">
        <div class="p-3 flex gap-4 border rounded min-h-screen">
            <div class="w-9/12 border-2 h-full">
                <div>card kecil shortcut</div>
                <div>table</div>
            </div>
            <div class="w-3/12 border-2 h-full">ini sidebar tabel</div>
        </div>
    </div>
    {{-- <flux:button
        :href="route('todos.create')"
        icon="plus"
        class="my-4"
        wire:navigate
    >
        {{ __('Create Todolist') }}
    </flux:button> --}}
    {{-- <div class="overflow-x-auto max-w-xl ">
        <form wire:submit="save" class="space-y-4">
            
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

            <flux:input
                type="datetime-local"
                label="Due Date"
                wire:model.defer="due_date"
            />
            
            
            <flux:select
                label="Is Completed"
                wire:model.defer="is_completed"
            >
                <option value="">Select status</option>
                <option value="0">No</option>
                <option value="1">Yes</option>
            </flux:select>

            <flux:select
                label="Priority"
                wire:model.defer="priority"
            >
                <option value="">Select priority</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </flux:select>

            <button type="submit" icon="plus" class="bg-green-600 py-2 px-4 rounded text-white hover:bg-green-700 hover:-translate-y-1 hover:shadow-lg transition-all">
                {{ __('Create') }}
            </button>
        </form>
     </div>
     <div class="overflow-x-auto">
        <table class="table-auto w-full border-collapse border border-gray-200">
            <thead>
            <tr class="bg-gray-50">
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    Title
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    User
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    Is Completed
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    Due date
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    Priority
                </th>
                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    Actions
                </th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
            @forelse($todos as $todo)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 align-middle border border-gray-200">
                        {{ $todo->title }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 align-middle border border-gray-200">
                        {{ $todo->user->name }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 align-middle border border-gray-200">
                        {{ $todo->is_completed ? 'Yes' : 'No' }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 align-middle border border-gray-200">
                        {{ $todo->due_date }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 align-middle border border-gray-200">
                        {{ $todo->priority }}
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900 text-center align-middle space-x-2 border border-gray-200">
                        <flux:button :href="route('todos.edit', $todo)" class="inline-block">Edit</flux:button>
                        <flux:button variant="danger" wire:click="delete({{ $todo->id }})" wire:confirm="Are you sure?" class="inline-block">Delete</flux:button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="text-center" colspan="5">Data empty</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-2">
        {{ $todos->links() }}
    </div> --}}
</div>
