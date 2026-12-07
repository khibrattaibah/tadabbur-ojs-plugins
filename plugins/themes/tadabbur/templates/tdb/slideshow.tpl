{* Copyright (c) 2026 Moustafa Mahmoud & Khibrat Taibah for Research and Studies — GPL-3.0-or-later *}
{* عرض شرائح متاح للجميع: أزرار سابق/تالٍ، نقاط، إيقاف تلقائي عند التمرير أو التركيز، سحب باللمس، ويحترم تقليل الحركة *}
<section class="tdb-slider" aria-roledescription="carousel" aria-label="{translate|escape key="plugins.themes.tadabbur.slideshow"}" data-interval="6000">
	<div class="tdb-wrap tdb-slider__in">
		<div class="tdb-slider__track" aria-live="polite">
			{foreach from=$tdbSlides item=sl name=sls}
				<article class="tdb-slide{if $smarty.foreach.sls.first} is-active{/if}{if $sl.cover} tdb-slide--cover{/if}{if $sl.poster} tdb-slide--poster{/if}" role="group" aria-roledescription="slide" aria-label="{$smarty.foreach.sls.iteration} / {$smarty.foreach.sls.total}"{if !$smarty.foreach.sls.first} aria-hidden="true"{/if}>
					<div class="tdb-slide__media">
						{if $sl.kind == 'youtube'}
							<button type="button" class="tdb-slide__play" data-yt="{$sl.yt|escape}" aria-label="{translate|escape key="plugins.themes.tadabbur.playVideo"}: {$sl.title|escape}">
								<img src="https://i.ytimg.com/vi/{$sl.yt|escape}/hqdefault.jpg" alt="" {if !$smarty.foreach.sls.first}loading="lazy"{/if}>
							</button>
						{elseif $sl.kind == 'video'}
							<video src="{$sl.media|escape}" controls preload="none" playsinline></video>
						{else}
							<img src="{$sl.media|escape}" alt="{$sl.title|escape}" {if $smarty.foreach.sls.first}fetchpriority="high"{else}loading="lazy"{/if}>
						{/if}
					</div>
					{if $sl.title || $sl.caption}
						<div class="tdb-slide__text">
							{if $sl.caption}<p class="tdb-kicker">{$sl.caption|escape}</p>{/if}
							{if $sl.title}<h2>{if $sl.link}<a href="{$sl.link|escape}">{$sl.title|escape}</a>{else}{$sl.title|escape}{/if}</h2>{/if}
							{if $sl.link}<a class="tdb-btn tdb-btn--gold" href="{$sl.link|escape}">{translate key="plugins.themes.tadabbur.more"}</a>{/if}
						</div>
					{/if}
				</article>
			{/foreach}
		</div>
		{if $tdbSlides|@count > 1}
			<div class="tdb-slider__nav">
				<button type="button" class="tdb-slider__prev" aria-label="{translate|escape key="plugins.themes.tadabbur.prev"}">‹</button>
				<div class="tdb-slider__dots" role="tablist">
					{foreach from=$tdbSlides item=sl name=sld}<button type="button" role="tab" aria-label="{$smarty.foreach.sld.iteration}"{if $smarty.foreach.sld.first} aria-selected="true"{/if}></button>{/foreach}
				</div>
				<button type="button" class="tdb-slider__pause" aria-label="{translate|escape key="plugins.themes.tadabbur.pause"}" data-play="{translate|escape key="plugins.themes.tadabbur.play"}" data-pause="{translate|escape key="plugins.themes.tadabbur.pause"}">❚❚</button>
				<button type="button" class="tdb-slider__next" aria-label="{translate|escape key="plugins.themes.tadabbur.next"}">›</button>
			</div>
		{/if}
	</div>
</section>
