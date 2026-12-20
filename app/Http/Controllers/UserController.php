<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function project()
    {
        return view('user.project');
    }

    public function get_projects()
    {
        $projects = Project::orderBy('created_at', 'desc')
            ->get()
            ->map(function ($project) {
                return [
                    'id' => $project->id,
                    'project_name' => $project->project_name,
                    'description' => $project->description,
                    'created_at' => Carbon::parse($project->created_at)->format('Y-m-d H:i'),
                ];
            });
        return response()->json($projects);
    }

    public function projects_store(Request $request)
    {
        $request->validate([
            'project_name' => 'required|string|max:255',
            'project_description' => 'nullable|string'
        ]);

        try {

            $project = Project::create([
                'project_name' => $request->project_name,
                'description' => $request->project_description
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $project->id,
                    'project_name' => $project->project_name,
                    'description' => $project->description,
                    'created_at' => Carbon::parse($project->created_at)->format('Y-m-d H:i'),
                ],
                'message' => 'Project created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create project',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function projects_update(Request $request, $id)
    {
        $request->validate([
            'project_name' => 'required|string|max:255',
            'project_description' => 'nullable|string'
        ]);

        try {
            $project = Project::findOrFail($id);
            $project->update([
                'project_name' => $request->project_name,
                'description' => $request->project_description
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $project->id,
                    'project_name' => $project->project_name,
                    'description' => $project->description,
                    'created_at' => Carbon::parse($project->created_at)->format('Y-m-d H:i'),
                ],
                'message' => 'Project updated successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update project',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function delete_projects($id)
    {
        Project::findOrFail($id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Deleted project success'
        ]);
    }

    public function task()
    {
        $projects = Project::all();
        return view('user.task', compact('projects'));
    }

    public function tasks_get()
    {
        $params = request()->query('project', null);
        
        $query = Task::query();

        if (Task::whereNotNull('index_task')->exists()) {
            $query->orderBy('index_task', 'asc');
        } else {
            $query->orderBy('priority', 'asc')
                ->orderBy('updated_at', 'desc');
        }

        if(!empty($params)){
            $query->where('project_id', $params);
        }

        $tasks = $query->get()->map(function ($task) {
            return [
                'id' => $task->id,
                'task_name' => $task->task_name,
                'priority' => $task->priority,
                'project_id' => $task->project_id,
                'index_task' => $task->index_task,
                'created_at' => Carbon::parse($task->created_at)->format('Y-m-d H:i')
            ];
        });

        return response()->json($tasks);
    }

    public function tasks_store(Request $request)
    {
        $request->validate([
            'task_name' => 'required|string|max:255',
            'priority' => 'required|integer|between:1,3',
            'project_id' => 'required|exists:projects,id',
        ]);

        try {
            Task::create([
                'task_name' => $request->task_name,
                'priority' => $request->priority,
                'project_id' => $request->project_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Task created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update_index_task(Request $request)
    {
        $data = $request->all();

        if (!empty($data)) {
            foreach ($data as $key => $value) {
                Task::find($value['id'])
                    ->update([
                        'index_task' => $value['index_task'],
                        'priority' => $value['priority']
                    ]);
            }

            return response()->json([
                'success' => true
            ], 200);
        }

        return response()->json([
            'success' => false
        ], 500);
    }

    public function tasks_update(Request $request, $id)
    {
        $request->validate([
            'task_name' => 'required|string|max:255',
            'priority' => 'required|integer|between:1,3',
            'project_id' => 'required|exists:projects,id',
        ]);

        try{
            $task = Task::findOrFail($id);
            $task->update([
                'task_name' => $request->task_name,
                'priority' => $request->priority,
                'project_id' => $request->project_id
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $task->id,
                    'task_name' => $task->task_name,
                    'priority' => $task->priority,
                    'project_id' => $task->project_id,
                    'index_task' => $task->index_task,
                    'created_at' => Carbon::parse($task->created_at)->format('Y-m-d H:i')
                ],
            ], 200);
        } catch (\Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Failed to update project',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function delete_task($id)
    {
        Task::findOrFail($id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Deleted task success'
        ]);
    }
}
