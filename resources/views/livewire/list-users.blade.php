<div>
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900">Users</h2>
        <p class="mt-2 text-sm text-gray-600">A list of all users in the system</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($users as $user)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-200">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-lg font-semibold text-gray-900 truncate">
                            {{ $user->name }}
                        </p>
                        <p class="text-sm text-gray-500 truncate">
                            {{ $user->email }}
                        </p>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <p class="text-xs text-gray-400">
                        Member since {{ $user->created_at->format('M d, Y') }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    @if($users->hasMorePages())
        <div class="mt-8 flex justify-center">
            <button
                wire:click="loadMore"
                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                Load More
            </button>
        </div>

        {{-- <div x-intersect="
            $wire.loadMore()
        "></div> --}}
    @endif

    <div class="mt-8">
        {{ $users->links() }}
    </div>
</div>
