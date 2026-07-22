<h1>Добавить студента в группу {{ $group->title }}</h1>

<form method="POST" action="{{ route('groups.students.store', $group) }}">
    @csrf

    <label>
        Фамилия:
        <input type="text" name="surname" value="{{ old('surname') }}">
    </label>
    <br>

    <label>
        Имя:
        <input type="text" name="name" value="{{ old('name') }}">
    </label>
    <br>

    <button type="submit">Сохранить</button>
</form>

<a href="{{ route('groups.show', $group) }}">Назад к группе</a>