<h1>{{ $student->surname }} {{ $student->name }}</h1>

<p>Группа: {{ $group->title }}</p>

<a href="{{ route('groups.show', $group) }}">Назад к группе</a>
<a href="{{ route('groups.index') }}">К списку групп</a>