<x-layout title="Idea">

<div class="card bg-neutral p-6">
    <p> {{ $idea->description }} </p>
    <div class="mt-6 flex items-center gap-3">
            <a href="/ideas/{{ $idea->id }}/edit"
                class="btn btn-soft btn-primary">
                Edit
            </a>

            <form method="POST" action="/ideas/{{ $idea->id }}">
                @csrf
                @method('DELETE')
                <button type="submit"
                   class="btn btn-soft btn-error">
                    Delete
                </button>
            </form>
        </div>

</div>
</x-layout>
