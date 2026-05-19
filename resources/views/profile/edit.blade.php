<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-black uppercase tracking-wider">
            {{ __('Profil Saya') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#FFF4E0] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="p-8 bg-[#60A5FA] border-4 border-black shadow-[8px_8px_0_0_rgba(0,0,0,1)]">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-8 bg-[#FF90E8] border-4 border-black shadow-[8px_8px_0_0_rgba(0,0,0,1)]">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-8 bg-[#F87171] border-4 border-black shadow-[8px_8px_0_0_rgba(0,0,0,1)]">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>