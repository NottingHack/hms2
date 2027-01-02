<form method="POST" action="{{ $printer->getPrinterId() ? route('printing.editPrinter.submit', $printer->getPrinterId()) : route('printing.addPrinter.submit') }}">
  @csrf
  <div class="form-group">
    <label for="printerName">Printer Name</label>
    <input type="text" class="form-control" id="printerName" name="printerName" value="{{ old('printerName', $printer->getPrinterName()) }}" />
    <p class="help-text">
      <strong>{{ $errors->first('printerName') }}</strong>
    </p>
  </div>

  <div class="form-group">
    <label for="ippUri" class="form-label">Target IPP Printer</label>
    <input class="form-control" id="ippUri" type="text" name="ippUri" value="{{ old('ippUri', $printer->getIppUri()) }}" required>
    @if ($errors->has('ippUri'))
      <p class="help-text">
        <strong>{{ $errors->first('ippUri') }}</strong>
      </p>
    @endif
  </div>

  <div class="form row">
    <div class="form-group col">
      <label for="costA4Black">Pence per A4 Black/White impression</label>
      <input type="number" class="form-control" id="costA4Black " name="costA4Black" value="{{ old('costA4Black', $printer->getCostA4Black()) }}" />
      <p class="help-text">
	<strong>{{ $errors->first('costA4Black') }}</strong>
      </p>
    </div>

    <div class="form-group col">
      <label for="costA4Colour">Pence per A4 Colour impression</label>
      <input type="number" class="form-control" id="costA4Colour " name="costA4Colour" value="{{ old('costA4Colour', $printer->getCostA4Colour()) }}" />
      <p class="help-text">
        <strong>{{ $errors->first('costA4Colour') }}</strong>
      </p>
    </div>
  </div>

  <div class="form row">
    <div class="form-group col">
      <label for="costA3Black">Pence per A3 Black/White impression</label>
      <input type="number" class="form-control" id="costA3Black " name="costA3Black" value="{{ old('costA3Black', $printer->getCostA3Black()) }}" />
      <p class="help-text">
	<strong>{{ $errors->first('costA3Black') }}</strong>
      </p>
    </div>

    <div class="form-group col">
      <label for="costA3Colour">Pence per A3 Colour impression</label>
      <input type="number" class="form-control" id="costA3Colour " name="costA3Colour" value="{{ old('costA3Colour', $printer->getCostA3Colour()) }}" />
      <p class="help-text">
        <strong>{{ $errors->first('costA3Colour') }}</strong>
      </p>
    </div>
  </div>


  <div class="form-group">
    <label for="permissionName">Permission Name:</label>
    <input type="text" class="form-control" id="permissionName" name="permissionName" value="{{ old('permissionName', $printer->getPermissionName()) }}" @if ($printer->getPermissionName()) disabled @endif />
    <p class="help-text">
      <strong>{{ $errors->first('permissionName') }}</strong>
    </p>
    <small class="form-text text-muted">
      This should be a short name for the printer, without any special characters. This cannot be changed later.
    </small>
  </div>

  <div class="form-group">
    <label for="printRoles">Roles able to print:</label>
    <select class="js-permission-select custom-select" style="width: 100%" id="printRoles" name="printRoles[]" multiple="multiple">
      @foreach ($roles as $role)
        <option value="{{ $role->getName() }}" {{ $role->getPermissions()->contains($canPrint) ? 'selected="selected"' : '' }}>
          {{ $role->getDisplayName() }}
        </option>
      @endforeach
    </select>
    <small class="form-text text-muted">
      They must also have the <strong>printers.print</strong> role.
    </small>
  </div>

  <button type="submit" class="btn btn-primary mt-3">
    @if ($printer->getPrinterid())
    Update
    @else
    Create
    @endif
  </button>
</form>
