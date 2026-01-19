<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Task</h2>
    </x-slot>

    <div class="p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.tasks.update', $task) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">Judul</label>
                <input name="title" value="{{ old('title', $task->title) }}"
                       class="w-full border rounded p-2" />
                @error('title') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block mb-1">Deskripsi</label>
                <textarea name="description" class="w-full border rounded p-2" rows="4">{{ old('description', $task->description) }}</textarea>
                @error('description') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block mb-1">Status</label>
                    <select name="status" class="w-full border rounded p-2">
                        @foreach (['todo','doing','review','done'] as $s)
                            <option value="{{ $s }}" @selected(old('status', $task->status) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block mb-1">Prioritas</label>
                    <select name="priority" class="w-full border rounded p-2">
                        @foreach (['low','medium','high'] as $p)
                            <option value="{{ $p }}" @selected(old('priority', $task->priority) === $p)>{{ $p }}</option>
                        @endforeach
                    </select>
                    @error('priority') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block mb-1">Due date</label>
                    <input type="date" name="due_date"
                           value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}"
                           class="w-full border rounded p-2" />
                    @error('due_date') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="flex gap-3">
                <button class="px-4 py-2 bg-gray-900 text-white rounded" type="submit">Update</button>
                <a class="px-4 py-2 border rounded" href="{{ route('admin.tasks.index') }}">Kembali</a>
            </div>
        </form>
    </div>
</x-app-layout>
