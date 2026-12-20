<div class="card w-100 mt-5 shadow border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold fg-primary">Task App</h3>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('projects') }}" class="btn-subtle theme-primary fw-semibold">Project</a>
                <a href="{{ route('tasks') }}" class="btn-subtle theme-secondary fw-semibold">Task</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-subtle theme-danger fw-semibold">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>