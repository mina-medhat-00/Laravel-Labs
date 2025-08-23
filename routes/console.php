<?php

use App\Models\Post;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    info(
        Post::onlyTrashed()->where('deleted_at', '<=', now()->subDays(30))->get()
    );
    Post::onlyTrashed()->where('deleted_at', '<=', now()->subDays(30))->delete();
})->everySixHours();
