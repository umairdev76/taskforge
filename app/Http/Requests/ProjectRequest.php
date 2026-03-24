<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Models\Client;
use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        $project = $this->route('project');
        if ($project instanceof Project) {
            return $user->can('update', $project);
        }

        $clientId = $this->input('client_id');
        if (!$clientId) {
            return false;
        }
        $client = Client::find($clientId);
        if (!$client) {
            return false;
        }

        return $user->can('create', [Project::class, $client]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'client_id' => 'required|exists:clients,id',
            'description' => 'nullable|string',
            'status' => 'required|in:in_progress,planning,terminated,active,done',
            'start_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ];
    }
}
