<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LabTestController extends Controller
{
    public function index(Request $request): View
    {
        $tests = LabTest::orderBy('name')->paginate($this->perPage($request))->withQueryString();

        return view('lab.tests.index', compact('tests'));
    }

    public function create(): View
    {
        return view('lab.tests.form', ['test' => new LabTest()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['is_active'] = $request->boolean('is_active');
        LabTest::create($data);

        return redirect()->route('lab-tests.index')->with('success', 'Laboratory test created.');
    }

    public function edit(LabTest $labTest): View
    {
        return view('lab.tests.form', ['test' => $labTest]);
    }

    public function update(Request $request, LabTest $labTest): RedirectResponse
    {
        $data = $this->validatedData($request, $labTest);
        $data['is_active'] = $request->boolean('is_active');
        $labTest->update($data);

        return redirect()->route('lab-tests.index')->with('success', 'Laboratory test updated.');
    }

    private function validatedData(Request $request, ?LabTest $labTest = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('lab_tests', 'code')->ignore($labTest?->id)],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'specimen_type' => ['nullable', 'string', 'max:100'],
            'unit' => ['nullable', 'string', 'max:50'],
            'reference_range' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
