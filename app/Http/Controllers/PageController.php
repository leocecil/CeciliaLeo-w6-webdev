<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function showIndex(){
        $featuresData = [
            [
                'title' => 'High Quality Prints',
                'description' => 'Studio-quality lighting and professional DSLR cameras ensure your guests look their best.'
            ],
            [
                'title' => 'Custom Props',
                'description' => 'A huge variety of fun, quirky, and themed props tailored for your specific event.'
            ],
            [
                'title' => 'Instant Sharing',
                'description' => 'Share photos instantly via email or QR code direct from the photobooth screen.'
            ]
        ];

        return view('index', [
            'features' => $featuresData
        ]);
    }
    public function showAbout(){
        return view('about');
    }
    public function showContact(){
        return view('contact');
    }
    public function showService(){
        $packagesData = [
            [
                'name' => 'Basic Snap',
                'price' => 'Rp 1.500.000',
                'duration' => '/2 hours',
                'is_popular' => false,
                'card_border' => 'border-0',
                'header_bg' => 'bg-secondary text-white',
                'btn_class' => 'btn-outline-dark',
                'features' => [
                    '✔️ Unlimited Prints (2x6)',
                    '✔️ Standard Backdrop',
                    '✔️ Fun Props Set',
                    '✔️ Online Gallery'
                ]
            ],
            [
                'name' => 'Premium Joy',
                'price' => 'Rp 2.500.000',
                'duration' => '/4 hours',
                'is_popular' => true,
                'card_border' => 'border-warning shadow border-2',
                'header_bg' => 'bg-warning text-dark',
                'btn_class' => 'btn-warning text-dark fw-bold shadow-sm',
                'features' => [
                    '✔️ Unlimited Premium Prints (4x6)',
                    '✔️ Custom Premium Backdrop',
                    '✔️ Themed High-End Props',
                    '✔️ Boomerang & GIF Creation',
                    '✔️ Scrapbook Station'
                ]
            ],
            [
                'name' => 'Wedding VIP',
                'price' => 'Rp 4.000.000',
                'duration' => '/6 hours',
                'is_popular' => false,
                'card_border' => 'border-0',
                'header_bg' => 'bg-dark text-warning',
                'btn_class' => 'btn-outline-dark',
                'features' => [
                    '✔️ Everything in Premium',
                    '✔️ 360 Video Booth Included',
                    '✔️ Custom Photo Template Design',
                    '✔️ Instant Social Media Sharing Kiosk',
                    '✔️ Idle Time (1 hour free)'
                ]
            ]
        ];

        return view('service', [
            'packages' => $packagesData
        ]);
    }
}
