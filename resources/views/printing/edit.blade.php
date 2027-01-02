@extends('layouts.app')

@section('content')
@section('pageTitle', 'Edit ' . $printer->getPrinterName())

<div class="container">
@include('printing.partials.form')
</div>

@endsection
