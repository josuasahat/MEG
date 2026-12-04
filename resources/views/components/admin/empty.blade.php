@props(['icon' => 'inbox', 'title', 'text' => '', 'href' => null, 'cta' => null])
<div class="empty">
    <div class="empty__icon"><i data-lucide="{{ $icon }}" aria-hidden="true"></i></div>
    <h3>{{ $title }}</h3>
    @if ($text)<p>{{ $text }}</p>@endif
    @if ($href && $cta)
        <a href="{{ $href }}" class="btn btn--primary"><i data-lucide="plus" aria-hidden="true"></i> {{ $cta }}</a>
    @endif
</div>
