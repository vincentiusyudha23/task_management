@extends('layout.master')

@section('content')
    <div>
        @include('partials.navbar')

        <div class="card w-100 mt-5" x-data="projects">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold fg-primary m-0 p-0">Projects</h3>
                    <button type="button" class="btn-solid theme-primary fw-semibold" data-bs-toggle="dialog"
                        data-bs-target="#addProject">Add Project</button>
                </div>

                <div class="mt-3">
                    <template x-if="loadingGet">
                        <div class="w-100 d-flex justify-content-center py-5">
                            <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
                                <span class="visually-hidden">Loading…</span>
                            </div>
                        </div>
                    </template>

                    <template x-if="projects.length === 0 && !loadingGet">
                        <div class="w-100 text-center py-5 fg-secondary">
                            <h5>Not have any projects</h5>
                        </div>
                    </template>

                    <template x-for="project in projects" :key="project.id">
                        <div class="card shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge badge-subtle theme-success mb-1" x-text="project.created_at"></span>
                                        <h4 class="fw-bold" x-text="project.project_name"></h4>
                                    </div>
                                    <div>
                                        <button type="button" x-on:click="showEditProject(project)" class="btn-subtle theme-primary fw-semibold">Edit</button>
                                        <button type="button" x-on:click="deletedTask(project.id)" class="btn-subtle theme-danger fw-semibold">Delete</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <dialog class="dialog dialog-slide-up" id="addProject">
                <div class="dialog-header">
                    <h1 class="dialog-title">Add Project</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
                </div>
                <div class="dialog-body">
                    <div class="form-field mt-3">
                        <label class="form-label">Project Name</label>
                        <div class="input-group">
                            <input type="text" x-model="addProject.project_name" class="form-control" placeholder="Enter project name"
                                name="project_name" required>
                        </div>
                    </div>
                    <div class="form-field mt-3">
                        <label class="form-label">Project Description</label>
                        <div class="input-group">
                            <textarea x-model="addProject.project_description" class="form-control" placeholder="Enter project description" name="project_description" required></textarea>
                        </div>
                    </div>
                    <button type="button" x-on:click="createProject" :disabled="loadingCreate" class="btn-solid theme-primary w-100 fw-semibold mt-3">
                        <span x-show="!loadingCreate">Add Project</span>
                        <span x-show="loadingCreate">
                            <span class="spinner-border" aria-hidden="true"></span>
                            <span role="status">Loading…</span>
                        </span>
                    </button>
                </div>
            </dialog>

            <dialog class="dialog dialog-slide-up" id="editProject">
                <div class="dialog-header">
                    <h1 class="dialog-title">Edit Project</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
                </div>
                <div class="dialog-body">
                    <div class="form-field mt-3">
                        <label class="form-label">Project Name</label>
                        <div class="input-group">
                            <input type="text" x-model="editProject.project_name" class="form-control" placeholder="Enter project name"
                                name="project_name" required>
                        </div>
                    </div>
                    <div class="form-field mt-3">
                        <label class="form-label">Project Description</label>
                        <div class="input-group">
                            <textarea x-model="editProject.project_description" class="form-control" placeholder="Enter project description" name="project_description" required></textarea>
                        </div>
                    </div>
                    <button type="button" x-on:click="updateProject" :disabled="loadingUpdate" class="btn-solid theme-primary w-100 fw-semibold mt-3">
                        <span x-show="!loadingUpdate">Update Project</span>
                        <span x-show="loadingUpdate">
                            <span class="spinner-border" aria-hidden="true"></span>
                            <span role="status">Loading…</span>
                        </span>
                    </button>
                </div>
            </dialog>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            const addProject = {
                'project_name': '',
                'project_description': ''
            };

            const editProject = {
                'id': null,
                'project_name': '',
                'project_description': ''
            };

            Alpine.data('projects', () => ({
                addProject: addProject,
                editProject: editProject,
                loadingCreate: false,
                loadingGet: false,
                loadingUpdate: false,
                projects: [],
                showEditProject(project) {
                    this.editProject.id = project.id;
                    this.editProject.project_name = project.project_name;
                    this.editProject.project_description = project.description;

                    document.querySelector('#editProject').showModal();
                },
                async getProjects(){
                    this.loadingGet = true;
                    try{
                        const response = await fetch("{{ route('projects.get') }}", {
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
                        this.projects = data;
                    } catch (error) {
                        console.error(error);
                    } finally {
                        this.loadingGet = false;
                    }
                },
                async createProject() {

                    if (!this.addProject.project_name) {
                        alert('Project name is required');
                        return;
                    }

                    this.loadingCreate = true;

                    try {
                        const response = await fetch("{{ route('projects.store') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(this.addProject)
                        });

                        if (!response.ok) {
                            throw new Error('Failed to create project');
                        }

                        const data = await response.json();
                        this.projects.unshift(data.data);
                        this.addProject.project_name = '';
                        this.addProject.project_description = '';
                        document.querySelector('#addProject').close();
                    } catch (error) {
                        console.error(error);
                    } finally {
                        this.loadingCreate = false;
                    }
                },
                async updateProject() {

                    if (!this.editProject.project_name) {
                        alert('Project name is required');
                        return;
                    }

                    this.loadingUpdate = true;

                    try {
                        const response = await fetch(`{{ url('/projects') }}/${this.editProject.id}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(this.editProject)
                        });

                        if (!response.ok) {
                            throw new Error('Failed to update project');
                        }

                        const data = await response.json();
                        const index = this.projects.findIndex(project => project.id === data.data.id);
                        if (index !== -1) {
                            this.projects[index] = data.data;
                        }
                        document.querySelector('#editProject').close();
                    } catch (error) {
                        console.error(error);
                    } finally {
                        this.loadingUpdate = false;
                    }
                },
                async deletedTask(id){
                    if(!confirm('Are you sure you want to delete this project?')) return;

                    try {
                        const response = await fetch(`{{ url('/projects_deleted') }}/${id}`, {
                            method: 'DELETE',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        });

                        const data = await response.json();

                        if(response.ok && data.success){
                            this.projects = this.projects.filter(project => project.id != id);
                        }
                    } catch (err){

                    }
                },
                init() {
                    this.getProjects();
                }
            }));
        })
    </script>
@endsection
