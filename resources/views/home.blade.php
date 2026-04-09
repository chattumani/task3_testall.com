@extends('layouts.app')

@section('content')
<!-- HERO -->
 @php $lang = app()->getLocale(); @endphp

@includeIf("partials.$lang.hero")
@includeIf("partials.$lang.mudrovaxis")
@includeIf("partials.$lang.mudrovaxis-advanced")
@includeIf("partials.$lang.mudrovaxis-registration")



@endsection
