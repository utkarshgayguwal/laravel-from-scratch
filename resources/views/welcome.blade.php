<x-layout title="Contact Us">
    <x-card class="max-width-400">
        <form method="POST" action="/ideas">
            @csrf
            <div class="col-span-full">
                <label for="ideas" class="block text-sm/6 font-medium">Ideas</label>
                <div class="mt-2">
                    <textarea id="ideas" name="ideas" rows="3"
                        class="block w-full rounded-md px-3 py-1.5 text-base outline-1 -outline-offset-1 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"></textarea>
                </div>
                <p class="mt-3 text-sm/6">Write about your ideas</p>
            </div>

            <div class="mt-6 flex items-center gap-x-6">
                <button type="submit"
                    class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
            </div>
        </form>

        @if($ideas->count())
        <h1 class="my-4 text-xl font-bold">Your Ideas</h1>
        @endif
        <ul>
            @forelse ($ideas as $idea)
                <li> {{ $idea->description }} </li>
            @empty
            <p>There are no Ideas</p>
            @endforelse
        </ul>
    </x-card>
</x-layout>
