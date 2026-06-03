<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        try {
            $search = $request->input('search');

            $services = Service::when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

            return view('services.index', compact('services', 'search'));
        } catch (Exception $e) {
            Log::error('Failed to load services list: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to load services. Please try again.');
        }
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
            ]);

            Service::create($validated);

            return redirect()->route('services.index')
                ->with('success', 'Service created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create service: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to create service. Please check the data and try again.')
                ->withInput();
        }
    }

    public function show(Service $service)
    {
        try {
            $service->load('billDetails.bill.patient');
            return view('services.show', compact('service'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('services.index')
                ->with('error', 'The requested service was not found.');
        } catch (Exception $e) {
            Log::error('Failed to show service: ' . $e->getMessage());
            return redirect()->route('services.index')
                ->with('error', 'Unable to load service details. Please try again.');
        }
    }

    public function edit(Service $service)
    {
        try {
            return view('services.edit', compact('service'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('services.index')
                ->with('error', 'The requested service was not found.');
        } catch (Exception $e) {
            Log::error('Failed to load service edit form: ' . $e->getMessage());
            return redirect()->route('services.index')
                ->with('error', 'Unable to load the edit form. Please try again.');
        }
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
            ]);

            $service->update($validated);

            return redirect()->route('services.index')
                ->with('success', 'Service updated successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('services.index')
                ->with('error', 'The requested service was not found.');
        } catch (Exception $e) {
            Log::error('Failed to update service: ' . $e->getMessage(), [
                'service_id' => $service->id,
            ]);
            return redirect()->back()
                ->with('error', 'Failed to update service. Please try again.')
                ->withInput();
        }
    }

    public function destroy(Service $service): RedirectResponse
    {
        try {
            // Check if service is used in any bills before deleting
            if ($service->billDetails()->count() > 0) {
                return redirect()->route('services.index')
                    ->with('error', 'Cannot delete this service because it is used in existing bills. Remove the associated bills first.');
            }

            $service->delete();

            return redirect()->route('services.index')
                ->with('success', 'Service deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Database error deleting service: ' . $e->getMessage(), [
                'service_id' => $service->id,
            ]);
            return redirect()->route('services.index')
                ->with('error', 'Cannot delete this service because it is linked to other records in the system.');
        } catch (Exception $e) {
            Log::error('Failed to delete service: ' . $e->getMessage(), [
                'service_id' => $service->id,
            ]);
            return redirect()->route('services.index')
                ->with('error', 'Failed to delete service. Please try again.');
        }
    }
}
