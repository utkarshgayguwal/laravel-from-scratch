<x-layout title="Idea">
    <x-card class="max-width-400">
        <form method="POST" action="/ideas/{{ $idea->id }}">
            @csrf
            @method('PATCH')
            <h2 class="font-bold">Update Idea</h2>
            <div class="col-span-full">
                <div class="mt-2">
                    <textarea id="description" name="description" rows="3"
                        class="block w-full rounded-md px-3 py-1.5 text-base outline-1 -outline-offset-1 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6">{{ $idea->description }}</textarea>
                    <x-forms.error name="description" />
                </div>
                <p class="mt-3 text-sm/6">Write about your ideas</p>
            </div>

            <div class="mt-6 flex items-center gap-x-6">
                <a href="/ideas/{{ $idea->id }}"
                    class="rounded-md text-sm font-semibold bg-indigo-600 text-white px-3 py-2">
                    Go Back
                </a>
                <button type="submit"
                    class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Update</button>
            </div>
        </form>
    </x-card>
</x-layout>
