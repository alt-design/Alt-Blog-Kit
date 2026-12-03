@use('Illuminate\Support\Str')
@use('Statamic\Facades\Site')
@use('Statamic\Facades\User')
@php($firstName = Str::before((string) User::current()->get('name'), ' '))
<ui-card class="flex flex-col gap-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <ui-heading size="xl" text="Welcome{{ $firstName ? ", {$firstName}" : '' }}"></ui-heading>
            <ui-description class="mt-1" text="{{ config('app.name') }}"></ui-description>
        </div>

        @can('create posts entries')
            <ui-button href="{{ cp_route('collections.entries.create', ['posts', Site::selected()->handle()]) }}" text="Write a post" icon="plus" variant="primary"></ui-button>
        @endcan
    </div>

    <ol class="grid gap-4 sm:grid-cols-3">
        <li>
            <ui-heading size="sm" text="1. Write a post"></ui-heading>
            <ui-description class="mt-1" text="Give it a title and a standfirst, then write. Pick a category in the sidebar."></ui-description>
        </li>
        <li>
            <ui-heading size="sm" text="2. Add an image"></ui-heading>
            <ui-description class="mt-1" text="Add a featured image, and describe it for people who cannot see it."></ui-description>
        </li>
        <li>
            <ui-heading size="sm" text="3. Publish or schedule it"></ui-heading>
            <ui-description class="mt-1" text="Set Publish on to a future date to schedule it, then save it as published."></ui-description>
        </li>
    </ol>
</ui-card>
