@extends('errors.layout')

@section('title')@t('errors.meta_server')@endsection

@section('content')
    <h1 class="errpage__title">@t('errors.server_title')</h1>
    <p class="errpage__text">@t('errors.server_text')</p>
@endsection

@section('actions')
    <a class="btn btn--primary" href="/">@t('errors.back_home') <span class="btn__arrow">&#8594;</span></a>
@endsection
