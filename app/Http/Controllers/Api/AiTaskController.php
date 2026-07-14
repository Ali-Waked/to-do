<?php

namespace App\Http\Controllers\Api;

use App\Enums\CategoryColor;
use App\Enums\CategoryIcon;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ai\IdeaRequest;
use App\Http\Requests\Ai\SaveBacklogRequest;
use App\Http\Requests\Ai\SaveGeneratedTasksRequest;
use App\Http\Requests\Ai\SprintRequest;
use App\Models\AiGeneratedTask;
use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Subtask;
use App\Models\Task;
use App\Models\Team;
use App\Services\Ai\TaskPlannerService;
use Illuminate\Http\JsonResponse;

class AiTaskController extends Controller
{
    public function __construct(
        protected TaskPlannerService $taskPlanner
    ) {}

    public function generateTasks(IdeaRequest $request): JsonResponse
    {
        $idea = $request->input('idea');

        try {
            $result = $this->taskPlanner->generateTaskBreakdown($idea);

            AiGeneratedTask::create([
                'user_id' => $request->user()->id,
                'source_type' => 'breakdown',
                'prompt' => $idea,
                'generated_content' => $result,
            ]);

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function generateBacklog(SprintRequest $request): JsonResponse
    {
        $idea = $request->input('idea');
        $sprintDuration = $request->input('sprint_duration', '2 weeks');

        try {
            $result = $this->taskPlanner->generateAgileBacklog($idea, $sprintDuration);

            AiGeneratedTask::create([
                'user_id' => $request->user()->id,
                'source_type' => 'backlog',
                'prompt' => $idea,
                'generated_content' => $result,
            ]);

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function saveTasks(SaveGeneratedTasksRequest $request): JsonResponse
    {
        $tasks = $request->input('tasks');
        $userId = $request->user()->id;

        $created = [];

        foreach ($tasks as $taskData) {
            $categoryId = $this->resolveCategory($userId, $taskData);

            $task = Task::create([
                'user_id' => $userId,
                'title' => $taskData['title'],
                'description' => $taskData['description'] ?? '',
                'priority' => $taskData['priority'] ?? 'medium',
                'category_id' => $categoryId,
                'due_date' => $taskData['due_date'] ?? null,
                'status' => 'todo',
            ]);

            $this->createSubtasks($task, $taskData['subtasks'] ?? []);

            $created[] = $task->load('category');
        }

        return response()->json([
            'success' => true,
            'data' => $created,
            'message' => count($created).' task(s) saved successfully.',
        ]);
    }

    protected function resolveCategory(int $userId, array $taskData): ?int
    {
        if (! empty($taskData['category_id'])) {
            return (int) $taskData['category_id'];
        }

        $categoryName = $taskData['category_name'] ?? null;

        if (! $categoryName) {
            return null;
        }

        $category = Category::where('user_id', $userId)
            ->where('name', $categoryName)
            ->first();

        if ($category) {
            return $category->id;
        }

        $category = Category::create([
            'user_id' => $userId,
            'name' => $categoryName,
            'description' => $taskData['category_description'] ?? 'Auto-created from AI task generation',
            'color' => CategoryColor::TEAL,
            'icon' => CategoryIcon::WORK,
        ]);

        return $category->id;
    }

    public function saveBacklog(SaveBacklogRequest $request): JsonResponse
    {
        $projectId = $request->input('project_id');
        $data = $request->input('data');

        $project = Project::findOrFail($projectId);

        abort_unless(
            $project->members()->where('user_id', $request->user()->id)->exists(),
            403,
            'You are not a member of this project.'
        );

        try {
            $created = $this->taskPlanner->saveBacklogToProject($data, $projectId);

            return response()->json([
                'success' => true,
                'data' => $created,
                'message' => 'Backlog saved to project successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save backlog: '.$e->getMessage(),
            ], 422);
        }
    }

    public function saveBacklogAsNewProject(Request $request): JsonResponse
    {
        $request->validate([
            'project_name' => 'required|string|max:255',
            'data' => 'required|array',
            'data.epics' => 'nullable|array',
            'data.backlog' => 'nullable|array',
            'data.sprints' => 'nullable|array',
        ]);

        $user = $request->user();

        $team = Team::where('owner_id', $user->id)->first();

        if (! $team) {
            $team = Team::create([
                'owner_id' => $user->id,
                'name' => $user->name."'s Team",
                'description' => 'Personal team',
            ]);

            $team->members()->attach($user->id, ['role' => 'admin']);
        }

        $project = Project::create([
            'team_id' => $team->id,
            'created_by' => $user->id,
            'name' => $request->input('project_name'),
            'description' => 'Created from AI backlog generator',
            'status' => 'planning',
        ]);

        $project->members()->attach($user->id, ['role' => 'product_owner']);

        try {
            $created = $this->taskPlanner->saveBacklogToProject($request->input('data'), $project->id);

            return response()->json([
                'success' => true,
                'data' => $created,
                'project' => $project->load('team'),
                'message' => 'Project created and backlog saved successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save backlog: '.$e->getMessage(),
            ], 422);
        }
    }

    protected function createSubtasks(Task $task, array $subtaskTitles): void
    {
        foreach ($subtaskTitles as $title) {
            if (is_string($title) && trim($title) !== '') {
                Subtask::create([
                    'task_id' => $task->id,
                    'title' => trim($title),
                    'is_completed' => false,
                ]);
            }
        }
    }
}
