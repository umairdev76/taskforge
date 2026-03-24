@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('projects.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left me-2"></i>Back to Projects
    </a>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
    <div>
        <h2 class="fw-bold mb-1">{{ ucfirst($project->name) }}</h2>
        <span>
            Status:
            <p class="badge bg-success-subtle text-success px-3 py-2 rounded-pill mb-2">{{ $project->status }}</p>
        </span>
    </div>
    <div class="d-flex align-items-center gap-2">
        @can('archive',$project)
        @if (!$project->archived_at)
        <form action="{{ route('projects.archive', $project->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit"
                class="btn btn-outline-warning"
                onclick="return confirm('Archive this project?')">
                <i class="bi bi-archive me-1"></i> Archive
            </button>
        </form>
        @else
        <span class="badge bg-secondary">Archived</span>
        @endif
        @endcan
    </div>
</div>

@if ($errors->any())
<div class="alert alert-danger">
    <strong><i class="fa-solid fa-triangle-exclamation me-2"></i>Oops! Please fix the following errors:</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<!-- member -->
<div class="members-section mb-4 border rounded-4 p-3 bg-white shadow-sm">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <h4 class="mb-0">Members</h4>
        <span id="memberSaveState" class="small text-muted"></span>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Assigned avatars -->
        <div id="membersAvatars" class="d-flex align-items-center flex-wrap gap-1"></div>

        @can('assignMember', $project)
        @if (!$employees->isEmpty() && !$project->archived_at)
        <!-- Plus + dropdown -->
        <div class="mp-anchor" id="mpAnchor">
            <button type="button" class="mp-plus" id="mpToggle" title="Add member">
                <i class="bi bi-plus-lg"></i>
            </button>

            <div id="mpDropdown">
                <div class="mp-search">
                    <input type="text" id="mpSearch" placeholder="Search member…" autocomplete="off">
                </div>
                <div class="mp-list" id="mpList"></div>
            </div>
        </div>
        @endif
        @endcan
    </div>

    @if ($employees->isEmpty())
    <p class="text-muted mb-0 mt-2">No employee users available to assign.</p>
    @elseif ($project->archived_at)
    <p class="text-muted mb-0 mt-2">Project is archived. Members cannot be changed.</p>
    @else
    @cannot('assignMember', $project)
    <p class="text-muted mb-0 mt-2">You don't have permission to change project members.</p>
    @endcannot
    @endif
</div>
<!-- ───────────── /Members ───────────── -->

<!-- Task List -->
<div class="d-flex justify-content-between align-items-center">
    <h4 class="mt-4 mb-3">Tasks</h4>
    @can('create', [App\Models\Task::class, $project])
    @if (!$project->archived_at)
    <a href="{{ route('tasks.create', $project->id) }}" class="btn btn-primary-custom text-white px-4">
        <i class="bi bi-plus-lg me-1"></i> New Task
    </a>
    @else
    <span class="badge bg-secondary">Archived</span>
    @endif
    @endcan
</div>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>Title</th>
            <th>Status</th>
            <th>Due Date</th>
            <th>Total Minutes</th>
            <th class="text-end">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($project->tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>
                @switch($task->status)
                @case('todo')
                <span style="background:#3B82F6;color:white;padding:3px 10px;border-radius:999px;font-size:12px;">Todo</span>
                @break
                @case('in_progress')
                <span style="background:#F97316;color:white;padding:3px 10px;border-radius:999px;font-size:12px;">In Progress</span>
                @break
                @case('done')
                <span style="background:#22C55E;color:white;padding:3px 10px;border-radius:999px;font-size:12px;">Done</span>
                @break
                @endswitch
            </td>
            <td>{{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</td>
            <td>{{ $task->time_logs_sum_minutes ?? 0 }}</td>
            <td class="text-end">
                @can('update',$task)
                <a href="{{ route('tasks.edit',$task->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil me-2"></i>
                </a>
                @endcan
                <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-sm btn-outline-secondary" title="View">
                    <i class="bi bi-eye"></i>
                </a>
                @can('delete',$task)
                <form action="{{ route('tasks.destroy', $task->id) }}"
                    method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="btn btn-sm btn-outline-danger"
                        title="Delete"
                        onclick="return confirm('Are you sure you want to delete this task?')">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
                @endcan
                @php
                $isDone = $task->status === 'done';
                @endphp
                <form action="{{ route('tasks.complete', $task->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        @disabled($isDone)
                        class="btn btn-sm rounded-circle {{ $isDone ? 'btn-success opacity-50' : 'btn-outline-success' }}"
                        @if(!$isDone) onclick="return confirm('Mark this task as finished?')" @endif
                        title="{{ $isDone ? 'Task Completed' : 'Mark as Complete' }}">
                        <i class="bi {{ $isDone ? 'bi-check-all' : 'bi-check-lg' }}"></i>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach

        @if ($project->tasks->isEmpty())
        <tr>
            <td colspan="4" class="text-center py-5 text-muted">
                <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i>
                No tasks found.
            </td>
        </tr>
        @endif
    </tbody>
</table>

@push('scripts')
<script>
    (() => {
        /* ── Data from Laravel (same as before) ── */
        const employees = {!! json_encode($employees->map(fn($u) => ['id' => $u->id, 'name' => $u->name, 'email' => $u->email])->values()) !!};
        const selectedIds = new Set({!! json_encode($project->users->pluck('id')->values()) !!});
        const canAssign = {!! json_encode(auth()->user()?->can('assignMember', $project)) !!};
        const saveUrl = {!! json_encode(route('projects.assign-member', $project->id)) !!};
        const csrfToken = {!! json_encode(csrf_token()) !!};
        const stateEl = document.getElementById('memberSaveState');
        const avatarsEl = document.getElementById('membersAvatars');
        const mpToggle = document.getElementById('mpToggle');
        const mpDropdown = document.getElementById('mpDropdown');
        const mpSearch = document.getElementById('mpSearch');
        const mpList = document.getElementById('mpList');

        let saveInFlight = false;

        /* ── Helpers ── */
        const COLOURS = ['#6366f1', '#8b5cf6', '#ec4899', '#f59e0b', '#10b981', '#3b82f6', '#ef4444'];
        const colourFor = id => COLOURS[id % COLOURS.length];

        function initials(name) {
            return (name || '').trim().split(/\s+/).slice(0, 2)
                .map(w => w.charAt(0).toUpperCase()).join('') || '?';
        }

        /* ── Render avatar strip (top area) ── */
        function renderAvatars() {
            avatarsEl.innerHTML = '';

            if (selectedIds.size === 0) {
                avatarsEl.innerHTML = '<span class="text-muted small">No members assigned yet.</span>';
                return;
            }

            employees.filter(e => selectedIds.has(e.id)).forEach(emp => {
                const chip = document.createElement('div');
                chip.className = 'av-chip';
                chip.title = emp.name;

                const circle = document.createElement('div');
                circle.className = 'av-circle';
                circle.style.background = colourFor(emp.id);
                circle.textContent = initials(emp.name);

                const tip = document.createElement('span');
                tip.className = 'av-tip';
                tip.textContent = emp.name;

                chip.appendChild(circle);
                chip.appendChild(tip);

                /* click on avatar = remove member */
                if (canAssign) {
                    chip.addEventListener('click', () => toggleMember(emp.id));
                }
                avatarsEl.appendChild(chip);
            });
        }

        /* ── Render dropdown list ── */
        function renderList(query = '') {
            mpList.innerHTML = '';
            const q = query.trim().toLowerCase();
            const filtered = employees.filter(e =>
                e.name.toLowerCase().includes(q) || (e.email || '').toLowerCase().includes(q)
            );

            if (!filtered.length) {
                mpList.innerHTML = '<div class="mp-empty">No members found</div>';
                return;
            }

            filtered.forEach(emp => {
                const row = document.createElement('div');
                row.className = 'mp-row' + (selectedIds.has(emp.id) ? ' active' : '');
                row.dataset.id = emp.id;

                /* avatar */
                const av = document.createElement('div');
                av.className = 'mp-av';
                av.style.background = colourFor(emp.id);
                av.textContent = initials(emp.name);

                /* name */
                const name = document.createElement('span');
                name.className = 'mp-row-name';
                name.textContent = emp.name;

                /* tick */
                const tick = document.createElement('div');
                tick.className = 'mp-tick';
                tick.innerHTML = '<i class="bi bi-check"></i>';

                row.append(av, name, tick);
                if (canAssign) {
                    row.addEventListener('click', () => toggleMember(emp.id));
                }
                mpList.appendChild(row);
            });
        }

        /* ── Toggle assign/unassign (same logic as before) ── */
        async function toggleMember(id) {
            const wasSelected = selectedIds.has(id);
            if (wasSelected) {
                selectedIds.delete(id);
            } else {
                selectedIds.add(id);
            }

            renderAvatars();
            renderList(mpSearch ? mpSearch.value : '');
            await syncMembers(wasSelected, id);
        }

        /* ── AJAX sync (exactly same as before) ── */
        async function syncMembers(wasSelected, changedId) {
            if (!canAssign) {
                return;
            }
            saveInFlight = true;
            stateEl.dataset.error = '0';
            stateEl.textContent = 'Saving…';

            try {
                const response = await fetch(saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        user_ids: Array.from(selectedIds)
                    })
                });

                if (!response.ok) throw new Error('Save failed');

                const data = await response.json();
                if (Array.isArray(data.member_ids)) {
                    selectedIds.clear();
                    data.member_ids.forEach(id => selectedIds.add(Number(id)));
                }

                stateEl.textContent = 'Saved ✓';
                setTimeout(() => {
                    stateEl.textContent = '';
                }, 1200);
            } catch {
                stateEl.dataset.error = '1';
                stateEl.textContent = 'Could not save';

                /* rollback on error */
                if (wasSelected) {
                    selectedIds.add(changedId);
                } else {
                    selectedIds.delete(changedId);
                }
                renderAvatars();
                renderList(mpSearch ? mpSearch.value : '');
            } finally {
                saveInFlight = false;
            }
        }

        /* ── Dropdown open/close ── */
        if (mpToggle && canAssign) {
            mpToggle.addEventListener('click', e => {
                e.stopPropagation();
                const opening = !mpDropdown.classList.contains('show');
                mpDropdown.classList.toggle('show', opening);
                if (opening) {
                    mpSearch.value = '';
                    renderList();
                    setTimeout(() => mpSearch.focus(), 50);
                }
            });

            document.addEventListener('click', e => {
                if (!document.getElementById('mpAnchor').contains(e.target)) {
                    mpDropdown.classList.remove('show');
                }
            });

            mpSearch.addEventListener('input', e => renderList(e.target.value));
        }

        /* ── Init ── */
        renderAvatars();
    })();
</script>
@endpush

@endsection
