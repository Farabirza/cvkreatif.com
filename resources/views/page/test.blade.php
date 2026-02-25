@extends('layouts.master')

@push('css-styles')
<style>
</style>
@endpush

@section('content')

<section id="section-content" class="p-5">
    <div class="container-fluid">
        <div class="row">
            <iframe src="https://pribadidepok.edunav.net/application-form" frameborder="0" width="800" height="1000"></iframe>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script type="text/javascript" src="{{ asset('/vendor/chart/chart.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('/vendor/chart/chartjs-plugin-datalabels.min.js') }}" ></script>
<script src="{{ asset('/vendor/purecounter/purecounter.js') }}">
$(document).ready(function(){
    var purecounter = new PureCounter({
        selector: ".purecounter",
        duration: .2,
        delay: 0,
        once: true,
    });
});
</script>
<script>
$(document).ready(function(){ 
    $('.nav-link').removeClass('active'); $('#link-overview').addClass('active'); // nav-link active

});
</script>
@endpush