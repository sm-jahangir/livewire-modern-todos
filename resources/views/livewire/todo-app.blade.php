<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <i class="fas fa-tasks me-2"></i>
                        Todo Application
                    </h3>
                </div>

                <div class="card-body">
                    <!-- Stats -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h5>{{ $this->stats['total'] }}</h5>
                                    <small>Total Tasks</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h5>{{ $this->stats['completed'] }}</h5>
                                    <small>Completed</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h5>{{ $this->stats['pending'] }}</h5>
                                    <small>Pending</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add Task Form -->
                    <form wire:submit.prevent="addTask" class="mb-4">
                        <div class="input-group">
                            <input type="text" wire:model.defer="task"
                                class="form-control @error('task') is-invalid @enderror" placeholder="Add a new task..."
                                autocomplete="off">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                Add Task
                            </button>
                        </div>
                        @error('task')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </form>

                    <!-- Filter Buttons -->
                    <div class="mb-4">
                        <div class="btn-group" role="group">
                            <button type="button" wire:click="setFilter('all')"
                                class="btn btn-outline-secondary {{ $filter === 'all' ? 'active' : '' }}">
                                All ({{ $this->stats['total'] }})
                            </button>
                            <button type="button" wire:click="setFilter('pending')"
                                class="btn btn-outline-warning {{ $filter === 'pending' ? 'active' : '' }}">
                                Pending ({{ $this->stats['pending'] }})
                            </button>
                            <button type="button" wire:click="setFilter('completed')"
                                class="btn btn-outline-success {{ $filter === 'completed' ? 'active' : '' }}">
                                Completed ({{ $this->stats['completed'] }})
                            </button>
                        </div>
                    </div>

                    <!-- Todo List -->
                    <div class="todo-list">
                        @forelse($this->todos as $todo)
                            <div class="card mb-2 todo-item {{ $todo->completed ? 'completed-task' : '' }}">
                                <div class="card-body py-2">
                                    @if ($editingId === $todo->id)
                                        <!-- Edit Mode -->
                                        <form wire:submit.prevent="updateTask" class="d-flex align-items-center">
                                            <input type="text" wire:model.defer="editingTask"
                                                class="form-control form-control-sm me-2 @error('editingTask') is-invalid @enderror"
                                                autocomplete="off">
                                            <button type="submit" class="btn btn-sm btn-success me-1">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button type="button" wire:click="cancelEdit"
                                                class="btn btn-sm btn-secondary">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                        @error('editingTask')
                                            <div class="text-danger mt-1 small">{{ $message }}</div>
                                        @enderror
                                    @else
                                        <!-- View Mode -->
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center flex-grow-1">
                                                <div class="form-check me-3">
                                                    <input class="form-check-input" type="checkbox"
                                                        wire:click="toggleComplete({{ $todo->id }})"
                                                        {{ $todo->completed ? 'checked' : '' }}>
                                                </div>
                                                <span
                                                    class="task-text {{ $todo->completed ? 'text-decoration-line-through text-muted' : '' }}">
                                                    {{ $todo->task }}
                                                </span>
                                            </div>
                                            <div class="task-actions">
                                                @if (!$todo->completed)
                                                    <button wire:click="editTask({{ $todo->id }})"
                                                        class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                @endif
                                                <button wire:click="deleteTask({{ $todo->id }})"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure you want to delete this task?')"
                                                    title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                                    <h5>No tasks found</h5>
                                    @if ($filter === 'all')
                                        <p>Start by adding your first task above!</p>
                                    @elseif($filter === 'completed')
                                        <p>No completed tasks yet. Get to work!</p>
                                    @else
                                        <p>No pending tasks. Great job!</p>
                                    @endif
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('css')
    
<style>
    .completed-task {
        opacity: 0.7;
    }

    .todo-item {
        border-left: 4px solid #dee2e6;
        transition: all 0.3s ease;
    }

    .todo-item:hover {
        border-left-color: #007bff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .completed-task {
        border-left-color: #28a745 !important;
        background-color: #f8f9fa;
    }

    .task-actions {
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .todo-item:hover .task-actions {
        opacity: 1;
    }

    .btn-group .btn.active {
        background-color: var(--bs-primary);
        border-color: var(--bs-primary);
        color: white;
    }
</style>

@endpush
