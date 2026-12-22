<div class="modal fade" id="completePartialTraining" tabindex="-1" aria-labelledby="completePartialTrainingLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="completePartialTrainingLabel">Complete partial training</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" x-data="{ selected: {{ $completableParts->first()->id }} }">
                @if($completableParts->count() > 1)
                    <fieldset class="mb-3">
                        <legend class="fs-6">Which part do you want to complete?</legend>
                        @foreach($completableParts as $part)
                            <label class="form-check">
                                <input class="form-check-input" type="radio" name="part" value="{{ $part->id }}" x-model.number="selected">
                                {{ $part->name }}
                                @if($part->vatsim_rating === null)
                                    <span class="text-muted">({{ $part->endorsement_type }} endorsement)</span>
                                @endif
                            </label>
                        @endforeach
                    </fieldset>
                @endif

                @foreach($completableParts as $part)
                    <form x-cloak x-show="selected === {{ $part->id }}" action="{{ route('training.action.completepart', [$training, $part]) }}" method="POST">
                        @csrf
                        <div class="alert alert-primary">
                            @if($part->vatsim_rating === null)
                                This grants the <b>{{ $part->name }}</b> endorsement.
                            @else
                                Sign off the <b>{{ $part->name }}</b> part of this training.
                            @endif
                        </div>
                        <p>The training stays open for {{ $outstandingRatings->where('id', '!=', $part->id)->pluck('name')->implode(', ') }}.</p>
                        <p>Eligible students are marked active for {{ $training->area->name }}.</p>
                        @if($part->vatsim_rating !== null && ! $upgradeRequestedForPart)
                            <div class="alert alert-warning mb-0">
                                No rating upgrade request found for {{ $part->name }}. Request the upgrade first, or complete it anyway if it was requested outside Control Center.
                            </div>
                        @endif
                        <div class="modal-footer border-top-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Complete {{ $part->name }}</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
</div>
