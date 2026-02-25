@section('meta_tags')
    @if($meta_tags)
        <title>{{$meta_tags->title}} - {{env('SITE_URL', 'Site Name')}}</title>
        <meta name='description' itemprop='description' content='{{$meta_tags->description}}' />
        <?php $tags = implode(',', $meta_tags->tags); ?>
        <meta name='keywords' content='{{$tags}}' />
        <meta property='article:published_time' content='{{$meta_tags->created_at}}' />
        <meta property='article:section' content='event' />

        <meta property="og:description" content="{{$meta_tags->description}}" />
        <meta property="og:title" content="{{$meta_tags->title}}" />
        <meta property="og:url" content="{{url()->current()}}" />
        <meta property="og:type" content="article" />
        <meta property="og:locale" content="en-us" />
        <meta property="og:locale:alternate" content="en-us" />
        <meta property="og:site_name" content="{{env('SITE_URL', 'Site Name')}}" />
        @foreach($meta_tags->images as $image)
            <meta property="og:image" content="{{$image->url}}" />
        @endforeach
        <meta property="og:image:url" content="{{obj->image}}" />
        <meta property="og:image:size" content="300" />
    @endif
@endsection