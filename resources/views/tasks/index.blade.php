<x-layout>
    <x-slot:title>{{ $listName ?? 'Life' }}</x-slot:title>

    <div id="tasks-layout">
        <!-- Sidebar -->
        <aside id="sidebar-container">
            <a href="/" class="sidebar-brand">Fastodo</a>

            <div class="sidebar-section">
                <h2 class="sidebar-section-title">My Lists</h2>
                <nav class="sidebar-list">
                    <a href="#" class="list-item list-item-active">Life</a>
                    <a href="#" class="list-item">Work</a>
                    <a href="#" class="list-item">Project A</a>
                </nav>
                <button class="btn-new-list">New List</button>
            </div>
        </aside>

        <!-- Main Content -->
        <main id="tasks-main-content">
            <header id="tasks-header">
                <h1 id="tasks-page-title">Life</h1>
                <button class="btn-sort">Sort by Priority</button>
            </header>

            <!-- Add Task Input -->
            <div class="input-add-task-wrapper">
                <button class="btn-add-icon" aria-label="Add task"></button>
                <input type="text" class="input-add-task" placeholder="Add Todo" aria-label="New task title">
            </div>

            <!-- Tasks List -->
            <div id="tasks-list-container">
                @forelse ($tasks as $task)
                    <div class="task-card {{ $task->status === 'Completed' ? 'completed' : '' }}">
                        <div class="task-checkbox {{ $task->status === 'Completed' ? 'checked' : '' }}"></div>

                        <div class="task-content">
                            <div class="task-header">
                                <h3 class="task-title">{{ $task->title }}</h3>
                                <span class="badge badge-{{ strtolower(str_replace(' ', '-', $task->status)) }}">
                                    {{ $task->status }}
                                </span>
                            </div>

                            @if ($task->details)
                                <p class="task-description">{{ $task->details }}</p>
                            @endif

                            @if ($task->deadline)
                                <div class="task-meta">
                                    <span class="task-deadline">
                                        Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('Y-m-d') }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="task-actions">
                            <button class="btn-icon btn-edit" aria-label="Edit task"></button>
                            <button class="btn-icon btn-delete" aria-label="Delete task"></button>
                        </div>
                    </div>
                @empty
                    <div class="tasks-empty-state">
                        <p>No tasks. Create your first task!</p>
                    </div>
                @endforelse
            </div>
        </main>
    </div>
</x-layout>