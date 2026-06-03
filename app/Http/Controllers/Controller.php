<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

abstract class Controller
{
    /**
     * Redirect back with a success flash message.
     */
    protected function success(string $message): RedirectResponse
    {
        return redirect()->back()->with('success', $message);
    }

    /**
     * Redirect to a named route with a success flash message.
     */
    protected function successRoute(string $route, string $message, mixed $parameter = null): RedirectResponse
    {
        $route = $parameter
            ? redirect()->route($route, $parameter)
            : redirect()->route($route);

        return $route->with('success', $message);
    }

    /**
     * Redirect back with an error flash message.
     */
    protected function error(string $message): RedirectResponse
    {
        return redirect()->back()->with('error', $message);
    }

    /**
     * Redirect back with validation errors and input.
     */
    protected function errorInput(string $message, Request $request): RedirectResponse
    {
        return redirect()->back()
            ->with('error', $message)
            ->withInput();
    }

    /**
     * Handle common exceptions and return an appropriate redirect response.
     */
    protected function handleException(\Throwable $e, string $context = 'operation', ?Request $request = null): RedirectResponse
    {
        // Log the error with context
        Log::error("Error during {$context}: {$e->getMessage()}", [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);

        // Model not found → friendly message
        if ($e instanceof ModelNotFoundException) {
            return redirect()->back()->with('error', 'The requested record was not found. It may have been deleted.');
        }

        // Validation errors → let Laravel handle normally
        if ($e instanceof ValidationException) {
            throw $e;
        }

        // Database-related errors
        if ($e instanceof \Illuminate\Database\QueryException) {
            $message = str_contains($e->getMessage(), 'integrity constraint')
                ? 'Cannot delete this record because it is linked to other records in the system.'
                : 'A database error occurred. Please try again.';

            return redirect()->back()->with('error', $message);
        }

        // Default fallback
        return redirect()->back()->with('error', "An unexpected error occurred during {$context}. Please try again.");
    }
}
