@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('tipos-prestamos.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i> Volver
    </a>
</div>

<div class="card" style="max-width:600px">
    <div class="card-header bg-warning">
        <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Editar Tipo de Préstamo</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('tipos-prestamos.update', $tiposPrestamo) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                       value="{{ old('nombre', $tiposPrestamo->nombre) }}" required>
                @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Interés (%) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="interes" class="form-control @error('interes') is-invalid @enderror"
                       value="{{ old('interes', $tiposPrestamo->interes) }}" required>
                @error('interes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Plazo (meses) <span class="text-danger">*</span></label>
                <input type="number" name="plazo_meses" class="form-control @error('plazo_meses') is-invalid @enderror"
                       value="{{ old('plazo_meses', $tiposPrestamo->plazo_meses) }}" required>
                @error('plazo_meses')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Descripción <span class="text-danger">*</span></label>
                <textarea name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror"
                          required>{{ old('descripcion', $tiposPrestamo->descripcion) }}</textarea>
                @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-warning w-100">
                <i class="bi bi-save me-1"></i> Actualizar
            </button>
        </form>
    </div>
</div>
@endsection