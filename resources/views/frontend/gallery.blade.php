@extends('layouts.frontbase')

@section('content')


<!--==============================
Gallery Area  
==============================-->
    <div class="kp-section bg-smoke" id="gallery-sec">
        <div class="container">
            <div class="title-area mb-30 text-center">
                <h2 class="sec-title">A truly exceptional experience</h2>
            </div>
                <div class="kp-photos">
                    @foreach ($gallery as $item)
                        @continue(blank($item->image))
                        @php($photo = asset('storage/images/'.($item->type === 'facility' ? 'facilities' : 'rooms').'/'.$item->image))
                        <a href="{{ $photo }}" class="popup-image"><img loading="lazy" src="{{ $photo }}" alt="Kivu Peace View Hotel, photo {{ $loop->iteration }}"></a>
                    @endforeach
                </div>
                <!-- Pagination Links -->
                <div class="mt-4 d-flex justify-content-center">
                    {{ $gallery->links() }}
                </div>

        </div>
    </div>

@endsection