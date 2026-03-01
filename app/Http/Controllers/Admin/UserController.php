<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\UserRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService,
        private UserRepositoryInterface $userRepository
    ) {
        $this->middleware('admin');
    }

    public function index(): View
    {
        $search = request('search');
        $status = request('status');
        $users = $this->userService->getPaginated(15, $search, $status);

        return view('admin.users.index', compact('users', 'search', 'status'));
    }

    public function create(): View
    {
        $roles = $this->userRepository->find(1)?->roles()->getQuery()->get() ?? collect();
        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        try {
            $this->userService->createWithRoles(
                $request->validated(),
                $request->input('roles', [])
            );
            flash('User created successfully!', 'success');
            return redirect()->route('admin.users.index');
        } catch (\Exception $e) {
            flash('Failed to create user: ' . $e->getMessage(), 'error');
            return back()->withInput();
        }
    }

    public function edit(int $id): View
    {
        $user = $this->userRepository->findOrFail($id);
        $roles = collect(); // Load all roles from repository
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, int $id): RedirectResponse
    {
        try {
            $this->userService->updateWithRoles(
                $id,
                $request->except('roles'),
                $request->input('roles', [])
            );
            flash('User updated successfully!', 'success');
            return redirect()->route('admin.users.index');
        } catch (\Exception $e) {
            flash('Failed to update user: ' . $e->getMessage(), 'error');
            return back()->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->userService->delete($id);
            flash('User deleted successfully!', 'success');
            return redirect()->route('admin.users.index');
        } catch (\Exception $e) {
            flash('Failed to delete user: ' . $e->getMessage(), 'error');
            return back();
        }
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        try {
            $status = request('status');
            $this->userService->toggleStatus($id, $status);
            flash('User status updated!', 'success');
            return back();
        } catch (\Exception $e) {
            flash('Failed to update user status: ' . $e->getMessage(), 'error');
            return back();
        }
    }
}
