@extends('layouts.app')

@section('title', 'فروشگاه قطعات و اکسسوری خودرو | نواسرویس')

@section('content')
    <!-- بنر (Hero) -->
    <x-hero />
    <div class="max-w-[1300px] mx-auto px-4 md:px-8 py-6">
        <x-car-brands />


    </div>
@endsection
