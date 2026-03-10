
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ config('app.name') }} Blog</title>
        <description>Latest blog posts from {{ config('app.name') }}</description>
        <link>{{ url('/blog') }}</link>
        <atom:link href="{{ url('/blog/rss') }}" rel="self" type="application/rss+xml" />
        <language>en-us</language>
        <lastBuildDate>{{ now()->toRssString() }}</lastBuildDate>
        <generator>Laravel {{ app()->version() }}</generator>

        @foreach($posts as $post)
        <item>
            <title><![CDATA[{{ $post->title }}]]></title>
            <description><![CDATA[{!! $post->excerpt ?? Str::limit(strip_tags($post->content), 200) !!}]]></description>
            <link>{{ url('/blog/' . $post->slug) }}</link>
            <guid isPermaLink="true">{{ url('/blog/' . $post->slug) }}</guid>
            <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
            @if($post->author)
            <author>{{ $post->author->email }} ({{ $post->author->name }})</author>
            @endif
            @if($post->category)
            <category>{{ $post->category->name }}</category>
            @endif
        </item>
        @endforeach
    </channel>
</rss>