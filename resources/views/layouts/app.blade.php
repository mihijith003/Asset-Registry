{{--
    Authenticated app shell: fixed dark sidebar, light top bar, page header strip, content area.
    Styles: resources/css/layout.css (on Bootstrap 5 from npm). Behaviour: resources/js/layout.js.

    Interface (unchanged, so existing pages render as they are):
      <x-app-layout>                              @extends('layouts.app')
          <x-slot name="header">Title</x-slot>    @section('header', 'Title')
          <x-slot name="actions">...</x-slot>     @section('actions') ... @endsection    (optional, NEW: header buttons)
          ...page content...                      @section('content') ... @endsection
      </x-app-layout>
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- For page scripts that format money (config/app.php currency_symbol; see app/helpers.php money()) --}}
    <meta name="currency-symbol" content="{{ currency_symbol() }}">

    <title>{{ config('app.name', 'Asset Management') }}</title>

    {{-- Apply the remembered sidebar state before first paint (no flash); resources/js/layout.js keeps it in sync. --}}
    <script>try { if (localStorage.getItem('am-sidebar') === 'collapsed') { document.documentElement.classList.add('am-sidebar-collapsed'); } } catch (e) {}</script>

    @vite(['resources/css/vendor.css', 'resources/css/app.css', 'resources/css/layout.css', 'resources/js/app.js'])
</head>
<body class="am-body">
    @include('layouts.partials.app-sidebar')
    <div class="am-backdrop" data-am-sidebar-close></div>

    <div class="am-main">
        @include('layouts.partials.app-topbar')

        <div class="am-page-header">
            <h1 class="am-page-title">
                @if (isset($header))
                    {{ $header }}
                @else
                    @yield('header', 'Overview')
                @endif
            </h1>
            @if (isset($actions) || View::hasSection('actions'))
                <div class="am-page-actions">
                    @isset($actions){{ $actions }}@endisset
                    @yield('actions')
                </div>
            @endif
        </div>

        <main class="am-content">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="alert alert-error">
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (isset($slot) && !empty((string)$slot))
                {{ $slot }}
            @else
                @yield('content')
            @endif
        </main>
    </div>
</body>
</html>
