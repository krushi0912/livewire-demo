<div class="min-h-screen bg-gray-100 flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
        

        <x-common.form wire:submit.prevent="login" heading="Login">
            <x-common.input
                label="Email"
                name="email"
                type="text"
                wire:model="email"
            />

            <x-common.input
                label="Password"
                name="password"
                type="password"
                wire:model="password"
            />

            <x-common.button>
                Login
            </x-common.button>
        </x-common.form>


    </div>
</div>