@extends('layouts.app')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col">
      <h1>Welcome, {{ $user->getFirstName() }}</h1>
      <hr>
      @content('home', 'welcome')
    </div>
  </div>
  <div class="card-columns">
    @component('card.status', ['user' => $user, 'votingStatus' => $votingStatus])
    @endcomponent
    @component('card.proxy')
    @endcomponent
    @component('card.projects', ['user' => $user, 'projects' => $projects])
    @endcomponent
    @component('card.teams', ['user' => $user, 'teams' => $teams])
    @endcomponent
    @component('card.snackspace', ['user' => $user, 'snackspaceTransactions' => $snackspaceTransactions])
    @endcomponent
    @component('card.tools', ['user' => $user, 'bookings' => $bookings, 'toolIds' => $toolIds])
    @endcomponent
    @component('card.boxes', ['user' => $user, 'boxCount' => $boxCount])
    @endcomponent
    @component('card.commonTasks', ['user' => $user])
    @endcomponent
    @feature('forms')
    @component('card.forms', ['forms' => $forms, 'formResponseCounts' => $formResponseCounts])
    @endcomponent
    @endfeature
    @component('card.access', ['user' => $user])
    @endcomponent
    @if (null != config('services.stripe.key'))
    <donation-stripe-payment space-type="{{ ucfirst(config('branding.space_type')) }}"></donation-stripe-payment>
    @endif
  </div>
</div>
@endsection
