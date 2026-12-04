<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $client->name }}</h2>
            <a href="{{ route('clients.edit', $client) }}" class="text-sm text-gray-600 hover:underline">Edit</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-500">Email</dt><dd>{{ $client->email ?: '-' }}</dd></div>
                    <div><dt class="text-gray-500">Phone</dt><dd>{{ $client->phone ?: '-' }}</dd></div>
                    <div><dt class="text-gray-500">Company</dt><dd>{{ $client->company ?: '-' }}</dd></div>
                    <div><dt class="text-gray-500">Status</dt><dd>{{ ucfirst($client->status) }}</dd></div>
                </dl>
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="font-semibold mb-4">Deals</h3>

                @forelse ($client->deals as $deal)
                    <div class="border-t py-4">
                        <div class="flex justify-between">
                            <span class="font-medium">{{ $deal->title }}</span>
                            <span class="text-sm text-gray-600">
                                ${{ number_format($deal->amount, 2) }} · {{ ucfirst($deal->status) }}
                            </span>
                        </div>

                        @foreach ($deal->notes as $note)
                            <p class="mt-2 text-sm text-gray-600">- {{ $note->body }}</p>
                        @endforeach
                    </div>
                @empty
                    <p class="text-gray-500">No deals yet.</p>
                @endforelse
            </div>

            <a href="{{ route('clients.index') }}" class="text-sm text-gray-600 hover:underline">Back to clients</a>
        </div>
    </div>
</x-app-layout>