<?php

/*
|--------------------------------------------------------------------------
| Blog Posts
|--------------------------------------------------------------------------
|
| The site has no admin panel, so posts are listed here. They are shown
| newest first, by published_at (YYYY-MM-DD). To add a post:
|
|   1. Add an entry below with a unique slug (used in the URL /blog/{slug}).
|   2. Put its image in public/images/blog (JPG about 1200px wide, plus a
|      .webp copy with the same name, which browsers load when they can).
|   3. Write the article in resources/content/blog/{slug}.md (Markdown).
|
| title       Heading on the card and the post page.
| category    Small tag on the card and above the post title.
| meta_title  Browser tab and Google title (optional; defaults to the title).
| image_alt   Short description of the photo (for screen readers and Google).
| excerpt     Google and social media description.
| tags        Shown at the end of the post.
|
*/

return [

    'posts' => [
        [
            'slug' => 'top-10-qualities-of-a-good-home-tutor',
            'title' => 'Top 10 Qualities Every Good Home Tutor Should Have',
            'meta_title' => 'Top 10 Qualities of a Good Home Tutor',
            'category' => 'Tutor Tips',
            'image' => 'images/blog/top-10-qualities-of-a-good-home-tutor.jpg',
            'image_alt' => 'A home tutor helping a schoolgirl with her studies at a desk',
            'excerpt' => 'Discover the top 10 qualities of a good home tutor, including subject knowledge, patience, communication skills and personalised teaching methods.',
            'author' => 'GyanDoorStep Team',
            'tags' => ['Qualities of a good home tutor', 'Home tuition', 'Parents'],
            'published_at' => '2026-11-27',
        ],
        [
            'slug' => 'home-tutor-vs-coaching-institute',
            'title' => "Home Tutor vs Coaching Institute: Which Is Better for Your Child's Success?",
            'meta_title' => 'Home Tutor vs Coaching Institute: Which Is Better?',
            'category' => 'Parents Guide',
            'image' => 'images/blog/home-tutor-vs-coaching-institute.jpg',
            'image_alt' => 'One-to-one home tuition beside a busy coaching institute classroom',
            'excerpt' => "Home tutor vs coaching institute: Compare teaching methods, personal attention, fees, flexibility and learning environments to choose what's best for your child.",
            'author' => 'GyanDoorStep Team',
            'tags' => ['Home tutor vs coaching institute', 'Coaching classes', 'Parents'],
            'published_at' => '2026-11-26',
        ],
        [
            'slug' => 'best-home-tutor-providers-in-delhi-ncr',
            'title' => 'Best Home Tutor Providers in Delhi NCR – Why GyanDoorStep Is Your Smart Choice',
            'meta_title' => 'Best Home Tutor Providers in Delhi NCR | GyanDoorStep',
            'category' => 'Delhi NCR',
            'image' => 'images/blog/best-home-tutor-providers-in-delhi-ncr.jpg',
            'image_alt' => 'A home tutor guiding a student through his studies at home',
            'excerpt' => 'Looking for the best home tutor providers in Delhi NCR? Discover how GyanDoorStep helps parents find suitable tutors for personalized learning.',
            'author' => 'GyanDoorStep Team',
            'tags' => ['Best home tutor providers in Delhi NCR', 'Home tuition', 'GyanDoorStep'],
            'published_at' => '2026-11-25',
        ],
    ],

];
