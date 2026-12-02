{{--
    Profile page (route: profile.edit), reached from the top bar's avatar menu.
    Styled with the app's own card / form classes (resources/css/app.css), like every other page - the Breeze
    Tailwind markup it replaced was never compiled. The Breeze components themselves are untouched, so the
    guest auth pages are unaffected.
--}}
<x-app-layout>
    <x-slot name="header">Profile</x-slot>

    @include('profile.partials.update-profile-information-form')
    @include('profile.partials.update-password-form')
    @include('profile.partials.delete-user-form')
</x-app-layout>
