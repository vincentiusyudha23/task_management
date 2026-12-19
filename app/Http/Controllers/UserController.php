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

        } catch (\Exception $e){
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

        } catch (\Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Failed to update project',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function task()
    {
        return view('user.task');
    }

    public function tasks_get()
    {
        // Implement logic to fetch tasks
    }

    public function tasks_store(Request $request)
    {
        $request->validate([
            'task_name' => 'required|string|max:255',
            'priority' => 'required|integer|between:1,3',
            'project_id' => 'required|exists:projects,id',
        ]);

        try {
            $task = Task::create([
                'task_name' => $request->task_name,
                'priority' => $request->priority,
                'project_id' => $request->project_id,
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $task->id,
                    'task_name' => $task->task_name,
                    'priority' => $task->priority,
                    'project_id' => $task->project_id,
                    'created_at' => Carbon::parse($task->created_at)->format('Y-m-d H:i'),
                ],
                'message' => 'Task created successfully'
            ], 201);

        } catch (\Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Failed to create task',
                'error' => $e->getMessage()
            ], 500);
        }

    }
}
