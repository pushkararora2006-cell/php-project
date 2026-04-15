<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage grievance') }} #{{ $grievance->id }}
            </h2>
            <a href="{{ route('admin.grievances.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-500">Student</div>
                            <div class="font-medium">{{ $grievance->user->name ?? '—' }}</div>
                            <div class="text-sm text-gray-500">{{ $grievance->user->roll_no ?? '' }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Category</div>
                            <div class="font-medium">{{ $grievance->category }}</div>
                        </div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Description</div>
                        <div class="mt-1 whitespace-pre-wrap">{{ $grievance->description }}</div>
                    </div>

                    @if($grievance->file_path)
                        <div>
                            <div class="text-sm text-gray-500">Attachment</div>
                            <a class="text-indigo-600 hover:text-indigo-800" href="{{ asset('storage/'.$grievance->file_path) }}" target="_blank" rel="noreferrer">
                                View / Download
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.grievances.update', $grievance) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="block mt-1 w-full rounded-md border-gray-300">
                                @foreach($statuses as $s)
                                    <option value="{{ $s }}" @selected(old('status', $grievance->status) === $s)>{{ $s }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="admin_response" :value="__('Response / Comment (optional)')" />
                            <textarea id="admin_response" name="admin_response" rows="6" class="block mt-1 w-full rounded-md border-gray-300">{{ old('admin_response', $grievance->admin_response) }}</textarea>
                            <x-input-error :messages="$errors->get('admin_response')" class="mt-2" />
                        </div>

                        <div class="flex justify-end">
                            <x-primary-button>Save</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

