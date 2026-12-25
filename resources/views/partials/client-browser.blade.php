@php
    $d = $it['data']; $p = $it['project'];
    $title = $p?->title ?? ucfirst($it['slug']);
    $mos = array_slice($p?->screenshots ?? [], 0, 6);
    $hasVideo = $p && ($p->video_embed_url || $p->video_url);
    $frameTab = $hasVideo ? 'video' : (count($mos) ? 'images' : 'info');
    $imgLoad = ($eager ?? false) ? 'eager' : 'lazy';
@endphp
<div class="browser tilt" data-open="{{ $it['slug'] }}" data-tab="{{ $frameTab }}" tabindex="0" role="button" aria-label="{{ $title }}">
    <div class="bar"><i></i><i></i><i></i><span>localhost / {{ $it['slug'] }}</span></div>
    <div class="screen">
        @if(count($mos))
            <div class="mosaic stagger n{{ count($mos) }}">
                @foreach($mos as $k => $shot)
                    <img class="m{{ $k + 1 }}" src="{{ asset('images/projects/' . $shot) }}" alt="{{ $title }} {{ $k + 1 }}" data-idx="{{ $k }}" loading="{{ $imgLoad }}">
                @endforeach
            </div>
        @else
            <div class="sk-wrap l-{{ $d['layout'] }}"><div class="sk"></div><div class="sk"></div><div class="sk"></div><div class="sk"></div><div class="sk"></div><div class="sk"></div></div>
        @endif
        @if($hasVideo)<div class="vplay"><span class="vbtn"><b><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></b><span class="vlabel">{{ __('client.watch_video_short') }}</span></span></div>@endif
    </div>
</div>
