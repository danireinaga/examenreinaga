@extends('adminlte::page')

@section('content')
<form action="{{ route('admin.medico.store') }}" method="POST">
@csrf

 <div class="col-md-6 col-sm-6 col-12">
    <div class="info-box">
      <span class="info-box-icon bg-info"><i class="fas fa-user-md"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Médicos</span>
          </div>
        <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
          <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                        <label for="">Foto</label>

                                            <input type="file" class="form-control" 
                                                value="{{ old('logo', $medico->logo ?? '') }}" name="logo" 
                                                placeholder="Escribe aqui..." onchange="mostrarImagen(event)" accept="image/*" style="padding: 3px;"">
                                            <br>
                                            <center>
                                            <img id="preview" 
                                         src="{{ isset($medico->logo) ? asset($medico->logo) : asset('img/default.png') }}" 
                                         style="max-width: 200px; margin-top: 10px;">
                                            </center>

                                        @error('logo')
                                            <small style="color:red">{{ $message }}</small>
                                        @enderror
                                </div>
                                <script>
                                    const mostrarImagen = e =>
                                        document.getElementById('preview').src = URL.createObjectURL(e.target.files[0]);
                                </script>
                            </div>



        
     
                           <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Nombre </label><b>(*)</b>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" value="{{ old('nombres', $configuracion->nombre ?? '') }}" 
                                                    name="nombres" placeholder="Escribe aqui..." required>
                                                </div>
                                            @error('nombres')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div><br>
<div class="col-md-7">
    <div class="form-group">
        <label for="">Apellidos </label><b>(*)</b>
        <div class="input-group mb-3">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-user"></i>
                </span>
            </div>

            <input type="text" 
                   class="form-control" 
                   value="{{ old('apellido', $medico->apellido ?? '') }}" 
                   name="apellido" 
                   placeholder="Escribe los apellidos..." 
                   required>
        </div>

        @error('apellido')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>
<<div class="col-md-7">
    <div class="form-group">
        <label for="">Especialidad </label><b>(*)</b>
        <div class="input-group mb-3">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-user-md"></i>
                </span>
            </div>

            <select name="especialidad" class="form-control" required>
                <option value="">Seleccione una especialidad</option>

                <option value="Cardiología" {{ old('especialidad', $medico->especialidad ?? '') == 'Cardiología' ? 'selected' : '' }}>
                    Cardiología
                </option>

                <option value="Pediatría" {{ old('especialidad', $medico->especialidad ?? '') == 'Pediatría' ? 'selected' : '' }}>
                    Pediatría
                </option>

                <option value="Dermatología" {{ old('especialidad', $medico->especialidad ?? '') == 'Dermatología' ? 'selected' : '' }}>
                    Dermatología
                </option>

                <option value="Neurología" {{ old('especialidad', $medico->especialidad ?? '') == 'Neurología' ? 'selected' : '' }}>
                    Neurología
                </option>

                <option value="Odontología" {{ old('especialidad', $medico->especialidad ?? '') == 'Odontología' ? 'selected' : '' }}>
                    Odontología
                </option>
            </select>
        </div>

        @error('especialidad')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>
<div class="col-md-7">
    <div class="form-group">
        <label for="">Teléfono </label><b>(*)</b>
        <div class="input-group mb-3">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-phone"></i>
                </span>
            </div>

            <input type="text" 
                   class="form-control" 
                   value="{{ old('telefono', $medico->telefono ?? '') }}" 
                   name="telefono" 
                   placeholder="Escribe el número de teléfono..." 
                   required>
        </div>

        @error('telefono')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

    <hr>
    <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <a href="{{ url('/admin/gestiones') }}" class="btn btn-default"><i
                                            class="fas fa-arrow-left"></i> Cancelar</a>
                                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                                    </div>

</form>
@stop