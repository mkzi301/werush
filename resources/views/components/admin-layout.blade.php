@props(['heading' => null])

<x-layouts.admin :heading="$heading">
    {{ $slot }}
</x-layouts.admin>
