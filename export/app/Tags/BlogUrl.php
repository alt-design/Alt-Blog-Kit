<?php

namespace App\Tags;

use Statamic\Facades\Collection;
use Statamic\Tags\Tags;

class BlogUrl extends Tags
{
    protected static $handle = 'blog_url';

    /**
     * The URL of the page the posts collection is mounted on. {{ blog_url }}
     */
    public function index(): string
    {
        return Collection::findByHandle('posts')?->mount()?->url() ?? '/';
    }
}
