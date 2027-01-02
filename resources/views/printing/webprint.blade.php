@extends('layouts.app')

@section('pageTitle', 'Web Print')

@section('content')
  <div class="container">
    <p>Printing from this form currently only supports PDF files.</p>

    <div class="card">
      <form method="POST" action="{{ route('printing.webPrint.submit') }}" enctype="multipart/form-data">
        @csrf
        <div class="card-header">
          PDF Upload
        </div>
        <div class="card-body">
          <p class="card-text">Choose a file from your device</p>

          <div class="form-group">
            <label for="printer" class="form-label">Printer</label>
            <select class="form-control" id="printer" name="printer">
              @foreach ($printers as $printer)
              @can('printers.' . $printer->getPermissionName() . '.print')
              <option value="{{ $printer->getPrinterId() }}" @if (old('printer', null) == $printer->getPrinterId()) selected @endif>{{ $printer->getPrinterName() }}</option>
              @endcan
              @endforeach
            </select>

            @if ($errors->has('printer'))
            <p class="help-text">
              <strong>{{ $errors->first('printer') }}</strong>
            </p>
            @endif
          </div>

          <div class="form-group">
            <div class="custom-file">
	      <input type="file" class="custom-file-input" id="pdfFile" name="pdf">
              <label class="custom-file-label" for="pdfFile">Choose PDF</label>
            </div>
            @if ($errors->has('pdf'))
            <p class="help-text">
              <strong>{{ $errors->first('pdf') }}</strong>
            </p>
            @endif
          </div>
        </div>

        <div class="card-footer">
	  <button type="submit" class="btn btn-primary"><i class="far fa-print fa-fw"></i> Print</button>
        </div>
      </form>
    </div>
  </div>
@endsection
