<?php

namespace App\Livewire\Todos;

use App\Models\Todos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Validate;
class Edit extends Component
{
    use AuthorizesRequests;
    public ?Todos $todo = null; // 🔥 binding model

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

    public function mount(Todos $todo): void
    {
        // 🔐 keamanan: pastikan milik user login
        $user = Auth::user();
        if ($todo->user_id !== Auth::user()->id) {
            abort(403);
        }
        // dd($todo->user_id, $user->id);
        // $this->authorize('update', $this->todo);

        $this->todo = $todo;

        // isi form dari database
        $this->title = $todo->title ?? '';
        $this->description = $todo->description ?? '';
        $this->is_completed = $todo->is_completed ?? false;
        $this->due_date = $todo->due_date ?? null;
        $this->priority = $todo->priority ?? 'medium';
    }

    public function save(): void
    {
        $data = $this->validate();

        // 🔐 extra protection (opsional tapi bagus)
        if ($this->todo->user_id !== Auth::user()->id) {
            abort(403);
        }
        // $this->authorize('update', $this->todo);

        $this->todo->update($data);
        session()->flash('success', 'Successfully updated todo!');
        $this->redirectRoute('todos.index');
    }
    public function render()
    {
        return view('livewire.todos.edit');
    }
}