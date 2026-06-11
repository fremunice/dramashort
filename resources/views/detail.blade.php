@extends('layouts.app')

@section('title', 'Detail DramaShort')

@section('content')
<div
    id="react-detail-root"
    data-platform="{{ $platform }}"
    data-drama-id="{{ $dramaId }}"
></div>
@endsection
