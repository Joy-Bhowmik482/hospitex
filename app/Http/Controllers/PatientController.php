<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $patients = Patient::orderBy('id')->paginate($this->perPage($request))->withQueryString();
        return view('patients.list', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:patients',
            'phone' => 'required|string|max:20',
            'age' => 'nullable|string|max:10',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'nullable|string',
            'blood_type' => 'nullable|string|max:5',
            'allergies' => 'nullable|string',
            'medical_conditions' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'date_admitted' => 'nullable|date',
            'status' => 'nullable|in:In,Out,Discharged',
            'notes' => 'nullable|string',
        ]);

        $patient = Patient::create($validated);

        if ($request->input('back_to') === 'appointments.create') {
            return redirect()->route('appointments.create', ['selected_patient_id' => $patient->id]);
        }

        return redirect()->route('patients.index')
            ->with('success', 'Patient added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $patient->loadCount(['appointments', 'admissions', 'labOrders', 'invoices']);
        $patient->load([
            'appointments' => fn ($query) => $query->with('doctor')->latest('appointment_date')->limit(8),
            'admissions' => fn ($query) => $query->with(['doctor', 'department'])->latest('admitted_at')->limit(8),
            'labOrders' => fn ($query) => $query->with('items')->latest('ordered_at')->limit(8),
            'invoices' => fn ($query) => $query->latest('invoice_date')->limit(8),
        ]);

        return view('patients.show', compact('patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email,' . $patient->id,
            'phone' => 'required|string|max:20',
            'age' => 'nullable|string|max:10',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'nullable|string',
            'blood_type' => 'nullable|string|max:5',
            'allergies' => 'nullable|string',
            'medical_conditions' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'date_admitted' => 'nullable|date',
            'status' => 'nullable|in:In,Out,Discharged',
            'notes' => 'nullable|string',
        ]);

        $patient->update($validated);

        return redirect()->route('patients.index')
            ->with('success', 'Patient updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Patient deleted successfully!');
    }
}
