@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'canonical' => null,
])

@php
    $siteName = config('app.name', 'Ian Design Agency');
    $defaultTitle = rescue(fn () => \App\Models\Setting::where('key', 'seo.default_title')->value('value'), null, false) ?: $siteName;
    $defaultDescription = rescue(fn () => \App\Models\Setting::where('key', 'seo.default_description')->value('value'), null, false) ?: 'Professional branding, websites, marketing content, and practical digital systems for schools, small businesses, and growing organizations.';
    $pageTitle = $title ? "{$title} | {$siteName}" : $defaultTitle;
    $pageDescription = $description ?: $defaultDescription;
    $canonicalUrl = $canonical ?: url()->current();
    $image = $image ?: 'images/site/ida-social-share-og.webp';
    $imageUrl = \Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : asset($image);
@endphp

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
<link rel="canonical" href="{{ $canonicalUrl }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $imageUrl }}">
<meta name="twitter:card" content="summary_large_image">
