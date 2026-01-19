<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tasks
            </h2>

            <a href="{{ route('admin.tasks.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                + Tambah Task
            </a>
        </div>
    </x-slot>

    <div class="p-6">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- SEARCH + FILTER --}}
        <form method="GET" action="{{ route('admin.tasks.index') }}" class="mb-4 flex gap-2 items-center">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari judul / deskripsi..."
                class="w-full max-w-sm border rounded p-2"
            />

            <select name="status" class="border rounded p-2">
                <option value="">Semua Status</option>
                <option value="todo" @selected(request('status') === 'todo')>todo</option>
                <option value="doing" @selected(request('status') === 'doing')>doing</option>
                <option value="review" @selected(request('status') === 'review')>review</option>
                <option value="done" @selected(request('status') === 'done')>done</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">
                Filter
            </button>

            <a href="{{ route('admin.tasks.index') }}" class="px-4 py-2 border rounded">
                Reset
            </a>
        </form>

        {{-- INFO FILTER AKTIF (opsional) --}}
        @if(request('q') || request('status'))
            <div class="mb-4 text-sm text-gray-600">
                Filter aktif:
                @if(request('q')) <span class="font-semibold">q="{{ request('q') }}"</span> @endif
                @if(request('status')) <span class="font-semibold">status="{{ request('status') }}"</span> @endif
            </div>
        @endif

        <div class="bg-white shadow rounded">
            <table class="w-full">
                <thead class="border-b">
                    <tr class="text-left">
                        <th class="p-3">Judul</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Prioritas</th>
                        <th class="p-3">Due Date</th>
                        <th class="p-3 w-40">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tasks as $task)
                        <tr class="border-b">
                            <td class="p-3 font-medium">{{ $task->title }}</td>
                            <td class="p-3">{{ $task->status }}</td>
                            <td class="p-3">{{ $task->priority }}</td>
                            <td class="p-3">{{ $task->due_date?->format('Y-m-d') ?? '-' }}</td>
                            <td class="p-3">
                                <div class="flex gap-2">
                                    <a class="underline" href="{{ route('admin.tasks.edit', $task) }}">Edit</a>

                                    <form method="POST" action="{{ route('admin.tasks.destroy', $task) }}"
                                          onsubmit="return confirm('Yakin hapus task ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 underline" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-3" colspan="5">Belum ada task.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $tasks->links() }}
        </div>
    </div>
</x-app-layout>
