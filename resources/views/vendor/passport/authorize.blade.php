@extends('layouts.app')

@section('pageTitle', 'Authorization')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
            Authorization Request
        </div>
        <div class="card-body">
          <!-- Introduction -->
          <p><strong v-pre>{{ $client->name }}</strong> is requesting permission to access your account.</p>

          <!-- Scope List -->
          @if (count($scopes) > 0)
            <div class="mt-3">
              <p><strong>This application will be able to:</strong></p>

              <ul>
                @foreach ($scopes as $scope)
                  <li v-pre>{{ $scope->description }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <div class="d-flex justify-content-center mt-4">
            <!-- Authorize Button -->
            <form method="post" action="{{ route('passport.authorizations.approve') }}" class="mr-3">
                @csrf

              <input type="hidden" name="state" value="{{ $request->state }}">
              <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
              <input type="hidden" name="auth_token" value="{{ $authToken }}">
              <button type="submit" class="btn btn-success px-4">Authorize</button>
            </form>

            <!-- Cancel Button -->
            <form method="post" action="{{ route('passport.authorizations.deny') }}">
              @csrf
              @method('DELETE')

              <input type="hidden" name="state" value="{{ $request->state }}">
              <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
              <input type="hidden" name="auth_token" value="{{ $authToken }}">
              <button class="btn btn-danger px-4">Cancel</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

