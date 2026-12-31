@extends('layouts.app')

@section('pageTitle', 'CDR for ' . $extension->getExtension())

@section('content')
<div class="container">
  @forelse ($records as $record)
  @if ($loop->first)
  <p>The table below shows all inbound and outgoing calls for {{ $extension->getExtension() }}. Your most recent call is shown first.</p>
  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th class="w-1"></th>
          <th>Source</th>
          <th>Destination</th>
          <th>Initiated</th>
          <th>Answered</th>
          <th>Ended</th>
          <th>Disposition</th>
          <th>Total</th>
          <th>Active</th>
        </tr>
      </thead>
      <tbody>
  @endif
        <tr>
          <td class="w-5">
          @if ($record->getSource() == $extension->getExtension())
            <i class="fas fa-arrow-to-right"></i>
          @else
            <i class="fas fa-arrow-to-left"></i>
          @endif
          </td>
          <td>{{ $record->getSource() }}</td>
          <td>{{ $record->getDestination() }}</td>
          <td class="w-25">{{ $record->getStartDateTime() }}</td>
          <td class="w-25">{{ $record->getAnsweredDateTime() }}</td>
          <td class="w-25">{{ $record->getEndDateTime() }}</td>
          <td>{{ $record->getDisposition() }}</td>
          <td>{{ $record->getDurationSeconds() }}&nbsp;sec</td>
          <td>{{ $record->getBillableSeconds() }}&nbsp;sec</td>
        </tr>
  @if ($loop->last)
      </tbody>
    </table>
  </div>

  <div class="pagination-links center">
    {{ $records->links() }}
  </div>
  @endif
  @empty
  <div class="alert alert-light" role="alert">
    No one has called you yet. And you've not called anyone yet. Sad.
  </div>
  @endforelse

  @include ('phones.partials.logo')
</div>
@endsection
