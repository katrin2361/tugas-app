<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Task</h2>
    </x-slot>

    <div class="p-6 max-w-2xl bg-white shadow rounded">
        <h3 class="text-xl font-bold">{{ $task->title }}</h3>
        <p class="mt-2">{{ $task->description ?? '-' }}</p>

        <div class="mt-4 space-y-1">
            <div>Status: <b>{{ $task->status }}</b></div>
            <div>Prioritas: <b>{{ $task->priority }}</b></div>
            <div>Due date: <b>{{ $task->due_date?->format('Y-m-d') ?? '-' }}</b></div>
        </div>

        <div class="mt-4">
            <a class="underline" href="{{ route('admin.tasks.index') }}">Kembali</a>
        </div>
    </div>
</x-app-layout>
