<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Task::query();

        if(($search = trim($request->input('search'))) !== ''){
            $needle = '%' . mb_strtolower($search) .'%';

            $query->where(function ($q) use ($needle) {
                $q->whereRaw('LOWER(title) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(status) LIKE ?', [$needle]);
            });
        }

        
        $tasks = $query->latest()->paginate(8)->withQueryString();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=> ['required','string','max:255'],
            'description'=> ['nullable','string'],
            'status'=> ['required','in:Pending,Completed'],
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')
        ->with('success', 'Task created successfully.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title'=> ['required','string','max:255'],
            'description'=> ['nullable','string'],
            'status'=> ['required','in:Pending,Completed'],
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')
        ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
        ->with('success', 'Task deleted successfully.');
    }

    public function toggle(Task $task)
    {
        $task->status = $task->status === 'Completed' ? 'Pending' : 'Completed';
        $task->save();

        return redirect()->route('tasks.index')
        ->with('success', 'Task status updated successfully.');
    }
}
