@props(['title' => null])

@php
    $title = $title ?? 'نظام تتبع الحمولة';
@endphp

@include('layouts.guest', ['title' => $title, 'slot' => $slot])

