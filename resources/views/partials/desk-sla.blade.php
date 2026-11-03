@php
    use App\Support\Company;
    $deskVariant = $deskVariant ?? 'chip'; // chip | banner | inline
    $deskText = $deskText ?? Company::DESK_RESPONSE;
    $deskShort = Company::DESK_RESPONSE_SHORT;
@endphp
@if ($deskVariant === 'banner')
    <div class="desk-sla desk-sla--banner" role="note">
        <span class="desk-sla__icon" aria-hidden="true"><i class="fa-solid fa-bolt"></i></span>
        <div class="min-w-0">
            <p class="desk-sla__label">Desk promise</p>
            <p class="desk-sla__text">{{ $deskText }}</p>
        </div>
    </div>
@elseif ($deskVariant === 'inline')
    <p class="desk-sla desk-sla--inline">
        <i class="fa-solid fa-clock" aria-hidden="true"></i>
        <span>{{ $deskText }}</span>
    </p>
@else
    <div class="desk-sla desk-sla--chip" role="note">
        <i class="fa-solid fa-bolt" aria-hidden="true"></i>
        <span>{{ $deskShort }}</span>
    </div>
@endif
