@extends('layouts.web')

@section('title')
	APS Proyectos
@endsection

@section('title-banner')
	Proyectos
@endsection

@section('seo')


@endsection

@section('content')
@include('layouts.navbar')


<div class="projects">
	<div class="container">
		<div class="row">
			<ul>
				@foreach($projects as $project)
					     
							<li>
								<div class="flip-horizontal-bck">
									<a href="{{ route('/proyecto', $project->id)}}"> 
						      			<h5>{!!$project->nombre_proyecto!!}</h5>
								  </a>
								</div>
					      	</li>
						
					    
			
				@endforeach
			</ul>
		</div>
	</div>			
</div>
@endsection