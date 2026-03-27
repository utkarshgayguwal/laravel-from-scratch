<x-layout title="Idea">
    @if ($ideas->count())
        <h1 class="my-4 text-xl font-bold">Your Ideas</h1>
    @endif

    <ul class="mt-6 grid grid-cols-2 gap-x-6 gap-y-4">
        @forelse ($ideas as $idea)
            <x-idea-card href="/ideas/{{ $idea->id }}">{{ $idea->description }}</x-idea-card>
        @empty
            <p>There are no Ideas. <a class="underline" href="ideas/create">Create New Idea</a></p>
        @endforelse
    </ul>
</x-layout>
