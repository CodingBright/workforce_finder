@extends('layouts.app')

@section('title', 'User details')

@section('content')

{{-- ===== User details section ===== --}}
<section class="furniture_section layout_padding">
    <div class="container">
        <div class="heading_container">
            <h2>What you can find here</h2>
        </div>

        <div class="row">
            {{-- main column --}}
            <div class="col-lg-9">
                <div class="box user-details-box">
                    {{-- …… 100 % unchanged markup for user card …… --}}
                </div>
            </div>

            {{-- side column --}}
            <div class="col-lg-3">
                <div class="box">
                    <div class="img-box">
                        <img src="{{ asset('images/f3.png') }}" alt="Tutors">
                    </div>
                    <div class="detail-box">
                        <h5>Tutors</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
