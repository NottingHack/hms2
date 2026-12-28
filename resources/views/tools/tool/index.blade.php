@extends('layouts.app')

@section('pageTitle', 'Tools')

@section('content')
<div class="container">
  @content('tools.tool.index', 'main')
  <form class="custom-control custom-switch float-right" method="GET" action="{{ route('tools.index') }}">
    <input type="checkbox" class="custom-control-input" id="hiddenTools" name="includeHidden" value="true" {{ $includeHidden ? "checked" : "" }} onchange="this.form.submit()">
    <label class="custom-control-label" for="hiddenTools">Show hidden tools</label>
  </form>
  <p>
    To book a tool click on the <span class="text-primary"><i class="far fa-calendar-alt" aria-hidden="true"></i></span> or name.<br>
    Use of some tools is restricted and needs an induction first.
  </p>
  @foreach ($toolsByTeam as $teamName => $tools)
  @if ($loop->first)
  <div class="table-responsive no-more-tables">
    <table class="table table-hover">
      <thead>
        <tr>
          <th class="d-none d-md-table-cell">&nbsp;</th>
          <th>Tool</th>
          <th>Inducted</th>
          <th>Status</th>
          <th class="d-none d-md-table-cell">Cost</th>
          <th>Next booking</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
  @endif
  @foreach ($tools as $tool)
  @if ($loop->first && $teamName)
        <tr class="table-light">
          <th colspan="7"><a href="{{ route("teams.show", $teams[$teamName]->getId()) }}">{{ $teams[$teamName]->getDisplayName() }}</a></th>
        </tr>
  @endif
        <tr>
          <td class="d-none d-md-table-cell" style="width:25px"><a href="{{ route('tools.bookings.index', $tool->getId()) }}"><span class="text-primary"><i class="far fa-calendar-alt" aria-hidden="true"></i></span></a></td>
          <td data-title="Tool"><a href="{{ route('tools.bookings.index', $tool->getId()) }}"><span class="d-md-none" class="text-primary"><i class="far fa-calendar-alt" aria-hidden="true"></i>&nbsp;</span>{{ $tool->getDisplayName() }}</a></td>
          <td data-title="Inducted">
            @if ($tool->isRestricted())
            @can('tools.' . $tool->getPermissionName() . '.use')
            <span class="text-primary" title="You are inducted on this tool."><i class="far fa-check" aria-hidden="true"></i></span>
            @else
            <span class="text-primary" title="Request an induction to use this tool."><i class="far fa-times-circle" aria-hidden="true"></i></span>
            @endcan
            @else
            <span class="text-primary" title="No induction required."><i class="far fa-circle"aria-hidden="true"></i></span>
            @endif
          </td>
          <td data-title="Status">
            @if ($tool->isHidden())
            <span class="text-primary" title="This tool is hidden for general users."><i class="fa fa-eye-slash" aria-hidden="true"></i></span>
            @endif
            {{ $tool->getStatusString() }}
            @if ($tool->getStatus() == \HMS\Entities\Tools\ToolState::DISABLED && ! is_null($tool->getStatusText()))
            <br>{{ $tool->getStatusText() }}
            @endif
          </td>
          <td data-title="Cost per hour" class="d-none d-md-table-cell">@if ($tool->getPph()) @money($tool->getPph(), 'GBP')/hr @endif</td>
          <td data-title="Next booking">{{ $nextBookings[$tool->getId()] ? $nextBookings[$tool->getId()]->getStart()->format('jS F Y @ H:i') : "None" }}</td>
          <td data-title="Actions" class="actions">
            @if ($tool->getLink())
            <a class="btn btn-primary btn-sm mb-1" href="{{ $tool->getLink() }}" target="_blank" role="button"><i class="far fa-tools"></i> Tool Information</a>
            @endif
            @canany(['tools.edit', 'tools.maintainer.grant', 'tools.inductor.grant' , 'tools.' . $tool->getPermissionName() . '.inductor.grant', 'tools.' . $tool->getPermissionName() . '.induct'])
            <a class="btn btn-primary btn-sm mb-1" href="{{ route('tools.show', $tool->getId()) }}"><i class="far fa-eye" aria-hidden="true"></i> Details</a>
            @endcan
            @canany(['tools.edit', 'tools.' . $tool->getPermissionName() . '.maintain'])
            <a class="btn btn-secondary btn-sm mb-1" href="{{ route('tools.maintenance', $tool->getId()) }}"><i class="far fa-marker" aria-hidden="true"></i> Maintenance</a>
            @endcan
            @canany(['tools.maintainer.grant', 'tools.inductor.grant', 'tools.' . $tool->getPermissionName() . '.inductor.grant'])
            <div class="btn-group">
              <button type="button" class="btn btn-sm btn-warning mb-1 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Appoint</button>
              <div class="dropdown-menu">
                @can('tools.maintainer.grant')
                <tool-grant-modal :tool-id="{{ $tool->getId() }}" tool-name="{{ $tool->getDisplayName() }}" grant-type="{{ HMS\Tools\ToolManager::MAINTAINER }}" :dropdown="true"></tool-grant-modal>
                @endcan
                @if ($tool->isRestricted())
                @canany(['tools.inductor.grant' , 'tools.' . $tool->getPermissionName() . '.inductor.grant'])
                <tool-grant-modal :tool-id="{{ $tool->getId() }}" tool-name="{{ $tool->getDisplayName() }}" grant-type="{{ HMS\Tools\ToolManager::INDUCTOR }}" :dropdown="true"></tool-grant-modal>
                @endcan
                @endif
              </div>
            </div>
            @endcanany
            @if ($tool->isRestricted())
            @cannot('tools.' . $tool->getPermissionName() . '.use')
            <a class="btn btn-primary btn-sm mb-1" href="{{ Meta::get('induction_request_html') }}" target="_blank"><i class="far fa-graduation-cap"></i> Request an Induction</a>
            @endcannot
            @endif
          </td>
        </tr>
  @endforeach
  @if ($loop->last)
      </tbody>
    </table>
  </div>
  @endif
  @endforeach
</div>

@can('tools.create')
<br>
<div class="container">
  <a href="{{ route('tools.create') }}" class="btn btn-primary btn-block"><i class="fas fa-plus" aria-hidden="true"></i> Add new tool</a>
</div>
@endcan
@endsection
