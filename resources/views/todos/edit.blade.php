<h3>Edit Todo</h3>

<form method="POST" action="{{ route('todos.update',$todo) }}">
    @csrf @method('PUT')

    <input name="title" value="{{ $todo->title }}">
    <select name="priority">
        @foreach(['low','medium','high'] as $p)
            <option value="{{ $p }}" @selected($todo->priority==$p)>{{ $p }}</option>
        @endforeach
    </select>
    <input type="date" name="due_date" value="{{ optional($todo->due_date)->format('Y-m-d') }}">
    <button>Update</button>
</form>
