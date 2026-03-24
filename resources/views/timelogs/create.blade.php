<div class="modal fade" id="logTimeModal{{ $task->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Log Time for: {{ $task->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('timelogs.store', $task->id) }}" method="POST">
                @csrf
                <input type="hidden" name="task_id" value="{{ $task->id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Minutes Spent</label>
                        <input type="number" name="minutes" class="form-control bg-light border-0 py-2 rounded-3"
                            placeholder="e.g., 60" required min="1">
                    </div>
                    <input type="hidden" name="logged_at" value="{{ old('logged_at', now()->format('Y-m-d')) }}">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Note</label>
                        <textarea name="note" class="form-control bg-light border-0 py-2 rounded-3" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success text-white px-4 rounded-3">Save Time</button>
                </div>
            </form>
        </div>
    </div>
</div>