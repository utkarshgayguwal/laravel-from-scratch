<x-layout title="Idea">
    <x-card class="max-width-400">
        @if ($ideas->count())
            <h1 class="my-4 text-xl font-bold">Your Ideas</h1>
        @endif

            @forelse ($ideas as $idea)
                <p><a href="/ideas/{{ $idea->id }}"> {{ $idea->description }} </a></p>
            @empty
                <p>There are no Ideas</p>
            @endforelse

        <div class="mt-6">
            <a href="/ideas/create" class="rounded-md text-sm font-semibold outline-2 bg-indigo-600 text-white p-3">Add
                New</a>
        </div>
    </x-card>
</x-layout>
