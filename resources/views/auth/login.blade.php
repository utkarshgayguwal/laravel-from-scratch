<x-layout>
    <form action="login" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 m-auto">
        <legend class="fieldset-legend">Login</legend>

        <label class="label" for="email">Email</label>
        <input type="email" class="input" id="email" placeholder="Email" name="email" />
        <x-forms.error name="email" />

        <label class="label" for="password">Password</label>
        <input type="password" class="input" id="password" placeholder="Password" name="password" />
        <x-forms.error name="password" />

        <button class="btn btn-neutral mt-4">Login</button>
    </fieldset>
    </form>
</x-layout>

