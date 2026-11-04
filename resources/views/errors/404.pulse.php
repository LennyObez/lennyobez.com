@extends('errors.layout')

@section('title')@t('errors.meta_not_found')@endsection

@section('content')
    <h1 class="errpage__title">@t('errors.not_found_title')</h1>
    <p class="errpage__text">@t('errors.not_found_text')</p>
@endsection

@section('actions')
    <a class="btn btn--primary" href="@route('home')">@t('errors.back_home') <span class="btn__arrow">&#8594;</span></a>
    <a class="btn btn--secondary" href="@route('contact')">@t('errors.get_in_touch')</a>
@endsection
