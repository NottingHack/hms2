@extends('layouts.app')

@section('pageTitle', 'Maintenance: ' . $tool->getDisplayName())

@section('content')
<div class="container">
  <div class="card mb-3">
    <div class="card-body">
      <h5 class="card-title">Add a maintenance log entry:</h5>
      <form method="POST" action="{{ route('tools.maintenance.add', $tool->getId()) }}">
        @csrf
        <div class="form-group">
          <label for="maintenanceDate">Maintenance Date</label>
          <input type="date" class="form-control" id="maintenanceDate" name="date" value="{{ old('date', date('Y-m-d')) }}" />
          <p class="help-text">
            <strong>{{ $errors->first('date') }}</strong>
          </p>
        </div>

        <div class="form-group">
          <label for="maintenanceComment">Maintenance Comment</label>
          <textarea class="form-control" id="maintenanceComment" name="comment">{{ old('comment', '') }}</textarea>
          <p class="help-text">
            <strong>{{ $errors->first('comment') }}</strong>
          </p>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Add Entry</button>
      </form>
    </div>
  </div>

  @forelse ($maintenance as $entry)
  @if ($loop->first)
  <h3>Recent Maintenance</h3>
  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th class="w-15">Date</th>
          <th class="w-20">Maintainer</th>
          <th>Comment</th>
        </tr>
      </thead>
      <tbody>
  @endif
        <tr>
          <td>
            {{ $entry->getDate()->format('Y-m-d') }}
          </td>
          <td>
            {{ $entry->getMaintainer()->getFullname() }}
          </td>
          <td>
            {!!  nl2br(e($entry->getComment())) !!}
          </td>
        </tr>
  @if ($loop->last)
      </tbody>
    </table>
  </div>

  <div class="pagination-links center">
    {{ $maintenance->links() }}
  </div>
  @endif
  @empty
  <div class="alert alert-light" role="alert">
    No maintenance has been logged yet. Get the record straight and be the first!
  </div>
  @endforelse
</div>
@endsection
