<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ClientController extends Controller
{
    public function index()
    {
        $content = config('client_projects');

        $dbProjects = Project::whereIn('slug', array_keys($content['projects']))
            ->get()
            ->keyBy('slug');

        // پروژه‌هایی که هم در کانفیگ هستند و هم در دیتابیس، به همان ترتیب کانفیگ
        $items = collect($content['projects'])
            ->map(fn ($data, $slug) => ['slug' => $slug, 'data' => $data, 'project' => $dbProjects->get($slug)])
            ->values();

        $contact = $content['contact'];
        $pricing = $content['pricing'];

        // عکس شخصی: با نام me-client و هر کدام از این پسوندها در public/images پیدا می‌شود
        $photo = null;
        foreach (['webp', 'png', 'jpg', 'jpeg', 'WEBP', 'PNG', 'JPG', 'JPEG'] as $ext) {
            if (file_exists(public_path("images/me-client.$ext"))) {
                $photo = "images/me-client.$ext";
                break;
            }
        }
        $hasPhoto = $photo !== null;

        return view('client', compact('items', 'contact', 'pricing', 'hasPhoto', 'photo'));
    }
}
