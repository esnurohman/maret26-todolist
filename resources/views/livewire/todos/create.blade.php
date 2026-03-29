<div class="h-full w-full flex-1">
    <h1 class="text-2xl font-extrabold">{{ __('Create Todolist') }}</h1>
    <p class="font-normal text-xs">{{ __('Fill in the details to create a new todolist.') }}</p>
    <flux:button
        :href="route('todos.index')"
        icon="arrow-left"
        class="my-4"
        wire:navigate
    >
        {{ __('Back') }}
    </flux:button>

     <div class="overflow-x-auto max-w-2xl ">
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
    

    
</div>
