<div data-colour-theme-preview="{{ $theme }}" style="display:flex;flex-wrap:wrap;gap:1rem">
    @foreach ($colours as $mode => $colour)
        <figure style="flex:1 1 16rem;max-width:24rem;margin:0">
            <figcaption style="margin-bottom:0.375rem;font-size:0.75rem;opacity:0.75">{{ ucfirst($mode) }} mode</figcaption>
            <div aria-hidden="true" style="padding:1rem;border:1px solid {{ $colour['rule'] }};border-radius:0.5rem;background:{{ $colour['paper'] }};color:{{ $colour['ink'] }};font-family:Georgia,serif">
                <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:0.5rem;border-bottom:1px solid {{ $colour['rule'] }};font-family:system-ui,sans-serif;font-size:0.75rem">
                    <span style="font-family:Georgia,serif;font-size:1rem;font-weight:600">Your site</span>
                    <span style="color:{{ $colour['ink-muted'] }}">Blog &nbsp; About</span>
                </div>
                <div style="height:4.5rem;margin-top:0.75rem;background:{{ $colour['accent'] }}"></div>
                <p style="margin:0.75rem 0 0;color:{{ $colour['accent-text'] }};font-family:system-ui,sans-serif;font-size:0.6875rem">Latest post</p>
                <p style="margin:0.25rem 0 0;font-size:1.125rem;font-weight:600;line-height:1.2">A post title on your blog</p>
                <p style="margin:0.375rem 0 0;color:{{ $colour['ink-muted'] }};font-size:0.8125rem">A short introduction, with <span style="color:{{ $colour['accent-text'] }};text-decoration:underline">a link</span> in it.</p>
                <span style="display:inline-block;margin-top:0.75rem;padding:0.375rem 0.75rem;border-radius:0.25rem;background:{{ $colour['accent'] }};color:{{ $colour['on-accent'] }};font-family:system-ui,sans-serif;font-size:0.75rem;font-weight:600">Subscribe</span>
            </div>
        </figure>
    @endforeach
</div>
