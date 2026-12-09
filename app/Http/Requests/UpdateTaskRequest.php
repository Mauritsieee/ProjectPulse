<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        $task = $this->route('task');
        $user = $this->user();
        return $user && ($user->id === $task->project->owner_id || $task->project->members()->where('user_id', $user->id)->exists());
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'status' => 'required|in:Backlog,To Do,In Progress,On Hold,Done,Cancelled',
            'priority' => 'nullable|in:Very Low,Low,Medium,High,Very High',
            'due_date' => 'nullable|date_format:Y-m-d|after_or_equal:today',
            'assigned_to' => 'nullable|exists:users,id',
            'estimated_hours' => 'nullable|integer|min:0',
            'estimated_minutes' => 'nullable|integer|min:0|max:59',
        ];
    }
}
