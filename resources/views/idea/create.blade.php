<x-layout title="Idea">
        <form method="POST" action="/ideas">
            @csrf
            <h2 class="font-bold">Create New Idea</h2>
            <div class="col-span-full">
                <div class="mt-2">
                    <textarea id="description" name="description" rows="3"
                        class="textarea w-full"></textarea>

                    <x-forms.error name="description" />

                </div>
                <p class="mt-3 text-sm/6">Have an Idea you want to save for later?</p>
            </div>

            <div class="mt-6 flex items-center gap-x-6">
                <button type="submit"
                    class="btn btn-soft btn-primary">Save</button>
            </div>
        </form>
</x-layout>
