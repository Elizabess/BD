<h1>Создать новую группу</h1>

<form method="POST" action="{{ route('groups.store') }}">
    @csrf

    <label>
        Название группы:
        <input type="text" name="title" value="{{ old('title') }}">
    </label>
    <br>

    <label>
        Дата начала обучения:
        <input type="date" name="start_from" value="{{ old('start_from') }}">
    </label>
    <br>

    <label>
        Активна:
        <select name="is_active">
            <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Да</option>
            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Нет</option>
        </select>
    </label>
    <br>

    <button type="submit">Сохранить</button>
</form>

<a href="{{ route('groups.index') }}">Назад к списку групп</a>