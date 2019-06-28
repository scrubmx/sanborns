<h5 class="text-secondary mt-3">Historial de beneficios</h5>
<!--Valid benefits-->
@forelse($unexpiredBenefits as $validBenefit)
    <div class="row mb-3">
        <div class="col-12">
            <div class="account__benefits-container d-lg-flex align-items-center {{ !$loop->first ?: ' box-border--primary' }}">
                <div>
                    <img src="{{ $validBenefit->present()->featured_image }}" class="account--membership-image" alt="Imagen de beneficio">
                </div>
                <div>
                    <p class="mb-0">{{ $validBenefit->present()->title }}</p>
                </div>
                <div>
                    <span class="{{ $validBenefit->present()->category_id == 1 ? 'tag-primary' : 'tag-secondary' }}">{{ $validBenefit->present()->category }}</span>
                </div>
                <div>
                    <p class="mb-0">{{ $validBenefit->present()->valid_to }}</p>
                </div>
                <div class="text-center">
                    <a href="{{ route('benefit.download', $validBenefit) }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                        Descargar beneficio
                    </a>
                </div>
            </div>
        </div>
    </div>
@empty
@endforelse

<h5 class="text-secondary mt-3">Historial de experiencias</h5>
<!--Valid benefits-->
@foreach($unexpiredExperiences as $experience)
    <div class="row mb-3">
        <div class="col-12">
            <div class="account__benefits-container d-lg-flex align-items-center{{ !$loop->first ?: ' box-border--primary' }}">
                <div>
                    <img src="{{ $experience->present()->featured_image }}" class="account--membership-image" alt="Imagen de beneficio">
                </div>
                <div>
                    <p class="mb-0">{{ $experience->present()->title }}</p>
                </div>
                <div></div>
                <div>
                    <p class="mb-0">{{ $experience->present()->valid_to }}</p>
                </div>
                <div class="text-center">
                    <a href="{{ route('experience.download', $experience) }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">Descargar experiencia</a>
                </div>
            </div>
        </div>
    </div>
@endforeach

<h5 class="text-secondary mt-3">Historial de boletos</h5>
@if($newestTicket)
    <!--Upcoming event-->
    <div class="row mb-3">
        <div class="col-12">
            <div class="account__benefits-container d-lg-flex align-items-center box-border--primary">
                <div>
                    <img src="{{ $newestTicket->present()->featured_image }}" class="account--membership-image" alt="Imagen de boleto">
                </div>
                <div>
                    <p class="mb-0">{{ $newestTicket->present()->title }}</p>
                </div>
                <div>
                    <p class="mb-0">{{ $newestTicket->present()->venue }}</p>
                </div>
                <div>
                    <p class="mb-0">{{ $newestTicket->present()->event_date }}</p>
                </div>
                <div class="text-center">
                    <a href="{{ route('ticket.download', $newestTicket) }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                        Descargar boleto
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif

@forelse($upcomingTickets as $upcomingTicket)
    <!--Upcoming events-->
    <div class="row mb-3">
        <div class="col-12">
            <div class="account__benefits-container d-lg-flex align-items-center">
                <div>
                    <img src="{{ $upcomingTicket->present()->featured_image }}" class="account--membership-image" alt="Imagen de boleto">
                </div>
                <div>
                    <p class="mb-0">{{ $upcomingTicket->present()->title }}</p>
                </div>
                <div>
                    <p class="mb-0">{{ $upcomingTicket->present()->venue }}</p>
                </div>
                <div>
                    <p class="mb-0">{{ $upcomingTicket->present()->event_date }}</p>
                </div>
                <div class="text-center">
                    <a href="{{ route('ticket.download', $upcomingTicket) }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                        Descargar boleto
                    </a>
                </div>
            </div>
        </div>
    </div>
@empty
@endforelse

