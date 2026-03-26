<x-layout title="Idea">
    <x-card class="max-width-400">
        <h1 class="my-4 text-xl font-bold">Your Idea</h1>
        <p> {{ $idea->description }} </p>

        <div class="mt-6 flex items-center gap-3">
            <a href="/ideas" class="rounded-md text-sm font-semibold bg-indigo-600 text-white px-3 py-2">
                Go Back
            </a>

            <a href="/ideas/{{ $idea->id }}/edit"
                class="rounded-md text-sm font-semibold bg-indigo-600 text-white px-3 py-2">
                Edit
            </a>

            <form method="POST" action="/ideas/{{ $idea->id }}">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-500">
                    Delete
                </button>
            </form>
        </div>

    </x-card>
</x-layout>
