<x-layout title="Home">

    {{-- <?php echo '<pre>';
    die(var_dump($tasks));
    echo '</pre>';
    ?> --}}

    {{-- @dump($tasks) --}}

    {{-- @dd($tasks) --}}

    {{-- <?php if(count($tasks)): ?>
        <p>if task is there, then count is <?= count($tasks) ?> </p>
    <?php endif ?> --}}

    {{-- @if (count($tasks))
        <p>if task is there, then count is <?= count($tasks) ?> </p>
    @endif --}}

    {{-- @foreach ($tasks as $task)
        <li> {{ $task }} </li>
    @endforeach

    @if (!count($tasks))
        <p>There are no tasks</p>
    @endif
    --}}

    @auth
        @forelse ($tasks as $task)
            <li> {{ $task }} </li>
        @empty
            <p>There are no tasks</p>
        @endforelse
    @endauth

    @guest
        <h4>You are not logged in user</h4>
    @endguest


    <h1>Home Page</h1>
</x-layout>
