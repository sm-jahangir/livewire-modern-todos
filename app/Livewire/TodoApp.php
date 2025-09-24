<?php

namespace App\Livewire;

use App\Models\Todo;
use Livewire\Component;

class TodoApp extends Component
{
    public $task = '';
    public $editingId = null;
    public $editingTask = '';
    public $filter = 'all'; // all, completed, pending

    protected $rules = [
        'task' => 'required|min:2|max:255',
        'editingTask' => 'required|min:2|max:255',
    ];

    protected $messages = [
        'task.required' => 'Please enter a task.',
        'task.min' => 'Task must be at least 2 characters.',
        'task.max' => 'Task cannot be longer than 255 characters.',
        'editingTask.required' => 'Please enter a task.',
        'editingTask.min' => 'Task must be at least 2 characters.',
        'editingTask.max' => 'Task cannot be longer than 255 characters.',
    ];

    public function addTask()
    {
        $this->validate([
            'task' => 'required|min:2|max:255'
        ]);

        Todo::create([
            'task' => $this->task,
            'completed' => false,
        ]);

        $this->task = '';
        $this->dispatch('task-added');
    }

    public function toggleComplete($id)
    {
        $todo = Todo::find($id);
        if ($todo) {
            $todo->completed = !$todo->completed;
            $todo->save();
        }
    }

    public function deleteTask($id)
    {
        Todo::find($id)?->delete();
        $this->dispatch('task-deleted');
    }

    public function editTask($id)
    {
        $todo = Todo::find($id);
        if ($todo) {
            $this->editingId = $id;
            $this->editingTask = $todo->task;
        }
    }

    public function updateTask()
    {
        $this->validate([
            'editingTask' => 'required|min:2|max:255'
        ]);

        $todo = Todo::find($this->editingId);
        if ($todo) {
            $todo->task = $this->editingTask;
            $todo->save();
        }

        $this->cancelEdit();
        $this->dispatch('task-updated');
    }

    public function cancelEdit()
    {
        $this->editingId = null;
        $this->editingTask = '';
    }

    public function setFilter($filter)
    {
        $this->filter = $filter;
    }

    public function getTodosProperty()
    {
        $query = Todo::query()->latest();

        if ($this->filter === 'completed') {
            $query->where('completed', true);
        } elseif ($this->filter === 'pending') {
            $query->where('completed', false);
        }

        return $query->get();
    }

    public function getStatsProperty()
    {
        return [
            'total' => Todo::count(),
            'completed' => Todo::where('completed', true)->count(),
            'pending' => Todo::where('completed', false)->count(),
        ];
    }

    public function render()
    {
        return view('livewire.todo-app');
    }
}
