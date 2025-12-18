<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Todo App</title>

    {{-- ✅ TAILWIND CDN (ANTI RIBET) --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-100 to-purple-100 min-h-screen p-10">

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-6">

        <h1 class="text-3xl font-bold text-center text-blue-600 mb-6">
            ✅ Todo App
        </h1>

        {{-- SEARCH & FILTER --}}
        <form method="GET" class="flex gap-3 mb-5">
            <input
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari todo..."
                class="flex-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400"
            >

            <select name="priority" class="border rounded-lg px-3 py-2">
                <option value="">All</option>
                @foreach(['low','medium','high'] as $p)
                    <option value="{{ $p }}" @selected(request('priority')==$p)>
                        {{ ucfirst($p) }}
                    </option>
                @endforeach
            </select>

            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 rounded-lg">
                Filter
            </button>
        </form>

        {{-- ADD TODO --}}
        <form method="POST" action="{{ route('todos.store') }}" class="flex gap-3 mb-6">
            @csrf
            <input
                name="title"
                required
                placeholder="Judul todo..."
                class="flex-1 border rounded-lg px-4 py-2"
            >

            <select name="priority" class="border rounded-lg px-3 py-2">
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>

            <button class="bg-green-500 hover:bg-green-600 text-white px-4 rounded-lg">
                Tambah
            </button>
        </form>

        {{-- LIST --}}
        <div class="space-y-3">
            @forelse ($todos as $todo)
                <div class="flex justify-between items-center p-4 border rounded-lg bg-gray-50">
                    <div>
                        <p class="font-semibold">
                            {{ $todo->title }}
                        </p>
                        <span class="text-sm px-2 py-1 rounded
                            @if($todo->priority=='low') bg-green-200 text-green-800
                            @elseif($todo->priority=='medium') bg-yellow-200 text-yellow-800
                            @else bg-red-200 text-red-800
                            @endif">
                            {{ ucfirst($todo->priority) }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('todos.destroy',$todo) }}">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:text-red-700">
                            🗑 Hapus
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-center text-gray-400">
                    Belum ada todo
                </p>
            @endforelse
        </div>

    </div>

</body>
</html>
