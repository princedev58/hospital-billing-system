<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $patients = Patient::withCount('bills')
                ->when($search, function ($query, $search) {
                    return $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(10);

            return view('patients.index', compact('patients', 'search'));
        } catch (Exception $e) {
            Log::error('Failed to load patients list: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to load patients. Please try again.');
        }
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20|regex:/^\+?[0-9\s\-\(\)]{7,20}$/',
            ]);

            Patient::create($validated);

            return redirect()->route('patients.index')
                ->with('success', 'Patient created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create patient: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to create patient. Please check the data and try again.')
                ->withInput();
        }
    }

    public function show(Patient $patient)
    {
        try {
            $patient->load('bills.billDetails.service', 'bills.payments');
            return view('patients.show', compact('patient'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('patients.index')
                ->with('error', 'The requested patient was not found.');
        } catch (Exception $e) {
            Log::error('Failed to show patient: ' . $e->getMessage());
            return redirect()->route('patients.index')
                ->with('error', 'Unable to load patient details. Please try again.');
        }
    }

    public function edit(Patient $patient)
    {
        try {
            return view('patients.edit', compact('patient'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('patients.index')
                ->with('error', 'The requested patient was not found.');
        } catch (Exception $e) {
            Log::error('Failed to load patient edit form: ' . $e->getMessage());
            return redirect()->route('patients.index')
                ->with('error', 'Unable to load the edit form. Please try again.');
        }
    }

    public function update(Request $request, Patient $patient): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20|regex:/^\+?[0-9\s\-\(\)]{7,20}$/',
            ]);

            $patient->update($validated);

            return redirect()->route('patients.index')
                ->with('success', 'Patient updated successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('patients.index')
                ->with('error', 'The requested patient was not found.');
        } catch (Exception $e) {
            Log::error('Failed to update patient: ' . $e->getMessage(), [
                'patient_id' => $patient->id,
            ]);
            return redirect()->back()
                ->with('error', 'Failed to update patient. Please try again.')
                ->withInput();
        }
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        try {
            // Check if patient has associated bills before deleting
            if ($patient->bills()->count() > 0) {
                return redirect()->route('patients.index')
                    ->with('error', 'Cannot delete this patient because they have existing bills. Remove their bills first.');
            }

            $patient->delete();

            return redirect()->route('patients.index')
                ->with('success', 'Patient deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Database error deleting patient: ' . $e->getMessage(), [
                'patient_id' => $patient->id,
            ]);
            return redirect()->route('patients.index')
                ->with('error', 'Cannot delete this patient because they are linked to other records in the system.');
        } catch (Exception $e) {
            Log::error('Failed to delete patient: ' . $e->getMessage(), [
                'patient_id' => $patient->id,
            ]);
            return redirect()->route('patients.index')
                ->with('error', 'Failed to delete patient. Please try again.');
        }
    }
}
