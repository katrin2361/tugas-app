<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Admin Dashboard
            </h2>

            <div class="flex gap-2">
                <a href="{{ route('admin.tasks.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md
                          font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700
                          focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2
                          focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Kelola Tasks
                </a>

                <a href="{{ route('admin.tasks.create') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md
                          font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50
                          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                          transition ease-in-out duration-150">
                    + Tambah Task
                </a>
            </div>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">
        <div class="text-gray-800">
            Halo, <span class="font-semibold">{{ auth()->user()->name }}</span> 👋
        </div>

        {{-- Summary cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white shadow rounded p-4">
                <div class="text-sm text-gray-500">Todo</div>
                <div class="text-3xl font-bold">{{ $counts->todo ?? 0 }}</div>
            </div>

            <div class="bg-white shadow rounded p-4">
                <div class="text-sm text-gray-500">Doing</div>
                <div class="text-3xl font-bold">{{ $counts->doing ?? 0 }}</div>
            </div>

            <div class="bg-white shadow rounded p-4">
                <div class="text-sm text-gray-500">Review</div>
                <div class="text-3xl font-bold">{{ $counts->review ?? 0 }}</div>
            </div>

            <div class="bg-white shadow rounded p-4">
                <div class="text-sm text-gray-500">Done</div>
                <div class="text-3xl font-bold">{{ $counts->done ?? 0 }}</div>
            </div>
        </div>

        {{-- Upcoming tasks --}}
        <div class="bg-white shadow rounded p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-gray-800">Task Terdekat</h3>
                <a class="underline text-sm text-gray-600 hover:text-gray-900"
                   href="{{ route('admin.tasks.index') }}">
                    Lihat semua
                </a>
            </div>

            @if($upcoming->isEmpty())
                <div class="text-gray-600">Belum ada task yang perlu dikerjakan.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b">
                            <tr class="text-left">
                                <th class="py-2 pr-4">Judul</th>
                                <th class="py-2 pr-4">Status</th>
                                <th class="py-2 pr-4">Prioritas</th>
                                <th class="py-2 pr-4">Due</th>
                                <th class="py-2 pr-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcoming as $task)
                                <tr class="border-b">
                                    <td class="py-2 pr-4 font-medium">{{ $task->title }}</td>
                                    <td class="py-2 pr-4">{{ $task->status }}</td>
                                    <td class="py-2 pr-4">{{ $task->priority }}</td>
                                    <td class="py-2 pr-4">{{ $task->due_date?->format('Y-m-d') ?? '-' }}</td>
                                    <td class="py-2 pr-4">
                                        <a class="underline" href="{{ route('admin.tasks.edit', $task) }}">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
