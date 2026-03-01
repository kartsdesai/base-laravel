<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\RoleRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(
        private RoleService $roleService,
        private RoleRepositoryInterface $roleRepository
    ) {
        $this->middleware('admin');
    }

    public function index(): View
    {
        $search = request('search');
        $roles = $this->roleService->getPaginated(15, $search);

        return view('admin.roles.index', compact('roles', 'search'));
    }

    public function create(): View
    {
        $permissions = collect(); // Load all permissions
        return view('admin.roles.create', compact('permissions'));
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        try {
            $this->roleService->createWithPermissions(
                $request->except('permissions'),
                $request->input('permissions', [])
            );
            flash('Role created successfully!', 'success');
            return redirect()->route('admin.roles.index');
        } catch (\Exception $e) {
            flash('Failed to create role: ' . $e->getMessage(), 'error');
            return back()->withInput();
        }
    }

    public function edit(int $id): View
    {
        $role = $this->roleService->getWithPermissions($id);
        $permissions = collect(); // Load all permissions
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(UpdateRoleRequest $request, int $id): RedirectResponse
    {
        try {
            $this->roleService->updateWithPermissions(
                $id,
                $request->except('permissions'),
                $request->input('permissions', [])
            );
            flash('Role updated successfully!', 'success');
            return redirect()->route('admin.roles.index');
        } catch (\Exception $e) {
            flash('Failed to update role: ' . $e->getMessage(), 'error');
            return back()->withInput();
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->roleService->delete($id);
            flash('Role deleted successfully!', 'success');
            return redirect()->route('admin.roles.index');
        } catch (\Exception $e) {
            flash('Failed to delete role: ' . $e->getMessage(), 'error');
            return back();
        }
    }
}
