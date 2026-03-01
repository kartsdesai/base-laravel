<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNotificationRequest;
use App\Http\Requests\Admin\UpdateNotificationRequest;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(
        private NotificationService $notificationService
    ) {
        $this->middleware('admin');
    }

    public function index(): View
    {
        $search = request('search');
        $type = request('type');
        $notifications = $this->notificationService->getPaginated(15, $search, $type);

        return view('admin.notifications.index', compact('notifications', 'search', 'type'));
    }

    public function create(): View
    {
        return view('admin.notifications.create');
    }

    public function store(StoreNotificationRequest $request): RedirectResponse
    {
        try {
            $this->notificationService->create($request->validated());
            flash('Notification created successfully!', 'success');
            return redirect()->route('admin.notifications.index');
        } catch (\Exception $e) {
            flash('Failed to create notification: ' . $e->getMessage(), 'error');
            return back()->withInput();
        }
    }

    public function edit(int $id): View
    {
        $notification = \App\Models\Notification::findOrFail($id);
        return view('admin.notifications.edit', compact('notification'));
    }

    public function update(UpdateNotificationRequest $request, int $id): RedirectResponse
    {
        try {
            $this->notificationService->update($id, $request->validated());
            flash('Notification updated successfully!', 'success');
            return redirect()->route('admin.notifications.index');
        } catch (\Exception $e) {
            flash('Failed to update notification: ' . $e->getMessage(), 'error');
            return back()->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->notificationService->delete($id);
            flash('Notification deleted successfully!', 'success');
            return redirect()->route('admin.notifications.index');
        } catch (\Exception $e) {
            flash('Failed to delete notification: ' . $e->getMessage(), 'error');
            return back();
        }
    }

    public function publish(int $id): RedirectResponse
    {
        try {
            $this->notificationService->publish($id);
            flash('Notification published!', 'success');
            return back();
        } catch (\Exception $e) {
            flash('Failed to publish notification: ' . $e->getMessage(), 'error');
            return back();
        }
    }

    public function unpublish(int $id): RedirectResponse
    {
        try {
            $this->notificationService->unpublish($id);
            flash('Notification unpublished!', 'success');
            return back();
        } catch (\Exception $e) {
            flash('Failed to unpublish notification: ' . $e->getMessage(), 'error');
            return back();
        }
    }
}
