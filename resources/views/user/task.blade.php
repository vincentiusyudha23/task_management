@extends('layout.master')

@section('content')
    <style>
        .list-task {
            max-width: 100% !important;
            height: 100%;
            overflow-y: auto;
        }
       .ui-state-highlight {
            min-height: 100px;
            background-color: #f8f9fa;
            border: 1px dashed #ccc;
            border-radius: 15px;
        }
    </style>

    <div>
        @include('partials.navbar')

        <div class="card w-100 mt-5" x-data="tasksData">
            <div class="card-body list-task">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold fg-primary m-0 p-0">Tasks</h3>
                    <button type="button" class="btn-solid theme-primary fw-semibold" data-bs-toggle="dialog"
                        data-bs-target="#addTask">Add Task</button>
                </div>

                <ul id="sortable" class="sortable list-unstyled">
                    <li data-id="1" class=" ui-state-highlight card shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge badge-subtle theme-success mb-1"></span>
                                    <h4 class="fw-bold">Task 1</h4>
                                </div>
                                <div>
                                    <button type="button" class="btn-subtle theme-primary fw-semibold">Edit</button>
                                    <button class="btn-subtle theme-danger fw-semibold">Delete</button>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li data-id="2" class=" ui-state-highlight card shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge badge-subtle theme-success mb-1"></span>
                                    <h4 class="fw-bold">Task 2</h4>
                                </div>
                                <div>
                                    <button type="button" class="btn-subtle theme-primary fw-semibold">Edit</button>
                                    <button class="btn-subtle theme-danger fw-semibold">Delete</button>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li data-id="3" class=" ui-state-highlight card shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge badge-subtle theme-success mb-1"></span>
                                    <h4 class="fw-bold">Task 3</h4>
                                </div>
                                <div>
                                    <button type="button" class="btn-subtle theme-primary fw-semibold">Edit</button>
                                    <button class="btn-subtle theme-danger fw-semibold">Delete</button>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <dialog class="dialog dialog-slide-up" id="addTask">
                <div class="dialog-header">
                    <h1 class="dialog-title">Add Task</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
                </div>
                <div class="dialog-body">
                    <div class="form-field mb-3">
                        <label class="form-label">Project</label>
                        <div class="input-group">
                            <select class="form-control" name="project" required>
                                <option value="">Select Project</option>
                                <option value="1">Project 1</option>
                                <option value="2">Project 2</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-field mb-3">
                        <label class="form-label">Task Name</label>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Enter task name" name="task_name" required>
                        </div>
                    </div>
                    <div class="form-field mb-3">
                        <label class="form-label">Priority</label>
                        <div class="input-group">
                            <select class="form-control" name="priority" required>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>

                    <button type="button" class="btn-solid theme-primary fw-semibold w-100">Add Task</button>
                </div>
            </dialog>

        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            const addTask = {
                'task_name' : '',
                'project_id' : '',
                'priority' : ''
            };
            
            Alpine.data('tasksData', () => ({
                addTask: addTask,
                loadingCreate: false,
                tasks: [],
                initSortable() {
                    const self = this;
                    $('#sortable').sortable({
                        connectWith: '.sortable',
                        placeholder: "ui-state-highlight"
                    });
                },
                async createTask(){
                    if(!this.addTask.task_name || !this.addTask.project_id || !this.addTask.priority){
                        alert('Please fill all fields');
                        return;
                    }

                    this.loadingCreate = true;

                    try{
                        const response = await fetch('{{ route('tasks.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(this.addTask)
                        });

                        if(!response.ok){
                            throw new Error('Failed to create task');
                        }

                        const data = await response.json();
                        console.log(data);
                    } catch (error) {
                        console.error('Error creating task:', error);
                    } finally {
                        this.loadingCreate = false;
                    }
                },
                init() {
                    this.$nextTick(() => {
                        this.initSortable();
                    });
                }
            }))
        })
    </script>
@endsection
