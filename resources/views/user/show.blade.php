@extends('layouts.app')

@section('title', 'User Details')

@section('header')
    @vite(['resources/sass/bootstrap-table.scss', 'resources/js/bootstrap-table.js'])
@endsection

@section('content')

<div class="row">
    <div class="col-xl-3 col-md-4 col-sm-12 mb-12">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 fw-bold text-white">
                    <i class="fas fa-user"></i>&nbsp;{{ $user->first_name.' '.$user->last_name }}
                </h6>
            </div>
            <div class="card-body">

                <dl class="copyable">
                    <dt>VATSIM ID</dt>
                    <dd>
                        {{ $user->id }}
                        <button type="button" onclick="navigator.clipboard.writeText('{{ $user->id }}')"><i class="fas fa-copy"></i></button>
                        <a href="https://stats.vatsim.net/stats/{{ $user->id }}" target="_blank" title="VATSIM Stats" class="link-btn me-1"><i class="fas fa-chart-simple"></i></button></a>
                        @if($user->division == 'EUD' && Auth::user()->can('users.manage'))
                            <a href="https://core.vateud.net/manage/controller/{{ $user->id }}/view" target="_blank" title="VATEUD Core Profile" class="link-btn"><i class="fa-solid fa-earth-europe"></i></button></a>
                        @endif
                    </dd>

                    <dt>Name</dt>
                    <dd>{{ $user->first_name.' '.$user->last_name }}<button type="button" onclick="navigator.clipboard.writeText('{{ $user->first_name.' '.$user->last_name }}')"><i class="fas fa-copy"></i></button></dd>

                    <dt>Email</dt>
                    <dd class="separator pb-3">
                        @can('viewEmail', $user)
                            <a id="reveal-email-control" href="#reveal-email-modal" class="d-inline-flex align-items-center gap-2 text-muted" data-bs-toggle="modal" data-bs-target="#reveal-email-modal" aria-label="Reveal email address" title="Reveal email address">
                                <span id="user-email" class="font-monospace" aria-label="Email address hidden">••••••••••••</span>
                                <i class="fas fa-eye" aria-hidden="true"></i>
                            </a>
                        @else
                            <span id="user-email" class="font-monospace text-muted" aria-label="Email address hidden">••••••••••••</span>
                            <span class="badge bg-secondary ms-2"><i class="fas fa-lock"></i> Hidden</span>
                        @endcan
                    </dd>

                    <dt class="pt-2">ATC Rating</dt>
                    <dd>{{ $user->rating_short }}</dd>


                    @if(config('app.mode') == 'subdivision')
                        <dt>Sub/Division</dt>
                        <dd class="separator pb-3">{{ $user->division }} / {{ $user->subdivision }}</dd>
                    @else
                        <dt>Division</dt>
                        <dd class="separator pb-3">{{ $user->division }}</dd>
                    @endif

                    <dt class="pt-2">ATC Active</dt>
                    <dd>
                        @php $isAtcActive = $user->isAtcActive(); @endphp
                        <i class="fas fa-circle-{{ $isAtcActive ? 'check' : 'xmark' }} text-{{ $isAtcActive ? 'success' : 'danger' }}"></i> {{ ($totalHours >= 10) ? round($totalHours) : round($totalHours, 1) }} hours
                        @if(! $user->isInDivision() && $user->visitingEndorsements->contains('revoked', false))
                            <span class="badge bg-secondary">Visiting</span>
                        @endif
                    </dd>

                    <dt>ATC Hours</dt>
                    @foreach($areas as $area)
                        <dd class="mb-0">

                            @if(!Setting::get('atcActivityBasedOnTotalHours'))
                                @if($atcActivityHours[$area->id]["active"])
                                    <i class="far fa-circle-check text-success"></i>
                                @else
                                    <i class="far fa-circle-xmark text-danger"></i>
                                @endif
                            @endif

                            {{ $area->name }}: {{ ($atcActivityHours[$area->id]["hours"] >= 10) ? round($atcActivityHours[$area->id]["hours"]) : round($atcActivityHours[$area->id]["hours"], 1) }}h
                            {!! ($atcActivityHours[$area->id]["graced"]) ? '<i class="fas fa-person-praying" data-bs-toggle="tooltip" data-bs-placement="right" title="This controller is in grace period for '.Setting::get('atcActivityGracePeriod', 12).' months after completing their training"></i>' : '' !!}
                        </dd>
                    @endforeach

                    <div id="vatsim-data">
                        <dt class="pt-2">VATSIM Stats&nbsp;<a href="https://stats.vatsim.net/stats/{{ $user->id }}" target="_blank"><i class="fas fa-link"></i></a></dt>
                    </div>

                    <dd class="separator pb-3"></dd>

                    <dt class="pt-2">Last login</dt>
                    <dd>{{ $user->last_login->toEuropeanDateTime() }}</dd>

                    @can('users.manage')
                        <dt class="pt-2">Last activity</dt>
                        <dd>{{ isset($user->last_activity) ? $user->last_activity->toEuropeanDateTime() : 'N/A' }}</dd>
                    @endcan

                </dl>
            </div>
        </div>

        @can('viewAccess', $user)
            @livewire('user-roles', ['user' => $user])
        @endcan

        <div class="card shadow mb-4">
            <div class="card-header bg-primary py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 fw-bold text-white">
                    Mentoring
                </h6>
                <a href="{{ route('user.reports', $user->id) }}" class="btn btn-icon btn-light"><i class="fas fa-file"></i> See reports</a>
            </div>
            <div class="card-body {{ $user->teaches->count() == 0 ? '' : 'p-0' }}">

                @if($user->teaches->count() == 0)
                    <p class="mb-0">No registered students</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-leftpadded mb-0" width="100%" cellspacing="0">
                            <thead class="table-light">
                                <tr>
                                    <th data-sortable="true" data-filter-control="select">Teaches</th>
                                    <th data-sortable="true" data-filter-control="input">Expires</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->teaches as $training)
                                <tr>
                                    <td><a href="{{ route('user.show', $training->user->id) }}">{{ $training->user->name }}</a></td>
                                    <td>{{ Carbon\Carbon::parse($user->teaches->find($training->id)->pivot->expire_at)->toEuropeanDate() }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <div class="col-xl-9 col-md-8 col-sm-12 mb-12">
        <div class="row">
            <div class="col-xl-8 col-lg-12 col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold text-white">
                            Trainings
                        </h6>
                        @can('create', \App\Models\Training::class)
                            <a href="{{ route('training.create.id', $user->id) }}" class="btn btn-icon btn-light"><i class="fas fa-plus"></i> Add new training</a>
                        @endcan
                    </div>
                    <div class="card-body {{ $trainings->count() == 0 ? '' : 'p-0' }}">

                        @if($trainings->count() == 0)
                            <p class="mb-0">No registered trainings</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-leftpadded mb-0" width="100%" cellspacing="0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>State</th>
                                            <th>Level</th>
                                            <th>Area</th>
                                            <th>Type</th>
                                            <th>Applied</th>
                                            <th>Ended</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($trainings as $training)
                                        <tr>
                                            <td>
                                                <i class="{{ $training->status->icon() }} text-{{ $training->status->color() }}"></i>&ensp;<a href="/training/{{ $training->id }}">{{ $training->status->label() }}</a>{{ isset($training->paused_at) ? ' (PAUSED)' : '' }}
                                            </td>
                                            <td>
                                                @if ( is_iterable($ratings = $training->ratings->toArray()) )
                                                    @for( $i = 0; $i < sizeof($ratings); $i++ )
                                                        @if ( $i == (sizeof($ratings) - 1) )
                                                            {{ $ratings[$i]["name"] }}
                                                        @else
                                                            {{ $ratings[$i]["name"] . " + " }}
                                                        @endif
                                                    @endfor
                                                @else
                                                    {{ $ratings["name"] }}
                                                @endif
                                            </td>
                                            <td>
                                                {{ $training->area->name }}
                                            </td>
                                            <td>
                                                <i class="{{ $types[$training->type]["icon"] }}"></i>&ensp;{{ $types[$training->type]["text"] }}
                                            </td>
                                            <td>
                                                {{ $training->created_at->toEuropeanDate() }}
                                            </td>
                                            <td>
                                                @if ($training->closed_at != null)
                                                    {{ $training->closed_at->toEuropeanDate() }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-12 col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold text-white">
                            Division Exams
                        </h6>
                    </div>
                    <div class="card-body {{ $divisionExams->count() == 0 ? '' : 'p-0' }}">

                        @if($divisionExams->count() == 0)
                            <p class="mb-0">No division exam history</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-leftpadded mb-0" width="100%" cellspacing="0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Exam</th>
                                            <th>Created</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($divisionExams as $exam)
                                            <tr>
                                                <td>
                                                    {{ $exam['rating'] }}
                                                    @if($exam['category'] == 'reassignments')
                                                        (Retake)
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $exam['created_at'] }}
                                                </td>
                                                <td>
                                                    @if($exam['category'] == 'results')
                                                        @if($exam['passed'])
                                                            <i class="fas fa-circle-check text-success"></i>
                                                            Pass {{ $exam['score'] }}%
                                                        @else
                                                            <i class="fas fa-circle-xmark text-danger"></i>
                                                            Fail {{ $exam['score'] }}%
                                                        @endif
                                                    @else
                                                        <i class="fas fa-circle-half-stroke text-warning"></i>
                                                        Pending
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12 p-0">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 fw-bold text-white">
                        Endorsements
                    </h6>
                    @can('create', \App\Models\Endorsement::class)
                        <a href="{{ route('endorsements.create.id', $user->id) }}" class="btn btn-icon btn-light"><i class="fas fa-plus"></i> Add new endorsement</a>
                    @endcan
                </div>
                <div class="card-body d-flex flex-wrap gap-3">

                    @if($endorsements->count() == 0)
                        <p class="mb-0">No registered endorsements</p>
                    @endif

                    @foreach($endorsements as $endorsement)
                        <div class="card bg-light mb-3 endorsement-card" data-endorsement-id="{{ $endorsement['id'] }}">
                            <div class="card-header fw-bold">

                                @if($endorsement->revoked)
                                    <i class="fas fa-circle-xmark text-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Revoked"></i>
                                @elseif($endorsement->expired)
                                    <i class="fas fa-circle-minus text-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Expired"></i>
                                @else
                                    <i class="fas fa-circle-check text-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Active"></i>
                                @endif

                                {{ ucfirst(strtolower($endorsement->type)) }} Endorsement

                                @can('delete', [\App\Models\Endorsement::class, $endorsement])
                                    <a href="{{ route('endorsements.delete', $endorsement->id) }}" class="text-muted float-end hover-red" data-bs-toggle="tooltip" data-bs-placement="top" title="Revoke" onclick="return confirm('Are you sure you want to revoke this endorsement?')"><i class="fas fa-trash"></i></a>
                                @endcan

                                @if($endorsement->type == 'SOLO' && isset($endorsement->valid_to))
                                    @can('shorten', [\App\Models\Endorsement::class, $endorsement])
                                        <span class="flatpickr">
                                            <input type="text" style="width: 1px; height: 1px; visibility: hidden;" data-endorsement-id="{{ $endorsement['id'] }}" data-date="{{ $endorsement->valid_to->format('Y-m-d') }}" data-input>
                                            <a role="button" class="input-button text-muted float-end hover-red text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="Shorten expire date" data-toggle>
                                                <i class="fas fa-calendar-minus"></i>&nbsp;
                                            </a>
                                        </span>
                                    @endcan
                                @endif
                            </div>
                            <div class="card-body">
                                <table class="table-card">
                                    @if($endorsement->type == "FACILITY")
                                        <tr class="spacing">
                                            <th>Position</th>
                                            <td>{{ $endorsement->ratings->first()->endorsement_type }} {{ $endorsement->ratings->first()->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Issued</th>
                                            <td>{{ $endorsement->valid_from->toEuropeanDate() }}</td>
                                        </tr>
                                        <tr class="spacing">
                                            <th>Expire</th>
                                            <td>{{ isset($endorsement->valid_to) ? $endorsement->valid_to->toEuropeanDateTime() : 'Never' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Issued by</th>
                                            <td>{{ $endorsement->issuedBy?->name ?? 'System' }}</td>
                                        </tr>
                                        @if($endorsement->revoked)
                                            <tr>
                                                <th>Revoked by</th>
                                                <td>{{ $endorsement->revokedBy?->name ?? 'System' }}</td>
                                            </tr>
                                        @endif
                                    @elseif($endorsement->type == 'SOLO')
                                        <tr class="spacing">
                                            <th>Rating</th>
                                            <td>{{ implode(', ', $endorsement->positions->pluck('callsign')->toArray()) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Issued</th>
                                            <td>{{ $endorsement->valid_from->toEuropeanDate() }}</td>
                                        </tr>
                                        <tr class="spacing">
                                            <th>Expire</th>
                                            <td>{{ isset($endorsement->valid_to) ? $endorsement->valid_to->toEuropeanDateTime() : 'Never' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Issued by</th>
                                            <td>{{ $endorsement->issuedBy?->name ?? 'System' }}</td>
                                        </tr>
                                        @if($endorsement->revoked)
                                            <tr>
                                                <th>Revoked by</th>
                                                <td>{{ $endorsement->revokedBy?->name ?? 'System' }}</td>
                                            </tr>
                                        @endif
                                    @elseif($endorsement->type == \App\Models\VisitingEndorsement::TYPE)
                                        <tr>
                                            <th>Rating</th>
                                            <td>{{ $endorsement->ratings->first()->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Areas</th>
                                            <td>{{ implode(', ', $endorsement->areas->pluck('name')->toArray()) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Issued</th>
                                            <td>{{ $endorsement->valid_from->toEuropeanDate() }}</td>
                                        </tr>
                                        <tr class="spacing">
                                            <th>Expire</th>
                                            <td>{{ isset($endorsement->valid_to) ? $endorsement->valid_to->toEuropeanDateTime() : 'Never' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Issued by</th>
                                            <td>{{ $endorsement->issuedBy?->name ?? 'System' }}</td>
                                        </tr>
                                        @if($endorsement->revoked)
                                            <tr>
                                                <th>Revoked by</th>
                                                <td>{{ $endorsement->revokedBy?->name ?? 'System' }}</td>
                                            </tr>
                                        @endif
                                    @elseif($endorsement->type == "EXAMINER")
                                        <tr>
                                            <th>Examining</th>
                                            <td>{{ $endorsement->ratings->first()->name }}</td>
                                        </tr>
                                        <tr class="spacing">
                                            <th>Areas</th>
                                            <td>{{ implode(', ', $endorsement->areas->pluck('name')->toArray()) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Issued</th>
                                            <td>{{ $endorsement->valid_from->toEuropeanDate() }}</td>
                                        </tr>
                                        <tr class="spacing">
                                            <th>Expire</th>
                                            <td>{{ isset($endorsement->valid_to) ? $endorsement->valid_to->toEuropeanDateTime() : 'Never' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Issued by</th>
                                            <td>{{ $endorsement->issuedBy?->name ?? 'System' }}</td>
                                        </tr>
                                        @if($endorsement->revoked)
                                            <tr>
                                                <th>Revoked by</th>
                                                <td>{{ $endorsement->revokedBy?->name ?? 'System' }}</td>
                                            </tr>
                                        @endif
                                    @endif
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8 col-lg-12 col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold text-white">
                            Activity
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="ratio ratio-21x9">
                            <canvas id="activityChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-12 col-md-12">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold text-white">
                            Recent Connections
                        </h6>
                    </div>
                    <div class="card-body {{ $recentAtcSessions->count() == 0 ? '' : 'p-0' }}">

                        @if($recentAtcSessions->count() == 0)
                            <p class="mb-0">No recent ATC sessions</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-leftpadded mb-0" width="100%" cellspacing="0">
                                    <thead class="table-light">
                                        <tr>
                                            <th data-sortable="true">Callsign</th>
                                            <th data-sortable="true">Date</th>
                                            <th data-sortable="true">Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentAtcSessions as $session)
                                        <tr>
                                            <td>{{ $session['callsign'] }}</td>
                                            <td>{{ isset($session['start']) ? Carbon\Carbon::parse($session['start'])->toEuropeanDateTime() : '—' }}</td>
                                            <td>{{ $session['duration'] ?? '—' }}</td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="3" class="text-center">
                                                <a href="https://stats.vatsim.net/stats/{{ $user->id }}" target="_blank" rel="noopener noreferrer">View additional sessions</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@can('viewEmail', $user)
    <div class="modal fade" id="reveal-email-modal" tabindex="-1" aria-labelledby="reveal-email-modal-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="reveal-email-form" action="{{ route('user.email.reveal', $user) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="reveal-email-modal-label">Reveal email address</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted">This access will be logged. Briefly explain why you need to view {{ $user->name }}'s email address.</p>
                        <label for="email-access-reason" class="form-label">Reason</label>
                        <textarea id="email-access-reason" name="reason" class="form-control" rows="3" minlength="3" maxlength="500" required></textarea>
                        <div id="reveal-email-error" class="invalid-feedback"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-eye"></i> Reveal and log access</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan

@endsection

@section('js')

    @can('viewEmail', $user)
        <script>
            document.getElementById('reveal-email-form').addEventListener('submit', async function (event) {
                event.preventDefault();

                const form = event.currentTarget;
                const reason = form.querySelector('[name="reason"]');
                const error = document.getElementById('reveal-email-error');
                const submit = form.querySelector('[type="submit"]');

                reason.classList.remove('is-invalid');
                submit.disabled = true;

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value,
                        },
                        body: new FormData(form),
                    });
                    const data = await response.json();

                    if (! response.ok) {
                        throw new Error(data.errors?.reason?.[0] ?? 'The email address could not be revealed.');
                    }

                    const email = document.getElementById('user-email');
                    email.textContent = data.email;
                    email.classList.remove('text-muted');
                    email.setAttribute('aria-label', 'Email address revealed');
                    document.getElementById('reveal-email-control').replaceWith(email);

                    const copy = document.createElement('button');
                    copy.type = 'button';
                    copy.className = 'btn btn-sm btn-link';
                    copy.title = 'Copy email address';
                    copy.innerHTML = '<i class="fas fa-copy"></i>';
                    copy.addEventListener('click', () => navigator.clipboard.writeText(data.email));
                    email.after(copy);

                    form.reset();
                    bootstrap.Modal.getInstance(document.getElementById('reveal-email-modal')).hide();
                } catch (exception) {
                    error.textContent = exception.message;
                    reason.classList.add('is-invalid');
                } finally {
                    submit.disabled = false;
                }
            });
        </script>
    @endcan

    <!-- Flatpickr -->
    @include('scripts.tooltips')
    @vite(['resources/js/flatpickr.js', 'resources/sass/flatpickr.scss', 'resources/js/chart.js'])
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll('.flatpickr').flatpickr({ disableMobile: true, minDate: "{!! date('Y-m-d') !!}", dateFormat: "Y-m-d", locale: {firstDayOfWeek: 1 }, wrap: true, altInputClass: "hide",
                onChange: function(selectedDates, dateStr, instance) {
                    if(confirm('Are you sure you want to shorten this endorsement expire date to '+dateStr+'? Student will be notified by e-mail.')){
                        window.location.replace("/endorsements/shorten/"+instance.input.dataset.endorsementId+"/"+dateStr);
                    }
                },
                onReady: function(dateObj, dateStr, instance){ instance.config.maxDate = instance.input.dataset.date }
            });
        });
    </script>

    <!-- VATSIM Data Fetch -->
    <script>
        fetch("{{ route('user.vatsimhours') }}?cid={{ $user->id }}")
            .then(response => response.json())
            .then(data => {
                var vatsimHours = document.getElementById("vatsim-data");

                if (data.data) {
                    for (let key in data.data) {
                        if (key === "pilot") {
                            vatsimHours.innerHTML += "<dd class='mb-0'>Pilot: " + Math.round(data.data[key]) + "h</dd>"
                        } else if (key !== "id" && key !== "pilot" && key !== "atc" && data.data[key] > 0) {
                            vatsimHours.innerHTML += "<dd class='mb-0'>" + key.toUpperCase() + ": " + Math.round(data.data[key]) + "h</dd>"
                        }
                    }
                } else {
                    vatsimHours.innerHTML = vatsimHours.innerHTML + "<dd>No Data</dd>"
                }
            })
            .catch(error => {
                console.error(error);
                alert('An error occurred while fetching VATSIM hours data.');
            });
    </script>

    <!-- Activity chart -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const chartElement = document.getElementById('activityChart');
            if (!chartElement) return;

            // Calculate date range (11 months ago to now)
            const fromDate = new Date();
            fromDate.setMonth(fromDate.getMonth() - 11);
            fromDate.setHours(0, 0, 0, 0);

            const toDate = new Date();
            toDate.setHours(23, 59, 59, 999);

            const apiUrl = "{{ route('user.statistics.sessions', $user) }}?from="
                + encodeURIComponent(fromDate.toISOString())
                + "&to="
                + encodeURIComponent(toDate.toISOString());

            fetch(apiUrl)
                .then(response => {
                    if (!response.ok) {
                        return response.json()
                            .then(data => {
                                // API returned an error (e.g., StatisticsApiException)
                                throw new Error(data.error || `HTTP ${response.status}`);
                            })
                            .catch(() => Promise.reject(new Error(`HTTP ${response.status}`)));
                    }
                    return response.json();
                })
                .then(data => {
                    // Check if response contains an error (from StatisticsApiException)
                    if (data.error) {
                        throw new Error(data.error);
                    }

                    // Handle empty response - user has no ATC sessions
                    if (!Array.isArray(data) || data.length === 0) {
                        chartElement.closest('.card-body').innerHTML = '<p class="mb-0">No ATC activity data available</p>';
                        return;
                    }

                    // Process sessions and calculate hours
                    const sessions = data.map(session => {
                        const logonTime = new Date(session.logontime * 1000);
                        const logoffTime = new Date(session.logofftime * 1000);
                        // Calculate hours: difference is in milliseconds, convert to hours
                        const hours = Number(((logoffTime - logonTime) / 3_600_000).toFixed(1));

                        return {
                            ...session,
                            logontime: logonTime,
                            logofftime: logoffTime,
                            hours: hours,
                        };
                    });

                    // Initialize activity object with last 12 months (include year to avoid cross-year collisions)
                    const activity = {};
                    const now = new Date();
                    for (let i = 11; i >= 0; i--) {
                        const monthDate = new Date(now.getFullYear(), now.getMonth() - i, 1);
                        const monthKey = monthDate.toLocaleString('default', { month: 'short', year: 'numeric' });
                        activity[monthKey] = 0;
                    }

                    // Aggregate hours by month
                    sessions.forEach(session => {
                        const monthKey = session.logontime.toLocaleString('default', { month: 'short', year: 'numeric' });
                        if (activity[monthKey] !== undefined) {
                            activity[monthKey] += session.hours;
                        }
                    });

                    // Create chart
                    new Chart(chartElement, {
                        type: 'bar',
                        data: {
                            labels: Object.keys(activity),
                            datasets: [{
                                label: 'Hours online',
                                data: Object.values(activity),
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: 'rgb(54, 162, 235)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                        },
                    });
                })
                .catch(error => {
                    console.error('Statistics API error:', error);
                    chartElement.closest('.card-body').innerHTML = '<p class="mb-0 text-danger">Failed to load activity data</p>';
                });
        });
    </script>

@endsection
