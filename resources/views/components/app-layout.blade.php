@props(['title' => null])

@php
    $title = $title ?? 'لوحة التحكم';
@endphp

@include('layouts.app', ['title' => $title, 'slot' => $slot])

