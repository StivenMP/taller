@extends('layouts.app')
@section('title','Inicio')
@section('content')

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Nuevo Contacto</h2>
                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>revisa los campos</strong>
                    <ul class="mb-0">@foreach($errors->all() as $e)
                        <li>{{$e}}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <form method="post" action="">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>

                        <label class="form-label">Apellido</label>
                        <input type="text" name="apellido" class="form-control" value="{{ old('apellido') }}" required>

                        <label class="form-label">Gmail</label>
                        <input type="email" name="gmail" class="form-control" value="{{ old('gmail') }}" required>

                        <label class="form-label">Teléfono</label>
                        <input type="tel" name="telefono" class="form-control" value="{{ old('telefono') }}" required>

                        <label class="form-label">Ciudad</label>
                        <input type="text" name="ciudad" class="form-control" value="{{ old('ciudad') }}" required>   
                        
                        <div style="display: flex; justify-content: center; align-items: center; height: 100px;">
                        <button class="btn btn-primary">Enviar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection