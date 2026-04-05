<?php

namespace App\Livewire\Todos;

use App\Models\Todos;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;
use IcehouseVentures\LaravelChartjs\Facades\Chartjs;

class Index extends Component
{
    use WithPagination;

     

    public function getStatsProperty()
{
    return [
        'total' => Todos::where('user_id', Auth::id())->count(),

        'completed' => Todos::where('user_id', Auth::id())
            ->where('is_completed', true)
            ->count(),

        'pending' => Todos::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->count(),
    ];
}
    public function getDailyStatsProperty()
{
    return [
        'created_today' => Todos::where('user_id', Auth::id())
            ->whereDate('created_at', today())
            ->count(),

        'completed_today' => Todos::where('user_id', Auth::id())
            ->whereDate('created_at', today())
            ->whereDate('completed_at', today())
            ->count(),
    ];
}

    public function getUpcomingTodosProperty()
{
    return Todos::where('user_id', Auth::id())
        ->whereNotNull('due_date')
        ->where('due_date', '>=', now())
        ->orderBy('due_date')
        ->limit(5)
        ->get();
}

    public function toggle(int $id): void
{
    $todo = Todos::findOrFail($id);

    $todo->is_completed = !$todo->is_completed;

    $todo->completed_at = $todo->is_completed 
        ? now() 
        : null;

    $todo->save();
}
    public function getDailyProgressProperty()
    {
        $total = max($this->dailyStats['created_today'], 1);
        $percent = ($this->dailyStats['completed_today'] / $total) * 100;

        return [
            'percent' => $percent,
            'color' => $percent < 50 
                ? 'bg-red-500' 
                : ($percent < 80 ? 'bg-yellow-500' : 'bg-green-500')
        ];
    }
    public function getOverallProgressProperty()
    {
        $total = max($this->stats['total'], 1);
        $percent = ($this->stats['completed'] / $total) * 100;

        return [
            'percent' => $percent,
            'color' => $percent < 50 
                ? 'bg-red-500' 
                : ($percent < 80 ? 'bg-yellow-500' : 'bg-green-500')
        ];
    }

    public function render(): View
    {
        // $this->authorize('viewAny', Todos::class);
        // dd($this->stats, $this->upcomingTodos);
        return view('livewire.todos.index', [
            'todos' => Todos::with('user')->where('user_id', Auth::id())->latest()->paginate(5),
            'total_summary' => $this->stats,
            'upcoming_todos' => $this->upcomingTodos,
        ]);
    }
    #[Validate('required|string|min:3')]
    public string $title = '';

    #[Validate('nullable|string|min:3')]
    public string $description = '';

    // #[Validate('boolean')]
    // public bool $is_completed = false;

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
        // $data['is_completed'] = false;

        Todos::create($data);
// Beri session dengan status "success"
        session()->flash('success', 'Successfully created todo!');
        $this->redirectRoute('todos.index');
        
    }

    public function delete(int $id): void
    {
        // $this->authorize('delete', Todos::findOrFail($id));
        Todos::where('id', $id)->delete();
        session()->flash('success', 'Successfully deleted todo!');
    }
}