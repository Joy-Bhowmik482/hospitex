<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Department;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = Service::with('department');

        if ($search !== '') {
            $query->where(function ($services) use ($search): void {
                $services->where('name', 'like', '%'.$search.'%')
                    ->orWhere('code', 'like', '%'.$search.'%')
                    ->orWhereHas('department', fn ($departments) => $departments->where('name', 'like', '%'.$search.'%'));
            });
        }

        $services = $query->paginate($this->perPage($request))->withQueryString();

        return view('services.list', compact('services', 'search'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('services.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:services,code',
            'department_id' => 'nullable|exists:departments,id',
            'price' => 'required|numeric|min:0',
            'is_active' => 'nullable|boolean',
            'description' => 'nullable|string',
        ]);

        Service::create($validated);
        return redirect()->route('services.index')->with('success', 'Service created successfully');
    }

    public function show(Service $service)
    {
        $service->load('department');
        return view('services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        $departments = Department::all();
        return view('services.edit', compact('service', 'departments'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:services,code,' . $service->id,
            'department_id' => 'nullable|exists:departments,id',
            'price' => 'nullable|numeric',
            'is_active' => 'nullable|boolean',
            'description' => 'nullable|string',
        ]);

        $service->update($validated);
        return redirect()->route('services.index')->with('success', 'Service updated successfully');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service deleted successfully');
    }
}
