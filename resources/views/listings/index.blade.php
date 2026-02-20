<x-layout>

    @include('partials._hero')
    @include('partials._search')

    <div class="lg:grid lg:grid-cols-2 gap-4 space-y-4 md:space-y-0 mx-4">

        @if (count($listing) == 0)
            <p>No listing found</p>
        @endif
        @foreach ($listing as $list)
            <x-listing-card :list="$list" />
        @endforeach
    </div>
    <div class="mt-6 p-6">
        {{ $listing->links() }}
    </div>
</x-layout>
