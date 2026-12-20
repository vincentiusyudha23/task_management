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

                <div>
                    <div class="form-field mb-3">
                        <label class="form-label">Filter Project</label>
                        <div class="input-group">
                            <select class="form-control" name="project" x-model="filterProject">
                                <option value="">Select Project</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                                @endforeach
                            </select>
                        </div>
                </div>

                <template x-if="loadingGet">
                    <div class="w-100 d-flex justify-content-center py-5">
                        <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
                            <span class="visually-hidden">Loading…</span>
                        </div>
                    </div>
                </template>

                <template x-if="tasks.length === 0 && !loadingGet">
                    <div class="w-100 text-center py-5 fg-secondary">
                        <h5>Not have any tasks</h5>
                    </div>
                </template>

                <ul id="sortable" class="sortable list-unstyled">
                    <template x-for="task in tasks" :key="task.id">
                        <li x-bind:data-id="task.id" x-bind:data-priority="task.priority" class="ui-state-highlight card shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div>
                                            <span class="badge badge-subtle theme-danger mb-1" x-show="task.priority == 1">HIGH</span>
                                            <span class="badge badge-subtle theme-warning mb-1" x-show="task.priority == 2">MEDIUM</span>
                                            <span class="badge badge-subtle theme-secondary mb-1" x-show="task.priority == 3">LOW</span>
                                            <span class="badge badge-subtle theme-success mb-1" x-text="task.created_at"></span>
                                        </div>
                                        <h4 class="fw-bold" x-text="task.task_name"></h4>
                                    </div>
                                    <div>
                                        <button type="button" x-on:click="openEditTask(task)" class="btn-subtle theme-primary fw-semibold">Edit</button>
                                        <button type="button" x-on:click="deletedTask(task.id)" class="btn-subtle theme-danger fw-semibold">Delete</button>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </template>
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
                            <select class="form-control" name="project" required x-model="addTask.project_id">
                                <option value="">Select Project</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-field mb-3">
                        <label class="form-label">Task Name</label>
                        <div class="input-group">
                            <input type="text" x-model="addTask.task_name" class="form-control" placeholder="Enter task name" name="task_name" required>
                        </div>
                    </div>
                    <div class="form-field mb-3">
                        <label class="form-label">Priority</label>
                        <div class="input-group">
                            <select class="form-control" x-model="addTask.priority" name="priority" required>
                                <option value="3">Low</option>
                                <option value="2">Medium</option>
                                <option value="1">High</option>
                            </select>
                        </div>
                    </div>

                    <button type="button" x-on:click="createTask()" class="btn-solid theme-primary fw-semibold w-100">Add Task</button>
                </div>
            </dialog>

            <dialog class="dialog dialog-slide-up" id="editTask">
                <div class="dialog-header">
                    <h1 class="dialog-title">Edit Task</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
                </div>
                <div class="dialog-body">
                    <div class="form-field mb-3">
                        <label class="form-label">Project</label>
                        <div class="input-group">
                            <select class="form-control" name="project" required x-model="editTask.project_id">
                                <option value="">Select Project</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-field mb-3">
                        <label class="form-label">Task Name</label>
                        <div class="input-group">
                            <input type="text" x-model="editTask.task_name" class="form-control" placeholder="Enter task name" name="task_name" required>
                        </div>
                    </div>
                    <div class="form-field mb-3">
                        <label class="form-label">Priority</label>
                        <div class="input-group">
                            <select class="form-control" x-model="editTask.priority" name="priority" required>
                                <option value="3">Low</option>
                                <option value="2">Medium</option>
                                <option value="1">High</option>
                            </select>
                        </div>
                    </div>

                    <button type="button" x-on:click="updateTask()" class="btn-solid theme-primary fw-semibold w-100">Add Task</button>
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
                'project_id' : null,
                'priority' : null
            };

            const editTask = {
                'id' : null,
                'task_name' : '',
                'project_id' : null,
                'priority' : null
            };
            
            Alpine.data('tasksData', () => ({
                addTask: addTask,
                editTask: editTask,
                loadingCreate: false,
                loadingGet: false,
                loadingUpdate: false,
                tasks: [],
                filterProject: null,
                initSortable() {
                    const self = this;
                    let startParentId = null;

                    $('#sortable').sortable({
                        connectWith: '.sortable',
                        placeholder: "ui-state-highlight",
                        stop: function (event, ui) {
                            self.updateIndex();
                        }
                    }).disableSelection();
                },
                openEditTask(task){
                    this.editTask.id = task.id;
                    this.editTask.task_name = task.task_name;
                    this.editTask.project_id = task.project_id;
                    this.editTask.priority = task.priority;

                    document.querySelector('#editTask').showModal();
                },
                async getTasks(filter = null){
                    this.loadingGet = true;

                    let params = '';

                    if(filter != null){
                        params = new URLSearchParams({
                            project: filter
                        });
                    }

                    try{
                        const response = await fetch(`{{ route('tasks.get') }}?${params?.toString()}`, {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        });

                        if (!response.ok) {
                            throw new Error('Failed to fetch projects');
                        }

                        const data = await response.json();
                        this.tasks = data;
                    } catch (error) {
                        console.error(error);
                    } finally {
                        this.loadingGet = false;
                    }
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
                        this.getTasks();
                        this.addTask.priority = null;
                        this.addTask.task_name = '';
                        this.addTask.project_id = null;
                        document.querySelector('#addTask').close();
                    } catch (error) {
                        console.error('Error creating task:', error);
                    } finally {
                        this.loadingCreate = false;
                    }
                },
                async updateTask(){
                    if(!this.editTask.task_name || !this.editTask.project_id || !this.editTask.priority){
                        alert('Please fill all fields');
                        return;
                    }

                    this.loadingUpdate = true;

                    try{
                        const response = await fetch(`{{ url('/tasks') }}/${this.editTask.id}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(this.editTask)
                        });

                        if (!response.ok) {
                            throw new Error('Failed to update task');
                        }

                        const data = await response.json();
                        const index = this.tasks.findIndex(task => task.id === data.data.id);
                        if (index !== -1) {
                            this.tasks[index] = data.data;
                        }
                        this.getTasks();
                        document.querySelector('#editTask').close();
                    } catch (error) {
                        console.error('Error creating task:', error);
                    } finally {
                        this.loadingCreate = false;
                    }
                },
                async updateIndex(){
                    var allItems = $('#sortable').find('.ui-state-highlight');
                    var itemsArr = [];
                    const self = this;

                    $.each(allItems, function(index, value){
                        var priorityTask = $(this).data('priority');
                        var taskId = $(this).data('id');
                        var underPriorityTask = $(allItems[index+1]).data('priority');
                        
                        if(priorityTask > underPriorityTask){
                            priorityTask = underPriorityTask;
                            var task = self.tasks.find(item => item.id == taskId);
                            if(task) task.priority = priorityTask;
                        }
                        
                        itemsArr.push({
                            id: taskId,
                            index_task: index,
                            priority: priorityTask
                        });
                    })

                    try{
                        const response = await fetch('{{ route("tasks.update_index") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(itemsArr)
                        });

                        const data = await response.json();

                        this.getTasks();
                    }catch(err){

                    }
                },
                async deletedTask(id){
                    if(!confirm('Are you sure you want to delete this task?')) return;

                    try {
                        const response = await fetch(`{{ url('/task_deleted') }}/${id}`, {
                            method: 'DELETE',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        });

                        const data = await response.json();

                        if(response.ok && data.success){
                            this.tasks = this.tasks.filter(task => task.id != id);
                        }
                    } catch (err){

                    }
                },
                init() {
                    this.$nextTick(() => {
                        this.initSortable();
                        this.getTasks();

                        this.$watch('filterProject', (value, oldValue) => {
                            this.getTasks(value);
                        });
                    });
                }
            }))
        })
    </script>
@endsection
