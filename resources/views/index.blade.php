<div>Hello I am a new blade template</div>
@isset($name)
<div>My name is {{ $name }}.</div>
@endisset

{{-- @if(count($tasks))
<div>There are tasks available</div>
    <ul>
    @foreach ($tasks as $task)
        <li>{{ $task -> title }}</li>
    @endforeach
    </ul>
@else
<div>There are NO tasks available</div>
@endif --}}

@forelse ($tasks as $task)
    <div><a href='{{ route('task.show', ['id' => $task -> id]) }}'>{{ $task -> title }}</a></div>
@empty
    <div>There are NO tasks available</div>
@endforelse