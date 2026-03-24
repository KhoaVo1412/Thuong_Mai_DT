<?php
use App\Models\Categories;
foreach(Categories::all(['id', 'name', 'slug']) as $c) {
    echo "{$c->id}: {$c->name} ({$c->slug})\n";
}
