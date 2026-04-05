<div class="max-w-2xl mx-auto p-6">

    <div class="bg-white shadow-lg rounded-xl p-6">

        <!-- Title -->
        <h1 class="text-2xl font-bold mb-2">
            {{ $todo->title }}
        </h1>

        <!-- Status -->
        <span class="inline-block px-3 py-1 text-xs rounded-full
            {{ $todo->is_completed ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
            {{ $todo->is_completed ? 'Selesai' : 'Pending' }}
        </span>

        <!-- Description -->
        <p class="mt-4 text-gray-700">
            {{ $todo->description ?? 'Tidak ada deskripsi' }}
        </p>

        <!-- Info -->
        <div class="mt-6 space-y-2 text-sm text-gray-500">

            <p>
                📅 Deadline:
                @if($todo->due_date)
                    {{ \Carbon\Carbon::parse($todo->due_date)->translatedFormat('d M Y') }}
                @else
                    -
                @endif
            </p>

            <p>
                ⚡ Prioritas:
                <span class="
                    @if($todo->priority === 'high') text-red-500
                    @elseif($todo->priority === 'medium') text-yellow-500
                    @else text-green-500
                    @endif
                ">
                    {{ ucfirst($todo->priority) }}
                </span>
            </p>

            <p>
                🕒 Dibuat:
                {{ $todo->created_at->diffForHumans() }}
            </p>

        </div>

        <!-- Actions -->
        <div class="mt-6 flex gap-2">
            <a href="{{ route('todos.index') }}"
               class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                Kembali
            </a>

            <a href="{{ route('todos.edit', $todo) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Edit
            </a>
        </div>

    </div>

</div>