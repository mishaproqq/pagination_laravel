@foreach($posts as $post)
    <div class="card">
        <h2>{{$post->title}}</h2>
        <p>{{$post->body}}</p>
    </div>

@endforeach

<div class="pagination">
    {{$posts->links()}}
</div>
