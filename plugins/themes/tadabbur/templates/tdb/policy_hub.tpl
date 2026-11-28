{* Copyright (c) 2026 Moustafa Mahmoud & Khibrat Taibah for Research and Studies — GPL-3.0-or-later *}
{* صفحة «السياسات» الجامعة: مجموعات + بحث فوري + نص كل سياسة قابل للطي، مع رابط صفحتها المستقلة *}
<div class="tdb-phub">
	<div class="tdb-phub__tools">
		<label class="tdb-phub__search"><span class="pkp_screen_reader">{translate key="plugins.themes.tadabbur.policySearch"}</span>
			<input type="search" placeholder="{translate|escape key="plugins.themes.tadabbur.policySearch"}" data-tdb-filter=".tdb-phub__item" autocomplete="off">
		</label>
		<nav class="tdb-phub__toc" aria-label="{translate|escape key="plugins.themes.tadabbur.policyGroups"}">
			{foreach from=$tdbPolicyGroups item=g name=pg}{if $g.title}<a href="#tdb-pg-{$smarty.foreach.pg.iteration}">{$g.title|escape}</a>{/if}{/foreach}
		</nav>
	</div>
	{foreach from=$tdbPolicyGroups item=g name=pg}
		<section class="tdb-phub__group" id="tdb-pg-{$smarty.foreach.pg.iteration}">
			{if $g.title}<h3>{$g.title|escape}</h3>{/if}
			<div class="tdb-phub__list">
				{foreach from=$g.items item=it}
					<details class="tdb-phub__item" id="{$it.id|escape}">
						<summary><span>{$it.title|escape}</span></summary>
						<div class="tdb-phub__body">
							{if $it.content}{$it.content}{/if}
							<p class="tdb-phub__open"><a href="{$it.url|escape}">{translate key="plugins.themes.tadabbur.policyOpen"} ←</a></p>
						</div>
					</details>
				{/foreach}
			</div>
		</section>
	{/foreach}
	<p class="tdb-phub__none" hidden>{translate key="plugins.themes.tadabbur.policyNone"}</p>
</div>
