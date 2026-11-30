<?php

/*
|--------------------------------------------------------------------------
| Tutoring Services and Achievements
|--------------------------------------------------------------------------
|
| Services are used by the homepage Services cards and by the Services page
| (title, description, image, card colour). Images live in public/images/home
| (JPG about 1260px wide, plus a .webp copy with the same name).
|
*/

return [

    'services' => [
        [
            'slug' => 'online-tutor',
            'title' => 'Online Tuition Classes',
            'description' => 'Experience convenient and engaging learning from the comfort of your home. Our online classes offer interactive live sessions, screen sharing, digital whiteboards, and real-time discussions with experienced tutors to make learning effective and enjoyable.',
            'image' => 'images/home/service-online.jpg',
            'image_alt' => 'A smiling student in a live online class with her tutor on a laptop',
            'theme' => 'blush',
        ],
        [
            'slug' => 'offline-tutor',
            'title' => 'Offline Home Tuition',
            'description' => "Get personalized, face-to-face learning with experienced tutors who visit your home. Our one-on-one home tuition sessions provide individual attention, focused guidance, and a comfortable learning environment tailored to your child's academic needs.",
            'image' => 'images/home/service-offline.jpg',
            'image_alt' => 'A home tutor helping a student with her studies at the dining table',
            'theme' => 'mist',
        ],
    ],

    /*
    | Homepage "Our Achievements" counters. "suffix" is optional (e.g. '+' or '%').
    */
    'counters' => [
        ['value' => 1000, 'suffix' => '+', 'label' => 'Students', 'description' => 'Successfully guided students to academic excellence'],
        ['value' => 98, 'suffix' => '%', 'label' => 'Success Rate', 'description' => 'Students showing significant improvement'],
        ['value' => 6000, 'suffix' => '+', 'label' => 'Expert Tutors', 'description' => 'Qualified and experienced educators'],
        ['value' => 5, 'suffix' => '+', 'label' => 'Years', 'description' => 'Of dedicated service in education'],
    ],

];
