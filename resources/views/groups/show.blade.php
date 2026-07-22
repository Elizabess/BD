<h1>{{ $group->title }}</h1>

<p>Дата начала: {{ $group->start_from->format('Y-m-d') }}</p>
<p>Активна: {{ $group->is_active ? 'Да' : 'Нет' }}</p>

<a href="{{ route('groups.students.create', $group) }}">Добавить студента</a>

<h2>Студенты группы</h2>

<ul>
    @forelse($group->students as $student)
        <li>
            <a href="{{ route('groups.students.show', [$group, $student]) }}">
                {{ $student->surname }} {{ $student->name }}
            </a>
        </li>
    @empty
        <li>Студентов пока нет</li>
    @endforelse
</ul>

<a href="{{ route('groups.index') }}">Назад к списку групп</a>