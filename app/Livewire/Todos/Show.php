<?php
namespace App\Livewire\Todos;

use App\Models\Todos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Show extends Component
{
    public Todos $todo;

    public function mount(Todos $todo)
    {
        // 🔒 keamanan (biar tidak bisa buka punya orang lain)
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }

        $this->todo = $todo;
    }

    public function render()
    {
        return view('livewire.todos.show');
    }
}