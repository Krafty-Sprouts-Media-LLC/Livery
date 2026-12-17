{{-- How a title is lettered, as attributes, given $title: short ones run wide and long ones close up, as lettering on a vehicle is cut to fit its panel. --}}
@php($letters = mb_strlen($title))
style="--wd:{{ (int) round(max(72, min(124, 138 - $letters * 0.9))) }}%" class="{{ $letters > 62 ? 'long' : ($letters > 34 ? 'mid' : 'brief') }}"
