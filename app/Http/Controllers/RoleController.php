<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesSheets;
use App\Models\Permission;
use App\Models\Role;
use App\Support\ListFilter;
use App\Support\Sheets\RoleSheet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RoleController extends Controller
{
    use HandlesSheets;

    public function index(Request $request): View
    {
        $query = Role::with('permissions')->latest();
        ListFilter::search($query, $request, ['name', 'slug']);
        ListFilter::equals($query, $request, ['status_peran' => 'is_active']);
        $query->when($request->filled('hak_akses'), fn ($query) => $query->whereHas('permissions', fn ($permissions) => $permissions->whereKey($request->integer('hak_akses'))));

        return view('roles.index', [
            'roles' => $query->paginate(25)->withQueryString(),
            'permissions' => Permission::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRole($request);

        $role = Role::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'Data peran berhasil ditambahkan.');
    }

    public function edit(Role $role): View
    {
        return view('roles.edit', [
            'role' => $role->load('permissions'),
            'permissions' => Permission::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $this->validateRole($request, $role);

        $role->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'Data peran berhasil diperbarui.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->slug === 'super-admin') {
            return back()->withErrors([
                'role' => 'Peran Super Admin tidak dapat dihapus.',
            ]);
        }

        $role->permissions()->detach();
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Data peran berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateRole(Request $request, ?Role $role = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('roles', 'slug')->ignore($role?->id)],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['nullable', 'integer', 'exists:permissions,id'],
        ]);
    }

    public function export(): BinaryFileResponse
    {
        return $this->exportSheet(new RoleSheet);
    }

    public function import(Request $request): RedirectResponse
    {
        return $this->importSheet($request, new RoleSheet);
    }
}
