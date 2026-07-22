
<h1>Список учебных групп</h1>

<a href="{{ route('groups.create') }}">Создать новую группу</a>

<ul>
    @forelse($groups as $group)
        <li>
            <a href="{{ route('groups.show', $group) }}">
                {{ $group->title }} ({{ $group->start_from->format('Y-m-d') }})
            </a>
        </li>
    @empty
        <li>Групп пока нет</li>
    @endforelse
</ul>