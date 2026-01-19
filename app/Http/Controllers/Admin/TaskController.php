<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Cegah user mengakses task milik user lain
     */
    private function authorizeTask(Task $task): void
    {
        abort_if($task->assigned_to !== Auth::id(), 403);
    }

    public function index(Request $request)
    {
        // tampilkan hanya task milik user yang login
        $query = Task::query()->where('assigned_to', Auth::id());

        // Filter status
        if ($request->filled('status') && in_array($request->status, ['todo', 'doing', 'review', 'done'])) {
            $query->where('status', $request->status);
        }

        // Search judul / deskripsi
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $tasks = $query->latest()->paginate(10)->withQueryString();

        return view('admin.tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('admin.tasks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:todo,doing,review,done'],
            'priority'    => ['required', 'in:low,medium,high'],
            'due_date'    => ['nullable', 'date'],
        ]);

        $data['assigned_to'] = Auth::id();

        Task::create($data);

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'Task berhasil dibuat.');
    }

    public function show(Task $task)
    {
        $this->authorizeTask($task);

        return view('admin.tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorizeTask($task);

        return view('admin.tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:todo,doing,review,done'],
            'priority'    => ['required', 'in:low,medium,high'],
            'due_date'    => ['nullable', 'date'],
        ]);

        $task->update($data);

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'Task berhasil diupdate.');
    }

    public function destroy(Task $task)
    {
        $this->authorizeTask($task);

        $task->delete();

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'Task berhasil dihapus.');
    }
}
