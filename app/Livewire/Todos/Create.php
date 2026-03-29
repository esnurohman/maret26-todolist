<?php

namespace App\Livewire\Todos;

use App\Models\Todos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Validate;

class Create extends Component
{
    #[Validate('required|string|min:3')]
    public string $title = '';

    #[Validate('nullable|string|min:3')]
    public string $description = '';

    #[Validate('boolean')]
    public bool $is_completed = false;

    #[Validate('nullable|date')]
    public ?string $due_date = null;

    #[Validate('required|in:low,medium,high')]
    public string $priority = 'medium';
    public function save(): void
    {
         $data = $this->validate();

        // 🔥 Tambahkan user_id dari user login
        $data['user_id'] = Auth::user()->id;

        Todos::create($data);
// Beri session dengan status "success"
        session()->flash('success', 'Successfully created todo!');
        $this->redirectRoute('todos.index');
        
    }
    public function render()
    {
        return view('livewire.todos.create');
    }
}