<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin: grievances') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="block mt-1 w-full rounded-md border-gray-300">
                                <option value="">All</option>
                                @foreach($statuses as $s)
                                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="category" :value="__('Category')" />
                            <select id="category" name="category" class="block mt-1 w-full rounded-md border-gray-300">
                                <option value="">All</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end gap-2">
                            <x-primary-button>Filter</x-primary-button>
                            <a href="{{ route('admin.grievances.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="py-2 pe-4">Student</th>
                                <th class="py-2 pe-4">Category</th>
                                <th class="py-2 pe-4">Status</th>
                                <th class="py-2 pe-4">Created</th>
                                <th class="py-2">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($grievances as $g)
                                <tr>
                                    <td class="py-2 pe-4">
                                        <div class="font-medium">{{ $g->user->name ?? '—' }}</div>
                                        <div class="text-gray-500">{{ $g->user->roll_no ?? '' }}</div>
                                    </td>
                                    <td class="py-2 pe-4">{{ $g->category }}</td>
                                    <td class="py-2 pe-4">{{ $g->status }}</td>
                                    <td class="py-2 pe-4">{{ $g->created_at?->diffForHumans() }}</td>
                                    <td class="py-2">
                                        <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('admin.grievances.edit', $g) }}">Manage</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-4 text-gray-500" colspan="5">No grievances found.</td>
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