@forelse($pastTickets as $pastTicket)
    <div class="row mb-3">
        <div class="col-12">
            <div class="account__benefits-container d-lg-flex align-items-center">
                <div>
                    <img src="{{ $pastTicket->present()->featured_image }}" class="account--membership-image" alt="Imagen de boleto">
                </div>
                <div>
                    <p class="mb-0">{{ $pastTicket->present()->title }}</p>
                </div>
                <div>
                    <p class="mb-0">{{ $pastTicket->present()->venue }}</p>
                </div>
                <div>
                    <p class="mb-0">{{ $pastTicket->present()->event_date }}</p>
                </div>
                <div class="text-center">
                    <a href="{{ route('ticket.download', $pastTicket) }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                        Descargar boleto
                    </a>
                </div>
            </div>
        </div>
    </div>
@empty
@endforelse

<!--Valid experiences-->
<h5 class="text-secondary mt-3">Historial de experiencias</h5>
@forelse($unexpiredExperiences as $validExperience)
    <div class="row mb-3">
        <div class="col-12">
            <div class="account__benefits-container d-lg-flex align-items-center {{ !$loop->first ?: ' box-border--primary' }}">
                <div>
                    <img src="{{ $validExperience->present()->featured_image }}" class="account--membership-image" alt="Imagen de experiencia">
                </div>
                <div>
                    <p class="mb-0">{{ $validExperience->present()->title }}</p>
                </div>
                <div>
                    <p class="mb-0">{{ $validExperience->present()->venue }}</p>
                </div>
                <div>
                    <p class="mb-0">{{ $validExperience->present()->valid_to }}</p>
                </div>
                <div class="text-center">
                    <a href="{{ route('experience.download', $validExperience) }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">Descargar experiencia</a>
                </div>
            </div>
        </div>
    </div>
@empty
@endforelse

<h5 class="text-secondary mt-3">Historial de trivias</h5>
<!--Newest contest-->
@if($newestContest)
    <div class="row mb-3">
        <div class="col-12">
            <div class="account__benefits-container d-lg-flex align-items-center box-border--primary">
                <div>
                    <img src="{{ $newestContest->present()->thumbnail_image }}" class="account--membership-image" alt="Imagen de trivia">
                </div>
                <div>
                    <p class="mb-0">{{ $newestContest->present()->title }}</p>
                </div>
                <div>
                    <span class="text-capitalize {{ $newestContest->present()->category_id == 1 ? 'tag-primary' : 'tag-secondary' }}">{{ $newestContest->present()->category }}</span>
                </div>
                <div>
                    <p class="mb-0">{{ $newestContest->present()->closing_at }}</p>
                </div>
                <div class="text-center">
                    <a href="{{ route('contests.show', $newestContest) }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                        Ir a la trivia
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif

@forelse($upcomingContests as $upcomingContest)
    <div class="row mb-3">
        <div class="col-12">
            <div class="account__benefits-container d-lg-flex align-items-center">
                <div>
                    <img src="{{ $upcomingContest->present()->thumbnail_image }}" class="account--membership-image" alt="Imagen de trivia">
                </div>
                <div>
                    <p class="mb-0">{{ $upcomingContest->present()->title }}</p>
                </div>
                <div>
                    <span class="text-capitalize {{ $upcomingContest->present()->category_id == 1 ? 'tag-primary' : 'tag-secondary' }}">{{ $upcomingContest->present()->category }}</span>
                </div>
                <div>
                    <p class="mb-0">{{ $upcomingContest->present()->closing_at }}</p>
                </div>
                <div class="text-center">
                    <a href="{{ route('contests.show', $upcomingContest) }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                        Ir a la trivia
                    </a>
                </div>
            </div>
        </div>
    </div>
@empty
@endforelse

<!--Closed contests-->
@forelse($closedContests as $closedContest)
    <div class="row mb-3">
        <div class="col-12">
            <div class="account__benefits-container d-lg-flex align-items-center">
                <div>
                    <img src="{{ $closedContest->present()->thumbnail_image }}" class="account--membership-image" alt="Imagen de trivia">
                </div>
                <div>
                    <p class="mb-0">{{ $closedContest->present()->title }}</p>
                </div>
                <div>
                    <span class="text-capitalize {{ $closedContest->present()->category_id == 1 ? 'tag-primary' : 'tag-secondary' }}">
                        {{ $closedContest->present()->category }}
                    </span>
                </div>
                <div>
                    <p class="mb-0">{{ $closedContest->present()->closing_at }}</p>
                </div>
            </div>
        </div>
    </div>
@empty
@endforelse
