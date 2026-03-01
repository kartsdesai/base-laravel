<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEmailTemplateRequest;
use App\Http\Requests\Admin\UpdateEmailTemplateRequest;
use App\Services\EmailTemplateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmailTemplateController extends Controller
{
    public function __construct(
        private EmailTemplateService $emailTemplateService
    ) {
        $this->middleware('admin');
    }

    public function index(): View
    {
        $search = request('search');
        $templates = $this->emailTemplateService->getPaginated(15, $search);

        return view('admin.email-templates.index', compact('templates', 'search'));
    }

    public function create(): View
    {
        return view('admin.email-templates.create');
    }

    public function store(StoreEmailTemplateRequest $request): RedirectResponse
    {
        try {
            $this->emailTemplateService->create($request->validated());
            flash('Email template created successfully!', 'success');
            return redirect()->route('admin.email-templates.index');
        } catch (\Exception $e) {
            flash('Failed to create template: ' . $e->getMessage(), 'error');
            return back()->withInput();
        }
    }

    public function edit(int $id): View
    {
        $template = \App\Models\EmailTemplate::findOrFail($id);
        return view('admin.email-templates.edit', compact('template'));
    }

    public function update(UpdateEmailTemplateRequest $request, int $id): RedirectResponse
    {
        try {
            $this->emailTemplateService->update($id, $request->validated());
            flash('Email template updated successfully!', 'success');
            return redirect()->route('admin.email-templates.index');
        } catch (\Exception $e) {
            flash('Failed to update template: ' . $e->getMessage(), 'error');
            return back()->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->emailTemplateService->delete($id);
            flash('Email template deleted successfully!', 'success');
            return redirect()->route('admin.email-templates.index');
        } catch (\Exception $e) {
            flash('Failed to delete template: ' . $e->getMessage(), 'error');
            return back();
        }
    }
}
