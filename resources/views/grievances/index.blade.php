<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My grievances') }}
            </h2>
            <a href="{{ route('grievances.create') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                Submit new
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="py-2 pe-4">Category</th>
                                <th class="py-2 pe-4">Status</th>
                                <th class="py-2 pe-4">Created</th>
                                <th class="py-2">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($grievances as $g)
                                <tr>
                                    <td class="py-2 pe-4">{{ $g->category }}</td>
                                    <td class="py-2 pe-4">{{ $g->status }}</td>
                                    <td class="py-2 pe-4">{{ $g->created_at?->diffForHumans() }}</td>
                                    <td class="py-2">
                                        <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('grievances.show', $g) }}">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-4 text-gray-500" colspan="4">No grievances yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $grievances->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

