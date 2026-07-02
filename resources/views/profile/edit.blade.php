<x-app-layout>
    <div class="py-12 bg-slate-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-slate-800 p-6 shadow sm:rounded-lg border border-slate-700">
                <h2 class="text-2xl font-bold text-blue-400">Account Settings</h2>
                <p class="text-slate-400">Manage your profile information and account security.</p>
            </div>

            <div class="p-6 sm:p-8 bg-slate-800 shadow sm:rounded-lg border border-slate-700">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-slate-800 shadow sm:rounded-lg border border-slate-700">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-red-900/10 shadow sm:rounded-lg border border-red-900/30">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>