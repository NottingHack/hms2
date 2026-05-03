@extends('layouts.app')

@section('pageTitle', 'Print Jobs')

@section('content')
  <div class="container">

    <h4>Job History</h4>
    <p>Here's all of your previous jobs - for billing information see the Snackspace tab.</p>
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>Job Name</th>
          <th>Printer</th>
          <th>A4 BW</th>
          <th>A4 Colour</th>
          <th>A3 BW</th>
          <th>A3 Colour</th>
          <th>Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($printerJobs as $printerJob)
        <tr>
          <td data-title="Name">
            {{ $printerJob->getJobName() }}
          </td>
          <td data-title="Printer">
            {{ $printerJob->getPrinter()->getPrinterName() }}
          </td>
          <td>
            {{ $printerJob->getPagesA4Black() }}
          </td>
          <td>
            {{ $printerJob->getPagesA4Colour() }}
          </td>
          <td>
            {{ $printerJob->getPagesA3Black() }}
          </td>
          <td>
            {{ $printerJob->getPagesA3Colour() }}
          </td>
          <td data-title="Date">
            {{ $printerJob->getCreatedAt() }}
          </td>
          <td data-title="Status">
            {{ $printerJob->getStatusString() }}
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <div classs="pagination-links">
      {{ $printerJobs->links() }}
    </div>
  </div>
@endsection
