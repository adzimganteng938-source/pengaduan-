<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        return view('admin.pengguna', [
            'admins' => User::query()->where('role', 'admin')->latest()->get(),
        ]);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        abort_unless(strtolower((string) $user->role) === 'admin', 404);

        $validated = $request->validate([
            'field' => ['required', 'in:name,divisi'],
            'value' => ['nullable', 'string', 'max:255'],
        ]);

        $value = trim((string) ($validated['value'] ?? ''));
        if ($validated['field'] === 'name' && $value === '') {
            return response()->json(['message' => 'Nama admin wajib diisi.'], 422);
        }

        $user->update([$validated['field'] => $value !== '' ? $value : null]);

        return response()->json([
            'success' => true,
            'value' => $user->fresh()->{$validated['field']},
        ]);
    }
}
