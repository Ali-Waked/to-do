<?php

namespace App\Services\Ai;

use App\Models\ProductBacklog;
use App\Models\Project;
use App\Models\UserStory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskPlannerService
{
    public function __construct(
        protected GroqService $groq
    ) {}

    public function generateTaskBreakdown(string $idea): array
    {
        $systemPrompt = <<<'PROMPT'
You are a project planning assistant. Analyze the given idea and generate a structured task breakdown.
Always respond with valid JSON only, no markdown, no code fences.

Respond in this exact JSON structure:
{
  "title": "Project title based on the idea",
  "categories": [
    {
      "name": "Category name",
      "description": "Brief description of the category"
    }
  ],
  "tasks": [
    {
      "title": "Task name",
      "description": "Brief task description",
      "priority": "high|medium|low",
      "estimated_time": "X days",
      "category": "Category name (must match one from the categories array)",
      "subtasks": [
        "Step 1",
        "Step 2"
      ]
    }
  ]
}
PROMPT;

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => "Idea: $idea"],
        ];

        $response = $this->groq->chat($messages);
        $content = $response['choices'][0]['message']['content'];

        return $this->validateAndParseJson($content);
    }

    public function generateAgileBacklog(string $idea, string $sprintDuration = '2 weeks'): array
    {
        $systemPrompt = <<<'PROMPT'
You are an Agile project manager and product owner. Analyze the given idea and generate a complete agile backlog with sprint planning.
Always respond with valid JSON only, no markdown, no code fences.

Respond in this exact JSON structure:
{
  "epics": [
    {
      "name": "Epic name",
      "description": "Epic description",
      "user_stories": [
        {
          "story": "As a user, I want to... so that...",
          "tasks": ["Task 1", "Task 2"],
          "acceptance_criteria": ["Criterion 1", "Criterion 2"],
          "priority": "high|medium|low"
        }
      ]
    }
  ],
  "backlog": [
    {
      "user_story": "Short story description",
      "priority": "high|medium|low",
      "story_points": 3
    }
  ],
  "sprints": [
    {
      "name": "Sprint 1",
      "goal": "Sprint goal",
      "duration": "2 weeks",
      "tasks": ["Task 1", "Task 2"]
    }
  ]
}
PROMPT;

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => "Idea: $idea\nSprint Duration: $sprintDuration"],
        ];

        $response = $this->groq->chat($messages);
        $content = $response['choices'][0]['message']['content'];

        return $this->validateAndParseJson($content);
    }

    public function saveBacklogToProject(array $data, int $projectId): array
    {
        return DB::transaction(function () use ($data, $projectId) {
            $project = Project::findOrFail($projectId);
            $created = ['epics' => [], 'stories' => [], 'backlogs' => [], 'sprints' => []];

            // Create Epics and User Stories
            foreach ($data['epics'] ?? [] as $epicData) {
                $epic = $project->epics()->create([
                    'title' => $epicData['name'] ?? $epicData['title'] ?? 'Untitled Epic',
                    'description' => $epicData['description'] ?? null,
                    'priority' => 'medium',
                    'status' => 'planning',
                ]);
                $created['epics'][] = $epic;

                foreach ($epicData['user_stories'] ?? [] as $storyData) {
                    $story = UserStory::create([
                        'epic_id' => $epic->id,
                        'title' => $storyData['story'] ?? $storyData['title'] ?? 'Untitled Story',
                        'description' => $storyData['story'] ?? $storyData['description'] ?? '',
                        'acceptance_criteria' => $storyData['acceptance_criteria'] ?? [],
                        'priority' => $storyData['priority'] ?? 'medium',
                        'story_points' => $storyData['story_points'] ?? null,
                        'status' => 'backlog',
                    ]);
                    $created['stories'][] = $story;
                }
            }

            // Create Product Backlog items
            $position = 0;
            foreach ($data['backlog'] ?? [] as $backlogData) {
                $backlog = ProductBacklog::create([
                    'project_id' => $project->id,
                    'title' => $backlogData['user_story'] ?? $backlogData['title'] ?? 'Untitled',
                    'description' => $backlogData['description'] ?? null,
                    'priority' => $backlogData['priority'] ?? 'medium',
                    'position' => $position++,
                    'status' => 'backlog',
                ]);
                $created['backlogs'][] = $backlog;
            }

            // Create Sprints
            foreach ($data['sprints'] ?? [] as $sprintData) {
                $sprint = $project->sprints()->create([
                    'name' => $sprintData['name'],
                    'goal' => $sprintData['goal'] ?? null,
                    'status' => 'planned',
                ]);

                $taskNames = $sprintData['tasks'] ?? [];
                if (! empty($taskNames)) {
                    $position = 0;
                    foreach ($taskNames as $taskName) {
                        $backlog = collect($created['backlogs'])->first(
                            fn ($b) => strcasecmp($b->title, $taskName) === 0
                        );
                        if ($backlog) {
                            $sprint->backlogItems()->attach($backlog->id, ['position' => $position++]);
                        }
                    }
                }

                $created['sprints'][] = $sprint;
            }

            return $created;
        });
    }

    protected function validateAndParseJson(string $content): array
    {
        $content = trim($content);
        $content = preg_replace('/^```(?:json)?\s*/i', '', $content);
        $content = preg_replace('/\s*```$/', '', $content);
        $content = trim($content);

        $decoded = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('AI response JSON parse error', [
                'error' => json_last_error_msg(),
                'response' => $content,
            ]);
            throw new \RuntimeException('AI service returned invalid JSON. Please try again.');
        }

        return $decoded;
    }
}
