<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Tests\Browser;

use CapeUi\Laravel\Datagrid\ViewProfiles\ViewProfileSchema;
use CapeUi\Laravel\Datagrid\ViewProfiles\ViewProfileStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class InvoiceRows
{
    private const array INVOICES = [
        ['id' => 1, 'number' => 'INV-1041', 'customer' => 'Atoll GmbH', 'status' => 'open'],
        ['id' => 2, 'number' => 'INV-1042', 'customer' => 'Lagoon Ltd', 'status' => 'paid'],
        ['id' => 3, 'number' => 'INV-1043', 'customer' => 'Coral Works', 'status' => 'open'],
    ];

    public function rows(Request $request): JsonResponse
    {
        $validated = $request->validate(['q' => ['nullable', 'string', 'max:100'], 'status' => ['nullable', Rule::in(['open', 'paid'])]]);

        $rows = collect(self::INVOICES)
            ->filter(fn (array $row): bool => ($validated['status'] ?? null) === null || $row['status'] === $validated['status'])
            ->filter(fn (array $row): bool => ($validated['q'] ?? null) === null || str_contains(strtolower($row['customer']), strtolower($validated['q'])))
            ->values();

        return response()->json(['data' => [
            'rows' => $rows,
            'meta' => ['paginated' => false, 'total' => $rows->count(), 'page' => 1, 'perPage' => 30, 'lastPage' => 1, 'from' => 1, 'to' => $rows->count()],
        ]]);
    }

    public function page(): JsonResponse
    {
        $store = new ViewProfileStore('invoices', ViewProfileSchema::make()->text('q')->choice('status', ['open', 'paid']));

        return response()->json([
            'dataUrl' => url('invoices'),
            'storeUrl' => route('invoices.views.store'),
            'profileUrl' => route('invoices.views.update', '__REF__'),
            'profiles' => $store->forUser(Auth::id()),
        ]);
    }
}
