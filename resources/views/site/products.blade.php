@extends('layouts.web')

@section('title')
	APS Productos
@endsection

@section('title-banner')
	Productos
@endsection

@section('seo')


@endsection

@section('content')
@include('layouts.navbar')

              
                

<div class="customers">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				<div class="row">
					@foreach($productos as $producto)
                    @foreach($producto->fotos_prod as $foto)
					@if ($foto->thumb==true)
					   	<?php $thumb = $foto->path_foto	?>
					 @endif
				@endforeach
					<div class="col-md-3 aps-logos-customers">
						<img src="{{ asset('images/productos/'.$thumb) }}" alt="{{ $producto->nombre_producto }}" class="img-thumbnail img-fluid">
					</div>
					
					<div class="col-md-3 servicios aps-txt-servicios">
						<div class="text-center">
							<h2>{!!$producto->nombre_producto!!}</h2>
						</div>
						<div class="text-left">
							{!! $producto->descripcion_producto!!}	
						</div>
					</div>			
					@endforeach
				</div>
			</div>
		</div>
		<div class="clearfix"></div>
		<div class="row justify-content-center">
		</div>
		<br>	
	</div>
</div>
@endsection