<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Grievance') }} #{{ $grievance->id }}
            </h2>
            <a href="{{ route('grievances.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm text-gray-500">Category</div>
                            <div class="font-medium">{{ $grievance->category }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500">Status</div>
                            <div class="font-medium">{{ $grievance->status }}</div>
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
                    <div class="text-sm text-gray-500">Admin response</div>
                    @if($grievance->admin_response)
                        <div class="mt-2 whitespace-pre-wrap">{{ $grievance->admin_response }}</div>
                    @else
                        <div class="mt-2 text-gray-500">No response yet.</div>
                    @endif
                </div>
            </div>

            <div class="flex justify-end">
                <form method="POST" action="{{ route('grievances.destroy', $grievance) }}" onsubmit="return confirm('Delete this grievance?');">
                    @csrf
                    @method('DELETE')
                    <x-danger-button>Delete</x-danger-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

