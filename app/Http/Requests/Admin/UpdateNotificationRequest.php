<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'type' => ['required', 'in:info,warning,error,success'],
            'status' => ['required', 'in:active,inactive'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after:published_at'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Title is required',
            'message.required' => 'Message is required',
            'type.required' => 'Type is required',
            'type.in' => 'Invalid notification type',
            'status.required' => 'Status is required',
            'status.in' => 'Invalid status',
            'expires_at.after' => 'Expiry must be after published date',
        ];
    }
}
