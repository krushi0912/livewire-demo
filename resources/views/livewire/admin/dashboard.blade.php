<div>

    <x-common.navigation />
    
    <div class="bg-gray-100 min-h-[calc(100vh-4rem)] p-6">
        <div class="max-w-7xl mx-auto">
    
            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Dashboard
            </h1>
    
            {{-- Dashboard Content --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                 <x-common.anchor class="bg-white rounded-lg shadow p-6" href="{{route('employee')}}">
                    <h3 class="text-gray-500 text-sm">Employees</h3>
                    <p class="text-3xl font-bold text-blue-600">120</p>
                </x-common.anchor>
    
                <x-common.anchor class="bg-white rounded-lg shadow p-6" href="{{route('task')}}">
                    <h3 class="text-gray-500 text-sm">Tasks</h3>
                    <p class="text-3xl font-bold text-green-600">340</p>
                </x-common.anchor>
    
                <x-common.anchor class="bg-white rounded-lg shadow p-6" href="{{route('department')}}">
                    <h3 class="text-gray-500 text-sm">Departments</h3>
                    <p class="text-3xl font-bold text-purple-600">12</p>
                </x-common.anchor>
    
            </div>
    
        </div>
    </div>
</div>
