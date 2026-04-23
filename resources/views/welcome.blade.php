@extends('layouts.app')

@section('content')    

    <div class="container py-4">
        <h2 class="mb-4">Tere tulemast</h2>

        @if($posts->count() === 0)
            <p>Hetkel pole avalikke postitusi.</p>
        @else
            <div class="row g-4">
                @foreach($posts as $post)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100">
                            {{-- Pilt nii oma kui default --}}
                            <img
                                src="{{ $post->featured_image_path
                                    ? asset('storage/' . $post->featured_image_path)
                                    : asset('images/post-default.png') }}"
                                class="card-img-top"
                                alt="{{ $post->title }}"
                                style="object-fit: cover; height: 200px;"
                            >


                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    {{ $post->title }}
                                    @if(($post->comments_count ?? 0) > 0)
                                        <span class="text-muted">({{ $post->comments_count }})</span>
                                    @endif

                                </h5>
                                
                                {{-- Kuupäev algne --}}
                                {{-- <div class="text-muted small mb-2">
                                    {{ $post->published_at_date }}
                                </div> --}}

                                <div class="d-flex justify-content-between align-items-center text-muted small mb-2">
                                    <span>{{ $post->published_at_date }}</span>
                                </div>

                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="badge bg-light text-dark border" title="Ei meeldi">
                                        <i class="fa-regular fa-thumbs-down me-1"></i>{{ $post->reaction_1_count ?? 0 }}
                                    </span>
                                    <span class="badge bg-light text-dark border" title="Meeldib">
                                        <i class="fa-regular fa-thumbs-up me-1"></i>{{ $post->reaction_2_count ?? 0 }}
                                    </span>
                                    <span class="badge bg-light text-dark border" title="Armastan">
                                        <i class="fa-regular fa-heart me-1"></i>{{ $post->reaction_3_count ?? 0 }}
                                    </span>
                                </div>

                                <p class="card-text">
                                    {{ strip_tags($post->intro ?? '') }}
                                </p>

                                <div class="mt-auto">
                                    <a href="{{ route('posts.show', $post) }}" class="btn btn-primary">
                                        Loe edasi
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
@endsection
