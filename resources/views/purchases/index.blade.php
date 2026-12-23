<x-app-layout>
    <x-slot name="header">Purchases</x-slot>

    <div class="mx-auto max-w-7xl p-6">
        <a href="{{ route('purchases.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">New draft</a>

        <div class="mt-6 overflow-x-auto rounded bg-white shadow">
            <table class="min-w-full">
                <thead><tr class="text-left"><th class="p-3">Reference</th><th>Supplier</th><th>Status</th><th>Total (MMK)</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($purchases as $purchase)
                        <tr class="border-t">
                            <td class="p-3">{{ $purchase->reference }}</td>
                            <td>{{ $purchase->supplier->name }}</td>
                            <td>{{ $purchase->status->value }}</td>
                            <td>{{ number_format($purchase->total_amount) }}</td>
                            <td>
                                @can('receive', $purchase)
                                    <form method="POST" action="{{ route('purchases.receive', $purchase) }}" class="inline">@csrf<button class="text-indigo-700">Receive</button></form>
                                    <form method="POST" action="{{ route('purchases.cancel', $purchase) }}" class="inline">@csrf<button class="ml-2 text-red-700">Cancel</button></form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $purchases->links() }}
    </div>
</x-app-layout>
