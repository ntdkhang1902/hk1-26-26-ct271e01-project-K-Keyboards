@extends('layouts.app')

@section('content')
<div class="container kk-auth">
    <div class="kk-auth-card">
        <div class="art">
            <div>
                <span class="kk-chip bg-white">K Keyboards</span>
                <h2 class="mt-3 display-6 fw-bold">@yield('art_title', 'Mỗi phím gõ là một niềm vui')</h2>
                <p class="opacity-75">@yield('art_text', 'Gần 40 mẫu bàn phím cơ chính hãng, giao nhanh – bảo hành tận tâm.')</p>
            </div>
            <img src="{{ asset('images/placeholder.svg') }}" alt="" width="460" height="190">
        </div>
        <div class="form-side">
            @yield('form')
        </div>
    </div>
</div>
@endsection
