{* Copyright (c) 2026 Moustafa Mahmoud & Khibrat Taibah for Research and Studies — https://github.com/mostafamr2011 · https://khibrattaibah.com — GPL-3.0-or-later *}
<section class="item tdb_history">
	<h2 class="label">{translate key="plugins.themes.tadabbur.articleHistory"}</h2>
	<ol class="tdb_timeline">
		{if $tdbReceived}<li><span>{translate key="plugins.themes.tadabbur.received"}</span><time datetime="{$tdbReceived|date_format:"%Y-%m-%d"}">{$tdbReceived|date_format:$dateFormatShort}</time></li>{/if}
		{if $tdbAccepted}<li><span>{translate key="plugins.themes.tadabbur.accepted"}</span><time datetime="{$tdbAccepted|date_format:"%Y-%m-%d"}">{$tdbAccepted|date_format:$dateFormatShort}</time></li>{/if}
		{if $tdbPublished}<li><span>{translate key="plugins.themes.tadabbur.published"}</span><time datetime="{$tdbPublished|date_format:"%Y-%m-%d"}">{$tdbPublished|date_format:$dateFormatShort}</time></li>{/if}
	</ol>
	{if $tdbDoi}
		<button type="button" class="tdb_copy" data-copy="https://doi.org/{$tdbDoi|escape}" data-done="{translate|escape key="plugins.themes.tadabbur.copied"}">{translate key="plugins.themes.tadabbur.copyDoi"}</button>
	{/if}
	{if $tdbCrossmark}
		<div class="tdb_crossmark">
			<a data-target="crossmark" href="https://doi.org/{$tdbDoi|escape}" aria-label="{translate|escape key="plugins.themes.tadabbur.crossmark"}">
				<img src="https://crossmark-cdn.crossref.org/widget/v2.0/logos/CROSSMARK_Color_horizontal.svg" width="150" height="40" alt="{translate|escape key="plugins.themes.tadabbur.crossmark"}" loading="lazy">
			</a>
		</div>
	{/if}
	<div class="tdb_share" role="group" aria-label="{translate|escape key="plugins.themes.tadabbur.share"}">
		<button type="button" class="tdb_share__native" data-title="{$tdbShareTitle|escape}" hidden>{translate key="plugins.themes.tadabbur.share"}</button>
		<button type="button" class="tdb_copy tdb_share__copy" data-copy-self="1" data-done="{translate|escape key="plugins.themes.tadabbur.copied"}">{translate key="plugins.themes.tadabbur.copyLink"}</button>
	</div>
</section>
