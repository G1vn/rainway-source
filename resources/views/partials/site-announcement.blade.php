@php
    $siteAnnouncement = DB::table('site_announcements')->orderByDesc('id')->value('message');
@endphp
@if (!empty($siteAnnouncement))
    <div role="status" aria-live="polite" style="position:relative;z-index:30;width:100%;padding:12px 18px;background:#d71920;color:#fff;text-align:center;font-weight:700;overflow-wrap:anywhere;box-shadow:0 2px 6px #0002">
        {{ $siteAnnouncement }}
    </div>
@endif
