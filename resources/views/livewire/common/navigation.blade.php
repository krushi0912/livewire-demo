{{-- resources/views/components/top-navigation.blade.php --}}

<nav class="bg-white border-b shadow-sm">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex h-16 items-center justify-between">

            {{-- Left Navigation --}}
            <div class="flex items-center space-x-6">
                <x-common.anchor href="{{ route('dashboard') }}" class="text-gray-700 font-medium hover:text-blue-600"> Dashboard</x-common.anchor>
                <x-common.anchor href="{{ route('employee') }}" class="text-gray-700 font-medium hover:text-blue-600"> Employees</x-common.anchor>
                <x-common.anchor href="{{ route('task') }}" class="text-gray-700 font-medium hover:text-blue-600"> Tasks</x-common.anchor>
                <x-common.anchor href="{{ route('department') }}" class="text-gray-700 font-medium hover:text-blue-600"> Departments</x-common.anchor>
            </div>

            {{-- Right Logout --}}
            <div>
                <x-common.form wire:submit.prevent="logout">
                    <x-common.button variant="danger">
                        Logout
                    </x-common.button>
                </x-common.form>
            </div>
        </div>
    </div>
</nav>
