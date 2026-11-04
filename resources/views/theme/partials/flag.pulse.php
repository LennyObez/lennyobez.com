{{-- Country flag, ISO 3166-1 alpha-2 ($code). Inline SVG, sized + rounded by .flag__svg in CSS. --}}
<span class="flag" aria-hidden="true">
@if(($code ?? 'BE') === 'BE')
<svg class="flag__svg" viewBox="0 0 3 2" preserveAspectRatio="none"><rect width="1" height="2" x="0" fill="#000000"/><rect width="1" height="2" x="1" fill="#FAE042"/><rect width="1" height="2" x="2" fill="#ED2939"/></svg>
@elseif($code === 'FR')
<svg class="flag__svg" viewBox="0 0 3 2" preserveAspectRatio="none"><rect width="1" height="2" x="0" fill="#002654"/><rect width="1" height="2" x="1" fill="#FFFFFF"/><rect width="1" height="2" x="2" fill="#CE1126"/></svg>
@elseif($code === 'NL')
<svg class="flag__svg" viewBox="0 0 3 3" preserveAspectRatio="none"><rect width="3" height="1" y="0" fill="#AE1C28"/><rect width="3" height="1" y="1" fill="#FFFFFF"/><rect width="3" height="1" y="2" fill="#21468B"/></svg>
@elseif($code === 'DE')
<svg class="flag__svg" viewBox="0 0 3 3" preserveAspectRatio="none"><rect width="3" height="1" y="0" fill="#000000"/><rect width="3" height="1" y="1" fill="#DD0000"/><rect width="3" height="1" y="2" fill="#FFCE00"/></svg>
@elseif($code === 'LU')
<svg class="flag__svg" viewBox="0 0 3 3" preserveAspectRatio="none"><rect width="3" height="1" y="0" fill="#ED2939"/><rect width="3" height="1" y="1" fill="#FFFFFF"/><rect width="3" height="1" y="2" fill="#00A1DE"/></svg>
@elseif($code === 'US')
<svg class="flag__svg" viewBox="0 0 19 10" preserveAspectRatio="none"><rect width="19" height="10" fill="#B22234"/><rect y="0.77" width="19" height="0.77" fill="#FFFFFF"/><rect y="2.31" width="19" height="0.77" fill="#FFFFFF"/><rect y="3.85" width="19" height="0.77" fill="#FFFFFF"/><rect y="5.38" width="19" height="0.77" fill="#FFFFFF"/><rect y="6.92" width="19" height="0.77" fill="#FFFFFF"/><rect y="8.46" width="19" height="0.77" fill="#FFFFFF"/><rect width="7.6" height="5.38" fill="#3C3B6E"/></svg>
@else
<svg class="flag__svg" viewBox="0 0 3 2" preserveAspectRatio="none"><rect width="3" height="2" fill="var(--color-border)"/></svg>
@endif
</span>
