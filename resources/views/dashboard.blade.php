<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm text-gray-500">Total</div>
                        <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $total ?? 0 }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm text-gray-500">Pending</div>
                        <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $pending ?? 0 }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm text-gray-500">In Progress</div>
                        <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $inProgress ?? 0 }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm text-gray-500">Resolved</div>
                        <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $resolved ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold">Recent grievances</h3>
                        @if(!Auth::user()->is_admin)
                            <a href="{{ route('grievances.create') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Submit new</a>
                        @endif
                    </div>

                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-left text-gray-500">
                                <tr>
                                    @if(Auth::user()->is_admin)
                                        <th class="py-2 pe-4">Student</th>
                                    @endif
                                    <th class="py-2 pe-4">Category</th>
                                    <th class="py-2 pe-4">Status</th>
                                    <th class="py-2 pe-4">Created</th>
                                    <th class="py-2">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse(($recent ?? []) as $g)
                                    <tr>
                                        @if(Auth::user()->is_admin)
                                            <td class="py-2 pe-4">
                                                <div class="font-medium">{{ $g->user->name ?? '—' }}</div>
                                                <div class="text-gray-500">{{ $g->user->roll_no ?? '' }}</div>
                                            </td>
                                        @endif
                                        <td class="py-2 pe-4">{{ $g->category }}</td>
                                        <td class="py-2 pe-4">{{ $g->status }}</td>
                                        <td class="py-2 pe-4">{{ $g->created_at?->diffForHumans() }}</td>
                                        <td class="py-2">
                                            @if(Auth::user()->is_admin)
                                                <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('admin.grievances.edit', $g) }}">Manage</a>
                                            @else
                                                <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('grievances.show', $g) }}">View</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-4 text-gray-500" colspan="5">No grievances yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
