<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Clients</h2>
            <a href="{{ route('clients.create') }}" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">New client</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif

            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or company"
                       class="border-gray-300 rounded-md shadow-sm flex-1">
                <select name="status" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">All statuses</option>
                    @foreach (['lead', 'active', 'inactive'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Filter</button>
            </form>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Company</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deals</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($clients as $client)
                            <tr>
                                <td class="px-4 py-3">
                                    <a href="{{ route('clients.show', $client) }}" class="text-indigo-600 hover:underline">{{ $client->name }}</a>
                                </td>
                                <td class="px-4 py-3">{{ $client->company }}</td>
                                <td class="px-4 py-3">{{ ucfirst($client->status) }}</td>
                                <td class="px-4 py-3">{{ $client->deals_count }}</td>
                                <td class="px-4 py-3 text-right space-x-3">
                                    <a href="{{ route('clients.edit', $client) }}" class="text-sm text-gray-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('clients.destroy', $client) }}" class="inline"
                                          onsubmit="return confirm('Delete this client?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-sm text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No clients found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $clients->links() }}
        </div>
    </div>
</x-app-layout>