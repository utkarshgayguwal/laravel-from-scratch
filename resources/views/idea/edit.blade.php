<x-layout title="Idea">
    <form method="POST" action="/ideas/{{ $idea->id }}">
        @csrf
        @method('PATCH')
        <h2 class="font-bold">Update Idea</h2>
        <div class="col-span-full">
            <div class="mt-2">
                <textarea id="description" name="description" rows="3" class="textarea w-full">{{ $idea->description }}</textarea>
                <x-forms.error name="description" />
            </div>
        </div>

        <div class="mt-6 flex items-center gap-x-6">
            <button type="submit" class="btn btn-soft btn-primary">Update</button>
        </div>
    </form>

</x-layout>
