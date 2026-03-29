<?php

namespace App\Livewire\Todos;

use App\Models\Todos;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    public function render(): View
    {
        // $this->authorize('viewAny', Todos::class);
        return view('livewire.todos.index', [
            'todos' => Todos::where('user_id', Auth::id())->latest()->paginate(5),
        ]);
    }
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
        
        // auto fill is_completed dengan false jika tidak diisi
        $data['is_completed'] = false;

        Todos::create($data);
// Beri session dengan status "success"
        session()->flash('success', 'Successfully created todo!');
        $this->redirectRoute('todos.index');
        
    }

    public function delete(int $id): void
    {
        $this->authorize('delete', Todos::findOrFail($id));
        Todos::where('id', $id)->delete();
    }
}