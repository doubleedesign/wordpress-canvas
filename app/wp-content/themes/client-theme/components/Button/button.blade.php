@php
$iconPrefix = Doubleedesign\Comet\Core\Config::getInstance()->get_icon_prefix();
@endphp

<{{ $tag }} @if($classes)@class($classes)@endif @attributes($attributes)>
	<span>{!! $content !!}</span>
	@if(isset($attributes['target']) && $attributes['target'] == '_blank')
		<i class="{{ $iconPrefix }} fa-arrow-up-right-from-square"></i>
	@else
		<i class="{{ $iconPrefix }} fa-arrow-right"></i>
	@endif
</{{ $tag }}>
